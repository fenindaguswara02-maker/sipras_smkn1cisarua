{{-- resources/views/user/peminjaman-ruangan.blade.php --}}

@extends('layouts.user')

@section('title', 'Peminjaman Ruangan - Scheduler')
@section('page-title', 'Peminjaman Ruangan')

@section('content')
<div class="max-w-7xl mx-auto">
    @php
        // AMBIL PARAMETER DARI URL
        $selectedTanggalMulai = request('tanggal_mulai');
        $selectedTanggalSelesai = request('tanggal_selesai');
        $selectedJamMulai = request('jam_mulai');
        $selectedJamSelesai = request('jam_selesai');
        $selectedRuanganId = request('ruangan');
        
        // AMBIL DATA USER
        $user = auth()->user();
        $jenisPengaju = $user->jenis_pengaju;
        $isSiswa = ($jenisPengaju == 'siswa');
        
        // Validasi data lengkap (berbeda untuk siswa dan non-siswa)
        if ($isSiswa) {
            $isDataLengkap = $user->nis_nip && $user->jurusan && $user->kelas && $user->no_telepon && $user->jenis_pengaju;
        } else {
            $isDataLengkap = $user->nis_nip && $user->no_telepon && $user->jenis_pengaju;
        }
        
        // Waktu sekarang untuk validasi minimal 15 menit
        $now = now();
        $minDateTime = $now->copy()->addMinutes(15);
        
        // CEK APAKAH MODE MULTI PINJAM
        $isMultiMode = isset($isMultiMode) && $isMultiMode;
        
        // AMBIL DATA RUANGAN (SINGLE ATAU MULTI)
        if ($isMultiMode && isset($ruanganList) && $ruanganList->count() > 0) {
            $ruanganList = $ruanganList;
        } else {
            $ruanganList = collect();
        }
        
        $selectedRoom = isset($selectedRoom) ? $selectedRoom : null;
        $availableRooms = isset($availableRooms) ? $availableRooms : collect();
        
        // JIKA ADA selectedRuanganId DARI URL, TAPI selectedRoom NULL, AMBIL DARI availableRooms
        if (!$selectedRoom && $selectedRuanganId && $availableRooms->count() > 0) {
            $selectedRoom = $availableRooms->firstWhere('id', $selectedRuanganId);
        }
        
        // Format waktu untuk input (H:i saja, tanpa detik)
        if ($selectedJamMulai && strpos($selectedJamMulai, ':') !== false) {
            $selectedJamMulai = substr($selectedJamMulai, 0, 5);
        }
        if ($selectedJamSelesai && strpos($selectedJamSelesai, ':') !== false) {
            $selectedJamSelesai = substr($selectedJamSelesai, 0, 5);
        }
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Peminjaman -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    @if($isMultiMode)
                        <i class="fas fa-layer-group text-primary-600 mr-2"></i> Form Peminjaman Multi Ruangan
                    @else
                        <i class="fas fa-calendar-plus text-primary-600 mr-2"></i> Form Peminjaman Ruangan
                    @endif
                </h2>
                
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($isMultiMode && $ruanganList->count() > 0)
                <div class="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <span class="text-blue-800">Silakan isi detail peminjaman untuk {{ $ruanganList->count() }} ruangan</span>
                    </div>
                </div>
                @endif

                <!-- PERINGATAN JIKA BELUM PILIH RUANGAN -->
                @if(!$isMultiMode && !$selectedRoom && !$selectedRuanganId)
                <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <h3 class="font-semibold text-red-800">Belum Memilih Ruangan</h3>
                    </div>
                    <p class="text-sm text-red-700 mt-2">
                        Silakan pilih ruangan terlebih dahulu dari halaman daftar ruangan.
                    </p>
                    <div class="mt-3">
                        <a href="{{ route('user.ruangan.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center">
                            <i class="fas fa-door-open mr-2"></i> Kembali ke Daftar Ruangan
                        </a>
                    </div>
                </div>
                @endif

                <!-- PERINGATAN JIKA DATA BELUM LENGKAP -->
                @if(!$isDataLengkap && ($selectedRoom || $selectedRuanganId))
                <div class="mb-4 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-2"></i>
                        <h3 class="font-semibold text-yellow-800">Data Pribadi Belum Lengkap</h3>
                    </div>
                    <p class="text-sm text-yellow-700 mt-2">
                        Harap lengkapi data berikut untuk melanjutkan peminjaman:
                    </p>
                    <ul class="text-sm text-yellow-700 mt-1 list-disc list-inside">
                        @if(!$user->nis_nip)<li>NIS/NIP</li>@endif
                        @if($isSiswa && !$user->jurusan)<li>Jurusan</li>@endif
                        @if($isSiswa && !$user->kelas)<li>Kelas</li>@endif
                        @if(!$user->no_telepon)<li>Nomor Telepon</li>@endif
                        @if(!$user->jenis_pengaju)<li>Jenis Pengaju</li>@endif
                    </ul>
                    <div class="mt-3">
                        <a href="{{ route('profil.akademik') }}" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                            <i class="fas fa-user-edit mr-1"></i> Lengkapi Profil
                        </a>
                    </div>
                </div>
                @endif

                <form action="{{ route('user.peminjaman-ruangan.store') }}" method="POST" enctype="multipart/form-data" id="peminjamanForm">
                    @csrf
                    
                    <!-- Bagian Informasi Pengaju -->
                    <div class="mb-8 pb-8 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-user-circle mr-2 text-primary-600"></i>
                            Informasi Pengaju
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            
                            @if($selectedRuanganId && !$isMultiMode)
                                <input type="hidden" name="ruangan_id" value="{{ $selectedRuanganId }}">
                            @endif
                            
                            @if($isMultiMode && $ruanganList->count() > 0)
                                @foreach($ruanganList as $index => $room)
                                    <input type="hidden" name="ruangan_ids[]" value="{{ $room->id }}">
                                @endforeach
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                                <input type="text" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->username ?? 'Belum diatur' }}"
                                       readonly disabled>
                                <input type="hidden" name="username" value="{{ $user->username }}">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Pengaju *</label>
                                <input type="text" name="jenis_pengaju"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->jenis_pengaju ?? 'Belum diisi' }}"
                                       readonly>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                                <input type="text" name="nama_pengaju" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->name }}" 
                                       readonly>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIS/NIP *</label>
                                <input type="text" name="nis_nip" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->nis_nip ?? '' }}"
                                       readonly>
                            </div>

                            <!-- JURUSAN - HANYA UNTUK SISWA -->
                            @if($isSiswa)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jurusan *</label>
                                <input type="text" name="jurusan" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->jurusan ?? '' }}"
                                       readonly>
                            </div>

                            <!-- KELAS - HANYA UNTUK SISWA -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kelas *</label>
                                <input type="text" name="kelas" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->kelas ?? '' }}"
                                       readonly>
                            </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" name="email" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->email }}" 
                                       readonly>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon *</label>
                                <input type="tel" name="no_telepon" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                       value="{{ $user->no_telepon ?? '' }}" 
                                       readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian Informasi Peminjaman -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- TANGGAL MULAI -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai *</label>
                            <input type="date" name="tanggal_mulai" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                   id="tanggal_mulai"
                                   min="{{ $minDateTime->format('Y-m-d') }}" 
                                   value="{{ old('tanggal_mulai', $selectedTanggalMulai) }}" 
                                   required>
                            @error('tanggal_mulai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- TANGGAL SELESAI -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai *</label>
                            <input type="date" name="tanggal_selesai" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                   id="tanggal_selesai"
                                   min="{{ $minDateTime->format('Y-m-d') }}" 
                                   value="{{ old('tanggal_selesai', $selectedTanggalSelesai) }}" 
                                   required>
                            @error('tanggal_selesai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- HARI MULAI -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hari Mulai</label>
                            <input type="text" name="hari_mulai" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                   id="hari_mulai"
                                   value="{{ old('hari_mulai') }}" 
                                   readonly>
                        </div>

                        <!-- HARI SELESAI -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hari Selesai</label>
                            <input type="text" name="hari_selesai" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50" 
                                   id="hari_selesai"
                                   value="{{ old('hari_selesai') }}" 
                                   readonly>
                        </div>

                        <!-- JAM MULAI -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jam Mulai * (Format 24 Jam)</label>
                            <input type="time" name="jam_mulai" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                   id="jam_mulai"
                                   min="00:00"
                                   max="23:45"
                                   step="900"
                                   value="{{ old('jam_mulai', $selectedJamMulai) }}" 
                                   required>
                            @error('jam_mulai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- JAM SELESAI -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jam Selesai * (Format 24 Jam)</label>
                            <input type="time" name="jam_selesai" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                   id="jam_selesai"
                                   min="00:15"
                                   max="23:59"
                                   step="900"
                                   value="{{ old('jam_selesai', $selectedJamSelesai) }}" 
                                   required>
                            @error('jam_selesai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- LAMPIRAN SURAT -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Lampiran Surat (Opsional)</label>
                            <input type="file" name="lampiran_surat" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                   accept=".pdf,.doc,.docx,.jpg,.png">
                            <p class="text-sm text-gray-500 mt-1">Format: PDF, DOC, DOCX, JPG, PNG (Maks. 2MB)</p>
                        </div>
                    </div>

                    <!-- SINGLE MODE: Informasi Acara -->
                    @if(!$isMultiMode)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Acara/Kegiatan *</label>
                            <input type="text" name="acara" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                   placeholder="Masukkan nama acara/kegiatan" 
                                   value="{{ old('acara') }}" 
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Peserta *</label>
                            <input type="number" name="jumlah_peserta" 
                                   id="jumlahPeserta"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                   placeholder="Masukkan jumlah peserta" 
                                   value="{{ old('jumlah_peserta') }}" 
                                   min="1" 
                                   required>
                            @if($selectedRoom)
                            <p class="text-xs text-gray-500 mt-1">Maksimal {{ $selectedRoom->kapasitas }} orang</p>
                            @endif
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                            <textarea name="keterangan" 
                                      rows="3" 
                                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" 
                                      placeholder="Tambahkan keterangan mengenai acara...">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                    @endif

                    <!-- DAFTAR RUANGAN YANG AKAN DIPINJAM (MULTI MODE) -->
                    @if($isMultiMode && $ruanganList->count() > 0)
                    <div class="mt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-door-open mr-2 text-primary-600"></i>
                            Daftar Ruangan yang Akan Dipinjam ({{ $ruanganList->count() }} Ruangan)
                        </h3>
                        
                        <div class="space-y-4">
                            @foreach($ruanganList as $index => $room)
                            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h4 class="font-bold text-gray-800">{{ $room->kode_ruangan }} - {{ $room->nama_ruangan }}</h4>
                                        <p class="text-sm text-gray-600">Kapasitas: {{ $room->kapasitas }} orang | Lokasi: {{ $room->lokasi ?? '-' }}</p>
                                    </div>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Tersedia</span>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Acara/Kegiatan *</label>
                                        <input type="text" name="acara[]" 
                                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500"
                                               placeholder="Masukkan nama acara"
                                               required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Peserta *</label>
                                        <input type="number" name="jumlah_peserta[]" 
                                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500"
                                               placeholder="Jumlah peserta"
                                               min="1"
                                               max="{{ $room->kapasitas }}"
                                               required>
                                        <p class="text-xs text-gray-500 mt-1">Maksimal {{ $room->kapasitas }} orang</p>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan (Opsional)</label>
                                        <textarea name="keterangan[]" 
                                                  rows="2"
                                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500"
                                                  placeholder="Tambahkan keterangan..."></textarea>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- PERINGATAN TENTANG ATURAN -->
                    <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-clock text-yellow-500 mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-yellow-800 mb-2">Peraturan Peminjaman Ruangan</h4>
                                <ul class="text-sm text-yellow-700 space-y-1">
                                    <li><strong>• MINIMAL 15 MENIT:</strong> Peminjaman harus diajukan minimal 15 menit dari sekarang</li>
                                    <li><strong>• JEDA 15 MENIT WAJIB:</strong> Harus ada jeda minimal 15 menit dari peminjaman sebelumnya</li>
                                    <li><strong>• 24 JAM:</strong> Peminjaman dapat dilakukan kapan saja (24 jam)</li>
                                    <li>• Durasi peminjaman minimal 15 menit</li>
                                    <li>• Peminjaman tidak boleh overlap dengan peminjaman lain</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- TOMBOL SUBMIT -->
                    <div class="mt-6 flex justify-between items-center">
                        <div>
                            @if(!$isDataLengkap && ($selectedRoom || $selectedRuanganId))
                                <div class="flex items-center text-yellow-600 text-sm">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    <span>Lengkapi data profil terlebih dahulu</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex gap-3">
                            @if($isMultiMode)
                                <a href="{{ route('user.wishlist.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold">
                                    Batal
                                </a>
                            @else
                                <a href="{{ route('user.ruangan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold">
                                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                                </a>
                            @endif
                            <button type="submit" 
                                    id="submitButton"
                                    class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center {{ (!$isDataLengkap || (!$isMultiMode && !$selectedRoom && !$selectedRuanganId)) ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ (!$isDataLengkap || (!$isMultiMode && !$selectedRoom && !$selectedRuanganId)) ? 'disabled' : '' }}>
                                <i class="fas fa-paper-plane mr-2"></i> 
                                @if($isMultiMode)
                                    Ajukan Semua ({{ $ruanganList->count() }} Ruangan)
                                @else
                                    Ajukan Peminjaman
                                @endif
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- SIDEBAR - TAMPILKAN RUANGAN YANG DIPILIH -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-6">
                @if($isMultiMode && $ruanganList->count() > 0)
                    <!-- MULTI MODE -->
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-layer-group text-primary-600 mr-2"></i>
                        Ringkasan Multi Peminjaman
                    </h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="p-3 bg-blue-50 rounded-lg text-center">
                            <p class="text-sm text-gray-600">Total Ruangan</p>
                            <p class="text-2xl font-bold text-primary-700">{{ $ruanganList->count() }} Ruangan</p>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg">
                            <p class="text-sm text-gray-600">Tanggal Mulai</p>
                            <p class="text-lg font-semibold text-green-700" id="sidebarTanggalMulai">-</p>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg">
                            <p class="text-sm text-gray-600">Tanggal Selesai</p>
                            <p class="text-lg font-semibold text-green-700" id="sidebarTanggalSelesai">-</p>
                        </div>
                        <div class="p-3 bg-yellow-50 rounded-lg">
                            <p class="text-sm text-gray-600">Waktu Peminjaman</p>
                            <p class="text-lg font-semibold text-yellow-700" id="sidebarWaktu">-</p>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-4">
                        <h4 class="font-semibold text-gray-800 mb-3">Daftar Ruangan yang Dipilih:</h4>
                        <div class="space-y-3 max-h-80 overflow-y-auto">
                            @foreach($ruanganList as $room)
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-white rounded-lg border border-blue-100">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-door-open text-primary-500"></i>
                                        <p class="font-bold text-gray-800">{{ $room->nama_ruangan }}</p>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">{{ $room->kode_ruangan }}</p>
                                    <div class="flex gap-2 mt-1 text-xs">
                                        <span class="text-gray-600"><i class="fas fa-users mr-1"></i>{{ $room->kapasitas }} org</span>
                                        @if($room->lokasi)
                                        <span class="text-gray-600"><i class="fas fa-map-marker-alt mr-1"></i>{{ $room->lokasi }}</span>
                                        @endif
                                    </div>
                                </div>
                                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                @elseif($selectedRoom)
                    <!-- SINGLE MODE -->
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-door-open text-primary-600 mr-2"></i>
                        Ruangan yang Dipilih
                    </h3>
                    
                    <div class="mb-6 p-4 bg-gradient-to-r from-primary-50 to-blue-50 border border-primary-200 rounded-lg">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-building text-primary-500 text-2xl"></i>
                                <span class="font-bold text-primary-700 text-lg">{{ $selectedRoom->kode_ruangan }}</span>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $selectedRoom->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($selectedRoom->status) }}
                            </span>
                        </div>
                        
                        <h4 class="font-bold text-gray-800 text-xl">{{ $selectedRoom->nama_ruangan }}</h4>
                        
                        <div class="space-y-2 text-sm mt-3">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-primary-600 w-5"></i>
                                <span class="text-gray-700">Lokasi: <strong>{{ $selectedRoom->lokasi ?? 'Tidak tersedia' }}</strong></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-users text-primary-600 w-5"></i>
                                <span class="text-gray-700">Kapasitas: <strong>{{ $selectedRoom->kapasitas }} orang</strong></span>
                            </div>
                            @if($selectedRoom->fasilitas)
                            <div class="flex items-start">
                                <i class="fas fa-tools text-primary-600 w-5 mt-0.5"></i>
                                <span class="text-gray-700">Fasilitas: <strong>{{ Str::limit($selectedRoom->fasilitas, 60) }}</strong></span>
                            </div>
                            @endif
                        </div>
                        
                        <div class="mt-4 pt-3 border-t border-primary-200">
                            <a href="{{ route('user.ruangan.index') }}" class="w-full bg-white border border-primary-600 text-primary-600 hover:bg-primary-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center justify-center">
                                <i class="fas fa-exchange-alt mr-2"></i> Ganti Ruangan
                            </a>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                        <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-info-circle text-primary-600 mr-2"></i>
                            Ringkasan Peminjaman
                        </h4>
                        <div class="space-y-2 text-sm" id="ringkasanPeminjaman">
                            <p class="text-gray-600">Tanggal Mulai: <span class="text-gray-800 font-medium" id="ringkasanTanggalMulai">-</span></p>
                            <p class="text-gray-600">Tanggal Selesai: <span class="text-gray-800 font-medium" id="ringkasanTanggalSelesai">-</span></p>
                            <p class="text-gray-600">Waktu: <span class="text-gray-800 font-medium" id="ringkasanWaktu">-</span></p>
                            <p class="text-gray-600">Durasi: <span class="text-gray-800 font-medium" id="ringkasanDurasi">-</span></p>
                            <p class="text-gray-600">Peserta: <span class="text-gray-800 font-medium" id="ringkasanPeserta">-</span></p>
                        </div>
                    </div>
                @elseif($selectedRuanganId && !$selectedRoom)
                    <div class="text-center py-8 text-yellow-500">
                        <i class="fas fa-exclamation-triangle text-4xl mb-3 text-yellow-400"></i>
                        <p>Ruangan tidak ditemukan</p>
                        <p class="text-sm mt-2">ID Ruangan: {{ $selectedRuanganId }}</p>
                        <div class="mt-4">
                            <a href="{{ route('user.ruangan.index') }}" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Ruangan
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-door-closed text-4xl mb-3 text-gray-300"></i>
                        <p>Belum ada ruangan yang dipilih</p>
                        <p class="text-sm mt-2">Silakan pilih ruangan dari halaman daftar ruangan</p>
                        <div class="mt-4">
                            <a href="{{ route('user.ruangan.index') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center">
                                <i class="fas fa-door-open mr-2"></i> Pilih Ruangan
                            </a>
                        </div>
                    </div>
                @endif
                
                <!-- INFORMASI PENTING -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-blue-800 mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Informasi Penting
                    </h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li><strong>• PEMINJAMAN 24 JAM:</strong> Bisa dilakukan kapan saja</li>
                        <li><strong>• DURASI MINIMAL:</strong> 15 menit</li>
                        <li><strong>• MINIMAL PENGAJUAN:</strong> 15 menit sebelum waktu mulai</li>
                        <li><strong>• JEDA ANTAR PEMINJAMAN:</strong> Minimal 15 menit</li>
                        <li><strong>• KONFIRMASI:</strong> Akan diberikan maksimal 2x24 jam</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update sidebar untuk multi mode
function updateSidebarMulti() {
    var tanggalMulai = document.getElementById('tanggal_mulai');
    var tanggalSelesai = document.getElementById('tanggal_selesai');
    var jamMulai = document.getElementById('jam_mulai');
    var jamSelesai = document.getElementById('jam_selesai');
    
    var sidebarTanggalMulai = document.getElementById('sidebarTanggalMulai');
    var sidebarTanggalSelesai = document.getElementById('sidebarTanggalSelesai');
    var sidebarWaktu = document.getElementById('sidebarWaktu');
    
    if (sidebarTanggalMulai && tanggalMulai && tanggalMulai.value) {
        sidebarTanggalMulai.textContent = tanggalMulai.value;
    }
    
    if (sidebarTanggalSelesai && tanggalSelesai && tanggalSelesai.value) {
        sidebarTanggalSelesai.textContent = tanggalSelesai.value;
    }
    
    if (sidebarWaktu && jamMulai && jamMulai.value && jamSelesai && jamSelesai.value) {
        sidebarWaktu.textContent = jamMulai.value + ' - ' + jamSelesai.value;
    }
}

// Fungsi untuk mendapatkan nama hari
function getHariIndonesia(dateString) {
    if (!dateString) return '';
    var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var date = new Date(dateString);
    return days[date.getDay()];
}

// Update hari field
function updateHariField() {
    var hariMulaiInput = document.getElementById('hari_mulai');
    var hariSelesaiInput = document.getElementById('hari_selesai');
    var tanggalMulai = document.getElementById('tanggal_mulai');
    var tanggalSelesai = document.getElementById('tanggal_selesai');
    
    if (hariMulaiInput && tanggalMulai && tanggalMulai.value) {
        hariMulaiInput.value = getHariIndonesia(tanggalMulai.value);
    }
    
    if (hariSelesaiInput && tanggalSelesai && tanggalSelesai.value) {
        hariSelesaiInput.value = getHariIndonesia(tanggalSelesai.value);
    }
}

// Update ringkasan peminjaman (single mode)
function updateRingkasan() {
    var tanggalMulai = document.getElementById('tanggal_mulai');
    var tanggalSelesai = document.getElementById('tanggal_selesai');
    var jamMulai = document.getElementById('jam_mulai');
    var jamSelesai = document.getElementById('jam_selesai');
    var jumlahPeserta = document.getElementById('jumlahPeserta');
    
    var ringkasanTanggalMulai = document.getElementById('ringkasanTanggalMulai');
    var ringkasanTanggalSelesai = document.getElementById('ringkasanTanggalSelesai');
    var ringkasanWaktu = document.getElementById('ringkasanWaktu');
    var ringkasanDurasi = document.getElementById('ringkasanDurasi');
    var ringkasanPeserta = document.getElementById('ringkasanPeserta');
    
    if (ringkasanTanggalMulai && tanggalMulai && tanggalMulai.value) {
        ringkasanTanggalMulai.textContent = getHariIndonesia(tanggalMulai.value) + ', ' + tanggalMulai.value;
    }
    
    if (ringkasanTanggalSelesai && tanggalSelesai && tanggalSelesai.value) {
        ringkasanTanggalSelesai.textContent = getHariIndonesia(tanggalSelesai.value) + ', ' + tanggalSelesai.value;
    }
    
    if (ringkasanWaktu && jamMulai && jamMulai.value && jamSelesai && jamSelesai.value) {
        ringkasanWaktu.textContent = jamMulai.value + ' - ' + jamSelesai.value;
    }
    
    if (ringkasanDurasi && jamMulai && jamMulai.value && jamSelesai && jamSelesai.value) {
        var startParts = jamMulai.value.split(':');
        var endParts = jamSelesai.value.split(':');
        var startHour = parseInt(startParts[0]);
        var startMinute = parseInt(startParts[1]);
        var endHour = parseInt(endParts[0]);
        var endMinute = parseInt(endParts[1]);
        var duration = (endHour * 60 + endMinute) - (startHour * 60 + startMinute);
        if (duration < 0) duration += 24 * 60;
        var hours = Math.floor(duration / 60);
        var minutes = duration % 60;
        ringkasanDurasi.textContent = hours > 0 ? hours + ' jam ' + minutes + ' menit' : minutes + ' menit';
    }
    
    if (ringkasanPeserta && jumlahPeserta && jumlahPeserta.value) {
        ringkasanPeserta.textContent = jumlahPeserta.value + ' orang';
    }
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    var isMultiMode = {{ isset($isMultiMode) && $isMultiMode ? 'true' : 'false' }};
    
    if (isMultiMode) {
        // Multi mode
        var tanggalMulai = document.getElementById('tanggal_mulai');
        var tanggalSelesai = document.getElementById('tanggal_selesai');
        var jamMulai = document.getElementById('jam_mulai');
        var jamSelesai = document.getElementById('jam_selesai');
        
        if (tanggalMulai) tanggalMulai.addEventListener('change', updateSidebarMulti);
        if (tanggalSelesai) tanggalSelesai.addEventListener('change', updateSidebarMulti);
        if (jamMulai) jamMulai.addEventListener('change', updateSidebarMulti);
        if (jamSelesai) jamSelesai.addEventListener('change', updateSidebarMulti);
        
        updateSidebarMulti();
    } else {
        // Single mode
        var tanggalMulaiInput = document.getElementById('tanggal_mulai');
        var tanggalSelesaiInput = document.getElementById('tanggal_selesai');
        var jamMulaiInput = document.getElementById('jam_mulai');
        var jamSelesaiInput = document.getElementById('jam_selesai');
        var jumlahPesertaInput = document.getElementById('jumlahPeserta');
        
        if (tanggalMulaiInput) {
            tanggalMulaiInput.addEventListener('change', function() {
                updateHariField();
                updateRingkasan();
            });
        }
        
        if (tanggalSelesaiInput) {
            tanggalSelesaiInput.addEventListener('change', function() {
                updateHariField();
                updateRingkasan();
            });
        }
        
        if (jamMulaiInput) {
            jamMulaiInput.addEventListener('change', updateRingkasan);
        }
        
        if (jamSelesaiInput) {
            jamSelesaiInput.addEventListener('change', updateRingkasan);
        }
        
        if (jumlahPesertaInput) {
            jumlahPesertaInput.addEventListener('input', updateRingkasan);
        }
        
        // Set default values
        var now = new Date();
        var minDateTime = new Date(now.getTime() + 15 * 60000);
        var minDateStr = minDateTime.toISOString().split('T')[0];
        
        if (tanggalMulaiInput && !tanggalMulaiInput.value) {
            tanggalMulaiInput.value = minDateStr;
            updateHariField();
        }
        
        if (tanggalSelesaiInput && !tanggalSelesaiInput.value && tanggalMulaiInput && tanggalMulaiInput.value) {
            tanggalSelesaiInput.value = tanggalMulaiInput.value;
            updateHariField();
        }
        
        if (jamMulaiInput && !jamMulaiInput.value) {
            var minTimeHour = minDateTime.getHours();
            var minTimeMinute = minDateTime.getMinutes();
            var roundedMinute = Math.ceil(minTimeMinute / 15) * 15;
            var defaultHour = minTimeHour;
            var defaultMinute = roundedMinute;
            if (roundedMinute >= 60) { defaultHour += 1; defaultMinute = 0; }
            if (defaultHour >= 24) defaultHour = 23;
            var hourStr = defaultHour < 10 ? '0' + defaultHour : defaultHour;
            var minuteStr = defaultMinute < 10 ? '0' + defaultMinute : defaultMinute;
            jamMulaiInput.value = hourStr + ':' + minuteStr;
        }
        
        if (jamSelesaiInput && !jamSelesaiInput.value && jamMulaiInput && jamMulaiInput.value) {
            var startParts = jamMulaiInput.value.split(':');
            var startHour = parseInt(startParts[0]);
            var startMinute = parseInt(startParts[1]);
            var endHour = startHour;
            var endMinute = startMinute + 15;
            if (endMinute >= 60) { endHour += 1; endMinute -= 60; }
            if (endHour >= 24) { endHour = 23; endMinute = 59; }
            var hourStr = endHour < 10 ? '0' + endHour : endHour;
            var minuteStr = endMinute < 10 ? '0' + endMinute : endMinute;
            jamSelesaiInput.value = hourStr + ':' + minuteStr;
        }
        
        updateRingkasan();
        updateHariField();
    }
});
</script>
@endsection