<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\PeminjamanAlat;
use App\Models\WishlistAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AlatController extends Controller
{
    /**
     * Display a listing of the alat.
     */
    public function index(Request $request)
    {
        $query = Alat::query();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter berdasarkan jumlah minimum
        if ($request->filled('jumlah_min')) {
            $query->where('jumlah_tersedia', '>=', $request->jumlah_min);
        }

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                  ->orWhere('kode_alat', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'nama_alat');
        $order = $request->get('order', 'asc');
        
        $allowedSorts = ['nama_alat', 'kode_alat', 'kategori', 'jumlah_tersedia', 'status'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('nama_alat', 'asc');
        }

        $alat = $query->paginate(12)->withQueryString();

        // ========== TAMBAHKAN INFORMASI WISHLIST ==========
        $wishlistCount = 0;
        if (Auth::check()) {
            $wishlistIds = WishlistAlat::where('user_id', Auth::id())
                ->pluck('alat_id')
                ->toArray();
            
            $wishlistCount = count($wishlistIds);
            
            foreach ($alat as $item) {
                $item->is_wishlisted = in_array($item->id, $wishlistIds);
            }
        }
        // ===============================================

        $stats = [
            'total' => Alat::count(),
            'tersedia' => Alat::where('status', 'tersedia')->where('jumlah_tersedia', '>', 0)->count(),
            'dipinjam' => Alat::where('status', 'dipinjam')->count(),
            'maintenance' => Alat::where('status', 'maintenance')->count(),
        ];

        $kategoris = Alat::select('kategori')->whereNotNull('kategori')->distinct()->pluck('kategori');

        return view('user.alat.index', compact('alat', 'stats', 'kategoris', 'wishlistCount'));
    }

    /**
     * Display the specified alat.
     */
    public function show($id)
    {
        $alat = Alat::findOrFail($id);
        
        // ========== TAMBAHKAN INFORMASI WISHLIST ==========
        if (Auth::check()) {
            $alat->is_wishlisted = WishlistAlat::where('user_id', Auth::id())
                ->where('alat_id', $id)
                ->exists();
        }
        // ===============================================
        
        $rekomendasi = Alat::where('kategori', $alat->kategori)
            ->where('id', '!=', $alat->id)
            ->where('status', 'tersedia')
            ->limit(4)
            ->get();

        return view('user.alat.show', compact('alat', 'rekomendasi'));
    }

    /**
     * Show form peminjaman alat.
     */
    public function pinjamForm($id)
    {
        $alat = Alat::findOrFail($id);
        
        if ($alat->jumlah_tersedia <= 0) {
            return redirect()->route('user.alat.show', $id)
                ->with('error', 'Maaf, stok alat sedang habis.');
        }

        return view('user.alat.pinjam', compact('alat'));
    }

    /**
     * CEK KETERSEDIAAN ALAT (AJAX)
     * Method ini untuk mengecek ketersediaan alat sebelum peminjaman
     */
    public function cekKetersediaan(Request $request)
    {
        try {
            // Validasi request
            $validator = Validator::make($request->all(), [
                'alat_id' => 'required|exists:alat,id',
                'jumlah' => 'required|integer|min:1',
                'tanggal_mulai' => 'required|date|after_or_equal:today',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'available' => false,
                    'message' => 'Data tidak valid',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Cari alat
            $alat = Alat::findOrFail($request->alat_id);
            
            // Cek status alat
            if ($alat->status !== 'tersedia') {
                return response()->json([
                    'available' => false,
                    'message' => 'Alat sedang tidak tersedia untuk dipinjam'
                ]);
            }
            
            // Cek jumlah tersedia
            if ($alat->jumlah_tersedia < $request->jumlah) {
                return response()->json([
                    'available' => false,
                    'message' => "Stok tidak mencukupi. Tersedia: {$alat->jumlah_tersedia} {$alat->satuan}"
                ]);
            }
            
            // Gabungkan tanggal dengan waktu default (00:00:00 untuk mulai, 23:59:59 untuk selesai)
            $tanggalMulai = $request->tanggal_mulai . ' 00:00:00';
            $tanggalSelesai = $request->tanggal_selesai . ' 23:59:59';
            
            // Cek peminjaman yang sudah disetujui dan bentrok dengan tanggal yang diminta
            $peminjamanBerjalan = PeminjamanAlat::where('alat_id', $alat->id)
                ->where('status', 'disetujui')
                ->where(function($query) use ($tanggalMulai, $tanggalSelesai) {
                    $query->where(function($q) use ($tanggalMulai, $tanggalSelesai) {
                        $q->where('tanggal_mulai', '<', $tanggalSelesai)
                          ->where('tanggal_selesai', '>', $tanggalMulai);
                    });
                })
                ->sum('jumlah');
            
            // Hitung sisa stok yang tersedia pada periode tersebut
            $sisaStok = $alat->jumlah_tersedia - $peminjamanBerjalan;
            
            if ($sisaStok < $request->jumlah) {
                return response()->json([
                    'available' => false,
                    'message' => "Pada periode {$request->tanggal_mulai} sampai {$request->tanggal_selesai}, stok yang tersedia hanya {$sisaStok} {$alat->satuan}"
                ]);
            }
            
            // Jika semua cek lolos
            return response()->json([
                'available' => true,
                'message' => 'Alat tersedia untuk dipinjam',
                'satuan' => $alat->satuan,
                'sisa_stok' => $sisaStok,
                'data' => [
                    'nama_alat' => $alat->nama_alat,
                    'kode_alat' => $alat->kode_alat,
                    'jumlah_dipinjam' => $request->jumlah,
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'available' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process peminjaman alat.
     */
    public function pinjam(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        // Validasi input dengan jam
        $validator = Validator::make($request->all(), [
            'jumlah' => 'required|integer|min:1|max:' . $alat->jumlah_tersedia,
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
            'keperluan' => 'required|string|min:10',
            'keterangan' => 'nullable|string|max:500'
        ], [
            'jumlah.required' => 'Jumlah pinjam wajib diisi.',
            'jumlah.max' => 'Jumlah pinjam tidak boleh melebihi stok tersedia (:max ' . $alat->satuan . ').',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh kurang dari hari ini.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah tanggal mulai.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid (contoh: 08:00).',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid (contoh: 17:00).',
            'keperluan.required' => 'Keperluan wajib diisi.',
            'keperluan.min' => 'Keperluan minimal 10 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validasi jam selesai harus setelah jam mulai
        if ($request->jam_selesai <= $request->jam_mulai) {
            return redirect()->back()
                ->with('error', 'Jam selesai harus setelah jam mulai.')
                ->withInput();
        }

        // Gabungkan tanggal dan jam menjadi datetime
        $tanggalMulai = $request->tanggal_mulai . ' ' . $request->jam_mulai . ':00';
        $tanggalSelesai = $request->tanggal_selesai . ' ' . $request->jam_selesai . ':00';
        
        $startDateTime = new \DateTime($tanggalMulai);
        $endDateTime = new \DateTime($tanggalSelesai);
        
        // Validasi minimal 15 menit dari sekarang (jika tanggal mulai hari ini)
        $now = new \DateTime();
        if ($startDateTime->format('Y-m-d') == $now->format('Y-m-d')) {
            $minStartTime = (clone $now)->modify('+15 minutes');
            if ($startDateTime < $minStartTime) {
                return redirect()->back()
                    ->with('error', 'Peminjaman harus diajukan minimal 15 menit dari sekarang untuk peminjaman hari ini.')
                    ->withInput();
            }
        }
        
        // Hitung durasi (hanya untuk validasi, tidak disimpan)
        $diff = $startDateTime->diff($endDateTime);
        $totalJam = ($diff->days * 24) + $diff->h + ($diff->i / 60);
        $totalHari = ceil($totalJam / 24);
        
        // Validasi durasi maksimal 30 hari
        if ($totalHari > 30) {
            return redirect()->back()
                ->with('error', 'Durasi peminjaman maksimal 30 hari.')
                ->withInput();
        }

        // Cek apakah user memiliki peminjaman aktif yang overlap
        $peminjamanOverlap = PeminjamanAlat::where('user_id', auth()->id())
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->where(function($query) use ($tanggalMulai, $tanggalSelesai) {
                $query->where('tanggal_mulai', '<', $tanggalSelesai)
                      ->where('tanggal_selesai', '>', $tanggalMulai);
            })
            ->exists();

        if ($peminjamanOverlap) {
            return redirect()->back()
                ->with('error', 'Anda masih memiliki peminjaman alat aktif pada periode tersebut.')
                ->withInput();
        }

        // Cek ketersediaan stok untuk periode yang diminta (validasi ulang)
        $peminjamanBerjalan = PeminjamanAlat::where('alat_id', $alat->id)
            ->where('status', 'disetujui')
            ->where(function($query) use ($tanggalMulai, $tanggalSelesai) {
                $query->where('tanggal_mulai', '<', $tanggalSelesai)
                      ->where('tanggal_selesai', '>', $tanggalMulai);
            })
            ->sum('jumlah');
        
        $sisaStok = $alat->jumlah_tersedia - $peminjamanBerjalan;
        
        if ($sisaStok < $request->jumlah) {
            return redirect()->back()
                ->with('error', "Pada periode tersebut stok tidak mencukupi. Tersedia: {$sisaStok} {$alat->satuan}")
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Generate kode peminjaman
            $kodePeminjaman = $this->generateKodePeminjaman();

            // Simpan peminjaman
            $peminjaman = PeminjamanAlat::create([
                'user_id' => auth()->id(),
                'alat_id' => $alat->id,
                'jumlah' => $request->jumlah,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'keperluan' => $request->keperluan,
                'keterangan' => $request->keterangan,
                'status' => 'menunggu',
                'kode_peminjaman' => $kodePeminjaman,
            ]);

            // Update jumlah tersedia alat
            $alat->decrement('jumlah_tersedia', $request->jumlah);
            
            // Update status alat jika jumlah tersedia habis
            if ($alat->jumlah_tersedia == 0) {
                $alat->update(['status' => 'dipinjam']);
            }
            
            // ========== HAPUS DARI WISHLIST JIKA ADA ==========
            WishlistAlat::where('user_id', auth()->id())
                ->where('alat_id', $id)
                ->delete();
            // =================================================

            DB::commit();

            return redirect()->route('user.peminjaman-alat.riwayat')
                ->with('success', 'Peminjaman alat berhasil diajukan! Kode: ' . $kodePeminjaman);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Generate kode peminjaman unik.
     */
    private function generateKodePeminjaman()
    {
        $prefix = 'ALAT';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        $kode = $prefix . '-' . $date . '-' . $random;
        
        while (PeminjamanAlat::where('kode_peminjaman', $kode)->exists()) {
            $random = strtoupper(substr(uniqid(), -6));
            $kode = $prefix . '-' . $date . '-' . $random;
        }
        
        return $kode;
    }

    /**
     * Display riwayat peminjaman alat user.
     */
    public function riwayat(Request $request)
    {
        $query = PeminjamanAlat::with('alat')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        // Statistik
        $stats = [
            'total' => PeminjamanAlat::where('user_id', auth()->id())->count(),
            'menunggu' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'disetujui')->count(),
            'dipinjam' => PeminjamanAlat::where('user_id', auth()->id())
                ->where('status', 'disetujui')
                ->where('tanggal_mulai', '<=', now())
                ->where('tanggal_selesai', '>=', now())
                ->count(),
            'selesai' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'selesai')->count(),
            'ditolak' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'ditolak')->count(),
            'dibatalkan' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'dibatalkan')->count(),
        ];

        return view('user.riwayat-alat', compact('peminjaman', 'stats'));
    }
}