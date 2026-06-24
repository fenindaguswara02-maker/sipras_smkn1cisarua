@extends('layouts.user')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('header-actions')
<div class="flex items-center space-x-3">
    <button onclick="openUsernameModal()" class="inline-flex items-center px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow">
        <i class="fas fa-at mr-2"></i>
        Ubah Username
    </button>
    <button onclick="openPasswordModal()" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow">
        <i class="fas fa-key mr-2"></i>
        Ubah Password
    </button>
</div>
@endsection

@section('content')
<div class="p-6">
    <!-- PROFILE HEADER - HERO SECTION -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-2xl p-8 mb-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mt-20 -mr-20"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -mb-16 -ml-16"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start gap-8">
            <!-- Foto Profil dengan Upload -->
            <div class="flex-shrink-0">
                <div class="relative group">
                    <div class="w-32 h-32 rounded-2xl border-4 border-white shadow-xl overflow-hidden bg-white" id="profileImageContainer">
                        @if(auth()->user()->foto)
                            <img src="{{ asset('storage/' . auth()->user()->foto) }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 class="w-full h-full object-cover"
                                 id="profileImage">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center" id="profileImagePlaceholder">
                                <i class="fas fa-user text-5xl text-primary-600"></i>
                            </div>
                        @endif
                    </div>
                    
                    <label for="photoUpload" 
                           class="absolute -bottom-2 -right-2 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-shadow duration-200 cursor-pointer group">
                        <i class="fas fa-camera text-primary-600 group-hover:scale-110 transition-transform"></i>
                        <input type="file" id="photoUpload" class="hidden" accept="image/jpeg,image/png,image/jpg,image/gif">
                    </label>
                    
                    <div id="uploadProgress" class="absolute inset-0 bg-black bg-opacity-50 rounded-2xl flex items-center justify-center hidden">
                        <div class="text-center">
                            <div class="w-10 h-10 border-4 border-white border-t-transparent rounded-full animate-spin mb-2"></div>
                            <p class="text-white text-xs">Mengupload...</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-3xl font-bold mb-2">{{ auth()->user()->name }}</h2>
                <div class="mb-3">
                    <div class="inline-flex items-center px-4 py-1.5 bg-white bg-opacity-20 rounded-full text-sm font-medium backdrop-blur-sm">
                        <i class="fas fa-at mr-2"></i>
                        @username: {{ auth()->user()->username ?? 'Belum diatur' }}
                        <span class="ml-2 text-xs bg-blue-500 text-white px-2 py-0.5 rounded-full">
                            <i class="fas fa-edit mr-1"></i> Dapat diubah
                        </span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                    <span class="px-4 py-1.5 bg-white bg-opacity-20 rounded-full text-sm font-medium backdrop-blur-sm">
                        <i class="fas fa-id-card mr-2"></i>
                        {{ auth()->user()->nis_nip ?? 'NIS/NIP belum diisi' }}
                    </span>
                    <span class="px-4 py-1.5 bg-white bg-opacity-20 rounded-full text-sm font-medium backdrop-blur-sm">
                        <i class="fas fa-tag mr-2"></i>
                        {{ ucfirst(auth()->user()->jenis_pengaju ?? auth()->user()->role) }}
                    </span>
                    @if(auth()->user()->role)
                    <span class="px-4 py-1.5 bg-white bg-opacity-20 rounded-full text-sm font-medium backdrop-blur-sm">
                        <i class="fas fa-user-tag mr-2"></i>
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- TABS NAVIGATION -->
    <div class="mb-6 border-b border-gray-200">
        <div class="flex flex-wrap -mb-px">
            <button type="button" 
                    onclick="switchTab('pribadi')" 
                    id="tabPribadiBtn"
                    class="inline-flex items-center px-5 py-3 border-b-2 border-primary-600 text-primary-600 font-medium text-sm transition-colors duration-200">
                <i class="fas fa-user mr-2"></i>
                Informasi Pribadi
            </button>
            <button type="button" 
                    onclick="switchTab('akademik')" 
                    id="tabAkademikBtn"
                    class="inline-flex items-center px-5 py-3 border-b-2 border-transparent hover:border-gray-300 text-gray-500 hover:text-gray-700 font-medium text-sm transition-colors duration-200">
                <i class="fas fa-graduation-cap mr-2"></i>
                Data Akademik
            </button>
            <button type="button" 
                    onclick="switchTab('status')" 
                    id="tabStatusBtn"
                    class="inline-flex items-center px-5 py-3 border-b-2 border-transparent hover:border-gray-300 text-gray-500 hover:text-gray-700 font-medium text-sm transition-colors duration-200">
                <i class="fas fa-shield-alt mr-2"></i>
                Status Akun
            </button>
        </div>
    </div>

    <!-- TAB CONTENT: INFORMASI PRIBADI -->
    <div id="tabPribadi" class="tab-content block">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-user-circle text-primary-600 mr-3 text-xl"></i>
                        Informasi Pribadi
                    </h3>
                    <button onclick="openPribadiModal()" class="text-sm text-primary-600 hover:text-primary-700 flex items-center">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-5">
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-at text-cyan-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs text-gray-500 mb-1">Username</p>
                                    <button onclick="openUsernameModal()" class="text-xs text-cyan-600 hover:text-cyan-700">
                                        <i class="fas fa-edit mr-1"></i> Ubah
                                    </button>
                                </div>
                                <p class="font-medium text-gray-900">{{ auth()->user()->username ?? '-' }}</p>
                                <p class="text-xs text-gray-400 mt-1">Klik "Ubah" untuk mengganti username</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">Nama Lengkap</p>
                                <p class="font-medium text-gray-900">{{ auth()->user()->name ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-id-card text-purple-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">NIS / NIP</p>
                                <p class="font-medium text-gray-900">{{ auth()->user()->nis_nip ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-envelope text-indigo-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">Email</p>
                                <p class="font-medium text-gray-900 break-all">{{ auth()->user()->email ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-5">
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-phone-alt text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">No. Telepon</p>
                                <p class="font-medium text-gray-900">{{ auth()->user()->no_telepon ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-tag text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">Jenis Pengaju</p>
                                <p class="font-medium text-gray-900">{{ ucfirst(auth()->user()->jenis_pengaju ?? '-') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-calendar text-yellow-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 mb-1">Member Sejak</p>
                                <p class="font-medium text-gray-900">
                                    {{ auth()->user()->created_at ? \Carbon\Carbon::parse(auth()->user()->created_at)->format('d F Y') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB CONTENT: DATA AKADEMIK -->
    <div id="tabAkademik" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-graduation-cap text-green-600 mr-3 text-xl"></i>
                        Data Akademik
                    </h3>
                    <button type="button" 
                            onclick="openAkademikModal()" 
                            class="text-sm text-green-600 hover:text-green-700 flex items-center">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start p-4 bg-gradient-to-r from-cyan-50 to-teal-50 rounded-xl border border-cyan-100">
                        <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-at text-cyan-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-gray-500 mb-1">Username</p>
                                <button onclick="openUsernameModal()" class="text-xs text-cyan-600 hover:text-cyan-700">
                                    <i class="fas fa-edit mr-1"></i> Ubah
                                </button>
                            </div>
                            <p class="text-lg font-semibold text-gray-900">{{ auth()->user()->username ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-user-tag text-green-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Status / Jenis Pengaju</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ ucfirst(auth()->user()->jenis_pengaju ?? 'Belum diatur') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start p-4 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-id-card text-blue-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">NIS / NIP</p>
                            <p class="text-lg font-semibold text-gray-900">{{ auth()->user()->nis_nip ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Card Kelas - Hanya untuk SISWA -->
                    <div class="flex items-start p-4 bg-purple-50 rounded-xl border border-purple-100" id="kelasDisplayCard">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-university text-purple-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Kelas</p>
                            <p class="font-medium text-gray-900 text-lg" id="kelasDisplayValue">{{ auth()->user()->kelas ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Card Jurusan - Hanya untuk SISWA -->
                    <div class="flex items-start p-4 bg-indigo-50 rounded-xl border border-indigo-100" id="jurusanDisplayCard">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-book text-indigo-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Jurusan</p>
                            <p class="font-medium text-gray-900 text-lg" id="jurusanDisplayValue">{{ auth()->user()->jurusan ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-3">
                            <i class="fas fa-info-circle text-primary-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 mb-1">Ringkasan Akademik</h4>
                            <p class="text-sm text-gray-600" id="ringkasanAkademik">
                                @if(auth()->user()->jenis_pengaju == 'siswa')
                                    Anda terdaftar sebagai siswa 
                                    @if(auth()->user()->jurusan) Jurusan {{ auth()->user()->jurusan }} @endif
                                    @if(auth()->user()->kelas) Kelas {{ auth()->user()->kelas }} @endif.
                                @elseif(auth()->user()->jenis_pengaju == 'guru')
                                    Anda terdaftar sebagai guru.
                                @elseif(auth()->user()->jenis_pengaju == 'staf')
                                    Anda terdaftar sebagai staf.
                                @else
                                    Silakan lengkapi data akademik Anda.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB CONTENT: STATUS AKUN -->
    <div id="tabStatus" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-shield-alt text-primary-600 mr-3 text-xl"></i>
                    Status Akun
                </h3>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start p-4 bg-gradient-to-r from-cyan-50 to-teal-50 rounded-xl border border-cyan-100">
                        <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-at text-cyan-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-gray-500 mb-1">Username</p>
                                <button onclick="openUsernameModal()" class="text-xs text-cyan-600 hover:text-cyan-700">
                                    <i class="fas fa-edit mr-1"></i> Ubah
                                </button>
                            </div>
                            <p class="text-lg font-semibold text-gray-900">{{ auth()->user()->username ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-circle text-green-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Status Akun</p>
                            <p class="text-lg font-semibold text-gray-900">
                                @if(auth()->user()->status == 'active')
                                    <span class="flex items-center"><i class="fas fa-check-circle text-green-600 mr-2"></i> Aktif</span>
                                @else
                                    <span class="flex items-center"><i class="fas fa-times-circle text-red-600 mr-2"></i> Nonaktif</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start p-4 bg-purple-50 rounded-xl border border-purple-100">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Member Sejak</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ auth()->user()->created_at ? \Carbon\Carbon::parse(auth()->user()->created_at)->format('d/m/Y') : '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start p-4 bg-indigo-50 rounded-xl border border-indigo-100">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-clock text-indigo-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 mb-1">Terakhir Login</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ auth()->user()->last_login_at ? \Carbon\Carbon::parse(auth()->user()->last_login_at)->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT USERNAME -->
<div id="usernameModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
    <div class="relative mx-auto my-8 p-4 w-full max-w-md">
        <div class="bg-white rounded-xl shadow-xl">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-at text-cyan-600 mr-3"></i>
                    Ubah Username
                </h3>
                <button onclick="closeUsernameModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6">
                <form id="usernameForm">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Username Saat Ini</label>
                            <input type="text" value="{{ auth()->user()->username ?? 'Belum diatur' }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100" readonly disabled>
                        </div>
                        <div>
                            <label for="new_username" class="block text-sm font-medium text-gray-700 mb-2">Username Baru <span class="text-red-500">*</span></label>
                            <input type="text" id="new_username" name="username" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="Contoh: john123, andri90" required>
                            <div id="usernameFeedback" class="mt-2"></div>
                            <div class="mt-2 p-3 bg-blue-50 rounded-lg">
                                <p class="text-xs text-blue-700">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    <strong>Persyaratan Username:</strong><br>
                                    • Minimal 3 karakter<br>
                                    • Harus mengandung huruf DAN angka<br>
                                    • Hanya huruf dan angka (tanpa spasi)
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end space-x-3 mt-6 pt-5 border-t">
                        <button type="button" onclick="closeUsernameModal()" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</button>
                        <button type="submit" id="submitUsernameBtn" class="px-8 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg"><i class="fas fa-save mr-2"></i> Simpan Username</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT INFORMASI PRIBADI -->
<div id="pribadiModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
    <div class="relative mx-auto my-8 p-4 w-full max-w-2xl">
        <div class="bg-white rounded-xl shadow-xl">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-user-circle text-primary-600 mr-3"></i>
                    Edit Informasi Pribadi
                </h3>
                <button onclick="closePribadiModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6">
                <form action="{{ route('profil.update-pribadi') }}" method="POST" id="pribadiForm">
                    @csrf
                    @method('PUT')
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                            <div class="flex items-center gap-2">
                                <input type="text" value="{{ auth()->user()->username ?? 'Belum diatur' }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-3 bg-gray-100" readonly disabled>
                                <button type="button" onclick="closePribadiModal(); openUsernameModal();" class="px-4 py-3 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg"><i class="fas fa-edit"></i></button>
                            </div>
                        </div>
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ auth()->user()->name }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" required>
                        </div>
                        <div>
                            <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                            <input type="text" id="no_telepon" name="no_telepon" value="{{ auth()->user()->no_telepon }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" placeholder="081234567890">
                        </div>
                    </div>
                    <div class="flex items-center justify-end space-x-3 mt-8 pt-5 border-t">
                        <button type="button" onclick="closePribadiModal()" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</button>
                        <button type="submit" class="px-8 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg"><i class="fas fa-save mr-2"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT DATA AKADEMIK -->
<div id="akademikModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
    <div class="relative mx-auto my-8 p-4 w-full max-w-2xl">
        <div class="bg-white rounded-xl shadow-xl">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-graduation-cap text-green-600 mr-3"></i>
                    Edit Data Akademik
                </h3>
                <button onclick="closeAkademikModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            
            <div class="p-6">
                <form action="{{ route('profil.update-akademik') }}" method="POST" id="akademikForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-5">
                        <!-- Status / Jenis Pengaju - SELECT OPTION -->
                        <div>
                            <label for="jenis_pengaju" class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select id="jenis_pengaju" 
                                    name="jenis_pengaju" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="siswa" {{ auth()->user()->jenis_pengaju == 'siswa' ? 'selected' : '' }}>Siswa</option>
                                <option value="guru" {{ auth()->user()->jenis_pengaju == 'guru' ? 'selected' : '' }}>Guru</option>
                                <option value="staf" {{ auth()->user()->jenis_pengaju == 'staf' ? 'selected' : '' }}>Staf</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i> Pilih status Anda saat ini
                            </p>
                        </div>

                        <!-- NIS / NIP -->
                        <div>
                            <label for="nis_nip" class="block text-sm font-medium text-gray-700 mb-2">
                                NIS / NIP
                            </label>
                            <input type="text" 
                                   id="nis_nip" 
                                   name="nis_nip" 
                                   value="{{ auth()->user()->nis_nip }}" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                   placeholder="Masukkan NIS atau NIP">
                        </div>

                        <!-- Kelas - HANYA untuk SISWA -->
                        <div id="kelasField">
                            <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">
                                Kelas
                            </label>
                            <select id="kelas" 
                                    name="kelas" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                                <option value="">Pilih Kelas</option>
                                <option value="10" {{ auth()->user()->kelas == '10' ? 'selected' : '' }}>10</option>
                                <option value="11" {{ auth()->user()->kelas == '11' ? 'selected' : '' }}>11</option>
                                <option value="12" {{ auth()->user()->kelas == '12' ? 'selected' : '' }}>12</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i> Pilih kelas (10, 11, atau 12) - khusus untuk siswa
                            </p>
                        </div>

                        <!-- Jurusan - HANYA untuk SISWA -->
                        <div id="jurusanField">
                            <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">
                                Jurusan
                            </label>
                            <select id="jurusan" 
                                    name="jurusan" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                                <option value="">Pilih Jurusan</option>
                                <option value="RPL" {{ auth()->user()->jurusan == 'RPL' ? 'selected' : '' }}>RPL (Rekayasa Perangkat Lunak)</option>
                                <option value="MPLB" {{ auth()->user()->jurusan == 'MPLB' ? 'selected' : '' }}>MPLB (Manajemen Perkantoran)</option>
                                <option value="TKR" {{ auth()->user()->jurusan == 'TKR' ? 'selected' : '' }}>TKR (Teknik Kendaraan Ringan)</option>
                                <option value="Perhotelan" {{ auth()->user()->jurusan == 'Perhotelan' ? 'selected' : '' }}>Perhotelan</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i> Pilih jurusan Anda - khusus untuk siswa
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 mt-8 pt-5 border-t border-gray-200">
                        <button type="button" 
                                onclick="closeAkademikModal()"
                                class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-8 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors flex items-center">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL UBAH PASSWORD -->
<div id="passwordModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
    <div class="relative mx-auto my-8 p-4 w-full max-w-md">
        <div class="bg-white rounded-xl shadow-xl">
            <div class="flex justify-between items-center p-6 border-b">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-key text-primary-600 mr-3"></i>
                    Ubah Password
                </h3>
                <button onclick="closePasswordModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>
            <div class="p-6">
                <form id="passwordForm">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Password Lama <span class="text-red-500">*</span></label>
                            <input type="password" id="current_password" name="current_password" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" required>
                            <p class="text-xs text-red-500 mt-1 hidden" id="currentPasswordError"></p>
                        </div>
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru <span class="text-red-500">*</span></label>
                            <input type="password" id="new_password" name="new_password" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" required>
                            <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                                <div id="lengthCheck" class="text-gray-500"><i class="fas fa-times-circle mr-1 text-red-500"></i> Min. 8 karakter</div>
                                <div id="uppercaseCheck" class="text-gray-500"><i class="fas fa-times-circle mr-1 text-red-500"></i> Huruf besar</div>
                                <div id="lowercaseCheck" class="text-gray-500"><i class="fas fa-times-circle mr-1 text-red-500"></i> Huruf kecil</div>
                                <div id="numberCheck" class="text-gray-500"><i class="fas fa-times-circle mr-1 text-red-500"></i> Angka</div>
                            </div>
                        </div>
                        <div>
                            <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500" required>
                            <p class="text-xs text-red-500 mt-1 hidden" id="confirmPasswordError">Password tidak cocok</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-end space-x-3 mt-8 pt-5 border-t">
                        <button type="button" onclick="closePasswordModal()" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Batal</button>
                        <button type="submit" id="submitPasswordBtn" class="px-8 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg"><i class="fas fa-save mr-2"></i> Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notifikasi -->
<div id="toast" class="fixed top-5 right-5 z-50 hidden">
    <div class="bg-white rounded-xl shadow-2xl border-l-4 border-green-600 p-4 min-w-[320px]">
        <div class="flex items-start">
            <div id="toastIcon" class="flex-shrink-0 mr-3"><i class="fas fa-check-circle text-green-500 text-xl"></i></div>
            <div class="flex-1"><p id="toastMessage" class="text-sm font-medium text-gray-900"></p></div>
            <button onclick="hideToast()" class="ml-4 text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
    </div>
</div>

<form id="deletePhotoForm" method="POST" action="{{ route('profil.delete-photo') }}" class="hidden">@csrf @method('DELETE')</form>

@endsection

@push('scripts')
<script>
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastIcon = document.getElementById('toastIcon');
    const toastMessage = document.getElementById('toastMessage');
    let icon = '', borderColor = '';
    if (type === 'success') { icon = '<i class="fas fa-check-circle text-green-500 text-xl"></i>'; borderColor = 'border-green-600'; }
    else if (type === 'error') { icon = '<i class="fas fa-exclamation-circle text-red-500 text-xl"></i>'; borderColor = 'border-red-600'; }
    else { icon = '<i class="fas fa-info-circle text-blue-500 text-xl"></i>'; borderColor = 'border-blue-600'; }
    toastIcon.innerHTML = icon;
    toast.querySelector('.bg-white').className = `bg-white rounded-xl shadow-2xl border-l-4 ${borderColor} p-4 min-w-[320px]`;
    toastMessage.textContent = message;
    toast.classList.remove('hidden');
    setTimeout(() => { hideToast(); }, 5000);
}
function hideToast() { document.getElementById('toast').classList.add('hidden'); }
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
    document.getElementById('tab' + tabName.charAt(0).toUpperCase() + tabName.slice(1)).classList.remove('hidden');
    const btns = { pribadi: document.getElementById('tabPribadiBtn'), akademik: document.getElementById('tabAkademikBtn'), status: document.getElementById('tabStatusBtn') };
    Object.values(btns).forEach(btn => { if(btn) { btn.classList.remove('border-primary-600', 'text-primary-600'); btn.classList.add('border-transparent', 'text-gray-500'); } });
    if(btns[tabName]) { btns[tabName].classList.remove('border-transparent', 'text-gray-500'); btns[tabName].classList.add('border-primary-600', 'text-primary-600'); }
    localStorage.setItem('activeProfileTab', tabName);
}
function openUsernameModal() { document.getElementById('usernameModal').classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
function closeUsernameModal() { document.getElementById('usernameModal').classList.add('hidden'); document.body.style.overflow = 'auto'; }
function openPribadiModal() { document.getElementById('pribadiModal').classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
function closePribadiModal() { document.getElementById('pribadiModal').classList.add('hidden'); document.body.style.overflow = 'auto'; }
function openAkademikModal() { document.getElementById('akademikModal').classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
function closeAkademikModal() { document.getElementById('akademikModal').classList.add('hidden'); document.body.style.overflow = 'auto'; }
function openPasswordModal() { document.getElementById('passwordModal').classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
function closePasswordModal() { document.getElementById('passwordModal').classList.add('hidden'); document.body.style.overflow = 'auto'; }

// Fungsi untuk mengontrol tampilan field Kelas dan Jurusan berdasarkan jenis pengaju
// SISWA: Kelas dan Jurusan WAJIB
// GURU: SEMBUNYIKAN Kelas dan Jurusan
// STAF: SEMBUNYIKAN Kelas dan Jurusan
function toggleAkademikFields(jenisPengaju) {
    const kelasField = document.getElementById('kelasField');
    const jurusanField = document.getElementById('jurusanField');
    const kelasDisplayCard = document.getElementById('kelasDisplayCard');
    const jurusanDisplayCard = document.getElementById('jurusanDisplayCard');
    const ringkasanAkademik = document.getElementById('ringkasanAkademik');
    
    // Ambil nilai saat ini dari database
    const currentKelas = "{{ auth()->user()->kelas }}";
    const currentJurusan = "{{ auth()->user()->jurusan }}";
    
    if (jenisPengaju === 'siswa') {
        // Siswa: Kelas dan Jurusan WAJIB diisi
        if (kelasField) kelasField.style.display = 'block';
        if (jurusanField) jurusanField.style.display = 'block';
        if (kelasDisplayCard) kelasDisplayCard.style.display = 'flex';
        if (jurusanDisplayCard) jurusanDisplayCard.style.display = 'flex';
        
        // Update ringkasan
        if (ringkasanAkademik) {
            ringkasanAkademik.innerHTML = `Anda terdaftar sebagai siswa ${currentJurusan ? 'Jurusan ' + currentJurusan : ''} ${currentKelas ? 'Kelas ' + currentKelas : ''}.`;
        }
        
        // Buat field required
        document.getElementById('kelas')?.setAttribute('required', 'required');
        document.getElementById('jurusan')?.setAttribute('required', 'required');
        
    } else if (jenisPengaju === 'guru') {
        // Guru: SEMBUNYIKAN Kelas dan Jurusan
        if (kelasField) kelasField.style.display = 'none';
        if (jurusanField) jurusanField.style.display = 'none';
        if (kelasDisplayCard) kelasDisplayCard.style.display = 'none';
        if (jurusanDisplayCard) jurusanDisplayCard.style.display = 'none';
        
        // Update ringkasan
        if (ringkasanAkademik) {
            ringkasanAkademik.innerHTML = `Anda terdaftar sebagai guru.`;
        }
        
        // Hapus required
        document.getElementById('kelas')?.removeAttribute('required');
        document.getElementById('jurusan')?.removeAttribute('required');
        
    } else if (jenisPengaju === 'staf') {
        // Staf: SEMBUNYIKAN Kelas dan Jurusan
        if (kelasField) kelasField.style.display = 'none';
        if (jurusanField) jurusanField.style.display = 'none';
        if (kelasDisplayCard) kelasDisplayCard.style.display = 'none';
        if (jurusanDisplayCard) jurusanDisplayCard.style.display = 'none';
        
        // Update ringkasan
        if (ringkasanAkademik) {
            ringkasanAkademik.innerHTML = `Anda terdaftar sebagai staf.`;
        }
        
        // Hapus required
        document.getElementById('kelas')?.removeAttribute('required');
        document.getElementById('jurusan')?.removeAttribute('required');
        
    } else {
        // Default: tampilkan semua
        if (kelasField) kelasField.style.display = 'block';
        if (jurusanField) jurusanField.style.display = 'block';
    }
}

// Update tampilan display card berdasarkan data
function updateDisplayCards() {
    const jenisPengaju = "{{ auth()->user()->jenis_pengaju }}";
    const currentKelas = "{{ auth()->user()->kelas }}";
    const currentJurusan = "{{ auth()->user()->jurusan }}";
    
    document.getElementById('kelasDisplayValue').innerHTML = currentKelas || '-';
    document.getElementById('jurusanDisplayValue').innerHTML = currentJurusan || '-';
    
    toggleAkademikFields(jenisPengaju);
}

function checkPasswordStrength(password) {
    const checks = { length: document.getElementById('lengthCheck'), uppercase: document.getElementById('uppercaseCheck'), lowercase: document.getElementById('lowercaseCheck'), number: document.getElementById('numberCheck') };
    if(password.length >= 8) { checks.length.innerHTML = '<i class="fas fa-check-circle mr-1 text-green-500"></i> Min. 8 karakter'; checks.length.classList.add('text-green-600'); }
    else { checks.length.innerHTML = '<i class="fas fa-times-circle mr-1 text-red-500"></i> Min. 8 karakter'; checks.length.classList.remove('text-green-600'); }
    if(/[A-Z]/.test(password)) { checks.uppercase.innerHTML = '<i class="fas fa-check-circle mr-1 text-green-500"></i> Huruf besar'; checks.uppercase.classList.add('text-green-600'); }
    else { checks.uppercase.innerHTML = '<i class="fas fa-times-circle mr-1 text-red-500"></i> Huruf besar'; checks.uppercase.classList.remove('text-green-600'); }
    if(/[a-z]/.test(password)) { checks.lowercase.innerHTML = '<i class="fas fa-check-circle mr-1 text-green-500"></i> Huruf kecil'; checks.lowercase.classList.add('text-green-600'); }
    else { checks.lowercase.innerHTML = '<i class="fas fa-times-circle mr-1 text-red-500"></i> Huruf kecil'; checks.lowercase.classList.remove('text-green-600'); }
    if(/[0-9]/.test(password)) { checks.number.innerHTML = '<i class="fas fa-check-circle mr-1 text-green-500"></i> Angka'; checks.number.classList.add('text-green-600'); }
    else { checks.number.innerHTML = '<i class="fas fa-times-circle mr-1 text-red-500"></i> Angka'; checks.number.classList.remove('text-green-600'); }
}

document.getElementById('photoUpload')?.addEventListener('change', function(e) {
    const file = this.files[0]; if(!file) return;
    if(!['image/jpeg','image/png','image/jpg','image/gif'].includes(file.type)) { showToast('Format file tidak didukung', 'error'); return; }
    if(file.size > 2*1024*1024) { showToast('Ukuran file maksimal 2MB', 'error'); return; }
    document.getElementById('uploadProgress').classList.remove('hidden');
    const formData = new FormData(); formData.append('foto', file); formData.append('_token', '{{ csrf_token() }}');
    fetch('{{ route("profil.upload-photo") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: formData })
    .then(r => r.json()).then(data => {
        document.getElementById('uploadProgress').classList.add('hidden');
        if(data.success) { location.reload(); showToast('Foto profil berhasil diperbarui', 'success'); }
        else { showToast(data.message || 'Gagal mengupload foto', 'error'); }
    }).catch(() => { document.getElementById('uploadProgress').classList.add('hidden'); showToast('Terjadi kesalahan', 'error'); });
});

document.addEventListener('DOMContentLoaded', function() {
    const activeTab = localStorage.getItem('activeProfileTab') || 'pribadi';
    switchTab(activeTab);
    
    // Update display cards
    updateDisplayCards();
    
    // Event listener untuk perubahan jenis pengaju di modal akademik
    const jenisPengajuSelect = document.getElementById('jenis_pengaju');
    if (jenisPengajuSelect) {
        jenisPengajuSelect.addEventListener('change', function() {
            toggleAkademikFields(this.value);
        });
    }
    
    document.getElementById('usernameForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const newUsername = document.getElementById('new_username').value;
        if(newUsername.length < 3) { showToast('Username minimal 3 karakter', 'error'); return; }
        if(!/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9]+$/.test(newUsername)) { showToast('Username harus mengandung huruf DAN angka', 'error'); return; }
        const btn = document.getElementById('submitUsernameBtn'); btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        fetch('{{ route("profil.update-username") }}', { method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ username: newUsername }) })
        .then(r => r.json()).then(data => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-save mr-2"></i> Simpan Username';
            if(data.success) { showToast('Username berhasil diperbarui!', 'success'); closeUsernameModal(); setTimeout(() => location.reload(), 1500); }
            else { showToast(data.errors ? Object.values(data.errors)[0][0] : 'Gagal', 'error'); }
        }).catch(() => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-save mr-2"></i> Simpan Username'; showToast('Terjadi kesalahan', 'error'); });
    });
    
    document.getElementById('pribadiForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        fetch(this.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: new FormData(this) })
        .then(r => r.json()).then(data => { if(data.success) { showToast('Data pribadi berhasil diperbarui', 'success'); closePribadiModal(); setTimeout(() => location.reload(), 1500); } else { showToast(data.message || 'Gagal', 'error'); } })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
    
    document.getElementById('akademikForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        // Validasi tambahan untuk siswa
        const jenisPengaju = document.getElementById('jenis_pengaju').value;
        if (jenisPengaju === 'siswa') {
            const kelas = document.getElementById('kelas').value;
            const jurusan = document.getElementById('jurusan').value;
            if (!kelas) { showToast('Kelas wajib diisi untuk siswa', 'error'); return; }
            if (!jurusan) { showToast('Jurusan wajib diisi untuk siswa', 'error'); return; }
        }
        
        fetch(this.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: new FormData(this) })
        .then(r => r.json()).then(data => { 
            if(data.success) { 
                showToast('Data akademik berhasil diperbarui', 'success'); 
                closeAkademikModal(); 
                setTimeout(() => location.reload(), 1500); 
            } else { 
                showToast(data.message || 'Gagal', 'error'); 
            } 
        })
        .catch(() => showToast('Terjadi kesalahan', 'error'));
    });
    
    document.getElementById('passwordForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const newPass = document.getElementById('new_password').value;
        const confirmPass = document.getElementById('new_password_confirmation').value;
        if(newPass !== confirmPass) { document.getElementById('confirmPasswordError').classList.remove('hidden'); return; }
        if(newPass.length < 8 || !/[A-Z]/.test(newPass) || !/[a-z]/.test(newPass) || !/[0-9]/.test(newPass)) { showToast('Password harus memenuhi semua kriteria', 'error'); return; }
        const btn = document.getElementById('submitPasswordBtn'); btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        fetch('{{ route("profil.change-password") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: new FormData(this) })
        .then(r => r.json()).then(data => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-save mr-2"></i> Ubah Password';
            if(data.success) { showToast('Password berhasil diubah', 'success'); closePasswordModal(); }
            else { if(data.errors?.current_password) document.getElementById('currentPasswordError').textContent = data.errors.current_password[0]; document.getElementById('currentPasswordError').classList.remove('hidden'); showToast(data.message || 'Gagal', 'error'); }
        }).catch(() => { btn.disabled = false; btn.innerHTML = '<i class="fas fa-save mr-2"></i> Ubah Password'; showToast('Terjadi kesalahan', 'error'); });
    });
    
    document.getElementById('new_password')?.addEventListener('input', function() { checkPasswordStrength(this.value); });
    
    @if(session('success')) showToast("{{ session('success') }}", 'success'); @endif
    @if(session('error')) showToast("{{ session('error') }}", 'error'); @endif
});
</script>
@endpush

@push('styles')
<style>
    .tab-content { transition: opacity 0.3s ease-in-out; }
    #pribadiModal .bg-white, #akademikModal .bg-white, #passwordModal .bg-white, #usernameModal .bg-white { animation: slideIn 0.3s ease-out; }
    @keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    #toast { animation: slideInRight 0.3s ease-out; }
    @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
</style>
@endpush