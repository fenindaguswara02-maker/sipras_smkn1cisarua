<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanAlat;
use App\Models\Ruangan;
use App\Models\Alat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $now = Carbon::now();
        $user = auth()->user();
        
        // ==================== PEMINJAMAN RUANGAN ====================
        
        // 1. PEMINJAMAN RUANGAN HARI INI
        $todayPeminjamanRuanganList = PeminjamanRuangan::with('ruangan', 'user')
            ->where('status', 'disetujui')
            ->where(function($query) use ($today) {
                $query->whereDate('tanggal_mulai', '<=', $today)
                      ->whereDate('tanggal_selesai', '>=', $today);
            })
            ->orderBy('jam_mulai', 'asc')
            ->get();
        
        // 2. STATISTIK RUANGAN
        $totalPeminjamanRuangan = PeminjamanRuangan::where('status', 'disetujui')->count();
        
        $peminjamanRuanganBerlangsung = PeminjamanRuangan::where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->where('jam_mulai', '<=', $now->format('H:i:s'))
            ->where('jam_selesai', '>=', $now->format('H:i:s'))
            ->count();
        
        $peminjamanRuanganAkanDatang = PeminjamanRuangan::where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->where('jam_mulai', '>', $now->format('H:i:s'))
            ->count();
        
        $todayPeminjamanRuangan = $todayPeminjamanRuanganList->count();
        
        // 3. PEMINJAMAN RUANGAN MENDATANG (7 hari ke depan)
        $upcomingRuanganList = PeminjamanRuangan::with('ruangan', 'user')
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '>=', $today)
            ->whereDate('tanggal_mulai', '<=', $today->copy()->addDays(7))
            ->orderBy('tanggal_mulai', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->limit(5)
            ->get();
        
        // ==================== PEMINJAMAN ALAT ====================
        
        // 4. PEMINJAMAN ALAT HARI INI
        $todayPeminjamanAlatList = PeminjamanAlat::with('alat', 'user')
            ->where('status', 'disetujui')
            ->where(function($query) use ($today) {
                $query->whereDate('tanggal_mulai', '<=', $today)
                      ->whereDate('tanggal_selesai', '>=', $today);
            })
            ->orderBy('tanggal_mulai', 'asc')
            ->orderBy('tanggal_selesai', 'asc')
            ->get();
        
        // 5. STATISTIK ALAT
        $totalPeminjamanAlat = PeminjamanAlat::where('status', 'disetujui')->count();
        
        $peminjamanAlatBerlangsung = PeminjamanAlat::where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->count();
        
        $peminjamanAlatAkanDatang = PeminjamanAlat::where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '>', $today)
            ->whereDate('tanggal_mulai', '<=', $today->copy()->addDays(7))
            ->count();
        
        $todayPeminjamanAlat = $todayPeminjamanAlatList->count();
        
        // 6. PEMINJAMAN ALAT MENDATANG (7 hari ke depan)
        $upcomingAlatList = PeminjamanAlat::with('alat', 'user')
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '>=', $today)
            ->whereDate('tanggal_mulai', '<=', $today->copy()->addDays(7))
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(5)
            ->get();
        
        // ==================== STATISTIK GABUNGAN ====================
        
        // Total peminjaman berlangsung (ruangan + alat)
        $peminjamanBerlangsung = $peminjamanRuanganBerlangsung + $peminjamanAlatBerlangsung;
        
        // Total peminjaman akan datang (ruangan + alat)
        $peminjamanAkanDatang = $peminjamanRuanganAkanDatang + $peminjamanAlatAkanDatang;
        
        // Total peminjaman disetujui (ruangan + alat)
        $totalPeminjaman = $totalPeminjamanRuangan + $totalPeminjamanAlat;
        
        // ==================== RINGKASAN MINGGU INI ====================
        $startOfWeek = $today->copy()->startOfWeek();
        $endOfWeek = $today->copy()->endOfWeek();
        
        $daysOfWeek = [];
        $weeklyStats = collect();
        
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            
            // Hitung peminjaman ruangan yang berlangsung pada tanggal ini
            $ruanganCount = PeminjamanRuangan::where('status', 'disetujui')
                ->whereDate('tanggal_mulai', '<=', $date)
                ->whereDate('tanggal_selesai', '>=', $date)
                ->count();
            
            // Hitung peminjaman alat yang berlangsung pada tanggal ini
            $alatCount = PeminjamanAlat::where('status', 'disetujui')
                ->whereDate('tanggal_mulai', '<=', $date)
                ->whereDate('tanggal_selesai', '>=', $date)
                ->count();
            
            $totalCount = $ruanganCount + $alatCount;
            
            $daysOfWeek[] = [
                'date' => $date->format('Y-m-d'),
                'day_name' => $date->translatedFormat('D'),
                'day_number' => $date->format('d'),
                'count' => $totalCount,
                'ruangan_count' => $ruanganCount,
                'alat_count' => $alatCount,
                'is_today' => $date->isToday(),
            ];
            
            $weeklyStats->push(['date' => $date, 'count' => $totalCount]);
        }
        
        // ==================== RUANGAN TERPOPULER ====================
        $popularRuangan = Ruangan::select([
                'ruangan.id',
                'ruangan.nama_ruangan',
                'ruangan.kode_ruangan',
                'ruangan.kapasitas',
                'ruangan.fasilitas',
                'ruangan.status',
                DB::raw('(
                    SELECT COUNT(*) 
                    FROM peminjaman_ruangan 
                    WHERE peminjaman_ruangan.ruangan_id = ruangan.id 
                    AND peminjaman_ruangan.status = "disetujui"
                ) as jadwal_count')
            ])
            ->orderBy('jadwal_count', 'desc')
            ->orderBy('nama_ruangan', 'asc')
            ->limit(5)
            ->get();
        
        // ==================== ALAT TERPOPULER ====================
        $popularAlat = Alat::select([
                'alat.id',
                'alat.kode_alat',
                'alat.nama_alat',
                'alat.merk',
                'alat.satuan',
                DB::raw('(
                    SELECT COUNT(*) 
                    FROM peminjaman_alat 
                    WHERE peminjaman_alat.alat_id = alat.id 
                    AND peminjaman_alat.status = "disetujui"
                ) as peminjaman_count')
            ])
            ->orderBy('peminjaman_count', 'desc')
            ->orderBy('nama_alat', 'asc')
            ->limit(5)
            ->get();
        
        // ==================== STATISTIK PER STATUS ====================
        $statusStats = [
            'menunggu' => PeminjamanRuangan::where('status', 'menunggu')->count() + PeminjamanAlat::where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanRuangan::where('status', 'disetujui')->count() + PeminjamanAlat::where('status', 'disetujui')->count(),
            'ditolak' => PeminjamanRuangan::where('status', 'ditolak')->count() + PeminjamanAlat::where('status', 'ditolak')->count(),
            'selesai' => PeminjamanRuangan::where('status', 'selesai')->count() + PeminjamanAlat::where('status', 'selesai')->count(),
            'dibatalkan' => PeminjamanRuangan::where('status', 'dibatalkan')->count() + PeminjamanAlat::where('status', 'dibatalkan')->count(),
        ];
        
        return view('pegawai.dashboard', compact(
            // Data peminjaman ruangan
            'todayPeminjamanRuangan',
            'todayPeminjamanRuanganList',
            'upcomingRuanganList',
            'totalPeminjamanRuangan',
            'peminjamanRuanganBerlangsung',
            'peminjamanRuanganAkanDatang',
            
            // Data peminjaman alat
            'todayPeminjamanAlat',
            'todayPeminjamanAlatList',
            'upcomingAlatList',
            'totalPeminjamanAlat',
            'peminjamanAlatBerlangsung',
            'peminjamanAlatAkanDatang',
            
            // Data gabungan
            'peminjamanBerlangsung',
            'peminjamanAkanDatang',
            'totalPeminjaman',
            'daysOfWeek',
            'weeklyStats',
            'popularRuangan',
            'popularAlat',
            'statusStats'
        ));
    }
}