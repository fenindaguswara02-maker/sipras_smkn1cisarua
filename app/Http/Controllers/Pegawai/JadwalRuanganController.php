<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanAlat;
use App\Models\Ruangan;
use App\Models\Alat;
use App\Models\LogActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class JadwalRuanganController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter filter dari request
        $selectedDate = $request->get('date', Carbon::now()->format('Y-m-d'));
        $selectedRuangan = $request->get('ruangan', '');
        $selectedStatus = $request->get('status', '');
        
        // Ambil semua ruangan untuk filter
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();
        
        // Filter ruangan berdasarkan status jika ada
        $ruanganQuery = Ruangan::query();
        if ($selectedStatus) {
            $ruanganQuery->where('status', $selectedStatus);
        }
        $filteredRuangan = $ruanganQuery->orderBy('nama_ruangan')->get();
        
        // ========== TAMPILKAN SEMUA STATUS AKTIF ==========
        $peminjamanForDate = PeminjamanRuangan::whereDate('tanggal', $selectedDate)
            ->whereIn('status', ['disetujui', 'approved', 'digunakan', 'berlangsung'])
            ->when($selectedRuangan, function($query, $selectedRuangan) {
                return $query->where('ruangan_id', $selectedRuangan);
            })
            ->with(['ruangan', 'user'])
            ->orderBy('jam_mulai')
            ->get();
            
        $peminjaman = PeminjamanRuangan::whereDate('tanggal', $selectedDate)
            ->whereIn('status', ['disetujui', 'approved', 'digunakan', 'berlangsung'])
            ->when($selectedRuangan, function($query, $selectedRuangan) {
                return $query->where('ruangan_id', $selectedRuangan);
            })
            ->with(['ruangan', 'user'])
            ->orderBy('jam_mulai')
            ->get();
        
        // Cek ketersediaan ruangan
        $ruanganTerpakai = [];
        $peminjamanHariIni = PeminjamanRuangan::whereDate('tanggal', $selectedDate)
            ->whereIn('status', ['menunggu', 'disetujui', 'approved', 'digunakan', 'berlangsung'])
            ->get();
            
        foreach ($peminjamanHariIni as $p) {
            if ($p->jam_mulai && $p->jam_selesai) {
                $jamMulai = (int) substr($p->jam_mulai, 0, 2);
                $jamSelesai = (int) substr($p->jam_selesai, 0, 2);
                
                for ($jam = $jamMulai; $jam < $jamSelesai; $jam++) {
                    if (!isset($ruanganTerpakai[$p->ruangan_id][$jam])) {
                        $ruanganTerpakai[$p->ruangan_id][$jam] = [];
                    }
                    
                    $ruanganTerpakai[$p->ruangan_id][$jam][] = [
                        'id' => $p->id,
                        'acara' => $p->acara,
                        'jam_mulai' => $p->jam_mulai,
                        'jam_selesai' => $p->jam_selesai,
                        'status' => $p->status,
                        'status_real_time' => $p->status_real_time ?? $this->calculateStatusRealTime($p)
                    ];
                }
            }
        }
        
        // ========== DATA UNTUK TAB ALAT ==========
        $alatOptions = Alat::orderBy('nama_alat')->get();
        
        $tanggalMulai = $request->get('tanggal_mulai', Carbon::now()->format('Y-m-d'));
        $tanggalSelesai = $request->get('tanggal_selesai', Carbon::now()->format('Y-m-d'));
        $selectedAlatId = $request->get('alat_id', '');
        
        // AMBIL PEMINJAMAN ALAT - TANPA MENGUBAH STATUS ALAT
        $peminjamanAlat = PeminjamanAlat::with(['user', 'alat'])
            ->whereIn('status', ['disetujui', 'approved', 'digunakan'])
            ->when($tanggalMulai, function($query, $tanggalMulai) {
                return $query->whereDate('tanggal_mulai', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai, function($query, $tanggalSelesai) {
                return $query->whereDate('tanggal_selesai', '<=', $tanggalSelesai);
            })
            ->when($selectedAlatId, function($query, $selectedAlatId) {
                return $query->where('alat_id', $selectedAlatId);
            })
            ->orderBy('tanggal_mulai', 'desc')
            ->get();
        
        // Hitung alat yang terpakai untuk kalender alat
        $alatTerpakai = [];
        if(isset($peminjamanAlat) && $peminjamanAlat) {
            foreach($peminjamanAlat as $booking) {
                if(!in_array($booking->status, ['disetujui', 'approved', 'digunakan'])) {
                    continue;
                }
                
                $alatId = $booking->alat_id;
                if(!isset($alatTerpakai[$alatId])) {
                    $alatTerpakai[$alatId] = [];
                }
                
                $bookingTanggalMulai = date('Y-m-d', strtotime($booking->tanggal_mulai));
                $bookingTanggalSelesai = date('Y-m-d', strtotime($booking->tanggal_selesai));
                $selectedDateForAlat = $tanggalMulai;
                
                if($selectedDateForAlat >= $bookingTanggalMulai && $selectedDateForAlat <= $bookingTanggalSelesai) {
                    $startHour = (int)date('H', strtotime($booking->tanggal_mulai));
                    $endHour = (int)date('H', strtotime($booking->tanggal_selesai));
                    
                    if($startHour == 0 || $startHour < 8) $startHour = 8;
                    if($endHour == 0 || $endHour > 17) $endHour = 17;
                    
                    for($jam = $startHour; $jam < $endHour; $jam++) {
                        if(!isset($alatTerpakai[$alatId][$jam])) {
                            $alatTerpakai[$alatId][$jam] = [];
                        }
                        $alatTerpakai[$alatId][$jam][] = [
                            'id' => $booking->id,
                            'keperluan' => $booking->keperluan,
                            'jumlah' => $booking->jumlah,
                            'status' => $booking->status,
                            'peminjam' => $booking->username ?? $booking->user->name ?? 'Unknown',
                            'jam_mulai' => date('H:i', strtotime($booking->tanggal_mulai)),
                            'jam_selesai' => date('H:i', strtotime($booking->tanggal_selesai))
                        ];
                    }
                }
            }
        }
        
        // Statistik
        $alatStats = [
            'total_alat' => PeminjamanAlat::whereIn('status', ['disetujui', 'approved', 'digunakan'])->count(),
            'disetujui_alat' => PeminjamanAlat::whereIn('status', ['disetujui', 'approved'])->count(),
            'digunakan_alat' => PeminjamanAlat::where('status', 'digunakan')->count(),
            'menunggu_alat' => PeminjamanAlat::where('status', 'menunggu')->count(),
            'ditolak_alat' => PeminjamanAlat::where('status', 'ditolak')->count(),
            'selesai_alat' => PeminjamanAlat::where('status', 'selesai')->count(),
            'dibatalkan_alat' => PeminjamanAlat::where('status', 'dibatalkan')->count(),
        ];
        
        $allPeminjamanRuangan = PeminjamanRuangan::all();
        $overallStats = [
            'total_ruangan' => $allPeminjamanRuangan->count(),
            'disetujui_ruangan' => $allPeminjamanRuangan->whereIn('status', ['disetujui', 'approved'])->count(),
            'digunakan_ruangan' => $allPeminjamanRuangan->where('status', 'digunakan')->count(),
            'menunggu_ruangan' => $allPeminjamanRuangan->where('status', 'menunggu')->count(),
            'ditolak_ruangan' => $allPeminjamanRuangan->where('status', 'ditolak')->count(),
            'selesai_ruangan' => $allPeminjamanRuangan->where('status', 'selesai')->count(),
            'dibatalkan_ruangan' => $allPeminjamanRuangan->where('status', 'dibatalkan')->count(),
        ];
        
        $selectedDateAlat = $tanggalMulai;
        $selectedDateAlatSelesai = $tanggalSelesai;
        
        return view('pegawai.jadwal-ruangan', compact(
            'ruangan',
            'filteredRuangan',
            'ruanganTerpakai',
            'selectedDate',
            'selectedRuangan',
            'selectedStatus',
            'peminjamanForDate',
            'peminjaman',
            'alatOptions',
            'peminjamanAlat',
            'alatTerpakai',
            'alatStats',
            'overallStats',
            'tanggalMulai',
            'tanggalSelesai',
            'selectedAlatId',
            'selectedDateAlat',
            'selectedDateAlatSelesai'
        ));
    }
    
    /**
     * Calculate status real-time berdasarkan waktu sekarang
     */
    private function calculateStatusRealTime($peminjaman)
    {
        if (!$peminjaman->tanggal || !$peminjaman->jam_mulai || !$peminjaman->jam_selesai) {
            return 'akan_datang';
        }
        
        $currentTime = Carbon::now();
        $tanggal = $peminjaman->tanggal;
        $jamMulai = $peminjaman->jam_mulai;
        $jamSelesai = $peminjaman->jam_selesai;
        
        $startDateTime = Carbon::parse($tanggal . ' ' . $jamMulai);
        $endDateTime = Carbon::parse($tanggal . ' ' . $jamSelesai);
        
        if ($currentTime->lt($startDateTime)) {
            return 'akan_datang';
        } elseif ($currentTime->between($startDateTime, $endDateTime)) {
            return 'berlangsung';
        } else {
            return 'selesai';
        }
    }
    
    /**
     * Get booking detail for modal
     */
    public function detail($id)
    {
        try {
            $peminjaman = PeminjamanRuangan::with('ruangan', 'user')->findOrFail($id);
            
            $statusText = [
                'menunggu' => 'Menunggu Persetujuan',
                'disetujui' => 'Disetujui',
                'approved' => 'Disetujui',
                'digunakan' => 'Sedang Digunakan',
                'berlangsung' => 'Berlangsung',
                'ditolak' => 'Ditolak',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Dibatalkan'
            ];
            
            $realTimeText = [
                'akan_datang' => 'Akan Datang',
                'berlangsung' => 'Berlangsung',
                'selesai' => 'Selesai'
            ];
            
            $statusColors = [
                'menunggu' => 'yellow',
                'disetujui' => 'green',
                'approved' => 'green',
                'digunakan' => 'blue',
                'berlangsung' => 'purple',
                'ditolak' => 'red',
                'selesai' => 'gray',
                'dibatalkan' => 'gray'
            ];
            
            $realTimeColors = [
                'akan_datang' => 'yellow',
                'berlangsung' => 'purple',
                'selesai' => 'green'
            ];
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $peminjaman->id,
                    'acara' => $peminjaman->acara,
                    'keterangan' => $peminjaman->keterangan ?? '-',
                    'catatan' => $peminjaman->catatan ?? '-',
                    'tanggal' => $peminjaman->tanggal,
                    'tanggal_formatted' => $peminjaman->tanggal ? Carbon::parse($peminjaman->tanggal)->isoFormat('D MMMM YYYY') : '-',
                    'jam_mulai' => $peminjaman->jam_mulai,
                    'jam_selesai' => $peminjaman->jam_selesai,
                    'jumlah_peserta' => $peminjaman->jumlah_peserta ?? 0,
                    'nama_pengaju' => $peminjaman->nama_pengaju ?? $peminjaman->user->name ?? '-',
                    'no_telepon' => $peminjaman->no_telepon ?? '-',
                    'email' => $peminjaman->email ?? '-',
                    'nim_nip' => $peminjaman->nim_nip ?? '-',
                    'fakultas' => $peminjaman->fakultas ?? '-',
                    'prodi' => $peminjaman->prodi ?? '-',
                    'jenis_pengaju' => $peminjaman->jenis_pengaju ?? '-',
                    'status' => $peminjaman->status,
                    'status_text' => $statusText[$peminjaman->status] ?? $peminjaman->status,
                    'status_color' => $statusColors[$peminjaman->status] ?? 'gray',
                    'status_real_time' => $peminjaman->status_real_time ?? $this->calculateStatusRealTime($peminjaman),
                    'status_real_time_text' => $realTimeText[$peminjaman->status_real_time] ?? 'Akan Datang',
                    'status_real_time_color' => $realTimeColors[$peminjaman->status_real_time] ?? 'yellow',
                    'alasan_penolakan' => $peminjaman->alasan_penolakan ?? '-',
                    'lampiran_surat' => $peminjaman->lampiran_surat,
                    'created_at_formatted' => $peminjaman->created_at ? $peminjaman->created_at->isoFormat('D MMMM YYYY HH:mm') : '-',
                    'updated_at_formatted' => $peminjaman->updated_at ? $peminjaman->updated_at->isoFormat('D MMMM YYYY HH:mm') : '-',
                    'username' => $peminjaman->user->username ?? '-',
                    'ruangan' => $peminjaman->ruangan ? [
                        'id' => $peminjaman->ruangan->id,
                        'kode_ruangan' => $peminjaman->ruangan->kode_ruangan,
                        'nama_ruangan' => $peminjaman->ruangan->nama_ruangan,
                        'kapasitas' => $peminjaman->ruangan->kapasitas,
                        'lokasi' => $peminjaman->ruangan->lokasi,
                        'status' => $peminjaman->ruangan->status
                    ] : null
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error fetching booking detail: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail peminjaman'
            ], 404);
        }
    }
    
    /**
     * UPDATE STATUS REAL-TIME PEMINJAMAN DENGAN CATATAN
     */
    public function updateStatusRealTime(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu'
                ], 401);
            }
            
            $peminjaman = PeminjamanRuangan::with('ruangan')->findOrFail($id);
            
            $validated = $request->validate([
                'status_real_time' => 'required|in:akan_datang,berlangsung,selesai',
                'note' => 'nullable|string|max:500'
            ]);
            
            if ($peminjaman->status != 'disetujui' && $peminjaman->status != 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status DISETUJUI yang dapat diubah status real-timenya'
                ], 400);
            }
            
            $oldStatus = $peminjaman->status_real_time;
            $newStatus = $validated['status_real_time'];
            $noteText = $validated['note'] ?? '';
            
            if (!empty($noteText)) {
                $oldCatatan = $peminjaman->catatan ?? '';
                $timestamp = Carbon::now()->format('d-m-Y H:i:s');
                $newNote = "[{$timestamp}] Update Status: " . ($oldStatus ?? 'belum diatur') . " → {$newStatus}\n" . $noteText;
                
                if (!empty($oldCatatan)) {
                    $peminjaman->catatan = $oldCatatan . "\n\n" . $newNote;
                } else {
                    $peminjaman->catatan = $newNote;
                }
            }
            
            $peminjaman->status_real_time = $newStatus;
            $peminjaman->save();
            
            try {
                LogActivity::create([
                    'user_id' => auth()->id(),
                    'tipe' => 'update',
                    'aktivitas' => 'UPDATE STATUS REAL-TIME',
                    'deskripsi' => "Peminjaman ID #{$id} - {$peminjaman->acara}\n" .
                                   "Status: " . ($oldStatus ?? 'belum diatur') . " → {$newStatus}\n" .
                                   ($noteText ? "Catatan: {$noteText}" : ""),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Status real-time berhasil diperbarui' . ($noteText ? ' dengan catatan' : ''),
                'data' => [
                    'id' => $peminjaman->id,
                    'status_real_time' => $peminjaman->status_real_time,
                    'catatan' => $peminjaman->catatan
                ]
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error updating real-time status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * UPDATE ALL STATUS REAL-TIME (BATCH UPDATE)
     */
    public function updateAllStatusRealTime(Request $request)
    {
        try {
            $updated = 0;
            $logs = [];
            
            $peminjamanList = PeminjamanRuangan::with('ruangan')->whereIn('status', ['disetujui', 'approved'])->get();
            
            foreach ($peminjamanList as $peminjaman) {
                $oldStatus = $peminjaman->status_real_time;
                $newStatus = $this->calculateStatusRealTime($peminjaman);
                
                if ($oldStatus != $newStatus) {
                    $peminjaman->status_real_time = $newStatus;
                    $peminjaman->save();
                    $updated++;
                    $logs[] = "ID #{$peminjaman->id}: " . ($oldStatus ?? 'belum diatur') . " → {$newStatus}";
                }
            }
            
            if ($updated > 0) {
                try {
                    LogActivity::create([
                        'user_id' => auth()->id(),
                        'tipe' => 'update',
                        'aktivitas' => 'BATCH UPDATE STATUS REAL-TIME',
                        'deskripsi' => "Total Update: {$updated} peminjaman\n" . implode("\n", $logs),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent()
                    ]);
                } catch (\Exception $logError) {
                    \Log::error('Gagal membuat log batch update: ' . $logError->getMessage());
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => "Berhasil memperbarui {$updated} status real-time",
                'updated' => $updated
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error updating all real-time status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * UPDATE STATUS RUANGAN
     */
    public function updateRuanganStatus(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu'
                ], 401);
            }
            
            $ruangan = Ruangan::findOrFail($id);
            
            $validated = $request->validate([
                'status' => 'required|in:tersedia,dibooking,dipakai,maintenance'
            ]);
            
            $oldStatus = $ruangan->status;
            $newStatus = $validated['status'];
            
            $ruangan->status = $newStatus;
            $ruangan->save();
            
            try {
                LogActivity::create([
                    'user_id' => auth()->id(),
                    'tipe' => 'update',
                    'aktivitas' => 'UPDATE STATUS RUANGAN',
                    'deskripsi' => "Ruangan: {$ruangan->nama_ruangan} (ID: {$id})\n" .
                                   "Status: {$oldStatus} → {$newStatus}",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Status ruangan berhasil diperbarui',
                'data' => [
                    'id' => $ruangan->id, 
                    'status' => $ruangan->status
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error updating ruangan status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status ruangan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * UPDATE STATUS ALAT - TIDAK MENGUBAH STATUS PEMINJAMAN
     * Route: POST /pegawai/alat/{id}/update-status
     */
    public function updateAlatStatus(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu'
                ], 401);
            }
            
            $alat = Alat::findOrFail($id);
            
            $validated = $request->validate([
                'status' => 'required|in:tersedia,dipinjam,maintenance'
            ]);
            
            $oldStatus = $alat->status;
            $newStatus = $validated['status'];
            
            $alat->status = $newStatus;
            $alat->save();
            
            try {
                LogActivity::create([
                    'user_id' => auth()->id(),
                    'tipe' => 'update',
                    'aktivitas' => 'UPDATE STATUS ALAT',
                    'deskripsi' => "Alat: {$alat->nama_alat} (Kode: {$alat->kode_alata})\n" .
                                   "Status: {$oldStatus} → {$newStatus}",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Status alat berhasil diperbarui',
                'data' => [
                    'id' => $alat->id,
                    'status' => $alat->status
                ]
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid: ' . implode(', ', array_map(function($errors) {
                    return implode(', ', $errors);
                }, $e->errors()))
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error updating alat status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status alat: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * CANCEL PEMINJAMAN RUANGAN DENGAN ALASAN
     */
    public function cancelPeminjamanWithReason(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu'
                ], 401);
            }
            
            $peminjaman = PeminjamanRuangan::with('ruangan')->findOrFail($id);
            
            $validated = $request->validate([
                'reason' => 'required|string|min:5|max:500'
            ]);
            
            if (!in_array($peminjaman->status, ['menunggu', 'disetujui', 'approved'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman tidak dapat dibatalkan karena status sudah ' . $peminjaman->status
                ], 400);
            }
            
            $now = Carbon::now();
            $tanggalPeminjaman = Carbon::parse($peminjaman->tanggal);
            $jamMulai = Carbon::parse($peminjaman->jam_mulai);
            
            if ($tanggalPeminjaman->isToday() && $now->gt($jamMulai)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman sudah melewati waktu mulai, tidak dapat dibatalkan'
                ], 400);
            }
            
            $reason = $validated['reason'];
            
            $timestamp = Carbon::now()->format('d-m-Y H:i:s');
            $cancelNote = "[{$timestamp}] PEMBATALAN oleh " . (auth()->user()->name ?? auth()->user()->username) . "\n" .
                          "Alasan: {$reason}";
            
            $oldCatatan = $peminjaman->catatan ?? '';
            if (!empty($oldCatatan)) {
                $peminjaman->catatan = $oldCatatan . "\n\n" . $cancelNote;
            } else {
                $peminjaman->catatan = $cancelNote;
            }
            
            $peminjaman->status = 'dibatalkan';
            $peminjaman->save();
            
            try {
                LogActivity::create([
                    'user_id' => auth()->id(),
                    'tipe' => 'update',
                    'aktivitas' => 'BATALKAN PEMINJAMAN',
                    'deskripsi' => "Peminjaman ID #{$id} - {$peminjaman->acara}\n" .
                                   "Ruangan: {$peminjaman->ruangan->nama_ruangan}\n" .
                                   "Alasan: {$reason}",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil dibatalkan'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Alasan pembatalan harus diisi minimal 5 karakter',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error cancelling peminjaman: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan peminjaman: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * CANCEL PEMINJAMAN ALAT DENGAN ALASAN
     */
    public function cancelPeminjamanAlatWithReason(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu'
                ], 401);
            }
            
            $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);
            
            $validated = $request->validate([
                'reason' => 'required|string|min:5|max:500'
            ]);
            
            if (!in_array($peminjaman->status, ['menunggu', 'disetujui', 'approved'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman alat tidak dapat dibatalkan karena status sudah ' . $peminjaman->status
                ], 400);
            }
            
            $reason = $validated['reason'];
            
            $timestamp = Carbon::now()->format('d-m-Y H:i:s');
            $cancelNote = "[{$timestamp}] PEMBATALAN oleh " . (auth()->user()->name ?? auth()->user()->username) . "\n" .
                          "Alasan: {$reason}";
            
            $oldCatatan = $peminjaman->catatan_admin ?? '';
            if (!empty($oldCatatan)) {
                $peminjaman->catatan_admin = $oldCatatan . "\n\n" . $cancelNote;
            } else {
                $peminjaman->catatan_admin = $cancelNote;
            }
            
            $peminjaman->status = 'dibatalkan';
            $peminjaman->save();
            
            try {
                LogActivity::create([
                    'user_id' => auth()->id(),
                    'tipe' => 'update',
                    'aktivitas' => 'BATALKAN PEMINJAMAN ALAT',
                    'deskripsi' => "Peminjaman Alat ID #{$id} - {$peminjaman->keperluan}\n" .
                                   "Alat: {$peminjaman->alat->nama_alat}\n" .
                                   "Alasan: {$reason}",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman alat berhasil dibatalkan'
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Alasan pembatalan harus diisi minimal 5 karakter',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error cancelling peminjaman alat: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan peminjaman alat: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET CATATAN - Untuk melihat riwayat catatan (READ ONLY)
     */
    public function getCatatan($id)
    {
        try {
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $peminjaman->id,
                    'acara' => $peminjaman->acara,
                    'catatan' => $peminjaman->catatan ?? '',
                    'has_catatan' => !empty($peminjaman->catatan) && trim($peminjaman->catatan) !== ''
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting catatan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil catatan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET DETAIL PEMINJAMAN ALAT
     */
    public function getDetailAlat($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
            
            $statusLabels = [
                'menunggu' => 'Menunggu',
                'disetujui' => 'Disetujui',
                'approved' => 'Disetujui',
                'digunakan' => 'Sedang Digunakan',
                'ditolak' => 'Ditolak',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Dibatalkan'
            ];
            
            $statusColors = [
                'menunggu' => 'yellow',
                'disetujui' => 'green',
                'approved' => 'green',
                'digunakan' => 'blue',
                'ditolak' => 'red',
                'selesai' => 'gray',
                'dibatalkan' => 'gray'
            ];
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $peminjaman->id,
                    'keperluan' => $peminjaman->keperluan,
                    'keterangan' => $peminjaman->keterangan ?? '-',
                    'catatan_admin' => $peminjaman->catatan_admin ?? '-',
                    'jumlah' => $peminjaman->jumlah,
                    'tanggal_mulai' => $peminjaman->tanggal_mulai ? Carbon::parse($peminjaman->tanggal_mulai)->translatedFormat('l, d F Y') : '-',
                    'tanggal_selesai' => $peminjaman->tanggal_selesai ? Carbon::parse($peminjaman->tanggal_selesai)->translatedFormat('l, d F Y') : '-',
                    'status' => $statusLabels[$peminjaman->status] ?? $peminjaman->status,
                    'status_color' => $statusColors[$peminjaman->status] ?? 'gray',
                    'alasan_penolakan' => $peminjaman->alasan_penolakan ?? '-',
                    'created_at' => $peminjaman->created_at ? Carbon::parse($peminjaman->created_at)->translatedFormat('l, d F Y H:i') : '-',
                    'nama_pengaju' => $peminjaman->nama_pengaju ?? $peminjaman->user->name ?? '-',
                    'username' => $peminjaman->user->username ?? '-',
                    'nim_nip' => $peminjaman->nim_nip ?? $peminjaman->user->nim_nip ?? '-',
                    'email' => $peminjaman->email ?? $peminjaman->user->email ?? '-',
                    'telepon' => $peminjaman->no_telepon ?? $peminjaman->user->no_telepon ?? '-',
                    'kode_alat' => $peminjaman->alat->kode_alat ?? '-',
                    'nama_alat' => $peminjaman->alat->nama_alat ?? '-',
                    'spesifikasi' => $peminjaman->alat->spesifikasi ?? '-',
                    'kondisi' => $peminjaman->alat->kondisi ?? '-'
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error getting detail alat: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }
    
    /**
     * GET DATA PEMINJAMAN ALAT UNTUK AJAX REFRESH
     */
    public function getAlatDataAjax(Request $request)
    {
        try {
            $tanggalMulai = $request->get('tanggal_mulai', Carbon::now()->format('Y-m-d'));
            $tanggalSelesai = $request->get('tanggal_selesai', Carbon::now()->format('Y-m-d'));
            $selectedAlatId = $request->get('alat_id', '');
            
            $peminjamanAlat = PeminjamanAlat::with(['user', 'alat'])
                ->whereIn('status', ['disetujui', 'approved', 'digunakan'])
                ->when($tanggalMulai, function($query, $tanggalMulai) {
                    return $query->whereDate('tanggal_mulai', '>=', $tanggalMulai);
                })
                ->when($tanggalSelesai, function($query, $tanggalSelesai) {
                    return $query->whereDate('tanggal_selesai', '<=', $tanggalSelesai);
                })
                ->when($selectedAlatId, function($query, $selectedAlatId) {
                    return $query->where('alat_id', $selectedAlatId);
                })
                ->orderBy('tanggal_mulai', 'desc')
                ->get();
            
            $html = '';
            $no = 1;
            
            if ($peminjamanAlat->isEmpty()) {
                $html = '<tr><td colspan="10" class="text-center py-8 text-gray-500">Tidak ada data peminjaman alat</td></tr>';
            } else {
                foreach ($peminjamanAlat as $item) {
                    $statusColors = [
                        'menunggu' => 'bg-yellow-100 text-yellow-800',
                        'disetujui' => 'bg-green-100 text-green-800',
                        'approved' => 'bg-green-100 text-green-800',
                        'digunakan' => 'bg-blue-100 text-blue-800',
                        'ditolak' => 'bg-red-100 text-red-800',
                        'selesai' => 'bg-gray-100 text-gray-800',
                        'dibatalkan' => 'bg-gray-100 text-gray-800',
                    ];
                    $statusIcons = [
                        'menunggu' => 'fa-clock',
                        'disetujui' => 'fa-check-circle',
                        'approved' => 'fa-check-circle',
                        'digunakan' => 'fa-play-circle',
                        'ditolak' => 'fa-times-circle',
                        'selesai' => 'fa-flag-checkered',
                        'dibatalkan' => 'fa-ban',
                    ];
                    $statusLabels = [
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'approved' => 'Disetujui',
                        'digunakan' => 'Sedang Digunakan',
                        'ditolak' => 'Ditolak',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ];
                    
                    $alatData = [
                        'id' => $item->id,
                        'kode_alat' => $item->alat->kode_alat ?? '-',
                        'nama_alat' => $item->alat->nama_alat ?? '-',
                        'spesifikasi' => $item->alat->spesifikasi ?? '-',
                        'kondisi' => $item->alat->kondisi ?? '-',
                        'keperluan' => $item->keperluan,
                        'keterangan' => $item->keterangan,
                        'nama_pengaju' => $item->nama_pengaju ?? $item->user->name ?? '-',
                        'username' => $item->user->username ?? '-',
                        'nis_nip' => $item->nis_nip ?? $item->user->nis_nip ?? '-',
                        'jenis_pengaju' => $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? '-',
                        'jurusan' => $item->jurusan ?? $item->user->jurusan ?? '-',
                        'kelas' => $item->kelas ?? $item->user->kelas ?? '-',
                        'email' => $item->email ?? $item->user->email ?? '-',
                        'telepon' => $item->no_telepon ?? $item->user->no_telepon ?? '-',
                        'tanggal_mulai' => Carbon::parse($item->tanggal_mulai)->translatedFormat('l, d F Y'),
                        'tanggal_selesai' => Carbon::parse($item->tanggal_selesai)->translatedFormat('l, d F Y'),
                        'jumlah' => $item->jumlah,
                        'status' => $item->status,
                        'alasan_penolakan' => $item->alasan_penolakan,
                        'catatan' => $item->catatan_admin ?? '',
                        'created_at' => Carbon::parse($item->created_at)->translatedFormat('l, d F Y H:i'),
                    ];
                    
                    $jsonData = htmlspecialchars(json_encode($alatData), ENT_QUOTES, 'UTF-8');
                    
                    $html .= '<tr class="hover:bg-gray-50" id="alat-row-' . $item->id . '" data-alat-detail=\'' . $jsonData . '\'>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">' . $no++ . '</td>
                        <td class="px-6 py-4 whitespace-nowrap"><div class="font-medium text-gray-900">' . htmlspecialchars($item->alat->kode_alat ?? '-') . '</div></td>
                        <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm text-gray-900">' . htmlspecialchars($item->alat->nama_alat ?? '-') . '</div></td>
                        <td class="px-6 py-4"><div class="text-sm font-medium text-gray-900">' . htmlspecialchars(Str::limit($item->keperluan, 40)) . '</div></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mr-3"><span class="text-white text-sm font-medium">' . strtoupper(substr($item->nama_pengaju ?? $item->user->name ?? '-', 0, 1)) . '</span></div>
                                <div><div class="text-sm text-gray-900">' . htmlspecialchars($item->nama_pengaju ?? $item->user->name ?? '-') . '</div><div class="text-xs text-cyan-600"><i class="fas fa-at mr-1"></i>' . htmlspecialchars($item->user->username ?? '-') . '</div></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm text-gray-900">' . date('d/m/Y', strtotime($item->tanggal_mulai)) . '</div></td>
                        <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm text-gray-900">' . date('d/m/Y', strtotime($item->tanggal_selesai)) . '</div></td>
                        <td class="px-6 py-4 whitespace-nowrap"><span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">' . $item->jumlah . ' Unit</span></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium ' . ($statusColors[$item->status] ?? 'bg-gray-100 text-gray-800') . '">
                                <i class="fas ' . ($statusIcons[$item->status] ?? 'fa-info-circle') . ' mr-1"></i>
                                ' . ($statusLabels[$item->status] ?? $item->status) . '
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <button onclick="showDetailAlatPegawai(' . $item->id . ')" class="text-blue-600 hover:text-blue-900" title="Detail"><i class="fas fa-eye"></i></button>
                            </div>
                        </td>
                    </tr>';
                }
            }
            
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error getting alat data ajax: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data: ' . $e->getMessage()
            ], 500);
        }
    }
}