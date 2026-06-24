<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanAlat;
use App\Models\Ruangan;
use App\Models\Alat;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        
        // Set timezone ke Asia/Jakarta
        date_default_timezone_set('Asia/Jakarta');
        Carbon::setLocale('id');
        
        // Tanggal dan waktu sekarang
        $today = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $nowTime = Carbon::now('Asia/Jakarta')->format('H:i:s');
        $now = Carbon::now('Asia/Jakarta');
        
        // Gunakan cache agar data stabil (60 detik)
        $cacheKey = "user_dashboard_{$userId}";
        
        $stats = Cache::remember($cacheKey, 60, function() use ($userId, $today, $nowTime) {
            
            // ========== PEMINJAMAN RUANGAN ==========
            // ACTIVE: Sedang berlangsung saat ini
            $activeBookingsRuangan = PeminjamanRuangan::where('user_id', $userId)
                ->where('status', 'disetujui')
                ->whereDate('tanggal', $today)
                ->whereTime('jam_mulai', '<=', $nowTime)
                ->whereTime('jam_selesai', '>=', $nowTime)
                ->count();
            
            // Peminjaman ruangan menunggu konfirmasi
            $pendingBookingsRuangan = PeminjamanRuangan::where('user_id', $userId)
                ->where('status', 'menunggu')
                ->count();
            
            // Total peminjaman ruangan
            $totalBookingsRuangan = PeminjamanRuangan::where('user_id', $userId)->count();
            
            // ========== PEMINJAMAN ALAT ==========
            // ACTIVE: Sedang berlangsung
            $activeBookingsAlat = PeminjamanAlat::where('user_id', $userId)
                ->where('status', 'disetujui')
                ->whereDate('tanggal_mulai', '<=', $today)
                ->whereDate('tanggal_selesai', '>=', $today)
                ->count();
            
            // Peminjaman alat menunggu konfirmasi
            $pendingBookingsAlat = PeminjamanAlat::where('user_id', $userId)
                ->where('status', 'menunggu')
                ->count();
            
            // Total peminjaman alat
            $totalBookingsAlat = PeminjamanAlat::where('user_id', $userId)->count();
            
            return [
                'activeBookingsRuangan' => $activeBookingsRuangan,
                'pendingBookingsRuangan' => $pendingBookingsRuangan,
                'totalBookingsRuangan' => $totalBookingsRuangan,
                'activeBookingsAlat' => $activeBookingsAlat,
                'pendingBookingsAlat' => $pendingBookingsAlat,
                'totalBookingsAlat' => $totalBookingsAlat,
            ];
        });
        
        // Extract stats from cache
        $activeBookingsRuangan = $stats['activeBookingsRuangan'];
        $pendingBookingsRuangan = $stats['pendingBookingsRuangan'];
        $totalBookingsRuangan = $stats['totalBookingsRuangan'];
        $activeBookingsAlat = $stats['activeBookingsAlat'];
        $pendingBookingsAlat = $stats['pendingBookingsAlat'];
        $totalBookingsAlat = $stats['totalBookingsAlat'];
        
        // ========== TOTAL KESELURUHAN ==========
        $activeBookings = $activeBookingsRuangan + $activeBookingsAlat;
        $pendingBookings = $pendingBookingsRuangan + $pendingBookingsAlat;
        $totalBookings = $totalBookingsRuangan + $totalBookingsAlat;
        
        // ========== AKTIVITAS TERBARU (Gabungan) ==========
        // Aktivitas peminjaman ruangan
        $recentRuangan = PeminjamanRuangan::with('ruangan')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->tipe = 'ruangan';
                $item->nama_item = $item->ruangan->nama_ruangan ?? 'Ruangan';
                $item->kode_item = $item->ruangan->kode_ruangan ?? '-';
                $item->status_label = $this->getStatusLabel($item->status);
                $item->tanggal_acara = $item->tanggal;
                $item->waktu_mulai = $item->jam_mulai;
                $item->waktu_selesai = $item->jam_selesai;
                $item->acara = $item->acara ?? 'Peminjaman Ruangan';
                $item->jumlah_peserta = $item->jumlah_peserta ?? 0;
                $item->jumlah = $item->jumlah_peserta ?? 0;
                return $item;
            });
        
        // Aktivitas peminjaman alat
        $recentAlat = PeminjamanAlat::with('alat')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->tipe = 'alat';
                $item->nama_item = $item->alat->nama_alat ?? 'Alat';
                $item->kode_item = $item->alat->kode_alat ?? '-';
                $item->status_label = $this->getStatusLabel($item->status);
                $item->acara = $item->acara ?? ('Peminjaman ' . ($item->alat->nama_alat ?? 'Alat'));
                $item->jumlah_peserta = $item->jumlah;
                $item->jumlah = $item->jumlah;
                $item->tanggal_acara = $item->tanggal_mulai;
                $item->waktu_mulai = Carbon::parse($item->tanggal_mulai)->format('H:i');
                $item->waktu_selesai = Carbon::parse($item->tanggal_selesai)->format('H:i');
                return $item;
            });
        
        // Gabungkan dan urutkan
        $recentActivities = $recentRuangan->concat($recentAlat)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();
        
        // ========== PEMINJAMAN MENDATANG (Gabungan) ==========
        // Peminjaman ruangan mendatang
        $upcomingRuangan = PeminjamanRuangan::with('ruangan')
            ->where('user_id', $userId)
            ->whereIn('status', ['disetujui', 'menunggu'])
            ->where(function($query) use ($today, $nowTime) {
                $query->whereDate('tanggal', '>', $today)
                      ->orWhere(function($q) use ($today, $nowTime) {
                          $q->whereDate('tanggal', $today)
                            ->whereTime('jam_mulai', '>', $nowTime);
                      });
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->tipe = 'ruangan';
                $item->nama_item = $item->ruangan->nama_ruangan ?? 'Ruangan';
                $item->kode_item = $item->ruangan->kode_ruangan ?? '-';
                $item->status_label = $this->getStatusLabel($item->status);
                $item->tanggal_acara = $item->tanggal;
                $item->waktu_mulai = $item->jam_mulai;
                $item->waktu_selesai = $item->jam_selesai;
                $item->jumlah = $item->jumlah_peserta;
                $item->jumlah_peserta = $item->jumlah_peserta;
                $item->acara = $item->acara ?? 'Peminjaman Ruangan';
                return $item;
            });
        
        // Peminjaman alat mendatang
        $upcomingAlat = PeminjamanAlat::with('alat')
            ->where('user_id', $userId)
            ->whereIn('status', ['disetujui', 'menunggu'])
            ->whereDate('tanggal_mulai', '>', $today)
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->tipe = 'alat';
                $item->nama_item = $item->alat->nama_alat ?? 'Alat';
                $item->kode_item = $item->alat->kode_alat ?? '-';
                $item->status_label = $this->getStatusLabel($item->status);
                $item->acara = $item->acara ?? ('Peminjaman ' . ($item->alat->nama_alat ?? 'Alat'));
                $item->tanggal_acara = $item->tanggal_mulai;
                $item->waktu_mulai = Carbon::parse($item->tanggal_mulai)->format('H:i');
                $item->waktu_selesai = Carbon::parse($item->tanggal_selesai)->format('H:i');
                $item->jumlah_peserta = $item->jumlah;
                $item->jumlah = $item->jumlah;
                return $item;
            });
        
        // Gabungkan dan urutkan
        $upcomingBookings = $upcomingRuangan->concat($upcomingAlat)
            ->sortBy('tanggal_acara')
            ->take(5)
            ->values();
        
        // ========== STATUS RUANGAN ==========
        $rooms = Ruangan::all();
        $roomsStatus = [];
        
        foreach ($rooms as $room) {
            // Cek peminjaman saat ini
            $currentBooking = PeminjamanRuangan::with('user')
                ->where('ruangan_id', $room->id)
                ->whereDate('tanggal', $today)
                ->where('status', 'disetujui')
                ->where(function($q) use ($nowTime) {
                    $q->whereTime('jam_mulai', '<=', $nowTime)
                      ->whereTime('jam_selesai', '>=', $nowTime);
                })
                ->first();
            
            // Cek peminjaman mendatang hari ini
            $upcomingToday = PeminjamanRuangan::with('user')
                ->where('ruangan_id', $room->id)
                ->whereDate('tanggal', $today)
                ->where('status', 'disetujui')
                ->whereTime('jam_mulai', '>', $nowTime)
                ->orderBy('jam_mulai', 'asc')
                ->first();
            
            // Tentukan status display
            $statusDisplay = $room->status;
            $bookingInfo = null;
            
            if ($currentBooking) {
                $statusDisplay = 'dipinjam';
                $bookingInfo = [
                    'peminjam' => $currentBooking->nama_pengaju ?? $currentBooking->user->name ?? 'Pengguna',
                    'acara' => $currentBooking->acara,
                    'jam_mulai' => $this->formatTime($currentBooking->jam_mulai),
                    'jam_selesai' => $this->formatTime($currentBooking->jam_selesai),
                    'jumlah_peserta' => $currentBooking->jumlah_peserta
                ];
            } elseif ($upcomingToday && $room->status == 'tersedia') {
                $statusDisplay = 'akan_dipinjam';
                $bookingInfo = [
                    'peminjam' => $upcomingToday->nama_pengaju ?? $upcomingToday->user->name ?? 'Pengguna',
                    'acara' => $upcomingToday->acara,
                    'jam_mulai' => $this->formatTime($upcomingToday->jam_mulai),
                    'jam_selesai' => $this->formatTime($upcomingToday->jam_selesai),
                    'jumlah_peserta' => $upcomingToday->jumlah_peserta
                ];
            } elseif ($room->status == 'maintenance') {
                $statusDisplay = 'maintenance';
            }
            
            $roomsStatus[] = [
                'id' => $room->id,
                'kode_ruangan' => $room->kode_ruangan,
                'nama_ruangan' => $room->nama_ruangan,
                'kapasitas' => $room->kapasitas,
                'fasilitas' => $room->fasilitas,
                'gambar' => $room->gambar,
                'status_db' => $room->status,
                'status_display' => $statusDisplay,
                'current_booking' => $bookingInfo
            ];
        }
        
        return view('user.dashboard', compact(
            'activeBookings',
            'pendingBookings',
            'totalBookings',
            'activeBookingsRuangan',
            'pendingBookingsRuangan',
            'totalBookingsRuangan',
            'activeBookingsAlat',
            'pendingBookingsAlat',
            'totalBookingsAlat',
            'recentActivities',
            'upcomingBookings',
            'roomsStatus',
            'today'
        ));
    }
    
    private function getStatusLabel($status)
    {
        $labels = [
            'menunggu' => 'Menunggu Konfirmasi',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
            'selesai' => 'Selesai'
        ];
        
        return $labels[$status] ?? ucfirst($status);
    }
    
    private function formatTime($time)
    {
        if (empty($time)) {
            return '-';
        }
        
        if (is_string($time)) {
            return substr($time, 0, 5);
        } elseif ($time instanceof \DateTime) {
            return $time->format('H:i');
        }
        
        return $time;
    }
}