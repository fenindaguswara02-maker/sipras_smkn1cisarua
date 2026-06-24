<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanAlat;
use App\Models\Ruangan;
use App\Models\Alat;
use App\Models\User;
use App\Models\LogActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class JadwalPeminjamanController extends Controller
{
    /**
     * Menampilkan halaman jadwal peminjaman (ruangan dan alat)
     */
    public function index(Request $request)
    {
        try {
            // ==================== DATA PEMINJAMAN RUANGAN ====================
            $queryRuangan = PeminjamanRuangan::with(['user', 'ruangan']);
            
            // Filter search ruangan
            if ($request->filled('search')) {
                $search = $request->search;
                $queryRuangan->where(function($q) use ($search) {
                    $q->where('acara', 'like', "%{$search}%")
                      ->orWhere('nama_pengaju', 'like', "%{$search}%")
                      ->orWhereHas('ruangan', function($q2) use ($search) {
                          $q2->where('nama_ruangan', 'like', "%{$search}%")
                             ->orWhere('kode_ruangan', 'like', "%{$search}%");
                      });
                });
            }
            
            // Filter status ruangan
            if ($request->filled('status') && $request->status != 'all') {
                $queryRuangan->where('status', $request->status);
            }
            
            // Filter ruangan_id
            if ($request->filled('ruangan_id') && $request->ruangan_id != 'all') {
                $queryRuangan->where('ruangan_id', $request->ruangan_id);
            }
            
            $peminjamanRuangan = $queryRuangan->orderBy('created_at', 'desc')->paginate(10);
            
            // ==================== DATA PEMINJAMAN ALAT ====================
            $queryAlat = PeminjamanAlat::with(['alat', 'user']);
            
            // Filter search alat (sesuai struktur tabel: username, keperluan)
            if ($request->filled('search_alat')) {
                $searchAlat = $request->search_alat;
                $queryAlat->where(function($q) use ($searchAlat) {
                    $q->where('keperluan', 'like', "%{$searchAlat}%")
                      ->orWhere('nama_pengaju', 'like', "%{$searchAlat}%")
                      ->orWhere('username', 'like', "%{$searchAlat}%")
                      ->orWhereHas('alat', function($q2) use ($searchAlat) {
                          $q2->where('nama_alat', 'like', "%{$searchAlat}%")
                             ->orWhere('kode_alat', 'like', "%{$searchAlat}%");
                      });
                });
            }
            
            // Filter status alat - TAMPILKAN SEMUA STATUS TERMASUK 'digunakan'
            if ($request->filled('status_alat') && $request->status_alat != 'all') {
                $queryAlat->where('status', $request->status_alat);
            }
            // Jika tidak ada filter, tampilkan semua status (termasuk 'digunakan')
            
            // Filter alat_id
            if ($request->filled('alat_id') && $request->alat_id != 'all') {
                $queryAlat->where('alat_id', $request->alat_id);
            }
            
            $peminjamanAlat = $queryAlat->orderBy('created_at', 'desc')->paginate(10);
            
            // ==================== DATA UNTUK DROPDOWN ====================
            $ruanganOptions = Ruangan::orderBy('nama_ruangan')->get();
            $alatOptions = Alat::orderBy('nama_alat')->get();
            
            // ==================== STATISTIK RUANGAN ====================
            $allRuangan = PeminjamanRuangan::all();
            $overallStats = [
                'total_ruangan' => $allRuangan->count(),
                'disetujui_ruangan' => $allRuangan->where('status', 'disetujui')->count(),
                'menunggu_ruangan' => $allRuangan->where('status', 'menunggu')->count(),
                'ditolak_ruangan' => $allRuangan->where('status', 'ditolak')->count(),
                'selesai_ruangan' => $allRuangan->where('status', 'selesai')->count(),
                'dibatalkan_ruangan' => $allRuangan->where('status', 'dibatalkan')->count(),
            ];
            
            // ==================== STATISTIK ALAT (TERMASUK 'digunakan') ====================
            $allAlat = PeminjamanAlat::all();
            $alatStats = [
                'total_alat' => $allAlat->count(),
                'disetujui_alat' => $allAlat->whereIn('status', ['disetujui', 'approved'])->count(),
                'digunakan_alat' => $allAlat->where('status', 'digunakan')->count(),
                'menunggu_alat' => $allAlat->where('status', 'menunggu')->count(),
                'ditolak_alat' => $allAlat->where('status', 'ditolak')->count(),
                'selesai_alat' => $allAlat->where('status', 'selesai')->count(),
                'dibatalkan_alat' => $allAlat->where('status', 'dibatalkan')->count(),
            ];
            
            return view('admin.jadwal-peminjaman', compact(
                'peminjamanRuangan',
                'peminjamanAlat',
                'ruanganOptions',
                'alatOptions',
                'overallStats',
                'alatStats'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error in JadwalPeminjamanController@index: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * 🆕 UPDATE PEMINJAMAN (Router untuk kedua tipe - ruangan dan alat)
     * Method ini akan meneruskan request ke method yang sesuai berdasarkan parameter 'type'
     */
    public function update(Request $request, $id)
    {
        try {
            $type = $request->get('type', '');
            
            // Jika type tidak dikirim, coba deteksi otomatis
            if (empty($type)) {
                $ruanganExists = PeminjamanRuangan::where('id', $id)->exists();
                if ($ruanganExists) {
                    $type = 'ruangan';
                } else {
                    $alatExists = PeminjamanAlat::where('id', $id)->exists();
                    if ($alatExists) {
                        $type = 'alat';
                    } else {
                        if ($request->ajax() || $request->wantsJson()) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Data tidak ditemukan'
                            ], 404);
                        }
                        return redirect()->back()->with('error', 'Data tidak ditemukan');
                    }
                }
            }
            
            // Teruskan ke method yang sesuai
            if ($type === 'alat') {
                return $this->updateAlat($request, $id);
            } else {
                return $this->updateRuangan($request, $id);
            }
            
        } catch (\Exception $e) {
            Log::error('Error update: ' . $e->getMessage());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * API untuk mendapatkan data peminjaman (otomatis deteksi tipe)
     */
    public function editData($id, Request $request)
    {
        try {
            $type = $request->get('type', '');
            
            if (empty($type)) {
                $ruanganExists = PeminjamanRuangan::where('id', $id)->exists();
                if ($ruanganExists) {
                    $type = 'ruangan';
                } else {
                    $alatExists = PeminjamanAlat::where('id', $id)->exists();
                    if ($alatExists) {
                        $type = 'alat';
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Data tidak ditemukan'
                        ], 404);
                    }
                }
            }
            
            if ($type === 'alat') {
                return $this->editDataAlat($id);
            } else {
                return $this->editDataRuangan($id);
            }
            
        } catch (\Exception $e) {
            Log::error('Error editData: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }

    // ==================== FUNGSI UNTUK PEMINJAMAN ALAT ====================

    /**
     * API untuk mendapatkan data peminjaman alat untuk edit
     */
    public function editDataAlat($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
            
            // Ambil semua alat untuk dropdown
            $alatOptions = Alat::orderBy('kode_alat')->get();
            
            // Format alatOptions
            $formattedAlatOptions = [];
            foreach ($alatOptions as $alat) {
                $formattedAlatOptions[] = [
                    'id' => $alat->id,
                    'kode_alat' => $alat->kode_alat,
                    'nama_alat' => $alat->nama_alat
                ];
            }
            
            $data = [
                'id' => $peminjaman->id,
                'keperluan' => $peminjaman->keperluan ?? '',
                'kegiatan' => $peminjaman->keperluan ?? '',
                'keterangan' => $peminjaman->keterangan ?? '',
                'catatan' => $peminjaman->catatan_admin ?? '',
                'catatan_admin' => $peminjaman->catatan_admin ?? '',
                'alat_id' => $peminjaman->alat_id,
                'nama_alat' => $peminjaman->alat->nama_alat ?? 'Tidak diketahui',
                'jumlah' => $peminjaman->jumlah ?? 1,
                'tanggal_mulai' => $peminjaman->tanggal_mulai ? date('Y-m-d', strtotime($peminjaman->tanggal_mulai)) : '',
                'tanggal_selesai' => $peminjaman->tanggal_selesai ? date('Y-m-d', strtotime($peminjaman->tanggal_selesai)) : '',
                'status' => $peminjaman->status ?? 'menunggu',
                'alasan_penolakan' => $peminjaman->alasan_penolakan ?? '',
                'tanggal_pengembalian' => $peminjaman->tanggal_pengembalian ? date('Y-m-d', strtotime($peminjaman->tanggal_pengembalian)) : '',
                'kondisi_pengembalian' => $peminjaman->kondisi_pengembalian ?? '',
                'username' => $peminjaman->username ?? ($peminjaman->user->username ?? ''),
                'nama_pengaju' => $peminjaman->nama_pengaju ?? ($peminjaman->user->name ?? ''),
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'alatOptions' => $formattedAlatOptions
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error editDataAlat: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * API untuk mendapatkan detail peminjaman alat
     */
    public function getDetailAlat($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
            
            $statusColors = [
                'menunggu' => 'yellow',
                'disetujui' => 'green',
                'approved' => 'green',
                'digunakan' => 'blue',
                'ditolak' => 'red',
                'selesai' => 'purple',
                'dibatalkan' => 'gray'
            ];
            
            $statusLabels = [
                'menunggu' => 'Menunggu',
                'disetujui' => 'Disetujui',
                'approved' => 'Disetujui',
                'digunakan' => 'Sedang Digunakan',
                'ditolak' => 'Ditolak',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Dibatalkan'
            ];
            
            $data = [
                'id' => $peminjaman->id,
                'keperluan' => $peminjaman->keperluan ?? '-',
                'keterangan' => $peminjaman->keterangan ?? '-',
                'catatan_admin' => $peminjaman->catatan_admin ?? '-',
                'jumlah' => $peminjaman->jumlah ?? 0,
                'tanggal_mulai' => $peminjaman->tanggal_mulai ? date('d/m/Y', strtotime($peminjaman->tanggal_mulai)) : '-',
                'tanggal_selesai' => $peminjaman->tanggal_selesai ? date('d/m/Y', strtotime($peminjaman->tanggal_selesai)) : '-',
                'status' => $peminjaman->status ?? '-',
                'status_label' => $statusLabels[$peminjaman->status] ?? $peminjaman->status,
                'status_color' => $statusColors[$peminjaman->status] ?? 'gray',
                'alasan_penolakan' => $peminjaman->alasan_penolakan ?? '-',
                'tanggal_pengembalian' => $peminjaman->tanggal_pengembalian ? date('d/m/Y', strtotime($peminjaman->tanggal_pengembalian)) : '-',
                'kondisi_pengembalian' => $peminjaman->kondisi_pengembalian ?? '-',
                'created_at' => $peminjaman->created_at ? date('d/m/Y H:i', strtotime($peminjaman->created_at)) : '-',
                'username' => $peminjaman->username ?? ($peminjaman->user->username ?? '-'),
                'nama_pengaju' => $peminjaman->nama_pengaju ?? ($peminjaman->user->name ?? '-'),
                'user' => [
                    'name' => $peminjaman->user->name ?? $peminjaman->nama_pengaju ?? '-',
                    'nim_nip' => $peminjaman->user->nim_nip ?? '-',
                    'email' => $peminjaman->user->email ?? '-',
                    'telepon' => $peminjaman->user->phone ?? '-',
                ],
                'alat' => [
                    'kode_alat' => $peminjaman->alat->kode_alat ?? '-',
                    'nama_alat' => $peminjaman->alat->nama_alat ?? '-',
                    'spesifikasi' => $peminjaman->alat->spesifikasi ?? '-',
                ]
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getDetailAlat: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * UPDATE PEMINJAMAN ALAT
     */
    public function updateAlat(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'keperluan' => 'required|string|max:255',
                'kegiatan' => 'nullable|string|max:255',
                'alat_id' => 'required|exists:alat,id',
                'jumlah' => 'required|integer|min:1',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'status' => 'required|in:menunggu,disetujui,ditolak,digunakan,selesai,dibatalkan',
                'keterangan' => 'nullable|string',
                'catatan' => 'nullable|string',
                'catatan_admin' => 'nullable|string',
                'alasan_penolakan' => 'nullable|string',
                'tanggal_pengembalian' => 'nullable|date',
                'kondisi_pengembalian' => 'nullable|string'
            ]);
            
            DB::beginTransaction();
            
            $peminjaman = PeminjamanAlat::findOrFail($id);
            $oldData = $peminjaman->toArray();
            
            $keperluan = $validated['keperluan'];
            if (isset($validated['kegiatan']) && !empty($validated['kegiatan'])) {
                $keperluan = $validated['kegiatan'];
            }
            
            $peminjaman->keperluan = $keperluan;
            $peminjaman->alat_id = $validated['alat_id'];
            $peminjaman->jumlah = $validated['jumlah'];
            $peminjaman->tanggal_mulai = $validated['tanggal_mulai'];
            $peminjaman->tanggal_selesai = $validated['tanggal_selesai'];
            $peminjaman->status = $validated['status'];
            $peminjaman->keterangan = $validated['keterangan'] ?? null;
            $peminjaman->catatan_admin = $validated['catatan'] ?? $validated['catatan_admin'] ?? null;
            
            if ($validated['status'] == 'ditolak') {
                $peminjaman->alasan_penolakan = $validated['alasan_penolakan'] ?? null;
            } else {
                $peminjaman->alasan_penolakan = null;
            }
            
            if ($validated['status'] == 'selesai') {
                $peminjaman->tanggal_pengembalian = $validated['tanggal_pengembalian'] ?? date('Y-m-d');
                $peminjaman->kondisi_pengembalian = $validated['kondisi_pengembalian'] ?? null;
            }
            
            $peminjaman->save();
            
            DB::commit();
            
            $this->logActivity(
                'UPDATE',
                'peminjaman_alat',
                $peminjaman->id,
                'Memperbarui data peminjaman alat',
                $oldData,
                $peminjaman->toArray(),
                $request
            );
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data peminjaman alat berhasil diperbarui',
                    'data' => $peminjaman
                ]);
            }
            
            return redirect()->route('admin.jadwal-peminjaman')
                ->with('success', 'Data peminjaman alat berhasil diperbarui');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updateAlat: ' . $e->getMessage());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * API untuk delete peminjaman alat
     */
    public function deleteAlat($id)
    {
        try {
            DB::beginTransaction();
            
            $peminjaman = PeminjamanAlat::findOrFail($id);
            $keperluan = $peminjaman->keperluan;
            $deletedData = $peminjaman->toArray();
            
            $peminjaman->delete();
            
            DB::commit();
            
            $this->logActivity(
                'DELETE',
                'peminjaman_alat',
                $id,
                'Menghapus data peminjaman alat: ' . $keperluan,
                $deletedData,
                null,
                request()
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman alat "' . $keperluan . '" berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleteAlat: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus peminjaman alat: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== FUNGSI UNTUK PEMINJAMAN RUANGAN ====================
    
    /**
     * Download file surat lampiran
     */
    public function downloadSurat($id)
    {
        try {
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            
            if (!$peminjaman->lampiran_surat) {
                return redirect()->back()->with('error', 'File surat tidak ditemukan');
            }
            
            $filePath = storage_path('app/public/' . $peminjaman->lampiran_surat);
            
            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'File surat tidak ditemukan di server');
            }
            
            $this->logActivity(
                'DOWNLOAD_SURAT',
                'peminjaman_ruangan',
                $peminjaman->id,
                'Mendownload surat lampiran peminjaman: ' . $peminjaman->acara,
                null,
                ['lampiran_surat' => $peminjaman->lampiran_surat],
                request()
            );
            
            return response()->download($filePath, 'surat_' . str_replace(' ', '_', $peminjaman->acara) . '_' . date('Ymd') . '.pdf');
            
        } catch (\Exception $e) {
            Log::error('Error downloadSurat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mendownload surat: ' . $e->getMessage());
        }
    }
    
    /**
     * API untuk mendapatkan data peminjaman ruangan untuk edit
     */
    public function editDataRuangan($id)
    {
        try {
            $peminjaman = PeminjamanRuangan::with(['user', 'ruangan'])->findOrFail($id);
            
            $ruanganOptions = Ruangan::orderBy('kode_ruangan')->get();
            
            $statusRealTime = $peminjaman->status_real_time;
            if ($peminjaman->status == 'ditolak' || $peminjaman->status == 'dibatalkan') {
                $statusRealTime = null;
            }
            
            $formattedRuanganOptions = [];
            foreach ($ruanganOptions as $ruangan) {
                $formattedRuanganOptions[] = [
                    'id' => $ruangan->id,
                    'kode_ruangan' => $ruangan->kode_ruangan,
                    'nama_ruangan' => $ruangan->nama_ruangan
                ];
            }
            
            $data = [
                'id' => $peminjaman->id,
                'acara' => $peminjaman->acara ?? '',
                'hari' => $peminjaman->hari ?? '',
                'tanggal' => $peminjaman->tanggal ? date('Y-m-d', strtotime($peminjaman->tanggal)) : '',
                'jam_mulai' => $peminjaman->jam_mulai,
                'jam_selesai' => $peminjaman->jam_selesai,
                'jumlah_peserta' => $peminjaman->jumlah_peserta ?? 0,
                'keterangan' => $peminjaman->keterangan ?? '',
                'catatan' => $peminjaman->catatan ?? '',
                'status' => $peminjaman->status ?? 'menunggu',
                'status_real_time' => $statusRealTime,
                'alasan_penolakan' => $peminjaman->alasan_penolakan ?? '',
                'ruangan_id' => $peminjaman->ruangan_id,
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'ruanganOptions' => $formattedRuanganOptions
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error editDataRuangan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * UPDATE PEMINJAMAN RUANGAN
     */
    public function updateRuangan(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'acara' => 'required|string|max:255',
                'ruangan_id' => 'required|exists:ruangan,id',
                'tanggal' => 'required|date',
                'hari' => 'required|string|max:50',
                'jam_mulai' => 'required',
                'jam_selesai' => 'required|after:jam_mulai',
                'jumlah_peserta' => 'nullable|integer|min:1',
                'status' => 'required|in:menunggu,disetujui,ditolak,dibatalkan,selesai',
                'status_real_time' => 'nullable|in:akan_datang,berlangsung,selesai',
                'keterangan' => 'nullable|string',
                'catatan' => 'nullable|string',
                'alasan_penolakan' => 'nullable|string'
            ]);
            
            DB::beginTransaction();
            
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            $oldData = $peminjaman->toArray();
            
            $peminjaman->acara = $validated['acara'];
            $peminjaman->ruangan_id = $validated['ruangan_id'];
            $peminjaman->tanggal = $validated['tanggal'];
            $peminjaman->hari = $validated['hari'];
            $peminjaman->jam_mulai = $validated['jam_mulai'];
            $peminjaman->jam_selesai = $validated['jam_selesai'];
            $peminjaman->jumlah_peserta = $validated['jumlah_peserta'] ?? 0;
            $peminjaman->status = $validated['status'];
            $peminjaman->keterangan = $validated['keterangan'] ?? null;
            $peminjaman->catatan = $validated['catatan'] ?? null;
            
            if ($validated['status'] == 'ditolak' || $validated['status'] == 'dibatalkan') {
                $peminjaman->status_real_time = null;
            } else {
                if (isset($validated['status_real_time'])) {
                    $peminjaman->status_real_time = $validated['status_real_time'];
                }
            }
            
            if ($validated['status'] == 'ditolak' && isset($validated['alasan_penolakan'])) {
                $peminjaman->alasan_penolakan = $validated['alasan_penolakan'];
            } elseif ($validated['status'] != 'ditolak') {
                $peminjaman->alasan_penolakan = null;
            }
            
            $peminjaman->save();
            
            DB::commit();
            
            $this->logActivity(
                'UPDATE',
                'peminjaman_ruangan',
                $peminjaman->id,
                'Memperbarui data peminjaman ruangan',
                $oldData,
                $peminjaman->toArray(),
                $request
            );
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data peminjaman ruangan berhasil diperbarui'
                ]);
            }
            
            return redirect()->route('admin.jadwal-peminjaman')
                ->with('success', 'Data peminjaman ruangan berhasil diperbarui');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updateRuangan: ' . $e->getMessage());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * API untuk mendapatkan detail peminjaman ruangan
     */
    public function getDetailRuangan($id)
    {
        try {
            $peminjaman = PeminjamanRuangan::with(['user', 'ruangan'])->findOrFail($id);
            
            $statusLabels = [
                'menunggu' => 'Menunggu',
                'disetujui' => 'Disetujui',
                'ditolak' => 'Ditolak',
                'selesai' => 'Selesai',
                'dibatalkan' => 'Dibatalkan'
            ];
            
            $statusColors = [
                'menunggu' => 'yellow',
                'disetujui' => 'green',
                'ditolak' => 'red',
                'selesai' => 'blue',
                'dibatalkan' => 'gray'
            ];
            
            $data = [
                'id' => $peminjaman->id,
                'acara' => $peminjaman->acara ?? '-',
                'hari' => $peminjaman->hari ?? '-',
                'tanggal' => $peminjaman->tanggal ? date('d/m/Y', strtotime($peminjaman->tanggal)) : '-',
                'jam_mulai' => $peminjaman->jam_mulai ? substr($peminjaman->jam_mulai, 0, 5) : '-',
                'jam_selesai' => $peminjaman->jam_selesai ? substr($peminjaman->jam_selesai, 0, 5) : '-',
                'status' => $peminjaman->status ?? '-',
                'status_label' => $statusLabels[$peminjaman->status] ?? $peminjaman->status,
                'status_color' => $statusColors[$peminjaman->status] ?? 'gray',
                'jumlah_peserta' => $peminjaman->jumlah_peserta ?? 0,
                'keterangan' => $peminjaman->keterangan ?? '-',
                'catatan' => $peminjaman->catatan ?? '-',
                'alasan_penolakan' => $peminjaman->alasan_penolakan ?? '-',
                'lampiran_surat' => $peminjaman->lampiran_surat ?? null,
                'created_at' => $peminjaman->created_at ? date('d/m/Y H:i', strtotime($peminjaman->created_at)) : '-',
                'user' => [
                    'name' => $peminjaman->user->name ?? $peminjaman->nama_pengaju ?? '-',
                    'nim_nip' => $peminjaman->user->nim_nip ?? '-',
                    'email' => $peminjaman->user->email ?? '-',
                ],
                'ruangan' => [
                    'kode_ruangan' => $peminjaman->ruangan->kode_ruangan ?? '-',
                    'nama_ruangan' => $peminjaman->ruangan->nama_ruangan ?? '-',
                    'kapasitas' => $peminjaman->ruangan->kapasitas ?? '-',
                ]
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getDetailRuangan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * API untuk delete peminjaman ruangan
     */
    public function deleteRuangan($id)
    {
        try {
            DB::beginTransaction();
            
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            $acara = $peminjaman->acara;
            $deletedData = $peminjaman->toArray();
            
            if ($peminjaman->lampiran_surat && Storage::disk('public')->exists($peminjaman->lampiran_surat)) {
                Storage::disk('public')->delete($peminjaman->lampiran_surat);
            }
            
            $peminjaman->delete();
            
            DB::commit();
            
            $this->logActivity(
                'DELETE',
                'peminjaman_ruangan',
                $id,
                'Menghapus data peminjaman ruangan: ' . $acara,
                $deletedData,
                null,
                request()
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman ruangan "' . $acara . '" berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleteRuangan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus peminjaman ruangan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Export data ke CSV
     */
    public function exportExcel(Request $request)
    {
        try {
            $query = PeminjamanRuangan::with(['user', 'ruangan']);
            
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }
            
            if ($request->has('ruangan_id') && $request->ruangan_id !== 'all') {
                $query->where('ruangan_id', $request->ruangan_id);
            }
            
            if ($request->has('tanggal')) {
                $query->whereDate('tanggal', $request->tanggal);
            }
            
            $data = $query->orderBy('tanggal', 'desc')
                         ->orderBy('jam_mulai', 'desc')
                         ->get();
            
            $exportData = [];
            $exportData[] = ['LAPORAN JADWAL PEMINJAMAN RUANGAN'];
            $exportData[] = ['Dicetak pada: ' . date('d/m/Y H:i:s')];
            $exportData[] = [''];
            
            $headers = [
                'No', 'Tanggal', 'Jam', 'Ruangan', 'Acara',
                'Peminjam', 'NIM/NIP', 'Status', 'Jumlah Peserta', 'Keterangan'
            ];
            $exportData[] = $headers;
            
            $no = 1;
            foreach ($data as $item) {
                $exportData[] = [
                    $no++,
                    $this->formatDateSimple($item->tanggal),
                    $this->formatTimeSimple($item->jam_mulai) . ' - ' . $this->formatTimeSimple($item->jam_selesai),
                    ($item->ruangan->kode_ruangan ?? '-') . ' - ' . ($item->ruangan->nama_ruangan ?? '-'),
                    $item->acara,
                    $item->nama_pengaju ?? $item->user->name ?? '-',
                    $item->nim_nip ?? $item->user->nim_nip ?? '-',
                    $this->getStatusLabel($item->status),
                    $item->jumlah_peserta ?? 0,
                    $item->keterangan ?? '-'
                ];
            }
            
            $filename = 'jadwal-peminjaman-' . date('Y-m-d-H-i-s') . '.csv';
            
            return response()->streamDownload(function() use ($exportData) {
                $output = fopen('php://output', 'w');
                foreach ($exportData as $row) {
                    fputcsv($output, $row);
                }
                fclose($output);
            }, $filename);
            
        } catch (\Exception $e) {
            Log::error('Error exportExcel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export: ' . $e->getMessage());
        }
    }
    
    /**
     * Update status peminjaman
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:menunggu,disetujui,ditolak,digunakan,selesai,dibatalkan',
                'type' => 'required|in:ruangan,alat',
                'alasan' => 'required_if:status,ditolak|nullable|string'
            ]);
            
            DB::beginTransaction();
            
            if ($request->type === 'alat') {
                $peminjaman = PeminjamanAlat::findOrFail($id);
                $oldStatus = $peminjaman->status;
                $peminjaman->status = $request->status;
                
                if ($request->status === 'ditolak' && $request->filled('alasan')) {
                    $peminjaman->alasan_penolakan = $request->alasan;
                }
                
                $peminjaman->save();
                
                $this->logActivity(
                    'UPDATE_STATUS',
                    'peminjaman_alat',
                    $id,
                    'Mengubah status peminjaman alat dari ' . $oldStatus . ' menjadi ' . $request->status,
                    ['old_status' => $oldStatus],
                    ['new_status' => $request->status],
                    $request
                );
            } else {
                $peminjaman = PeminjamanRuangan::findOrFail($id);
                $oldStatus = $peminjaman->status;
                $peminjaman->status = $request->status;
                
                if ($request->status === 'ditolak' && $request->filled('alasan')) {
                    $peminjaman->alasan_penolakan = $request->alasan;
                }
                
                $peminjaman->save();
                
                $this->logActivity(
                    'UPDATE_STATUS',
                    'peminjaman_ruangan',
                    $id,
                    'Mengubah status peminjaman ruangan dari ' . $oldStatus . ' menjadi ' . $request->status,
                    ['old_status' => $oldStatus],
                    ['new_status' => $request->status],
                    $request
                );
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updateStatus: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get catatan peminjaman
     */
    public function getCatatan($id, Request $request)
    {
        try {
            $type = $request->get('type', 'ruangan');
            
            if ($type === 'alat') {
                $peminjaman = PeminjamanAlat::findOrFail($id);
                return response()->json([
                    'success' => true,
                    'data' => [
                        'catatan' => $peminjaman->catatan_admin ?? '',
                        'keterangan' => $peminjaman->keterangan ?? ''
                    ]
                ]);
            } else {
                $peminjaman = PeminjamanRuangan::findOrFail($id);
                return response()->json([
                    'success' => true,
                    'data' => [
                        'catatan' => $peminjaman->catatan ?? '',
                        'keterangan' => $peminjaman->keterangan ?? ''
                    ]
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil catatan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update catatan peminjaman
     */
    public function updateCatatan($id, Request $request)
    {
        try {
            $request->validate([
                'catatan' => 'nullable|string',
                'type' => 'required|in:ruangan,alat'
            ]);
            
            DB::beginTransaction();
            
            if ($request->type === 'alat') {
                $peminjaman = PeminjamanAlat::findOrFail($id);
                $peminjaman->catatan_admin = $request->catatan;
                $peminjaman->save();
            } else {
                $peminjaman = PeminjamanRuangan::findOrFail($id);
                $peminjaman->catatan = $request->catatan;
                $peminjaman->save();
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Catatan berhasil diperbarui'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui catatan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Delete catatan peminjaman
     */
    public function deleteCatatan($id, Request $request)
    {
        try {
            $type = $request->get('type', 'ruangan');
            
            DB::beginTransaction();
            
            if ($type === 'alat') {
                $peminjaman = PeminjamanAlat::findOrFail($id);
                $peminjaman->catatan_admin = null;
                $peminjaman->save();
            } else {
                $peminjaman = PeminjamanRuangan::findOrFail($id);
                $peminjaman->catatan = null;
                $peminjaman->save();
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Catatan berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus catatan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==================== HELPER FUNCTIONS ====================
    
    private function logActivity($action, $model, $modelId, $description, $oldData = null, $newData = null, $request = null)
    {
        try {
            $userId = Auth::id();
            $ipAddress = $request ? $request->ip() : request()->ip();
            $userAgent = $request ? $request->userAgent() : request()->userAgent();
            
            $tipe = $this->mapActionToTipe($action);
            
            $aktivitas = $action . ' - ' . $model;
            if ($modelId) {
                $aktivitas .= ' (ID: ' . $modelId . ')';
            }
            
            $fullDescription = $description;
            if ($oldData || $newData) {
                $fullDescription .= "\n\n📋 DETAIL PERUBAHAN:";
                if ($oldData) {
                    $fullDescription .= "\n• Data Lama: " . json_encode($oldData, JSON_PRETTY_PRINT);
                }
                if ($newData) {
                    $fullDescription .= "\n• Data Baru: " . json_encode($newData, JSON_PRETTY_PRINT);
                }
            }
            
            LogActivity::create([
                'user_id' => $userId,
                'tipe' => $tipe,
                'aktivitas' => $aktivitas,
                'deskripsi' => $fullDescription,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to log activity: ' . $e->getMessage());
        }
    }
    
    private function mapActionToTipe($action)
    {
        $mapping = [
            'CREATE' => 'create',
            'UPDATE' => 'update',
            'UPDATE_STATUS' => 'update',
            'DELETE' => 'delete',
            'DOWNLOAD_SURAT' => 'create',
            'VIEW' => 'login',
            'EXPORT' => 'create',
        ];
        return $mapping[$action] ?? 'update';
    }
    
    private function formatDateSimple($date)
    {
        if (empty($date)) return '-';
        try {
            return date('d/m/Y', strtotime($date));
        } catch (\Exception $e) {
            return (string) $date;
        }
    }
    
    private function formatTimeSimple($time)
    {
        if (empty($time)) return '-';
        if (is_string($time)) return substr($time, 0, 5);
        try {
            return date('H:i', strtotime($time));
        } catch (\Exception $e) {
            return (string) $time;
        }
    }
    
    private function getStatusLabel($status)
    {
        $labels = [
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'approved' => 'Disetujui',
            'digunakan' => 'Sedang Digunakan',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
        return $labels[$status] ?? $status;
    }
}