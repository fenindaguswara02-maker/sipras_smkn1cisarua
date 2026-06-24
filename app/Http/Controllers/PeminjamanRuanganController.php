<?php
// app/Http/Controllers/PeminjamanRuanganController.php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\User;
use App\Models\PeminjamanRuangan;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PeminjamanRuanganController extends Controller
{
    /**
     * Menampilkan daftar peminjaman untuk halaman pegawai
     */
    public function indexPegawai(Request $request)
    {
        $user = Auth::user();
        
        // Ambil semua ruangan untuk filter
        $ruangan = Ruangan::orderBy('nama_ruangan', 'asc')->get();
        
        // Query untuk peminjaman ruangan
        $query = PeminjamanRuangan::with('ruangan', 'user')
            ->orderBy('created_at', 'desc');
        
        // Filter status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Filter ruangan
        if ($request->has('ruangan_id') && !empty($request->ruangan_id)) {
            $query->where('ruangan_id', $request->ruangan_id);
        }
        
        // Filter jenis pengaju
        if ($request->has('jenis_pengaju') && !empty($request->jenis_pengaju)) {
            $query->where('jenis_pengaju', $request->jenis_pengaju);
        }
        
        // Filter tanggal
        if ($request->has('tanggal') && !empty($request->tanggal)) {
            $query->whereDate('tanggal_mulai', $request->tanggal);
        }
        
        // Pencarian
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pengaju', 'like', "%{$search}%")
                  ->orWhere('acara', 'like', "%{$search}%")
                  ->orWhereHas('ruangan', function($q2) use ($search) {
                      $q2->where('nama_ruangan', 'like', "%{$search}%");
                  });
            });
        }
        
        $peminjaman = $query->paginate(15);
        
        // Statistik
        $stats = [
            'total' => PeminjamanRuangan::count(),
            'menunggu' => PeminjamanRuangan::where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanRuangan::where('status', 'disetujui')->count(),
            'ditolak' => PeminjamanRuangan::where('status', 'ditolak')->count(),
            'selesai' => PeminjamanRuangan::where('status', 'selesai')->count(),
            'dibatalkan' => PeminjamanRuangan::where('status', 'dibatalkan')->count(),
        ];
        
        return view('pegawai.peminjaman-ruangan', compact('peminjaman', 'stats', 'ruangan'));
    }
    
    /**
     * Menyetujui peminjaman ruangan
     */
    public function approvePegawai($id)
    {
        try {
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            
            if ($peminjaman->status != 'menunggu') {
                return redirect()->back()->with('error', 'Peminjaman sudah diproses sebelumnya');
            }
            
            // Cek ketersediaan ruangan
            $isAvailable = $this->checkRoomAvailability(
                $peminjaman->ruangan_id,
                $peminjaman->tanggal_mulai,
                $peminjaman->tanggal_selesai,
                $peminjaman->jam_mulai,
                $peminjaman->jam_selesai
            );
            
            if (!$isAvailable) {
                return redirect()->back()->with('error', 'Ruangan tidak tersedia pada tanggal dan jam yang dipilih');
            }
            
            $peminjaman->update([
                'status' => 'disetujui'
            ]);
            
            return redirect()->back()->with('success', 'Peminjaman berhasil disetujui');
            
        } catch (\Exception $e) {
            Log::error('Approve error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyetujui peminjaman: ' . $e->getMessage());
        }
    }
    
    /**
     * Menolak peminjaman ruangan
     */
    public function rejectPegawai(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'alasan_penolakan' => 'required|string|min:5'
            ]);
            
            if ($validator->fails()) {
                return redirect()->back()->with('error', 'Alasan penolakan harus diisi minimal 5 karakter');
            }
            
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            
            if ($peminjaman->status != 'menunggu') {
                return redirect()->back()->with('error', 'Peminjaman sudah diproses sebelumnya');
            }
            
            $peminjaman->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $request->alasan_penolakan
            ]);
            
            return redirect()->back()->with('success', 'Peminjaman berhasil ditolak');
            
        } catch (\Exception $e) {
            Log::error('Reject error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menolak peminjaman: ' . $e->getMessage());
        }
    }
    
    /**
     * Update status real time peminjaman (menggunakan kolom 'catatan')
     */
    public function updateStatusRealTime(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status_real_time' => 'required|in:akan_datang,berlangsung,selesai',
                'catatan' => 'nullable|string|max:500',
                'foto_dokumentasi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);
            
            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal: ' . $validator->errors()->first()
                    ], 422);
                }
                return redirect()->back()->with('error', $validator->errors()->first());
            }
            
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            $oldStatus = $peminjaman->status_real_time ?? 'akan_datang';
            $newStatus = $request->status_real_time;
            
            // Handle foto dokumentasi
            $fotoPath = $peminjaman->foto_dokumentasi;
            if ($request->hasFile('foto_dokumentasi')) {
                if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                    Storage::disk('public')->delete($fotoPath);
                }
                $fotoPath = $request->file('foto_dokumentasi')->store('dokumentasi_ruangan', 'public');
            }
            
            // Buat catatan riwayat dengan format timestamp
            $timestamp = now()->format('d-m-Y H:i:s');
            $userName = Auth::user()->name;
            
            $catatanBaru = "[{$timestamp}] {$userName} mengubah status: {$oldStatus} → {$newStatus}";
            
            if ($request->filled('catatan')) {
                $catatanBaru .= "\nCatatan: " . $request->catatan;
            }
            
            // Gabungkan dengan catatan lama
            $catatanLama = $peminjaman->catatan;
            $catatanAkhir = $catatanLama 
                ? $catatanLama . "\n\n" . $catatanBaru 
                : $catatanBaru;
            
            // Update data
            $updateData = [
                'status_real_time' => $newStatus,
                'catatan' => $catatanAkhir
            ];
            
            if ($fotoPath) {
                $updateData['foto_dokumentasi'] = $fotoPath;
            }
            
            $peminjaman->update($updateData);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Status berhasil diperbarui',
                    'data' => [
                        'status_real_time' => $newStatus,
                        'catatan' => $catatanAkhir,
                        'foto_dokumentasi' => $fotoPath ? asset('storage/' . $fotoPath) : null
                    ]
                ]);
            }
            
            return redirect()->back()->with('success', 'Status berhasil diperbarui');
            
        } catch (\Exception $e) {
            Log::error('Update status real time error: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui status: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
    
    /**
     * Menampilkan jadwal peminjaman (view untuk pegawai)
     */
    public function jadwalPegawai(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $ruanganId = $request->get('ruangan_id');
        
        // Ambil semua ruangan
        $ruangan = Ruangan::orderBy('nama_ruangan', 'asc')->get();
        
        // Ambil peminjaman untuk tanggal tersebut
        $query = PeminjamanRuangan::with('ruangan')
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->where('status', 'disetujui');
        
        if ($ruanganId) {
            $query->where('ruangan_id', $ruanganId);
        }
        
        $peminjaman = $query->orderBy('jam_mulai', 'asc')->get();
        
        // Jam operasional (07:00 - 17:00)
        $jamOperasional = ['07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'];
        
        return view('pegawai.jadwal-peminjaman', compact('peminjaman', 'ruangan', 'tanggal', 'jamOperasional', 'ruanganId'));
    }
    
    /**
     * Menampilkan detail peminjaman untuk pegawai
     */
    public function detailPegawai($id)
    {
        $peminjaman = PeminjamanRuangan::with('ruangan', 'user')
            ->findOrFail($id);
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $peminjaman
            ]);
        }
        
        return view('pegawai.peminjaman-ruangan-detail', compact('peminjaman'));
    }
    
    /**
     * Menampilkan form peminjaman ruangan (single atau multi)
     */
    public function create(Request $request)
    {
        session()->forget('multi_pinjam_items');
        
        $ruanganList = collect();
        $isMultiMode = false;
        
        if ($request->has('multi') && $request->has('ids')) {
            $ids = explode(',', $request->ids);
            $ids = array_map('intval', $ids);
            $ruanganList = Ruangan::whereIn('id', $ids)->get();
            $isMultiMode = $ruanganList->count() > 1;
            
            if ($isMultiMode) {
                session(['multi_pinjam_items' => $ids]);
            }
        }
        
        $ruanganId = $request->get('ruangan');
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalSelesai = $request->get('tanggal_selesai');
        $jamMulai = $request->get('jam_mulai');
        $jamSelesai = $request->get('jam_selesai');
        $jumlahPeserta = $request->get('jumlah_peserta');
        $acara = $request->get('acara');
        
        $selectedRoom = null;
        if ($ruanganId && !$isMultiMode) {
            $selectedRoom = Ruangan::find($ruanganId);
        }
        
        $user = Auth::user();
        $isSiswa = ($user->jenis_pengaju == 'siswa');
        
        if ($isSiswa) {
            $isDataLengkap = $user->nis_nip && $user->jurusan && $user->kelas && $user->no_telepon && $user->jenis_pengaju;
        } else {
            $isDataLengkap = $user->nis_nip && $user->no_telepon && $user->jenis_pengaju;
        }
        
        $now = now();
        $minDateTime = $now->copy()->addMinutes(15);
        
        $availableRooms = Ruangan::where('status', 'tersedia')
            ->when($ruanganId, function($query) use ($ruanganId) {
                return $query->where('id', '!=', $ruanganId);
            })
            ->orderBy('nama_ruangan', 'asc')
            ->get();
        
        return view('user.peminjaman-ruangan', compact(
            'ruanganList', 'selectedRoom', 'user', 'isDataLengkap',
            'ruanganId', 'tanggalMulai', 'tanggalSelesai', 'jamMulai', 'jamSelesai',
            'jumlahPeserta', 'acara', 'isMultiMode', 'availableRooms', 'minDateTime'
        ));
    }
    
    /**
     * Menyimpan peminjaman (single atau multi)
     */
    public function store(Request $request)
    {
        $isMultiMode = session()->has('multi_pinjam_items') && count(session('multi_pinjam_items')) > 1;
        
        if ($isMultiMode) {
            $result = $this->storeMulti($request);
        } else {
            $result = $this->storeSingle($request);
        }
        
        session()->forget('multi_pinjam_items');
        return $result;
    }
    
    /**
     * Mendapatkan nama hari dalam bahasa Indonesia
     */
    private function getHariIndonesia($tanggal)
    {
        if (empty($tanggal)) return '';
        
        $hariMap = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        
        $carbonDate = Carbon::parse($tanggal);
        $hariInggris = $carbonDate->format('l');
        
        return $hariMap[$hariInggris] ?? $carbonDate->translatedFormat('l');
    }
    
    /**
     * Mendapatkan status real time
     */
    private function getStatusRealTime($tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai)
    {
        $now = Carbon::now();
        $startDateTime = Carbon::parse($tanggalMulai . ' ' . $jamMulai);
        $endDateTime = Carbon::parse($tanggalSelesai . ' ' . $jamSelesai);
        
        if ($now->lt($startDateTime)) {
            return 'akan_datang';
        } elseif ($now->between($startDateTime, $endDateTime)) {
            return 'berlangsung';
        } else {
            return 'selesai';
        }
    }
    
    /**
     * Cek ketersediaan ruangan
     */
    private function checkRoomAvailability($ruanganId, $tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai)
    {
        $exists = PeminjamanRuangan::where('ruangan_id', $ruanganId)
            ->where('status', 'disetujui')
            ->where(function($query) use ($tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai) {
                $query->where(function($q) use ($tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai) {
                    $q->where('tanggal_mulai', '<=', $tanggalSelesai)
                      ->where('tanggal_selesai', '>=', $tanggalMulai)
                      ->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>', $jamMulai);
                });
            })
            ->exists();
        
        return !$exists;
    }
    
    /**
     * Menyimpan peminjaman single ruangan
     */
    private function storeSingle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ruangan_id' => 'required|exists:ruangan,id',
            'acara' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'jumlah_peserta' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'lampiran_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        try {
            DB::beginTransaction();
            
            $ruangan = Ruangan::findOrFail($request->ruangan_id);
            
            if ($request->jumlah_peserta > $ruangan->kapasitas) {
                return redirect()->back()->with('error', 'Jumlah peserta melebihi kapasitas ruangan (Maksimal ' . $ruangan->kapasitas . ' orang)')->withInput();
            }
            
            $selectedDateTime = Carbon::parse($request->tanggal_mulai . ' ' . $request->jam_mulai);
            $now = Carbon::now();
            
            if ($selectedDateTime->isToday() && $selectedDateTime->diffInMinutes($now) < 15) {
                return redirect()->back()->with('error', 'Peminjaman harus diajukan minimal 15 menit sebelum waktu mulai untuk hari ini.')->withInput();
            }
            
            $isAvailable = $this->checkRoomAvailability(
                $ruangan->id, $request->tanggal_mulai, $request->tanggal_selesai,
                $request->jam_mulai, $request->jam_selesai
            );
            
            if (!$isAvailable) {
                return redirect()->back()->with('error', 'Ruangan tidak tersedia pada tanggal dan jam yang dipilih')->withInput();
            }
            
            $user = Auth::user();
            
            $lampiranPath = null;
            if ($request->hasFile('lampiran_surat')) {
                $lampiranPath = $request->file('lampiran_surat')->store('lampiran_peminjaman', 'public');
            }
            
            $hariMulai = $this->getHariIndonesia($request->tanggal_mulai);
            $hariSelesai = $this->getHariIndonesia($request->tanggal_selesai);
            
            PeminjamanRuangan::create([
                'user_id' => $user->id,
                'ruangan_id' => $request->ruangan_id,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'tanggal' => $request->tanggal_mulai,
                'hari' => $hariMulai,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'jumlah_peserta' => $request->jumlah_peserta,
                'acara' => $request->acara,
                'keterangan' => $request->keterangan,
                'lampiran_surat' => $lampiranPath,
                'jenis_pengaju' => $user->jenis_pengaju,
                'nama_pengaju' => $user->name,
                'nis_nip' => $user->nis_nip,
                'jurusan' => $user->jurusan,
                'kelas' => $user->kelas,
                'email' => $user->email,
                'no_telepon' => $user->no_telepon,
                'status' => 'menunggu',
                'status_real_time' => 'akan_datang'
            ]);
            
            Wishlist::where('user_id', $user->id)->where('ruangan_id', $request->ruangan_id)->delete();
            
            DB::commit();
            
            return redirect()->route('user.peminjaman-ruangan.riwayat')->with('success', 'Peminjaman ruangan berhasil diajukan!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Store peminjaman error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
    
    /**
     * Menyimpan peminjaman multi ruangan
     */
    private function storeMulti(Request $request)
    {
        $ruanganIds = session('multi_pinjam_items', []);
        
        if (empty($ruanganIds)) {
            return redirect()->back()->with('error', 'Tidak ada ruangan yang dipilih untuk dipinjam');
        }
        
        $validator = Validator::make($request->all(), [
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'jumlah_peserta' => 'required|array',
            'jumlah_peserta.*' => 'integer|min:1',
            'acara' => 'required|array',
            'acara.*' => 'string|max:255',
            'keterangan' => 'nullable|array'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        try {
            DB::beginTransaction();
            
            $user = Auth::user();
            $tanggalMulai = $request->tanggal_mulai;
            $tanggalSelesai = $request->tanggal_selesai;
            $jamMulai = $request->jam_mulai;
            $jamSelesai = $request->jam_selesai;
            $jumlahPesertaArray = $request->jumlah_peserta;
            $acaraArray = $request->acara;
            $keteranganArray = $request->keterangan ?? [];
            
            $hariMulai = $this->getHariIndonesia($tanggalMulai);
            $hariSelesai = $this->getHariIndonesia($tanggalSelesai);
            
            $selectedDateTime = Carbon::parse($tanggalMulai . ' ' . $jamMulai);
            $now = Carbon::now();
            
            if ($selectedDateTime->isToday() && $selectedDateTime->diffInMinutes($now) < 15) {
                return redirect()->back()->with('error', 'Peminjaman harus diajukan minimal 15 menit sebelum waktu mulai untuk hari ini.')->withInput();
            }
            
            $successCount = 0;
            $failedItems = [];
            
            foreach ($ruanganIds as $index => $ruanganId) {
                $ruangan = Ruangan::find($ruanganId);
                
                if (!$ruangan) {
                    $failedItems[] = ['ruangan' => 'Tidak ditemukan', 'reason' => 'Ruangan tidak ditemukan'];
                    continue;
                }
                
                $jumlahPeserta = $jumlahPesertaArray[$index] ?? 1;
                if ($jumlahPeserta > $ruangan->kapasitas) {
                    $failedItems[] = ['ruangan' => $ruangan->nama_ruangan, 'reason' => "Jumlah peserta melebihi kapasitas ({$ruangan->kapasitas})"];
                    continue;
                }
                
                $isAvailable = $this->checkRoomAvailability($ruanganId, $tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai);
                
                if (!$isAvailable) {
                    $failedItems[] = ['ruangan' => $ruangan->nama_ruangan, 'reason' => 'Ruangan tidak tersedia'];
                    continue;
                }
                
                PeminjamanRuangan::create([
                    'user_id' => $user->id,
                    'ruangan_id' => $ruanganId,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    'tanggal' => $tanggalMulai,
                    'hari' => $hariMulai,
                    'jam_mulai' => $jamMulai,
                    'jam_selesai' => $jamSelesai,
                    'jumlah_peserta' => $jumlahPeserta,
                    'acara' => $acaraArray[$index] ?? 'Peminjaman Ruangan',
                    'keterangan' => $keteranganArray[$index] ?? null,
                    'jenis_pengaju' => $user->jenis_pengaju,
                    'nama_pengaju' => $user->name,
                    'nis_nip' => $user->nis_nip,
                    'jurusan' => $user->jurusan,
                    'kelas' => $user->kelas,
                    'email' => $user->email,
                    'no_telepon' => $user->no_telepon,
                    'status' => 'menunggu',
                    'status_real_time' => 'akan_datang'
                ]);
                
                Wishlist::where('user_id', $user->id)->where('ruangan_id', $ruanganId)->delete();
                $successCount++;
            }
            
            DB::commit();
            session()->forget('multi_pinjam_items');
            
            if ($successCount > 0) {
                $message = "$successCount ruangan berhasil dipinjam";
                if (count($failedItems) > 0) $message .= ", " . count($failedItems) . " ruangan gagal";
                return redirect()->route('user.peminjaman-ruangan.riwayat')->with('success', $message);
            }
            
            return redirect()->route('user.wishlist.index')->with('error', 'Tidak ada ruangan yang berhasil dipinjam');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Multi pinjam error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Menampilkan riwayat peminjaman user
     */
    public function riwayat(Request $request)
    {
        $user = Auth::user();
        
        $queryRuangan = PeminjamanRuangan::where('user_id', $user->id)
            ->with('ruangan');
        
        if ($request->has('status') && !empty($request->status)) {
            $queryRuangan->where('status', $request->status);
        }
        
        if ($request->has('bulan') && !empty($request->bulan)) {
            $bulan = explode('-', $request->bulan);
            if (count($bulan) == 2) {
                $queryRuangan->whereYear('tanggal_mulai', $bulan[0])
                             ->whereMonth('tanggal_mulai', $bulan[1]);
            }
        }
        
        $peminjamanRuangan = $queryRuangan->orderBy('created_at', 'desc')->paginate(10);
        
        $stats = [
            'total' => PeminjamanRuangan::where('user_id', $user->id)->count(),
            'menunggu' => PeminjamanRuangan::where('user_id', $user->id)->where('status', 'menunggu')->count(),
            'disetujui' => PeminjamanRuangan::where('user_id', $user->id)->where('status', 'disetujui')->count(),
            'ditolak' => PeminjamanRuangan::where('user_id', $user->id)->where('status', 'ditolak')->count(),
            'selesai' => PeminjamanRuangan::where('user_id', $user->id)->where('status', 'selesai')->count(),
            'dibatalkan' => PeminjamanRuangan::where('user_id', $user->id)->where('status', 'dibatalkan')->count(),
        ];
        
        return view('user.riwayat', compact('peminjamanRuangan', 'stats'));
    }
    
    /**
     * Menampilkan detail peminjaman untuk user
     */
    public function detailUser($id)
    {
        $peminjaman = PeminjamanRuangan::with('ruangan')
            ->where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $peminjaman
            ]);
        }
        
        return view('user.peminjaman-ruangan.detail', compact('peminjaman'));
    }
    
    /**
     * Membatalkan peminjaman oleh user
     */
    public function cancelUser(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'alasan_pembatalan' => 'required|string|min:5'
            ]);
            
            if ($validator->fails()) {
                return redirect()->back()->with('error', 'Alasan pembatalan harus diisi minimal 5 karakter');
            }
            
            $peminjaman = PeminjamanRuangan::where('user_id', Auth::id())
                ->where('id', $id)
                ->where('status', 'menunggu')
                ->firstOrFail();
                
            $peminjaman->update([
                'status' => 'dibatalkan',
                'status_real_time' => 'selesai',
                'alasan_pembatalan' => $request->alasan_pembatalan,
                'dibatalkan_oleh' => Auth::id(),
                'dibatalkan_pada' => now()
            ]);
            
            return redirect()->back()->with('success', 'Peminjaman berhasil dibatalkan');
                
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan peminjaman: ' . $e->getMessage());
        }
    }
    
    /**
     * Download surat peminjaman
     */
    public function downloadSurat($id)
    {
        $peminjaman = PeminjamanRuangan::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('user.peminjaman-ruangan.surat', compact('peminjaman'));
        
        return $pdf->download('surat_peminjaman_ruangan_' . $peminjaman->id . '.pdf');
    }
    
    /**
     * Cek ketersediaan ruangan (AJAX)
     */
    public function checkAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ruangan_id' => 'required|exists:ruangan,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['available' => false, 'message' => 'Validasi gagal'], 422);
        }
        
        $isAvailable = $this->checkRoomAvailability(
            $request->ruangan_id, $request->tanggal_mulai, $request->tanggal_selesai,
            $request->jam_mulai, $request->jam_selesai
        );
        
        return response()->json([
            'available' => $isAvailable,
            'message' => $isAvailable ? 'Ruangan tersedia' : 'Ruangan tidak tersedia'
        ]);
    }
}