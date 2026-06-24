<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanAlat;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PeminjamanAlatController extends Controller
{
    /**
     * Display a listing of peminjaman alat.
     */
    public function index(Request $request)
    {
        $query = PeminjamanAlat::with(['user', 'alat'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                })->orWhere('keperluan', 'like', "%{$search}%")
                  ->orWhereHas('alat', function($alatQuery) use ($search) {
                      $alatQuery->where('nama_alat', 'like', "%{$search}%")
                          ->orWhere('kode_alat', 'like', "%{$search}%");
                  });
            });
        }

        $peminjaman = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => PeminjamanAlat::count(),
            'menunggu' => PeminjamanAlat::where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanAlat::where('status', 'disetujui')->count(),
            'dipinjam' => PeminjamanAlat::where('status', 'disetujui')
                ->where('tanggal_mulai', '<=', now())
                ->where('tanggal_selesai', '>=', now())
                ->count(),
            'selesai' => PeminjamanAlat::where('status', 'selesai')->count(),
            'ditolak' => PeminjamanAlat::where('status', 'ditolak')->count(),
            'dibatalkan' => PeminjamanAlat::where('status', 'dibatalkan')->count(),
        ];

        return view('admin.peminjaman-alat.index', compact('peminjaman', 'stats'));
    }

    /**
     * Get data for AJAX datatable.
     */
    public function getData(Request $request)
    {
        try {
            $query = PeminjamanAlat::with(['user', 'alat'])
                ->orderBy('created_at', 'desc');

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->whereHas('user', function($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    })->orWhere('keperluan', 'like', "%{$search}%")
                      ->orWhereHas('alat', function($alatQuery) use ($search) {
                          $alatQuery->where('nama_alat', 'like', "%{$search}%")
                              ->orWhere('kode_alat', 'like', "%{$search}%");
                      });
                });
            }

            if ($request->filled('alat_id')) {
                $query->where('alat_id', $request->alat_id);
            }

            $perPage = $request->get('per_page', 10);
            $peminjaman = $query->paginate($perPage);

            $stats = [
                'total' => PeminjamanAlat::count(),
                'menunggu' => PeminjamanAlat::where('status', 'menunggu')->count(),
                'disetujui' => PeminjamanAlat::where('status', 'disetujui')->count(),
                'dipinjam' => PeminjamanAlat::where('status', 'disetujui')
                    ->where('tanggal_mulai', '<=', now())
                    ->where('tanggal_selesai', '>=', now())
                    ->count(),
                'selesai' => PeminjamanAlat::where('status', 'selesai')->count(),
                'ditolak' => PeminjamanAlat::where('status', 'ditolak')->count(),
                'dibatalkan' => PeminjamanAlat::where('status', 'dibatalkan')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $peminjaman->items(),
                'current_page' => $peminjaman->currentPage(),
                'last_page' => $peminjaman->lastPage(),
                'per_page' => $peminjaman->perPage(),
                'total' => $peminjaman->total(),
                'prev_page_url' => $peminjaman->previousPageUrl(),
                'next_page_url' => $peminjaman->nextPageUrl(),
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get detail peminjaman alat for AJAX.
     */
    public function getDetail($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $peminjaman
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Get data peminjaman alat for editing via AJAX.
     */
    public function editData($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->find($id);
            
            if (!$peminjaman) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data peminjaman alat tidak ditemukan'
                ], 404);
            }
            
            // Ambil daftar alat - TANPA stok
            $alatOptions = Alat::orderBy('kode_alat')->get(['id', 'kode_alat', 'nama_alat', 'kondisi']);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $peminjaman->id,
                    'kegiatan' => $peminjaman->keperluan ?? '',
                    'keperluan' => $peminjaman->keperluan ?? '',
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
                    'user_id' => $peminjaman->user_id,
                    'username' => $peminjaman->user->username ?? '',
                    'user_name' => $peminjaman->user->name ?? ''
                ],
                'alatOptions' => $alatOptions
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified peminjaman alat.
     */
    public function edit($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
            $alatList = Alat::orderBy('nama_alat')->get();
            $users = User::orderBy('name')->get();
            
            return view('admin.peminjaman-alat.edit', compact('peminjaman', 'alatList', 'users'));
        } catch (\Exception $e) {
            return redirect()->route('admin.peminjaman-alat.index')
                ->with('error', 'Data peminjaman alat tidak ditemukan');
        }
    }

    /**
     * Update the specified peminjaman alat.
     */
    public function update(Request $request, $id)
    {
        // Validasi dengan Validator manual
        $validator = Validator::make($request->all(), [
            'kegiatan' => 'nullable|string|max:255',
            'keperluan' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
            'alat_id' => 'required|exists:alat,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:menunggu,disetujui,ditolak,dibatalkan,selesai',
            'keterangan' => 'nullable|string',
            'catatan_admin' => 'nullable|string',
            'alasan_penolakan' => 'required_if:status,ditolak|nullable|string|max:500'
        ], [
            'user_id.required' => 'Peminjam harus dipilih',
            'user_id.exists' => 'Peminjam yang dipilih tidak valid',
            'alat_id.required' => 'Alat harus dipilih',
            'alat_id.exists' => 'Alat yang dipilih tidak valid',
            'jumlah.required' => 'Jumlah alat harus diisi',
            'jumlah.integer' => 'Jumlah alat harus berupa angka',
            'jumlah.min' => 'Jumlah alat minimal 1',
            'tanggal_mulai.required' => 'Tanggal pinjam harus diisi',
            'tanggal_mulai.date' => 'Format tanggal pinjam tidak valid',
            'tanggal_selesai.required' => 'Tanggal kembali harus diisi',
            'tanggal_selesai.date' => 'Format tanggal kembali tidak valid',
            'tanggal_selesai.after_or_equal' => 'Tanggal kembali harus setelah atau sama dengan tanggal pinjam',
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status yang dipilih tidak valid',
            'alasan_penolakan.required_if' => 'Alasan penolakan harus diisi ketika status ditolak',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter'
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menyimpan data. Silakan periksa kembali form Anda.');
        }

        try {
            DB::beginTransaction();
            
            $peminjaman = PeminjamanAlat::findOrFail($id);
            
            // Ambil nilai dari request
            $keperluan = $request->kegiatan ?? $request->keperluan ?? $peminjaman->keperluan;
            $tanggalMulai = $request->tanggal_mulai;
            $tanggalSelesai = $request->tanggal_selesai;
            
            // Update data (TANPA manipulasi stok)
            $peminjaman->user_id = $request->user_id;
            $peminjaman->keperluan = $keperluan;
            $peminjaman->keterangan = $request->keterangan;
            $peminjaman->catatan_admin = $request->catatan_admin;
            $peminjaman->alat_id = $request->alat_id;
            $peminjaman->jumlah = $request->jumlah;
            $peminjaman->tanggal_mulai = $tanggalMulai;
            $peminjaman->tanggal_selesai = $tanggalSelesai;
            $peminjaman->status = $request->status;
            
            // Handle alasan penolakan
            if ($request->status == 'ditolak') {
                $peminjaman->alasan_penolakan = $request->alasan_penolakan;
            } else {
                $peminjaman->alasan_penolakan = null;
            }
            
            $peminjaman->save();
            
            DB::commit();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data peminjaman alat berhasil diperbarui',
                    'data' => $peminjaman->fresh(['user', 'alat'])
                ]);
            }
            
            return redirect()->route('admin.peminjaman-alat.index')
                ->with('success', 'Data peminjaman alat berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            $errorMessage = $e->getMessage();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $errorMessage
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $errorMessage);
        }
    }

    /**
     * Update status only (quick action)
     */
    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:menunggu,disetujui,ditolak,selesai,dibatalkan',
            'alasan_penolakan' => 'required_if:status,ditolak|nullable|string|max:500',
            'catatan_admin' => 'nullable|string|max:500'
        ], [
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status yang dipilih tidak valid',
            'alasan_penolakan.required_if' => 'Alasan penolakan harus diisi',
            'catatan_admin.max' => 'Catatan maksimal 500 karakter'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            DB::beginTransaction();
            
            $peminjaman = PeminjamanAlat::findOrFail($id);
            
            // Update status
            $peminjaman->status = $request->status;
            
            if ($request->filled('catatan_admin')) {
                $peminjaman->catatan_admin = $request->catatan_admin;
            }
            
            if ($request->status == 'ditolak' && $request->filled('alasan_penolakan')) {
                $peminjaman->alasan_penolakan = $request->alasan_penolakan;
            }
            
            $peminjaman->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Status peminjaman berhasil diperbarui',
                'status' => $request->status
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
     * Display the specified peminjaman alat.
     */
    public function show($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['user', 'alat'])->findOrFail($id);
            
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $peminjaman
                ]);
            }
            
            return view('admin.peminjaman-alat.show', compact('peminjaman'));
        } catch (\Exception $e) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }
            return redirect()->route('admin.peminjaman-alat.index')
                ->with('error', 'Data tidak ditemukan');
        }
    }

    /**
     * Approve peminjaman alat.
     */
    public function approve($id)
    {
        try {
            $peminjaman = PeminjamanAlat::findOrFail($id);
            
            if ($peminjaman->status !== 'menunggu') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status menunggu yang dapat disetujui'
                ], 400);
            }
            
            $peminjaman->status = 'disetujui';
            $peminjaman->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman alat berhasil disetujui'
            ]);
            
        } catch (\Exception $e) {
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
        $validator = Validator::make($request->all(), [
            'alasan' => 'required|string|min:5|max:500'
        ], [
            'alasan.required' => 'Alasan penolakan harus diisi',
            'alasan.min' => 'Alasan penolakan minimal 5 karakter',
            'alasan.max' => 'Alasan penolakan maksimal 500 karakter'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $peminjaman = PeminjamanAlat::findOrFail($id);
            
            if ($peminjaman->status !== 'menunggu') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman dengan status menunggu yang dapat ditolak'
                ], 400);
            }
            
            $peminjaman->status = 'ditolak';
            $peminjaman->alasan_penolakan = $request->alasan;
            $peminjaman->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman alat berhasil ditolak'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark peminjaman as returned (selesai).
     */
    public function returnAlat(Request $request, $id)
    {
        try {
            $peminjaman = PeminjamanAlat::findOrFail($id);
            
            if ($peminjaman->status !== 'disetujui') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman yang disetujui yang dapat dikembalikan'
                ], 400);
            }
            
            $peminjaman->status = 'selesai';
            $peminjaman->tanggal_pengembalian = now();
            
            if ($request->filled('kondisi_pengembalian')) {
                $peminjaman->kondisi_pengembalian = $request->kondisi_pengembalian;
            }
            
            if ($request->filled('catatan_admin')) {
                $peminjaman->catatan_admin = $request->catatan_admin;
            }
            
            $peminjaman->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Alat berhasil dikembalikan'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete peminjaman alat.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $peminjaman = PeminjamanAlat::findOrFail($id);
            $keperluan = $peminjaman->keperluan;
            
            $peminjaman->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Peminjaman alat "' . $keperluan . '" berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus peminjaman alat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export peminjaman data to Excel/PDF.
     */
    public function export(Request $request)
    {
        try {
            $query = PeminjamanAlat::with(['user', 'alat']);
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            if ($request->filled('start_date')) {
                $query->whereDate('tanggal_mulai', '>=', $request->start_date);
            }
            
            if ($request->filled('end_date')) {
                $query->whereDate('tanggal_selesai', '<=', $request->end_date);
            }
            
            $peminjaman = $query->orderBy('created_at', 'desc')->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diekspor',
                'total' => $peminjaman->count()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat ekspor: ' . $e->getMessage()
            ], 500);
        }
    }
}