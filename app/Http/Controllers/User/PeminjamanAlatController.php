<?php
// app/Http/Controllers/User/PeminjamanAlatController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanAlat;
use App\Models\Alat;
use App\Models\User;
use App\Models\WishlistAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PeminjamanAlatController extends Controller
{
    /**
     * Konversi datetime dari UTC ke WIB (Asia/Jakarta)
     */
    private function convertToWIB($datetime)
    {
        if (empty($datetime)) return null;
        try {
            return Carbon::parse($datetime)->setTimezone('Asia/Jakarta');
        } catch (\Exception $e) {
            return $datetime;
        }
    }

    /**
     * Konversi datetime dari WIB ke UTC untuk penyimpanan
     */
    private function convertToUTC($datetime)
    {
        if (empty($datetime)) return null;
        try {
            return Carbon::parse($datetime, 'Asia/Jakarta')->setTimezone('UTC');
        } catch (\Exception $e) {
            return $datetime;
        }
    }

    /**
     * Format datetime ke tampilan WIB
     */
    private function formatWIB($datetime, $format = 'd/m/Y H:i')
    {
        if (empty($datetime)) return '-';
        try {
            return Carbon::parse($datetime)->setTimezone('Asia/Jakarta')->format($format);
        } catch (\Exception $e) {
            return $datetime;
        }
    }

    /**
     * Get status label, color, and icon
     */
    private function getStatusInfo($status)
    {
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
            'selesai' => 'purple',
            'dibatalkan' => 'gray'
        ];

        $statusIcons = [
            'menunggu' => 'clock',
            'disetujui' => 'check-circle',
            'approved' => 'check-circle',
            'digunakan' => 'play-circle',
            'ditolak' => 'times-circle',
            'selesai' => 'flag-checkered',
            'dibatalkan' => 'ban'
        ];

        return [
            'label' => $statusLabels[$status] ?? ucfirst($status),
            'color' => $statusColors[$status] ?? 'gray',
            'icon' => $statusIcons[$status] ?? 'info-circle'
        ];
    }

    /**
     * Display riwayat peminjaman alat.
     */
    public function riwayat(Request $request)
    {
        $query = PeminjamanAlat::with('alat')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori')) {
            $query->whereHas('alat', function($q) use ($request) {
                $q->where('kategori', $request->kategori);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_peminjaman', 'like', "%{$search}%")
                  ->orWhere('keperluan', 'like', "%{$search}%")
                  ->orWhereHas('alat', function($sub) use ($search) {
                      $sub->where('nama_alat', 'like', "%{$search}%")
                          ->orWhere('kode_alat', 'like', "%{$search}%")
                          ->orWhere('merk', 'like', "%{$search}%");
                  });
            });
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => PeminjamanAlat::where('user_id', auth()->id())->count(),
            'menunggu' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanAlat::where('user_id', auth()->id())->whereIn('status', ['disetujui', 'approved'])->count(),
            'digunakan' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'digunakan')->count(),
            'ditolak' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'ditolak')->count(),
            'selesai' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'selesai')->count(),
            'dibatalkan' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'dibatalkan')->count(),
        ];

        $kategoriList = Alat::select('kategori')->whereNotNull('kategori')->distinct()->pluck('kategori')->toArray();

        return view('user.riwayat', compact('peminjaman', 'stats', 'kategoriList'));
    }

    /**
     * Get data for AJAX (DataTable) - DIPERBAIKI agar tanggal tampil
     */
    public function getData(Request $request)
    {
        $query = PeminjamanAlat::with('alat')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori')) {
            $query->whereHas('alat', function($q) use ($request) {
                $q->where('kategori', $request->kategori);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_peminjaman', 'like', "%{$search}%")
                  ->orWhere('keperluan', 'like', "%{$search}%")
                  ->orWhereHas('alat', function($sub) use ($search) {
                      $sub->where('nama_alat', 'like', "%{$search}%")
                          ->orWhere('kode_alat', 'like', "%{$search}%")
                          ->orWhere('merk', 'like', "%{$search}%");
                  });
            });
        }

        $peminjaman = $query->paginate(10);
        $items = $peminjaman->items();
        $convertedItems = [];
        
        foreach ($items as $item) {
            $statusInfo = $this->getStatusInfo($item->status);
            $convertedItem = $item->toArray();
            $convertedItem['status_label'] = $statusInfo['label'];
            $convertedItem['status_color'] = $statusInfo['color'];
            $convertedItem['status_icon'] = $statusInfo['icon'];
            
            // PERBAIKAN: Format tanggal dengan benar
            if ($item->tanggal_mulai) {
                $wibDate = $this->convertToWIB($item->tanggal_mulai);
                $convertedItem['tanggal_mulai_display'] = $wibDate ? $wibDate->format('d/m/Y') : '-';
                $convertedItem['tanggal_mulai_datetime'] = $wibDate ? $wibDate->format('Y-m-d H:i:s') : null;
                $convertedItem['jam_mulai'] = $wibDate ? $wibDate->format('H:i') : '';
                $convertedItem['tanggal_mulai_full'] = $wibDate ? $wibDate->format('d/m/Y H:i') : '-';
            } else {
                $convertedItem['tanggal_mulai_display'] = '-';
                $convertedItem['jam_mulai'] = '';
                $convertedItem['tanggal_mulai_full'] = '-';
            }
            
            if ($item->tanggal_selesai) {
                $wibDate = $this->convertToWIB($item->tanggal_selesai);
                $convertedItem['tanggal_selesai_display'] = $wibDate ? $wibDate->format('d/m/Y') : '-';
                $convertedItem['tanggal_selesai_datetime'] = $wibDate ? $wibDate->format('Y-m-d H:i:s') : null;
                $convertedItem['jam_selesai'] = $wibDate ? $wibDate->format('H:i') : '';
                $convertedItem['tanggal_selesai_full'] = $wibDate ? $wibDate->format('d/m/Y H:i') : '-';
            } else {
                $convertedItem['tanggal_selesai_display'] = '-';
                $convertedItem['jam_selesai'] = '';
                $convertedItem['tanggal_selesai_full'] = '-';
            }
            
            // Format range tanggal untuk ditampilkan di tabel
            $convertedItem['tanggal_range'] = $convertedItem['tanggal_mulai_display'];
            if ($convertedItem['tanggal_mulai_display'] != $convertedItem['tanggal_selesai_display']) {
                $convertedItem['tanggal_range'] .= ' - ' . $convertedItem['tanggal_selesai_display'];
            }
            
            if ($item->created_at) {
                $convertedItem['created_at'] = $this->formatWIB($item->created_at, 'd/m/Y H:i');
            }
            if ($item->dibatalkan_pada) {
                $convertedItem['dibatalkan_pada'] = $this->formatWIB($item->dibatalkan_pada, 'd/m/Y H:i');
            }
            
            // Tambahkan data alat
            $convertedItem['alat'] = [
                'kode_alat' => $item->alat->kode_alat ?? '-',
                'nama_alat' => $item->alat->nama_alat ?? '-',
                'satuan' => $item->alat->satuan ?? 'unit',
                'merk' => $item->alat->merk ?? '-',
                'kategori' => $item->alat->kategori ?? '-'
            ];
            
            $convertedItem['lampiran_surat'] = $item->lampiran_surat;
            
            $convertedItems[] = $convertedItem;
        }

        $stats = [
            'total' => PeminjamanAlat::where('user_id', auth()->id())->count(),
            'menunggu' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanAlat::where('user_id', auth()->id())->whereIn('status', ['disetujui', 'approved'])->count(),
            'digunakan' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'digunakan')->count(),
            'ditolak' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'ditolak')->count(),
            'selesai' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'selesai')->count(),
            'dibatalkan' => PeminjamanAlat::where('user_id', auth()->id())->where('status', 'dibatalkan')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $convertedItems,
            'current_page' => $peminjaman->currentPage(),
            'last_page' => $peminjaman->lastPage(),
            'per_page' => $peminjaman->perPage(),
            'total' => $peminjaman->total(),
            'prev_page_url' => $peminjaman->previousPageUrl(),
            'next_page_url' => $peminjaman->nextPageUrl(),
            'stats' => $stats
        ]);
    }

    /**
     * Get detail peminjaman alat - DIPERBAIKI agar tanggal tampil
     */
    public function getDetail($id)
    {
        try {
            $peminjaman = PeminjamanAlat::with(['alat'])
                ->where('user_id', auth()->id())
                ->findOrFail($id);

            $statusInfo = $this->getStatusInfo($peminjaman->status);
            
            // Format tanggal dengan benar
            $tanggalMulai = $this->convertToWIB($peminjaman->tanggal_mulai);
            $tanggalSelesai = $this->convertToWIB($peminjaman->tanggal_selesai);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $peminjaman->id,
                    'kode_peminjaman' => $peminjaman->kode_peminjaman,
                    'user_id' => $peminjaman->user_id,
                    'username' => $peminjaman->username,
                    'alat_id' => $peminjaman->alat_id,
                    'jumlah' => $peminjaman->jumlah,
                    // PERBAIKAN: Format tanggal lengkap dengan hari, tanggal, jam
                    'tanggal_mulai' => $tanggalMulai ? $tanggalMulai->translatedFormat('l, d F Y') : '-',
                    'tanggal_selesai' => $tanggalSelesai ? $tanggalSelesai->translatedFormat('l, d F Y') : '-',
                    'tanggal_mulai_display' => $this->formatWIB($peminjaman->tanggal_mulai, 'd F Y H:i'),
                    'tanggal_selesai_display' => $this->formatWIB($peminjaman->tanggal_selesai, 'd F Y H:i'),
                    'jam_mulai' => $tanggalMulai ? $tanggalMulai->format('H:i') : '-',
                    'jam_selesai' => $tanggalSelesai ? $tanggalSelesai->format('H:i') : '-',
                    'keperluan' => $peminjaman->keperluan,
                    'keterangan' => $peminjaman->keterangan,
                    'lampiran_surat' => $peminjaman->lampiran_surat,
                    'status' => $peminjaman->status,
                    'status_label' => $statusInfo['label'],
                    'status_color' => $statusInfo['color'],
                    'alasan_penolakan' => $peminjaman->alasan_penolakan,
                    'alasan_pembatalan' => $peminjaman->alasan_pembatalan,
                    'created_at' => $this->formatWIB($peminjaman->created_at, 'd/m/Y H:i'),
                    // Informasi alat
                    'alat' => [
                        'kode_alat' => $peminjaman->alat->kode_alat ?? '-',
                        'nama_alat' => $peminjaman->alat->nama_alat ?? '-',
                        'merk' => $peminjaman->alat->merk ?? '-',
                        'satuan' => $peminjaman->alat->satuan ?? 'unit',
                        'kategori' => $peminjaman->alat->kategori ?? '-',
                        'jumlah_tersedia' => $peminjaman->alat->jumlah_tersedia ?? 0
                    ]
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel peminjaman alat dengan alasan.
     */
    public function cancel(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alasan_pembatalan' => 'required|string|min:5|max:1000',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $peminjaman = PeminjamanAlat::where('user_id', auth()->id())
                ->whereIn('status', ['menunggu', 'disetujui', 'digunakan'])
                ->findOrFail($id);

            $tanggalMulaiWIB = $this->convertToWIB($peminjaman->tanggal_mulai);
            $nowWIB = Carbon::now('Asia/Jakarta');
            
            if ($tanggalMulaiWIB && $tanggalMulaiWIB < $nowWIB && $peminjaman->status != 'digunakan') {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Peminjaman sudah dimulai, tidak dapat dibatalkan.'
                    ], 400);
                }
                return redirect()->back()->with('error', 'Peminjaman sudah dimulai, tidak dapat dibatalkan.');
            }

            $peminjaman->update([
                'status' => 'dibatalkan',
                'alasan_pembatalan' => $request->alasan_pembatalan,
                'dibatalkan_oleh' => auth()->id(),
                'dibatalkan_pada' => Carbon::now('Asia/Jakarta'),
            ]);

            $alat = $peminjaman->alat;
            if ($alat) {
                $alat->increment('jumlah_tersedia', $peminjaman->jumlah);
                if ($alat->status == 'dipinjam' && $alat->jumlah_tersedia > 0) {
                    $alat->update(['status' => 'tersedia']);
                }
            }

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Peminjaman alat berhasil dibatalkan.'
                ]);
            }

            return redirect()->back()->with('success', 'Peminjaman alat berhasil dibatalkan.');
            
        } catch (\Exception $e) {
            DB::rollBack();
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
     * Get peminjaman yang akan datang untuk notifikasi.
     */
    public function getUpcoming()
    {
        $nowWIB = Carbon::now('Asia/Jakarta');
        $nowUTC = $nowWIB->copy()->setTimezone('UTC');
        
        $upcoming = PeminjamanAlat::with('alat')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['disetujui', 'approved', 'digunakan'])
            ->where('tanggal_mulai', '>=', $nowUTC->format('Y-m-d'))
            ->where('tanggal_mulai', '<=', $nowUTC->copy()->addDays(3)->format('Y-m-d'))
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $upcoming->map(function($item) {
                $statusInfo = $this->getStatusInfo($item->status);
                return [
                    'id' => $item->id,
                    'kode_peminjaman' => $item->kode_peminjaman,
                    'alat' => $item->alat,
                    'jumlah' => $item->jumlah,
                    'status_label' => $statusInfo['label'],
                    'tanggal_mulai' => $this->formatWIB($item->tanggal_mulai, 'd/m/Y H:i'),
                    'tanggal_selesai' => $this->formatWIB($item->tanggal_selesai, 'd/m/Y H:i'),
                ];
            })
        ]);
    }

    /**
     * Menampilkan form peminjaman alat (single atau multi)
     */
    public function create(Request $request)
    {
        // HAPUS SESSION MULTI DI AWAL
        session()->forget('multi_pinjam_alat_items');
        
        $alatList = collect();
        $isMultiMode = false;
        
        // CEK PARAMETER URL UNTUK MULTI PINJAM
        if ($request->has('multi') && $request->has('ids')) {
            $ids = explode(',', $request->ids);
            $ids = array_map('intval', $ids);
            $alatList = Alat::whereIn('id', $ids)->get();
            $isMultiMode = $alatList->count() > 1;
            
            // Simpan ke session TEMPORARY untuk store method
            if ($isMultiMode) {
                session(['multi_pinjam_alat_items' => $ids]);
            }
        }
        
        // Ambil parameter dari URL (single)
        $alatId = $request->get('alat');
        $jumlah = $request->get('jumlah');
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalSelesai = $request->get('tanggal_selesai');
        
        // Ambil alat yang dipilih untuk mode single
        $selectedAlat = null;
        if ($alatId && !$isMultiMode) {
            $selectedAlat = Alat::find($alatId);
        }
        
        $user = Auth::user();
        $isDataLengkap = $user->nis_nip && $user->no_telepon && $user->jenis_pengaju;
        
        // Waktu sekarang untuk validasi minimal 15 menit
        $now = now();
        $minDateTime = $now->copy()->addMinutes(15);
        
        return view('user.alat.pinjam', compact(
            'alatList',
            'selectedAlat',
            'user',
            'isDataLengkap',
            'isMultiMode',
            'jumlah',
            'tanggalMulai',
            'tanggalSelesai',
            'minDateTime'
        ));
    }

    /**
     * Menyimpan peminjaman (single atau multi)
     */
    public function store(Request $request)
    {
        $isMultiMode = session()->has('multi_pinjam_alat_items') && count(session('multi_pinjam_alat_items')) > 1;
        
        if ($isMultiMode) {
            $result = $this->storeMulti($request);
        } else {
            $result = $this->storeSingle($request);
        }
        
        // Hapus session setelah proses selesai
        session()->forget('multi_pinjam_alat_items');
        
        return $result;
    }

    /**
     * 🔥 PERBAIKAN: Menyimpan peminjaman single alat
     * Sekarang hanya mengecek overlap untuk ALAT YANG SAMA, bukan semua peminjaman
     */
    private function storeSingle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alat_id' => 'required|exists:alat,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keperluan' => 'required|string|min:10',
            'keterangan' => 'nullable|string|max:500',
            'lampiran_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:2048'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        $alat = Alat::findOrFail($request->alat_id);
        
        // Validasi jumlah
        if ($request->jumlah > $alat->jumlah_tersedia) {
            return redirect()->back()
                ->with('error', 'Jumlah pinjam melebihi stok tersedia (Maksimal ' . $alat->jumlah_tersedia . ' ' . $alat->satuan . ')')
                ->withInput();
        }
        
        // Validasi minimal 15 menit untuk tanggal hari ini
        $selectedDateTime = Carbon::parse($request->tanggal_mulai . ' ' . $request->jam_mulai);
        $now = Carbon::now();
        
        if ($selectedDateTime->isToday() && $selectedDateTime->diffInMinutes($now) < 15) {
            return redirect()->back()
                ->with('error', 'Peminjaman harus diajukan minimal 15 menit sebelum waktu mulai untuk hari ini.')
                ->withInput();
        }
        
        // Hitung durasi
        $startDateTime = Carbon::parse($request->tanggal_mulai . ' ' . $request->jam_mulai);
        $endDateTime = Carbon::parse($request->tanggal_selesai . ' ' . $request->jam_selesai);
        $totalHari = ceil($startDateTime->diffInHours($endDateTime) / 24);
        
        if ($totalHari > 30) {
            return redirect()->back()
                ->with('error', 'Durasi peminjaman maksimal 30 hari.')
                ->withInput();
        }
        
        // 🔥 PERBAIKAN: Cek overlap hanya untuk ALAT YANG SAMA
        // BUKAN untuk semua peminjaman user
        $peminjamanOverlap = PeminjamanAlat::where('user_id', auth()->id())
            ->where('alat_id', $request->alat_id) // 🔥 HANYA ALAT YANG SAMA
            ->whereIn('status', ['menunggu', 'disetujui', 'approved', 'digunakan'])
            ->where(function($query) use ($startDateTime, $endDateTime) {
                $query->where('tanggal_mulai', '<', $endDateTime)
                      ->where('tanggal_selesai', '>', $startDateTime);
            })
            ->exists();
        
        if ($peminjamanOverlap) {
            return redirect()->back()
                ->with('error', 'Alat "' . $alat->nama_alat . '" sudah Anda pinjam pada periode tersebut. Silakan pilih tanggal/jam lain.')
                ->withInput();
        }
        
        // Upload lampiran surat
        $lampiranPath = null;
        if ($request->hasFile('lampiran_surat')) {
            $file = $request->file('lampiran_surat');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $lampiranPath = $file->storeAs('lampiran_peminjaman_alat', $fileName, 'public');
        }
        
        try {
            DB::beginTransaction();
            
            $kodePeminjaman = $this->generateKodePeminjaman();
            
            PeminjamanAlat::create([
                'user_id' => auth()->id(),
                'username' => auth()->user()->username,
                'alat_id' => $request->alat_id,
                'jumlah' => $request->jumlah,
                'tanggal_mulai' => $startDateTime,
                'tanggal_selesai' => $endDateTime,
                'durasi' => $totalHari,
                'keperluan' => $request->keperluan,
                'keterangan' => $request->keterangan,
                'lampiran_surat' => $lampiranPath,
                'status' => 'menunggu',
                'kode_peminjaman' => $kodePeminjaman,
            ]);
            
            $alat->decrement('jumlah_tersedia', $request->jumlah);
            
            if ($alat->jumlah_tersedia == 0) {
                $alat->update(['status' => 'dipinjam']);
            }
            
            // Hapus dari wishlist jika ada
            WishlistAlat::where('user_id', auth()->id())
                ->where('alat_id', $request->alat_id)
                ->delete();
            
            DB::commit();
            
            return redirect()->route('user.peminjaman-alat.riwayat')
                ->with('success', 'Peminjaman alat berhasil diajukan! Kode: ' . $kodePeminjaman);
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($lampiranPath && Storage::disk('public')->exists($lampiranPath)) {
                Storage::disk('public')->delete($lampiranPath);
            }
            
            Log::error('Store peminjaman error: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * 🔥 PERBAIKAN: Menyimpan peminjaman multi alat
     */
    private function storeMulti(Request $request)
    {
        // Ambil dari session
        $alatIds = session('multi_pinjam_alat_items', []);
        
        if (empty($alatIds)) {
            return redirect()->back()
                ->with('error', 'Tidak ada alat yang dipilih untuk dipinjam');
        }
        
        $validator = Validator::make($request->all(), [
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'jumlah' => 'required|array',
            'jumlah.*' => 'integer|min:1',
            'keperluan' => 'required|array',
            'keperluan.*' => 'string|min:10',
            'keterangan' => 'nullable|array',
            'lampiran_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:2048'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        // Validasi minimal 15 menit untuk tanggal hari ini
        $selectedDateTime = Carbon::parse($request->tanggal_mulai . ' ' . $request->jam_mulai);
        $now = Carbon::now();
        
        if ($selectedDateTime->isToday() && $selectedDateTime->diffInMinutes($now) < 15) {
            return redirect()->back()
                ->with('error', 'Peminjaman harus diajukan minimal 15 menit sebelum waktu mulai untuk hari ini.')
                ->withInput();
        }
        
        // Hitung durasi
        $startDateTime = Carbon::parse($request->tanggal_mulai . ' ' . $request->jam_mulai);
        $endDateTime = Carbon::parse($request->tanggal_selesai . ' ' . $request->jam_selesai);
        $totalHari = ceil($startDateTime->diffInHours($endDateTime) / 24);
        
        if ($totalHari > 30) {
            return redirect()->back()
                ->with('error', 'Durasi peminjaman maksimal 30 hari.')
                ->withInput();
        }
        
        // Upload lampiran surat
        $lampiranPath = null;
        if ($request->hasFile('lampiran_surat')) {
            $file = $request->file('lampiran_surat');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $lampiranPath = $file->storeAs('lampiran_peminjaman_alat', $fileName, 'public');
        }
        
        try {
            DB::beginTransaction();
            
            $user = Auth::user();
            $tanggalMulai = $startDateTime;
            $tanggalSelesai = $endDateTime;
            $jumlahArray = $request->jumlah;
            $keperluanArray = $request->keperluan;
            $keteranganArray = $request->keterangan ?? [];
            
            $successCount = 0;
            $failedItems = [];
            
            foreach ($alatIds as $index => $alatId) {
                $alat = Alat::find($alatId);
                
                if (!$alat) {
                    $failedItems[] = ['alat' => 'Tidak ditemukan', 'reason' => 'Alat tidak ditemukan'];
                    continue;
                }
                
                $jumlah = $jumlahArray[$index] ?? 1;
                
                // Cek stok
                if ($jumlah > $alat->jumlah_tersedia) {
                    $failedItems[] = [
                        'alat' => $alat->nama_alat,
                        'reason' => "Jumlah ($jumlah) melebihi stok tersedia ({$alat->jumlah_tersedia} {$alat->satuan})"
                    ];
                    continue;
                }
                
                // 🔥 PERBAIKAN: Cek overlap untuk ALAT YANG SAMA
                $overlap = PeminjamanAlat::where('user_id', $user->id)
                    ->where('alat_id', $alatId) // 🔥 HANYA ALAT YANG SAMA
                    ->whereIn('status', ['menunggu', 'disetujui', 'approved', 'digunakan'])
                    ->where(function($query) use ($tanggalMulai, $tanggalSelesai) {
                        $query->where('tanggal_mulai', '<', $tanggalSelesai)
                              ->where('tanggal_selesai', '>', $tanggalMulai);
                    })
                    ->exists();
                
                if ($overlap) {
                    $failedItems[] = [
                        'alat' => $alat->nama_alat,
                        'reason' => 'Alat ini sudah Anda pinjam pada periode tersebut'
                    ];
                    continue;
                }
                
                // Buat peminjaman
                $kodePeminjaman = $this->generateKodePeminjaman();
                
                PeminjamanAlat::create([
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'alat_id' => $alatId,
                    'jumlah' => $jumlah,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    'durasi' => $totalHari,
                    'keperluan' => $keperluanArray[$index] ?? 'Peminjaman Alat',
                    'keterangan' => $keteranganArray[$index] ?? null,
                    'lampiran_surat' => $lampiranPath,
                    'status' => 'menunggu',
                    'kode_peminjaman' => $kodePeminjaman,
                ]);
                
                // Update stok
                $alat->decrement('jumlah_tersedia', $jumlah);
                if ($alat->jumlah_tersedia == 0) {
                    $alat->update(['status' => 'dipinjam']);
                }
                
                // Hapus dari wishlist
                WishlistAlat::where('user_id', $user->id)
                    ->where('alat_id', $alatId)
                    ->delete();
                
                $successCount++;
            }
            
            DB::commit();
            
            // Hapus session setelah sukses
            session()->forget('multi_pinjam_alat_items');
            
            if ($successCount > 0) {
                $message = "$successCount alat berhasil dipinjam";
                if (count($failedItems) > 0) {
                    $message .= ", " . count($failedItems) . " alat gagal";
                }
                
                return redirect()->route('user.peminjaman-alat.riwayat')
                    ->with('success', $message);
            } else {
                return redirect()->route('user.wishlist-alat.index')
                    ->with('error', 'Tidak ada alat yang berhasil dipinjam');
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($lampiranPath && Storage::disk('public')->exists($lampiranPath)) {
                Storage::disk('public')->delete($lampiranPath);
            }
            
            Log::error('Multi pinjam alat error: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form peminjaman alat single (dari halaman detail alat)
     */
    public function pinjamForm($id)
    {
        $alat = Alat::findOrFail($id);
        $user = Auth::user();
        $isDataLengkap = $user->nis_nip && $user->jurusan && $user->no_telepon && $user->jenis_pengaju;
        $isMultiMode = false;
        
        return view('user.peminjaman-alat', compact('alat', 'user', 'isDataLengkap', 'isMultiMode'));
    }
    
    /**
     * Download lampiran surat
     */
    public function downloadLampiran($id)
    {
        try {
            $peminjaman = PeminjamanAlat::where('user_id', auth()->id())
                ->where('id', $id)
                ->firstOrFail();
            
            if (!$peminjaman->lampiran_surat) {
                return redirect()->back()
                    ->with('error', 'Tidak ada lampiran surat untuk peminjaman ini.');
            }
            
            $path = storage_path('app/public/' . $peminjaman->lampiran_surat);
            
            if (!file_exists($path)) {
                return redirect()->back()
                    ->with('error', 'File lampiran tidak ditemukan.');
            }
            
            return response()->download($path);
            
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}