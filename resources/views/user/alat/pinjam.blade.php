{{-- resources/views/user/peminjaman-alat.blade.php --}}

@extends('layouts.user')

@section('title', 'Peminjaman Alat - Scheduler')
@section('page-title', 'Peminjaman Alat')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @php
        // AMBIL DATA USER
        $user = auth()->user();
        $isDataLengkap = $user->nis_nip && $user->no_telepon && $user->jenis_pengaju;
        
        // CEK APAKAH MODE MULTI PINJAM
        $isMultiMode = isset($alatList) && $alatList->count() > 1;
        
        // Daftar kategori alat untuk label
        $kategoriAlat = [
            'elektronik' => 'Elektronik',
            'mekanik' => 'Mekanik',
            'laboratorium' => 'Laboratorium',
            'olahraga' => 'Olahraga',
            'kebersihan' => 'Kebersihan',
            'perkantoran' => 'Perkantoran',
            'pertukangan' => 'Pertukangan',
            'multimedia' => 'Multimedia',
            'lainnya' => 'Lainnya'
        ];
        
        // Jam default (format 24 jam)
        $defaultJamMulai = '08:00';
        $defaultJamSelesai = '10:00';
        
        // Default tanggal (besok)
        $defaultTanggalMulai = date('Y-m-d', strtotime('+1 day'));
        $defaultTanggalSelesai = date('Y-m-d', strtotime('+1 day'));
        
        // Untuk single mode, ambil alat
        $singleAlat = !$isMultiMode && isset($alat) ? $alat : null;
        $alatList = isset($alatList) ? $alatList : collect();
    @endphp

    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-clipboard-list text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-800">
                    @if($isMultiMode && $alatList->count() > 1)
                        Form Peminjaman Multi Alat
                    @else
                        Form Peminjaman Alat
                    @endif
                </h1>
                <p class="text-sm text-gray-500">Isi form berikut untuk mengajukan peminjaman alat</p>
            </div>
            @if($isMultiMode && $alatList->count() > 1)
                <div class="ml-auto">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">
                        <i class="fas fa-layer-group mr-1"></i> {{ $alatList->count() }} Alat
                    </span>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Peminjaman -->
        <div class="lg:col-span-2">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-500 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <p class="text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-4">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-3 mt-0.5"></i>
                        <div>
                            <p class="font-semibold text-yellow-800 mb-1">Terjadi kesalahan:</p>
                            <ul class="text-sm text-yellow-700 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Form Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Peringatan Data Belum Lengkap -->
                @if(!$isDataLengkap)
                <div class="bg-amber-50 px-5 py-3 border-b border-amber-200">
                    <div class="flex items-center justify-between flex-wrap gap-3">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-amber-500 mr-3"></i>
                            <span class="text-amber-800 text-sm">Data pribadi belum lengkap</span>
                        </div>
                        <a href="{{ route('profil.akademik') }}" class="text-amber-600 text-sm hover:text-amber-700">
                            <i class="fas fa-user-edit mr-1"></i> Lengkapi Profil
                        </a>
                    </div>
                </div>
                @endif

                <form action="{{ $isMultiMode && $alatList->count() > 1 ? route('user.peminjaman-alat.store') : route('user.alat.pinjam', $singleAlat->id ?? 0) }}" 
                      method="POST" enctype="multipart/form-data" id="peminjamanForm">
                    @csrf
                    
                    <div class="p-5 space-y-6">
                        <!-- ==================== INFORMASI PENGAJU ==================== -->
                        <div>
                            <div class="flex items-center gap-2 mb-4 pb-2 border-b border-gray-200">
                                <i class="fas fa-user-circle text-primary-600"></i>
                                <h3 class="font-semibold text-gray-800">Informasi Pengaju</h3>
                            </div>
                            
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            
                            @if($isMultiMode && $alatList->count() > 1)
                                @foreach($alatList as $item)
                                    <input type="hidden" name="alat_ids[]" value="{{ $item->id }}">
                                @endforeach
                            @endif
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <label class="text-xs text-gray-500">Nama Lengkap</label>
                                    <p class="text-gray-800 font-medium">{{ $user->name }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <label class="text-xs text-gray-500">Username</label>
                                    <p class="text-gray-800 font-medium">{{ $user->username ?? '-' }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <label class="text-xs text-gray-500">NIS / NIP</label>
                                    <p class="text-gray-800 font-medium">{{ $user->nis_nip ?? '-' }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <label class="text-xs text-gray-500">No. Telepon</label>
                                    <p class="text-gray-800 font-medium">{{ $user->no_telepon ?? '-' }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-3 md:col-span-2">
                                    <label class="text-xs text-gray-500">Email</label>
                                    <p class="text-gray-800 font-medium">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== JADWAL PEMINJAMAN ==================== -->
                        <div>
                            <div class="flex items-center gap-2 mb-4 pb-2 border-b border-gray-200">
                                <i class="fas fa-calendar-alt text-primary-600"></i>
                                <h3 class="font-semibold text-gray-800">Jadwal Peminjaman</h3>
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Tanggal Mulai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" name="tanggal_mulai" 
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500 focus:ring-1 focus:ring-primary-500"
                                           id="tanggal_mulai"
                                           min="{{ date('Y-m-d') }}" 
                                           value="{{ old('tanggal_mulai', $defaultTanggalMulai) }}" 
                                           required>
                                    <div id="tanggalMulaiWarning" class="text-xs text-amber-600 mt-1 hidden">
                                        <i class="fas fa-clock mr-1"></i> Minimal 15 menit dari sekarang
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Jam Mulai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="time" name="jam_mulai" 
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500 focus:ring-1 focus:ring-primary-500"
                                           id="jam_mulai"
                                           step="60"
                                           value="{{ old('jam_mulai', $defaultJamMulai) }}" 
                                           required>
                                    <div id="jamMulaiError" class="text-xs text-red-500 mt-1 hidden"></div>
                                    <p class="text-xs text-gray-400 mt-1">Format 24 jam (00:00 - 23:59)</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Tanggal Selesai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" name="tanggal_selesai" 
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500 focus:ring-1 focus:ring-primary-500"
                                           id="tanggal_selesai"
                                           min="{{ date('Y-m-d') }}" 
                                           value="{{ old('tanggal_selesai', $defaultTanggalSelesai) }}" 
                                           required>
                                    <div id="tanggalError" class="text-xs text-red-500 mt-1 hidden"></div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Jam Selesai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="time" name="jam_selesai" 
                                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500 focus:ring-1 focus:ring-primary-500"
                                           id="jam_selesai"
                                           step="60"
                                           value="{{ old('jam_selesai', $defaultJamSelesai) }}" 
                                           required>
                                    <div id="jamSelesaiError" class="text-xs text-red-500 mt-1 hidden"></div>
                                    <p class="text-xs text-gray-400 mt-1">Format 24 jam (00:00 - 23:59)</p>
                                </div>
                            </div>
                            
                            <div class="mt-4 bg-blue-50 rounded-lg p-3 flex items-center justify-between flex-wrap gap-2">
                                <div class="flex items-center">
                                    <i class="fas fa-hourglass-half text-blue-600 mr-2"></i>
                                    <span class="text-sm text-gray-700">Durasi Peminjaman:</span>
                                </div>
                                <input type="text" id="durasi" readonly
                                       class="bg-transparent font-semibold text-primary-600 text-right text-sm">
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-info-circle mr-1"></i> Minimal 15 menit, Maksimal 30 hari
                            </p>
                        </div>

                        <!-- ==================== DAFTAR ALAT ==================== -->
                        <div>
                            <div class="flex items-center gap-2 mb-4 pb-2 border-b border-gray-200">
                                <i class="fas fa-tools text-primary-600"></i>
                                <h3 class="font-semibold text-gray-800">Daftar Alat yang Akan Dipinjam</h3>
                            </div>
                            
                            @if($isMultiMode && $alatList->count() > 1)
                                <!-- MODE MULTI -->
                                <div class="space-y-4">
                                    @foreach($alatList as $item)
                                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                                        <div class="bg-gray-50 px-4 py-2 border-b border-gray-200">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <span class="font-bold text-gray-800">{{ $item->kode_alat }}</span>
                                                    <span class="text-gray-600 ml-2">- {{ $item->nama_alat }}</span>
                                                    <div class="flex gap-2 mt-1">
                                                        <span class="text-xs px-2 py-0.5 bg-blue-100 text-blue-700 rounded">{{ $kategoriAlat[$item->kategori] ?? $item->kategori }}</span>
                                                        <span class="text-xs px-2 py-0.5 bg-green-100 text-green-700 rounded">Stok: {{ $item->jumlah_tersedia }} {{ $item->satuan }}</span>
                                                    </div>
                                                </div>
                                                <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">
                                                    <i class="fas fa-check-circle mr-1"></i> Tersedia
                                                </span>
                                            </div>
                                        </div>
                                        <div class="p-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Jumlah <span class="text-red-500">*</span>
                                                    </label>
                                                    <div class="flex items-center gap-2">
                                                        <input type="number" name="jumlah[]" 
                                                               class="jumlah-input w-28 border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500"
                                                               min="1" 
                                                               max="{{ $item->jumlah_tersedia }}" 
                                                               value="1"
                                                               data-stok="{{ $item->jumlah_tersedia }}"
                                                               required>
                                                        <span class="text-gray-600 text-sm">{{ $item->satuan }}</span>
                                                    </div>
                                                    <p class="text-xs text-red-500 mt-1 hidden jumlah-error">⚠️ Jumlah melebihi stok</p>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Keperluan <span class="text-red-500">*</span>
                                                    </label>
                                                    <input type="text" name="keperluan[]" 
                                                           class="keperluan-input w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500"
                                                           placeholder="Keperluan penggunaan"
                                                           required>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                                                    <textarea name="keterangan[]" rows="2" 
                                                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500"
                                                              placeholder="Tambahkan keterangan..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @elseif($singleAlat)
                                <!-- MODE SINGLE -->
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <div class="bg-gray-50 px-4 py-2 border-b border-gray-200">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="font-bold text-gray-800">{{ $singleAlat->kode_alat }}</span>
                                                <span class="text-gray-600 ml-2">- {{ $singleAlat->nama_alat }}</span>
                                                <div class="flex gap-2 mt-1">
                                                    <span class="text-xs px-2 py-0.5 bg-blue-100 text-blue-700 rounded">{{ $kategoriAlat[$singleAlat->kategori] ?? $singleAlat->kategori }}</span>
                                                    <span class="text-xs px-2 py-0.5 bg-green-100 text-green-700 rounded">Stok: {{ $singleAlat->jumlah_tersedia }} {{ $singleAlat->satuan }}</span>
                                                </div>
                                            </div>
                                            <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full">
                                                <i class="fas fa-check-circle mr-1"></i> Tersedia
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        <input type="hidden" name="alat_id" value="{{ $singleAlat->id }}">
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                                    Jumlah <span class="text-red-500">*</span>
                                                </label>
                                                <div class="flex items-center gap-2">
                                                    <button type="button" id="decrementBtn" class="w-8 h-8 border border-gray-300 rounded-lg bg-gray-100 hover:bg-gray-200">
                                                        <i class="fas fa-minus text-gray-600 text-sm"></i>
                                                    </button>
                                                    <input type="number" name="jumlah" id="jumlah" 
                                                           class="w-20 text-center border border-gray-300 rounded-lg py-2 focus:border-primary-500"
                                                           min="1" 
                                                           max="{{ $singleAlat->jumlah_tersedia }}" 
                                                           value="1" 
                                                           required>
                                                    <button type="button" id="incrementBtn" class="w-8 h-8 border border-gray-300 rounded-lg bg-gray-100 hover:bg-gray-200">
                                                        <i class="fas fa-plus text-gray-600 text-sm"></i>
                                                    </button>
                                                    <span class="text-gray-600 text-sm">{{ $singleAlat->satuan }}</span>
                                                </div>
                                                <p id="jumlahError" class="text-xs text-red-500 mt-1 hidden">⚠️ Jumlah melebihi stok</p>
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                                    Keperluan <span class="text-red-500">*</span>
                                                </label>
                                                <textarea name="keperluan" id="keperluan" rows="3" 
                                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500"
                                                          placeholder="Minimal 10 karakter" required></textarea>
                                                <div id="keperluanCounter" class="text-xs text-gray-500 mt-1"></div>
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                                                <textarea name="keterangan" rows="2" 
                                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:border-primary-500"
                                                          placeholder="Tambahkan keterangan..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-8 border border-gray-200 rounded-lg">
                                    <i class="fas fa-tools text-4xl text-gray-300 mb-2"></i>
                                    <p class="text-gray-500">Tidak ada alat yang dipilih</p>
                                    <a href="{{ route('user.alat.index') }}" class="mt-3 inline-block text-primary-600 text-sm">
                                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Alat
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- ==================== LAMPIRAN SURAT ==================== -->
                        <div>
                            <div class="flex items-center gap-2 mb-4 pb-2 border-b border-gray-200">
                                <i class="fas fa-paperclip text-primary-600"></i>
                                <h3 class="font-semibold text-gray-800">Lampiran Surat</h3>
                                <span class="text-xs text-gray-400">(Opsional)</span>
                            </div>
                            
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-5 text-center">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-600 text-sm mb-1">Klik untuk upload file</p>
                                <p class="text-xs text-gray-400 mb-3">PDF, DOC, DOCX, JPG, PNG (Max 2MB)</p>
                                <label class="cursor-pointer">
                                    <input type="file" name="lampiran_surat" 
                                           class="hidden" 
                                           id="lampiranSurat"
                                           accept=".pdf,.doc,.docx,.jpg,.png,.jpeg">
                                    <span class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm transition inline-flex items-center">
                                        <i class="fas fa-folder-open mr-2"></i> Pilih File
                                    </span>
                                </label>
                                <div id="fileInfo" class="mt-3 hidden">
                                    <div class="inline-flex items-center bg-gray-100 rounded-lg px-3 py-1">
                                        <i class="fas fa-file text-primary-500 mr-2"></i>
                                        <span id="fileName" class="text-sm text-gray-600"></span>
                                        <button type="button" id="removeFile" class="ml-2 text-red-500 hover:text-red-700">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== PERATURAN ==================== -->
                        <div class="bg-yellow-50 rounded-lg p-4 border-l-4 border-yellow-500">
                            <div class="flex items-start">
                                <i class="fas fa-gavel text-yellow-600 mr-3 mt-0.5"></i>
                                <div>
                                    <h4 class="font-semibold text-yellow-800 text-sm mb-1">Peraturan Peminjaman Alat</h4>
                                    <ul class="text-xs text-yellow-700 space-y-1">
                                        <li>• Minimal 15 menit sebelum waktu mulai untuk hari ini</li>
                                        <li>• Durasi maksimal 30 hari</li>
                                        <li>• Kembalikan tepat waktu dalam kondisi baik</li>
                                        <li>• Denda Rp 5.000/hari jika terlambat</li>
                                        <li>• Peminjaman akan dikonfirmasi oleh admin maksimal 2x24 jam</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== TOMBOL ==================== -->
                        <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                            <a href="{{ $isMultiMode && $alatList->count() > 1 ? route('user.wishlist-alat.index') : route('user.alat.show', $singleAlat->id ?? 0) }}" 
                               class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition text-gray-700 text-sm">
                                <i class="fas fa-arrow-left mr-2"></i> Kembali
                            </a>
                            <button type="submit" id="submitBtn" 
                                    class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition disabled:opacity-50 disabled:cursor-not-allowed text-sm"
                                    {{ !$isDataLengkap ? 'disabled' : '' }}>
                                <i class="fas fa-paper-plane mr-2"></i> Ajukan Peminjaman
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==================== SIDEBAR RINGKASAN ==================== -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                <div class="bg-primary-600 px-5 py-3">
                    <h3 class="font-semibold text-white flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Ringkasan
                    </h3>
                </div>
                
                <div class="p-5">
                    @if($isMultiMode && $alatList->count() > 1)
                        <div class="text-center mb-4">
                            <div class="bg-blue-50 rounded-lg p-3">
                                <p class="text-xs text-gray-500">Total Alat</p>
                                <p class="text-2xl font-bold text-primary-600">{{ $alatList->count() }}</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 mb-3">
                            <p class="text-xs text-gray-500">Tanggal</p>
                            <p class="text-sm font-medium text-gray-800" id="sidebarTanggal">-</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3 mb-4">
                            <p class="text-xs text-gray-500">Waktu (24 Jam)</p>
                            <p class="text-sm font-medium text-gray-800" id="sidebarWaktu">-</p>
                        </div>
                        <div class="border-t border-gray-200 pt-3">
                            <p class="text-xs font-semibold text-gray-500 mb-2">Daftar Alat</p>
                            <div class="space-y-1 max-h-48 overflow-y-auto">
                                @foreach($alatList as $item)
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-600 truncate">{{ $item->kode_alat }}</span>
                                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif($singleAlat)
                        <div class="bg-primary-50 rounded-lg p-3 mb-4">
                            <p class="text-xs text-gray-500">Alat yang Dipinjam</p>
                            <p class="font-semibold text-gray-800">{{ $singleAlat->kode_alat }} - {{ $singleAlat->nama_alat }}</p>
                            <p class="text-xs text-gray-500 mt-1">Stok: {{ $singleAlat->jumlah_tersedia }} {{ $singleAlat->satuan }}</p>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Tanggal</span>
                                <span class="font-medium" id="ringkasanTanggal">-</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Waktu (24 Jam)</span>
                                <span class="font-medium" id="ringkasanWaktu">-</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Durasi</span>
                                <span class="font-medium" id="ringkasanDurasi">-</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Jumlah</span>
                                <span class="font-medium" id="ringkasanJumlah">-</span>
                            </div>
                        </div>
                    @else
                        <p class="text-center text-gray-500 text-sm py-4">Belum ada alat yang dipilih</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const isMultiMode = {{ isset($isMultiMode) && $isMultiMode && isset($alatList) && $alatList->count() > 1 ? 'true' : 'false' }};
    const isDataLengkap = {{ $isDataLengkap ? 'true' : 'false' }};
    
    // Elements
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    const jamMulai = document.getElementById('jam_mulai');
    const jamSelesai = document.getElementById('jam_selesai');
    const durasiInput = document.getElementById('durasi');
    const submitBtn = document.getElementById('submitBtn');
    const sidebarTanggal = document.getElementById('sidebarTanggal');
    const sidebarWaktu = document.getElementById('sidebarWaktu');
    
    // Ringkasan elements for single mode
    const ringkasanTanggal = document.getElementById('ringkasanTanggal');
    const ringkasanWaktu = document.getElementById('ringkasanWaktu');
    const ringkasanDurasi = document.getElementById('ringkasanDurasi');
    const ringkasanJumlah = document.getElementById('ringkasanJumlah');
    
    // Format date to Indonesian
    function formatDateIndonesian(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return `${days[date.getDay()]}, ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
    }
    
    // Format time to 24-hour format
    function formatTime24(timeString) {
        if (!timeString) return '-';
        return timeString.substring(0, 5);
    }
    
    // Hitung durasi dengan lebih fleksibel (bisa beda hari dan jam berapa saja)
    function hitungDurasi() {
        if (!tanggalMulai.value || !tanggalSelesai.value || !jamMulai.value || !jamSelesai.value) {
            durasiInput.value = '-';
            if (ringkasanDurasi) ringkasanDurasi.textContent = '-';
            return;
        }
        
        const start = new Date(`${tanggalMulai.value}T${jamMulai.value}:00`);
        const end = new Date(`${tanggalSelesai.value}T${jamSelesai.value}:00`);
        
        // Validasi: waktu selesai harus setelah waktu mulai
        if (end <= start) {
            durasiInput.value = '⚠️ Waktu selesai harus setelah waktu mulai';
            if (ringkasanDurasi) ringkasanDurasi.textContent = 'Waktu tidak valid';
            return;
        }
        
        const diffMs = end - start;
        const diffMins = diffMs / (1000 * 60);
        const diffHours = diffMins / 60;
        const diffDays = Math.floor(diffHours / 24);
        const remainingHours = Math.floor(diffHours % 24);
        const remainingMins = Math.floor(diffMins % 60);
        
        let text = '';
        if (diffDays > 0) text += `${diffDays} Hari `;
        if (remainingHours > 0) text += `${remainingHours} Jam `;
        if (remainingMins > 0) text += `${remainingMins} Menit`;
        if (text === '') text = '0 Menit';
        
        // Validasi minimal dan maksimal
        if (diffMins < 15) {
            text = '⚠️ Minimal 15 menit';
        } else if (diffDays > 30) {
            text = '⚠️ Maksimal 30 hari';
        }
        
        durasiInput.value = text;
        if (ringkasanDurasi) {
            ringkasanDurasi.textContent = text.replace('⚠️ ', '');
        }
    }
    
    // Validasi minimal 15 menit untuk peminjaman hari ini
    function validateTodayBooking() {
        const now = new Date();
        const todayStr = now.toISOString().split('T')[0];
        const jamMulaiError = document.getElementById('jamMulaiError');
        const tanggalMulaiWarning = document.getElementById('tanggalMulaiWarning');
        
        if (tanggalMulai.value === todayStr) {
            const minTime = new Date(now);
            minTime.setMinutes(minTime.getMinutes() + 15);
            const minHour = minTime.getHours().toString().padStart(2, '0');
            const minMinute = minTime.getMinutes().toString().padStart(2, '0');
            const minJam = `${minHour}:${minMinute}`;
            
            if (jamMulai.value < minJam) {
                if (jamMulaiError) {
                    jamMulaiError.textContent = `Minimal jam ${minJam} (format 24 jam)`;
                    jamMulaiError.classList.remove('hidden');
                }
                if (tanggalMulaiWarning) tanggalMulaiWarning.classList.remove('hidden');
                return false;
            }
        }
        if (jamMulaiError) jamMulaiError.classList.add('hidden');
        if (tanggalMulaiWarning) tanggalMulaiWarning.classList.add('hidden');
        return true;
    }
    
    // Update sidebar multi mode
    function updateSidebarMulti() {
        if (isMultiMode && sidebarTanggal && sidebarWaktu) {
            if (tanggalMulai && tanggalMulai.value) {
                sidebarTanggal.textContent = formatDateIndonesian(tanggalMulai.value);
            }
            if (jamMulai && jamMulai.value && jamSelesai && jamSelesai.value) {
                sidebarWaktu.textContent = `${formatTime24(jamMulai.value)} - ${formatTime24(jamSelesai.value)}`;
            }
        }
    }
    
    // Update ringkasan single mode
    function updateRingkasanSingle() {
        if (!isMultiMode) {
            if (ringkasanTanggal && tanggalMulai && tanggalMulai.value) {
                ringkasanTanggal.textContent = formatDateIndonesian(tanggalMulai.value);
            }
            if (ringkasanWaktu && jamMulai && jamMulai.value && jamSelesai && jamSelesai.value) {
                ringkasanWaktu.textContent = `${formatTime24(jamMulai.value)} - ${formatTime24(jamSelesai.value)}`;
            }
            if (ringkasanJumlah && document.getElementById('jumlah')) {
                ringkasanJumlah.textContent = document.getElementById('jumlah').value + ' ' + ('{{ $singleAlat->satuan ?? '' }}');
            }
        }
    }
    
    // Update semua
    function updateAll() {
        hitungDurasi();
        updateSidebarMulti();
        updateRingkasanSingle();
        validateTodayBooking();
        
        let isValid = true;
        
        if (isMultiMode) {
            document.querySelectorAll('.jumlah-input').forEach(input => {
                const stok = parseInt(input.dataset.stok);
                const jumlah = parseInt(input.value);
                if (isNaN(jumlah) || jumlah < 1 || jumlah > stok) isValid = false;
            });
            document.querySelectorAll('.keperluan-input').forEach(input => {
                if (!input.value.trim() || input.value.trim().length < 10) isValid = false;
            });
        } else {
            const jumlah = document.getElementById('jumlah');
            const keperluan = document.getElementById('keperluan');
            const maxJumlah = {{ $singleAlat->jumlah_tersedia ?? 0 }};
            if (jumlah && (parseInt(jumlah.value) > maxJumlah || parseInt(jumlah.value) < 1)) isValid = false;
            if (keperluan && keperluan.value.trim().length < 10) isValid = false;
        }
        
        if (submitBtn) submitBtn.disabled = !isValid || !isDataLengkap;
    }
    
    // File upload
    const lampiranSurat = document.getElementById('lampiranSurat');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const removeFile = document.getElementById('removeFile');
    
    if (lampiranSurat) {
        lampiranSurat.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png', 'image/jpg'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Gunakan PDF, DOC, DOCX, JPG, atau PNG.');
                    this.value = '';
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    this.value = '';
                    return;
                }
                fileName.textContent = file.name;
                fileInfo.classList.remove('hidden');
            }
        });
    }
    
    if (removeFile) {
        removeFile.addEventListener('click', function() {
            lampiranSurat.value = '';
            fileInfo.classList.add('hidden');
        });
    }
    
    // Event listeners
    if (tanggalMulai) tanggalMulai.addEventListener('change', updateAll);
    if (tanggalSelesai) tanggalSelesai.addEventListener('change', updateAll);
    if (jamMulai) jamMulai.addEventListener('change', updateAll);
    if (jamSelesai) jamSelesai.addEventListener('change', updateAll);
    
    // Multi mode
    if (isMultiMode) {
        document.querySelectorAll('.jumlah-input').forEach(input => {
            input.addEventListener('input', function() {
                const stok = parseInt(this.dataset.stok);
                const jumlah = parseInt(this.value);
                const errorSpan = this.closest('div').querySelector('.jumlah-error');
                if (errorSpan) {
                    if (jumlah > stok || isNaN(jumlah)) {
                        errorSpan.classList.remove('hidden');
                    } else {
                        errorSpan.classList.add('hidden');
                    }
                }
                updateAll();
            });
        });
        document.querySelectorAll('.keperluan-input').forEach(input => {
            input.addEventListener('input', updateAll);
        });
    }
    
    // Single mode
    @if(!$isMultiMode && isset($singleAlat))
    const maxJumlah = {{ $singleAlat->jumlah_tersedia }};
    const jumlahInput = document.getElementById('jumlah');
    const decrementBtn = document.getElementById('decrementBtn');
    const incrementBtn = document.getElementById('incrementBtn');
    const jumlahError = document.getElementById('jumlahError');
    const keperluan = document.getElementById('keperluan');
    const keperluanCounter = document.getElementById('keperluanCounter');
    
    function updateJumlah(value) {
        let newVal = parseInt(value);
        if (isNaN(newVal)) newVal = 1;
        if (newVal > maxJumlah) newVal = maxJumlah;
        if (newVal < 1) newVal = 1;
        jumlahInput.value = newVal;
        if (newVal > maxJumlah) {
            if (jumlahError) jumlahError.classList.remove('hidden');
        } else {
            if (jumlahError) jumlahError.classList.add('hidden');
        }
        if (ringkasanJumlah) ringkasanJumlah.textContent = newVal + ' {{ $singleAlat->satuan }}';
        updateAll();
    }
    
    function updateKeperluanCounter() {
        const len = keperluan.value.length;
        if (keperluanCounter) {
            if (len >= 10) {
                keperluanCounter.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-1"></i> ' + len + '/10 karakter (OK)';
            } else {
                keperluanCounter.innerHTML = '<i class="fas fa-exclamation-circle text-red-500 mr-1"></i> ' + len + '/10 karakter (Minimal 10)';
            }
        }
        updateAll();
    }
    
    if (decrementBtn) decrementBtn.addEventListener('click', () => updateJumlah(parseInt(jumlahInput.value) - 1));
    if (incrementBtn) incrementBtn.addEventListener('click', () => updateJumlah(parseInt(jumlahInput.value) + 1));
    if (jumlahInput) {
        jumlahInput.addEventListener('change', () => updateJumlah(jumlahInput.value));
        jumlahInput.addEventListener('input', () => updateJumlah(jumlahInput.value));
    }
    if (keperluan) {
        keperluan.addEventListener('input', updateKeperluanCounter);
        updateKeperluanCounter();
    }
    @endif
    
    // Set default values
    const now = new Date();
    const minDateTime = new Date(now.getTime() + 15 * 60000);
    const minDateStr = minDateTime.toISOString().split('T')[0];
    
    if (tanggalMulai && !tanggalMulai.value) tanggalMulai.value = minDateStr;
    if (tanggalSelesai && !tanggalSelesai.value && tanggalMulai) {
        tanggalSelesai.value = tanggalMulai.value;
    }
    
    if (jamMulai && !jamMulai.value) {
        const hour = minDateTime.getHours().toString().padStart(2, '0');
        const minute = Math.ceil(minDateTime.getMinutes() / 15) * 15;
        let h = hour;
        let m = minute;
        if (m >= 60) { 
            h = (parseInt(hour) + 1).toString().padStart(2, '0'); 
            m = 0; 
        }
        if (parseInt(h) >= 24) h = '23';
        jamMulai.value = `${h}:${m.toString().padStart(2, '0')}`;
    }
    
    if (jamSelesai && !jamSelesai.value && jamMulai) {
        const [startHour, startMinute] = jamMulai.value.split(':').map(Number);
        let endHour = startHour + 2;
        let endMinute = startMinute;
        if (endHour >= 24) { 
            endHour = 23; 
            endMinute = 59; 
        }
        jamSelesai.value = `${endHour.toString().padStart(2, '0')}:${endMinute.toString().padStart(2, '0')}`;
    }
    
    updateAll();
});
</script>
@endsection