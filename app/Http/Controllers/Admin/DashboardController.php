<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ruangan;
use App\Models\Alat;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanAlat;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin
     */
    public function index()
    {
        // ============================================
        // STATISTIK UMUM
        // ============================================
        
        // Total Users
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $newUsersThisMonth = User::whereMonth('created_at', Carbon::now()->month)->count();
        
        // Total Pegawai
        $totalPegawai = User::where('role', 'pegawai')->where('status', 'active')->count();
        
        // ============================================
        // STATISTIK RUANGAN
        // ============================================
        
        // Total Ruangan
        $totalRuangan = Ruangan::count();
        $ruanganTersedia = Ruangan::where('status', 'tersedia')->count();
        $ruanganDipinjam = Ruangan::where('status', 'dipinjam')->count();
        $ruanganMaintenance = Ruangan::where('status', 'maintenance')->count();
        
        // ============================================
        // STATISTIK ALAT
        // ============================================
        
        // Total Alat
        $totalAlat = Alat::count();
        $alatTersedia = Alat::where('status', 'tersedia')->count();
        $alatDipinjam = Alat::where('status', 'dipinjam')->count();
        
        // ============================================
        // STATISTIK PEMINJAMAN RUANGAN
        // ============================================
        
        // Total Peminjaman Ruangan
        $totalPeminjamanRuangan = PeminjamanRuangan::count();
        $totalDisetujuiRuangan = PeminjamanRuangan::where('status', 'disetujui')->count();
        
        // Peminjaman ruangan hari ini
        $peminjamanRuanganHariIni = PeminjamanRuangan::whereDate('tanggal', Carbon::today())
            ->where('status', 'disetujui')
            ->count();
        
        // Peminjaman ruangan bulan ini
        $peminjamanRuanganBulanIni = PeminjamanRuangan::whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->where('status', 'disetujui')
            ->count();
        
        // ============================================
        // STATISTIK PEMINJAMAN ALAT
        // ============================================
        
        // Total Peminjaman Alat
        $totalPeminjamanAlat = PeminjamanAlat::count();
        $totalDisetujuiAlat = PeminjamanAlat::where('status', 'disetujui')->count();
        
        // Peminjaman alat hari ini
        $peminjamanAlatHariIni = PeminjamanAlat::whereDate('tanggal_mulai', '<=', Carbon::today())
            ->whereDate('tanggal_selesai', '>=', Carbon::today())
            ->where('status', 'disetujui')
            ->count();
        
        // Peminjaman alat bulan ini
        $peminjamanAlatBulanIni = PeminjamanAlat::whereMonth('tanggal_mulai', Carbon::now()->month)
            ->whereYear('tanggal_mulai', Carbon::now()->year)
            ->where('status', 'disetujui')
            ->count();
        
        // ============================================
        // STATISTIK GABUNGAN
        // ============================================
        
        // Total semua peminjaman
        $totalPeminjaman = $totalPeminjamanRuangan + $totalPeminjamanAlat;
        $totalDisetujui = $totalDisetujuiRuangan + $totalDisetujuiAlat;
        
        // Peminjaman hari ini (gabungan)
        $peminjamanHariIni = $peminjamanRuanganHariIni + $peminjamanAlatHariIni;
        
        // Peminjaman bulan ini (gabungan)
        $peminjamanBulanIni = $peminjamanRuanganBulanIni + $peminjamanAlatBulanIni;
        
        // Growth percentage (bulan ini vs bulan lalu) untuk ruangan
        $lastMonth = Carbon::now()->subMonth();
        $lastMonthCountRuangan = PeminjamanRuangan::whereMonth('tanggal', $lastMonth->month)
            ->whereYear('tanggal', $lastMonth->year)
            ->where('status', 'disetujui')
            ->count();
        
        $lastMonthCountAlat = PeminjamanAlat::whereMonth('tanggal_mulai', $lastMonth->month)
            ->whereYear('tanggal_mulai', $lastMonth->year)
            ->where('status', 'disetujui')
            ->count();
        
        $lastMonthCount = $lastMonthCountRuangan + $lastMonthCountAlat;
        
        $growthPercentage = $lastMonthCount > 0 ? 
            round((($peminjamanBulanIni - $lastMonthCount) / $lastMonthCount) * 100, 1) : 100;
        
        // Rata-rata peminjaman per bulan (gabungan)
        $avgPerMonth = $totalPeminjaman > 0 ? 
            round($totalPeminjaman / 12, 1) : 0;
        
        // ============================================
        // RUANGAN POPULER
        // ============================================
        
        $popularRooms = Ruangan::withCount(['peminjaman' => function($query) {
            $query->where('status', 'disetujui');
        }])
        ->orderBy('peminjaman_count', 'desc')
        ->limit(5)
        ->get();
        
        $popularRoomsCount = $popularRooms->count();
        $maxPeminjamanRuangan = $popularRooms->max('peminjaman_count') ?? 1;
        
        // ============================================
        // ALAT POPULER
        // ============================================
        
        $popularAlat = Alat::withCount(['peminjaman' => function($query) {
            $query->where('status', 'disetujui');
        }])
        ->orderBy('peminjaman_count', 'desc')
        ->limit(5)
        ->get();
        
        $popularAlatCount = $popularAlat->count();
        $maxPeminjamanAlat = $popularAlat->max('peminjaman_count') ?? 1;
        
        // ============================================
        // JADWAL HARI INI (RUANGAN)
        // ============================================
        
        $jadwalHariIni = PeminjamanRuangan::with(['ruangan', 'user'])
            ->whereDate('tanggal', Carbon::today())
            ->where('status', 'disetujui')
            ->orderBy('jam_mulai', 'asc')
            ->get();
        
        $jadwalHariIniCount = $jadwalHariIni->count();
        
        // ============================================
        // JADWAL ALAT HARI INI
        // ============================================
        
        $jadwalAlatHariIni = PeminjamanAlat::with(['alat', 'user'])
            ->whereDate('tanggal_mulai', '<=', Carbon::today())
            ->whereDate('tanggal_selesai', '>=', Carbon::today())
            ->where('status', 'disetujui')
            ->orderBy('tanggal_mulai', 'asc')
            ->get();
        
        // ============================================
        // PENGUNJUNG TERBARU
        // ============================================
        
        $recentUsers = User::orderBy('created_at', 'desc')->limit(6)->get();
        
        // ============================================
        // STATISTIK BULANAN (GABUNGAN)
        // ============================================
        
        $monthlyStats = [];
        for ($i = 0; $i < 6; $i++) {
            $month = Carbon::now()->subMonths($i);
            
            // Peminjaman ruangan bulan ini
            $ruanganCount = PeminjamanRuangan::whereMonth('tanggal', $month->month)
                ->whereYear('tanggal', $month->year)
                ->where('status', 'disetujui')
                ->count();
            
            // Peminjaman alat bulan ini
            $alatCount = PeminjamanAlat::whereMonth('tanggal_mulai', $month->month)
                ->whereYear('tanggal_mulai', $month->year)
                ->where('status', 'disetujui')
                ->count();
            
            $monthlyStats[$month->month] = $ruanganCount + $alatCount;
        }
        
        // ============================================
        // STATISTIK BULANAN RUANGAN (UNTUK GRAFIK)
        // ============================================
        
        $monthlyRuanganStats = [];
        for ($i = 0; $i < 6; $i++) {
            $month = Carbon::now()->subMonths($i);
            $ruanganCount = PeminjamanRuangan::whereMonth('tanggal', $month->month)
                ->whereYear('tanggal', $month->year)
                ->where('status', 'disetujui')
                ->count();
            $monthlyRuanganStats[$month->month] = $ruanganCount;
        }
        
        // ============================================
        // STATISTIK BULANAN ALAT (UNTUK GRAFIK)
        // ============================================
        
        $monthlyAlatStats = [];
        for ($i = 0; $i < 6; $i++) {
            $month = Carbon::now()->subMonths($i);
            $alatCount = PeminjamanAlat::whereMonth('tanggal_mulai', $month->month)
                ->whereYear('tanggal_mulai', $month->year)
                ->where('status', 'disetujui')
                ->count();
            $monthlyAlatStats[$month->month] = $alatCount;
        }
        
        // ============================================
        // DATA UNTUK KOMPATIBILITAS
        // ============================================
        
        $totalPeminjamanVidotron = 0;
        
        $jadwalDisetujui = PeminjamanRuangan::where('status', 'disetujui')->get();
        $vidotronDisetujui = collect([]);
        
        $jadwalMendatang = PeminjamanRuangan::where('status', 'disetujui')
            ->where('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->limit(10)
            ->get();
        
        // Jadwal alat mendatang
        $jadwalAlatMendatang = PeminjamanAlat::where('status', 'disetujui')
            ->where('tanggal_mulai', '>=', Carbon::today())
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(5)
            ->get();
        
        // ============================================
        // STATISTIK PER STATUS (GABUNGAN)
        // ============================================
        
        $statusStats = [
            'menunggu' => PeminjamanRuangan::where('status', 'menunggu')->count() + PeminjamanAlat::where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanRuangan::where('status', 'disetujui')->count() + PeminjamanAlat::where('status', 'disetujui')->count(),
            'ditolak' => PeminjamanRuangan::where('status', 'ditolak')->count() + PeminjamanAlat::where('status', 'ditolak')->count(),
            'selesai' => PeminjamanRuangan::where('status', 'selesai')->count() + PeminjamanAlat::where('status', 'selesai')->count(),
            'dibatalkan' => PeminjamanRuangan::where('status', 'dibatalkan')->count() + PeminjamanAlat::where('status', 'dibatalkan')->count(),
        ];
        
        // ============================================
        // RETURN VIEW DENGAN SEMUA DATA
        // ============================================
        
        return view('admin.dashboard', compact(
            // Statistik Umum
            'totalUsers',
            'activeUsers',
            'newUsersThisMonth',
            'totalPegawai',
            
            // Statistik Ruangan
            'totalRuangan',
            'ruanganTersedia',
            'ruanganDipinjam',
            'ruanganMaintenance',
            
            // Statistik Alat
            'totalAlat',
            'alatTersedia',
            'alatDipinjam',
            
            // Statistik Peminjaman Ruangan
            'totalPeminjamanRuangan',
            'totalDisetujuiRuangan',
            'peminjamanRuanganHariIni',
            'peminjamanRuanganBulanIni',
            
            // Statistik Peminjaman Alat
            'totalPeminjamanAlat',
            'totalDisetujuiAlat',
            'peminjamanAlatHariIni',
            'peminjamanAlatBulanIni',
            
            // Statistik Gabungan
            'totalPeminjaman',
            'totalDisetujui',
            'peminjamanHariIni',
            'peminjamanBulanIni',
            'growthPercentage',
            'avgPerMonth',
            
            // Ruangan Populer
            'popularRooms',
            'popularRoomsCount',
            'maxPeminjamanRuangan',
            
            // Alat Populer
            'popularAlat',
            'popularAlatCount',
            'maxPeminjamanAlat',
            
            // Jadwal
            'jadwalHariIni',
            'jadwalHariIniCount',
            'jadwalAlatHariIni',
            'jadwalAlatMendatang',
            
            // Pengguna
            'recentUsers',
            
            // Statistik Bulanan
            'monthlyStats',
            'monthlyRuanganStats',
            'monthlyAlatStats',
            
            // Statistik Status
            'statusStats',
            
            // Data untuk kompatibilitas
            'totalPeminjamanVidotron',
            'jadwalDisetujui',
            'vidotronDisetujui',
            'jadwalMendatang'
        ));
    }
}