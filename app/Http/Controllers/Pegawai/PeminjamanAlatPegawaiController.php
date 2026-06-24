<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanAlat;
use App\Models\Alat;
use App\Models\LogActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PeminjamanAlatPegawaiController extends Controller
{
    /**
     * Display a listing of peminjaman alat for pegawai.
     */
    public function index(Request $request)
    {
        $query = PeminjamanAlat::with(['user', 'alat'])
            ->orderBy('created_at', 'desc');

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter nama alat
        if ($request->filled('nama_alat')) {
            $query->whereHas('alat', function($q) use ($request) {
                $q->where('nama_alat', 'like', '%' . $request->nama_alat . '%')
                  ->orWhere('kode_alat', 'like', '%' . $request->nama_alat . '%');
            });
        }

        // Filter nama peminjam
        if ($request->filled('nama_peminjam')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_pengaju', 'like', '%' . $request->nama_peminjam . '%')
                  ->orWhereHas('user', function($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->nama_peminjam . '%');
                  });
            });
        }

        // Filter username
        if ($request->filled('username')) {
            $query->where(function($q) use ($request) {
                $q->where('username', 'like', '%' . $request->username . '%')
                  ->orWhereHas('user', function($q2) use ($request) {
                      $q2->where('username', 'like', '%' . $request->username . '%');
                  });
            });
        }

        // Search general
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('keperluan', 'like', "%{$search}%")
                  ->orWhereHas('alat', function($q2) use ($search) {
                      $q2->where('nama_alat', 'like', "%{$search}%")
                        ->orWhere('kode_alat', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        $peminjaman = $query->paginate(15)->withQueryString();

        // Statistics
        $stats = [
            'total' => PeminjamanAlat::count(),
            'menunggu' => PeminjamanAlat::where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanAlat::where('status', 'disetujui')->count(),
            'digunakan' => PeminjamanAlat::where('status', 'digunakan')->count(),
            'selesai' => PeminjamanAlat::where('status', 'selesai')->count(),
            'ditolak' => PeminjamanAlat::where('status', 'ditolak')->count(),
            'dibatalkan' => PeminjamanAlat::where('status', 'dibatalkan')->count(),
        ];

        return view('pegawai.peminjaman-alat', compact('peminjaman', 'stats'));
    }

    /**
     * Cek ketersediaan alat pada jadwal yang diminta
     * Menggunakan tanggal_mulai dan tanggal_selesai yang sudah berisi datetime
     */
    private function checkAlatAvailability($alatId, $tanggalMulai, $tanggalSelesai, $excludeId = null)
    {
        $query = PeminjamanAlat::where('alat_id', $alatId)
            ->where('status', 'disetujui')
            ->where(function($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->where(function($sub) use ($tanggalMulai, $tanggalSelesai) {
                    // Cek overlap jadwal
                    $sub->where('tanggal_mulai', '<', $tanggalSelesai)
                        ->where('tanggal_selesai', '>', $tanggalMulai);
                });
            });
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return !$query->exists();
    }

    /**
     * Get detail peminjaman alat for AJAX.
     */
    public function show($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
            
            $statusLabels = [
                'menunggu' => 'Menunggu',
                'disetujui' => 'Disetujui',
                'digunakan' => 'Sedang Digunakan',
                'ditolak' => 'Ditolak',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Dibatalkan'
            ];
            
            $statusColors = [
                'menunggu' => 'yellow',
                'disetujui' => 'green',
                'digunakan' => 'cyan',
                'ditolak' => 'red',
                'selesai' => 'purple',
                'dibatalkan' => 'gray'
            ];
            
            // Format tanggal dari datetime
            $tanggalMulai = $peminjaman->tanggal_mulai ? Carbon::parse($peminjaman->tanggal_mulai) : null;
            $tanggalSelesai = $peminjaman->tanggal_selesai ? Carbon::parse($peminjaman->tanggal_selesai) : null;
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $peminjaman->id,
                    'kode_peminjaman' => $peminjaman->kode_peminjaman ?? '-',
                    'keperluan' => $peminjaman->keperluan,
                    'keterangan' => $peminjaman->keterangan ?? '-',
                    'catatan_admin' => $peminjaman->catatan_admin ?? '-',
                    'jumlah' => $peminjaman->jumlah,
                    'tanggal_mulai' => $tanggalMulai ? $tanggalMulai->translatedFormat('l, d F Y') : '-',
                    'tanggal_selesai' => $tanggalSelesai ? $tanggalSelesai->translatedFormat('l, d F Y') : '-',
                    'jam_mulai' => $tanggalMulai ? $tanggalMulai->format('H:i') : '-',
                    'jam_selesai' => $tanggalSelesai ? $tanggalSelesai->format('H:i') : '-',
                    'status' => $peminjaman->status,
                    'status_label' => $statusLabels[$peminjaman->status] ?? $peminjaman->status,
                    'status_color' => $statusColors[$peminjaman->status] ?? 'gray',
                    'alasan_penolakan' => $peminjaman->alasan_penolakan ?? '-',
                    'alasan_pembatalan' => $peminjaman->alasan_pembatalan ?? '-',
                    'dibatalkan_oleh' => $peminjaman->dibatalkan_oleh,
                    'dibatalkan_pada' => $peminjaman->dibatalkan_pada,
                    'foto_dokumentasi' => $peminjaman->foto_dokumentasi ? asset('storage/' . $peminjaman->foto_dokumentasi) : '',
                    'created_at' => $peminjaman->created_at ? Carbon::parse($peminjaman->created_at)->translatedFormat('l, d F Y H:i') : '-',
                    'nama_pengaju' => $peminjaman->nama_pengaju ?? $peminjaman->user->name ?? '-',
                    'username' => $peminjaman->user->username ?? $peminjaman->username ?? '-',
                    'email' => $peminjaman->user->email ?? $peminjaman->email ?? '-',
                    'telepon' => $peminjaman->user->no_telepon ?? $peminjaman->no_telepon ?? '-',
                    'kode_alat' => $peminjaman->alat->kode_alat ?? '-',
                    'nama_alat' => $peminjaman->alat->nama_alat ?? '-',
                    'merk' => $peminjaman->alat->merk ?? '-',
                    'kategori' => $peminjaman->alat->kategori ?? '-',
                    'satuan' => $peminjaman->alat->satuan ?? 'unit',
                    'jumlah_tersedia' => $peminjaman->alat->jumlah_tersedia ?? 0
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Approve peminjaman alat (TIDAK MENGUBAH STATUS ALAT)
     */
    public function approve(Request $request, $id)
    {
        try {
            $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);
            
            if ($peminjaman->status !== 'menunggu') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status menunggu yang dapat disetujui'
                ], 400);
            }
            
            // Cek ketersediaan alat pada jadwal yang diminta
            $isAvailable = $this->checkAlatAvailability(
                $peminjaman->alat_id,
                $peminjaman->tanggal_mulai,
                $peminjaman->tanggal_selesai,
                $peminjaman->id
            );
            
            if (!$isAvailable) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alat tidak tersedia pada tanggal dan jam yang dipilih (sudah dipinjam oleh orang lain di jadwal yang sama)'
                ], 400);
            }
            
            DB::beginTransaction();
            
            $oldStatus = $peminjaman->status;
            $peminjaman->status = 'disetujui';
            $peminjaman->save();
            
            // Log activity
            try {
                LogActivity::create([
                    'user_id' => Auth::id(),
                    'tipe' => 'update',
                    'aktivitas' => 'APPROVE PEMINJAMAN ALAT',
                    'deskripsi' => "Peminjaman Alat ID #{$id} - {$peminjaman->keperluan}\n" .
                                   "Status: {$oldStatus} → disetujui\n" .
                                   "Alat: {$peminjaman->alat->nama_alat} ({$peminjaman->alat->kode_alat})\n" .
                                   "Jadwal: " . Carbon::parse($peminjaman->tanggal_mulai)->translatedFormat('d F Y H:i') . " - " . Carbon::parse($peminjaman->tanggal_selesai)->translatedFormat('d F Y H:i') . "\n" .
                                   "Disetujui oleh: " . (Auth::user()->name ?? Auth::user()->username),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman alat berhasil disetujui. Alat tetap tersedia untuk jadwal lainnya yang tidak bertabrakan.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel approved peminjaman (kembalikan ke menunggu)
     */
    public function cancelApproved(Request $request, $id)
    {
        try {
            $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);
            
            if ($peminjaman->status !== 'disetujui') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status Disetujui yang dapat dibatalkan persetujuannya'
                ], 400);
            }
            
            DB::beginTransaction();
            
            $oldStatus = $peminjaman->status;
            $peminjaman->status = 'menunggu';
            
            // Tambahkan catatan
            $timestamp = Carbon::now()->format('d/m/Y H:i:s');
            $newNote = "[{$timestamp}] Pembatalan persetujuan oleh " . (Auth::user()->name ?? Auth::user()->username);
            $peminjaman->catatan_admin = $peminjaman->catatan_admin 
                ? $peminjaman->catatan_admin . "\n\n" . $newNote 
                : $newNote;
            
            $peminjaman->save();
            
            // Log activity
            try {
                LogActivity::create([
                    'user_id' => Auth::id(),
                    'tipe' => 'update',
                    'aktivitas' => 'CANCEL APPROVED PEMINJAMAN ALAT',
                    'deskripsi' => "Peminjaman Alat ID #{$id} - {$peminjaman->keperluan}\n" .
                                   "Status: {$oldStatus} → menunggu\n" .
                                   "Alat: {$peminjaman->alat->nama_alat} ({$peminjaman->alat->kode_alat})\n" .
                                   "Dibatalkan oleh: " . (Auth::user()->name ?? Auth::user()->username),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Persetujuan peminjaman alat berhasil dibatalkan. Status kembali ke Menunggu.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject peminjaman alat.
     */
    public function reject(Request $request, $id)
    {
        try {
            $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);
            
            if ($peminjaman->status !== 'menunggu') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status menunggu yang dapat ditolak'
                ], 400);
            }
            
            $validated = $request->validate([
                'alasan_penolakan' => 'required|string|min:5|max:500'
            ]);
            
            $alasan = $validated['alasan_penolakan'];
            
            DB::beginTransaction();
            
            $oldStatus = $peminjaman->status;
            $peminjaman->status = 'ditolak';
            $peminjaman->alasan_penolakan = $alasan;
            $peminjaman->save();
            
            // Log activity
            try {
                LogActivity::create([
                    'user_id' => Auth::id(),
                    'tipe' => 'update',
                    'aktivitas' => 'REJECT PEMINJAMAN ALAT',
                    'deskripsi' => "Peminjaman Alat ID #{$id} - {$peminjaman->keperluan}\n" .
                                   "Status: {$oldStatus} → ditolak\n" .
                                   "Alasan: {$alasan}\n" .
                                   "Ditolak oleh: " . (Auth::user()->name ?? Auth::user()->username),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman alat berhasil ditolak'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Alasan penolakan harus diisi minimal 5 karakter',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * UPDATE STATUS MENJADI DIGUNAKAN (Barang diambil)
     */
    public function startBorrow(Request $request, $id)
    {
        try {
            $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);
            
            // Hanya peminjaman yang disetujui yang bisa diubah menjadi digunakan
            if ($peminjaman->status !== 'disetujui') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status Disetujui yang dapat diubah menjadi Sedang Digunakan'
                ], 400);
            }
            
            // Cek apakah waktu peminjaman sudah dimulai atau belum
            $waktuMulai = Carbon::parse($peminjaman->tanggal_mulai);
            if ($waktuMulai->isFuture()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Waktu peminjaman belum dimulai. Peminjaman dapat dimulai pada ' . $waktuMulai->translatedFormat('d F Y H:i') . ' WIB'
                ], 400);
            }
            
            DB::beginTransaction();
            
            $oldStatus = $peminjaman->status;
            $peminjaman->status = 'digunakan';
            
            // Tambahkan catatan pengambilan
            $timestamp = Carbon::now()->format('d/m/Y H:i:s');
            $note = $request->note ?: 'Barang telah diambil oleh peminjam';
            $newNote = "[{$timestamp}] Barang diambil oleh " . (Auth::user()->name ?? Auth::user()->username) . ": " . $note;
            $peminjaman->catatan_admin = $peminjaman->catatan_admin 
                ? $peminjaman->catatan_admin . "\n\n" . $newNote 
                : $newNote;
            
            $peminjaman->save();
            
            // Ubah status alat menjadi dipinjam
            if ($peminjaman->alat) {
                $peminjaman->alat->update(['status' => 'dipinjam']);
            }
            
            // Log activity
            try {
                LogActivity::create([
                    'user_id' => Auth::id(),
                    'tipe' => 'update',
                    'aktivitas' => 'START BORROW ALAT',
                    'deskripsi' => "Peminjaman Alat ID #{$id} - {$peminjaman->keperluan}\n" .
                                   "Status: {$oldStatus} → digunakan\n" .
                                   "Alat: {$peminjaman->alat->nama_alat} status berubah menjadi dipinjam\n" .
                                   "Diambil oleh: " . (Auth::user()->name ?? Auth::user()->username),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah menjadi Sedang Digunakan. Status alat sekarang: Dipinjam'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Return alat (mark as selesai) - barang dikembalikan
     */
    public function returnAlat(Request $request, $id)
    {
        try {
            $peminjaman = PeminjamanAlat::with('alat')->findOrFail($id);
            
            if ($peminjaman->status !== 'digunakan') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status Sedang Digunakan yang dapat dikembalikan'
                ], 400);
            }
            
            $validated = $request->validate([
                'kondisi_pengembalian' => 'required|in:baik,rusak_ringan,rusak_berat',
                'catatan_admin' => 'nullable|string|max:500'
            ]);
            
            DB::beginTransaction();
            
            $oldStatus = $peminjaman->status;
            $peminjaman->status = 'selesai';
            $peminjaman->tanggal_pengembalian = now();
            $peminjaman->kondisi_pengembalian = $validated['kondisi_pengembalian'];
            
            if (!empty($validated['catatan_admin'])) {
                $timestamp = Carbon::now()->format('d-m-Y H:i:s');
                $newNote = "[{$timestamp}] Pengembalian oleh " . (Auth::user()->name ?? Auth::user()->username) . "\n" .
                           "Kondisi: {$validated['kondisi_pengembalian']}\n" .
                           "Catatan: {$validated['catatan_admin']}";
                
                $peminjaman->catatan_admin = $peminjaman->catatan_admin 
                    ? $peminjaman->catatan_admin . "\n\n" . $newNote 
                    : $newNote;
            }
            
            $peminjaman->save();
            
            // Update status alat menjadi tersedia
            if ($peminjaman->alat) {
                $peminjaman->alat->update(['status' => 'tersedia']);
            }
            
            // Log activity
            try {
                LogActivity::create([
                    'user_id' => Auth::id(),
                    'tipe' => 'update',
                    'aktivitas' => 'RETURN ALAT',
                    'deskripsi' => "Peminjaman Alat ID #{$id} - {$peminjaman->keperluan}\n" .
                                   "Status: {$oldStatus} → selesai\n" .
                                   "Kondisi: {$validated['kondisi_pengembalian']}\n" .
                                   "Alat: {$peminjaman->alat->nama_alat} status berubah menjadi tersedia\n" .
                                   "Dikembalikan oleh: " . (Auth::user()->name ?? Auth::user()->username),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $logError) {
                \Log::error('Gagal membuat log: ' . $logError->getMessage());
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Alat berhasil dikembalikan. Status alat sekarang: Tersedia'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data for DataTables.
     */
    public function getData(Request $request)
    {
        $query = PeminjamanAlat::with(['user', 'alat'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('keperluan', 'like', "%{$search}%")
                  ->orWhereHas('alat', function($q2) use ($search) {
                      $q2->where('nama_alat', 'like', "%{$search}%")
                        ->orWhere('kode_alat', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        $peminjaman = $query->paginate(15);

        return response()->json($peminjaman);
    }

    /**
     * Edit peminjaman alat.
     */
    public function edit($id)
    {
        $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
        return view('pegawai.peminjaman-alat-edit', compact('peminjaman'));
    }

    /**
     * Update peminjaman alat.
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'keperluan' => 'required|string|max:255',
                'keterangan' => 'nullable|string|max:500',
                'jumlah' => 'required|integer|min:1',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'catatan_admin' => 'nullable|string|max:500'
            ]);
            
            $peminjaman = PeminjamanAlat::findOrFail($id);
            
            DB::beginTransaction();
            
            $peminjaman->update([
                'keperluan' => $validated['keperluan'],
                'keterangan' => $validated['keterangan'] ?? null,
                'jumlah' => $validated['jumlah'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
            ]);
            
            if (!empty($validated['catatan_admin'])) {
                $timestamp = Carbon::now()->format('d-m-Y H:i:s');
                $newNote = "[{$timestamp}] Update oleh " . (Auth::user()->name ?? Auth::user()->username) . ": " . $validated['catatan_admin'];
                $peminjaman->catatan_admin = $peminjaman->catatan_admin 
                    ? $peminjaman->catatan_admin . "\n\n" . $newNote 
                    : $newNote;
                $peminjaman->save();
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Data peminjaman alat berhasil diperbarui'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}