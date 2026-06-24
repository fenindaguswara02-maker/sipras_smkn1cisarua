@extends('layouts.user')

@section('title', 'Detail Ruangan - Scheduler')
@section('page-title', 'Detail Ruangan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('user.ruangan.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600">
                    <i class="fas fa-door-open mr-2"></i>
                    Daftar Ruangan
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                    <span class="ml-1 md:ml-2 text-sm font-medium text-gray-500">{{ $ruangan->nama_ruangan }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Notifikasi Success/Error -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-green-800 mb-1">Berhasil!</h4>
                <p class="text-green-600">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-times-circle text-red-500 text-xl mr-3"></i>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-red-800 mb-1">Terjadi Kesalahan</h4>
                <p class="text-red-600">{{ session('error') }}</p>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">{{ $ruangan->nama_ruangan }}</h1>
                        <p class="text-gray-600">{{ $ruangan->kode_ruangan }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-4 py-2 rounded-full text-sm font-semibold 
                            {{ $ruangan->status == 'tersedia' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $ruangan->status == 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $ruangan->status == 'maintenance' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($ruangan->status) }}
                        </span>
                        <p class="text-sm text-gray-500 mt-1">Status Ruangan</p>
                    </div>
                </div>

                <!-- Gallery with Fallback -->
                @if($ruangan->gambar)
                <div class="mb-8">
                    <div class="rounded-lg overflow-hidden">
                        <img src="{{ asset('storage/' . $ruangan->gambar) }}" 
                             alt="{{ $ruangan->nama_ruangan }}" 
                             class="w-full h-64 object-cover"
                             onerror="this.onerror=null; this.src='https://placehold.co/800x400/3B82F6/FFFFFF?text={{ urlencode($ruangan->kode_ruangan) }}'; this.classList.add('object-contain', 'bg-blue-50');">
                    </div>
                </div>
                @else
                <div class="mb-8">
                    <div class="rounded-lg overflow-hidden bg-gradient-to-r from-primary-50 to-primary-100 flex items-center justify-center h-64">
                        <div class="text-center">
                            <i class="fas fa-door-closed text-primary-300 text-6xl mb-2"></i>
                            <p class="text-primary-600 font-medium">{{ $ruangan->kode_ruangan }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Informasi Detail -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Kapasitas -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-users text-primary-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Kapasitas</h3>
                                <p class="text-2xl font-bold text-primary-600">{{ $ruangan->kapasitas }} orang</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Maksimal jumlah peserta</p>
                    </div>

                    <!-- Lokasi -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-map-marker-alt text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Lokasi</h3>
                                <p class="text-lg font-bold text-green-600">{{ $ruangan->lokasi ?? 'Tidak tersedia' }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Lokasi ruangan</p>
                    </div>

                    <!-- Statistik Peminjaman -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-chart-line text-purple-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Total Peminjaman</h3>
                                <p class="text-2xl font-bold text-purple-600">{{ $usageStats['total_semua_waktu'] ?? 0 }} kali</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Sejak pertama kali</p>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    @if($ruangan->fasilitas)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-tools text-orange-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Fasilitas</h3>
                                <p class="font-medium text-gray-700">{{ $ruangan->fasilitas }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($ruangan->keterangan)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-info-circle text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Keterangan</h3>
                                <p class="font-medium text-gray-700">{{ $ruangan->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Statistik Penggunaan -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-chart-bar mr-2 text-primary-600"></i>
                        Statistik Penggunaan
                    </h3>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-3 rounded-lg text-center">
                            <p class="text-sm text-gray-600">Bulan Ini</p>
                            <p class="text-xl font-bold text-blue-700">{{ $usageStats['total_bulan_ini'] ?? 0 }} kali</p>
                        </div>
                        <div class="bg-green-50 p-3 rounded-lg text-center">
                            <p class="text-sm text-gray-600">Minggu Ini</p>
                            <p class="text-xl font-bold text-green-700">{{ $usageStats['minggu_ini'] ?? 0 }} kali</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-lg text-center">
                            <p class="text-sm text-gray-600">Disetujui Bulan Ini</p>
                            <p class="text-xl font-bold text-yellow-700">{{ $usageStats['disetujui_bulan_ini'] ?? 0 }} kali</p>
                        </div>
                        <div class="bg-purple-50 p-3 rounded-lg text-center">
                            <p class="text-sm text-gray-600">Persentase</p>
                            <p class="text-xl font-bold text-purple-700">{{ $usageStats['persentase_penggunaan'] ?? 0 }}%</p>
                            <div class="w-full bg-gray-200 rounded-full h-1 mt-1">
                                <div class="bg-purple-500 h-1 rounded-full" style="width: {{ $usageStats['persentase_penggunaan'] ?? 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jadwal Peminjaman Mendatang -->
                @if($jadwal->count() > 0)
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-calendar-alt mr-2 text-primary-600"></i>
                        Jadwal Peminjaman Mendatang
                    </h3>
                    
                    <div class="space-y-3 max-h-80 overflow-y-auto">
                        @foreach($jadwal as $item)
                        <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $item->acara ?? 'Peminjaman' }}</h4>
                                    <p class="text-xs text-gray-500 mt-1">Peminjam: {{ $item->nama_pengaju ?? '-' }}</p>
                                </div>
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">
                                    {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                                </span>
                            </div>
                            <div class="mt-2 flex items-center text-xs text-gray-500">
                                <i class="fas fa-calendar-day mr-1"></i>
                                <span>{{ $item->tanggal instanceof \Carbon\Carbon ? $item->tanggal->translatedFormat('d M Y') : \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</span>
                                <span class="mx-2">•</span>
                                <i class="fas fa-users mr-1"></i>
                                <span>{{ $item->jumlah_peserta ?? 0 }} peserta</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- CEK KETERSEDIAAN RUANGAN -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-search mr-2 text-primary-600"></i>
                    Cek Ketersediaan Ruangan
                </h3>
                
                <form id="availabilityForm" class="space-y-4" onsubmit="event.preventDefault(); checkAvailability();">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Peserta
                        </label>
                        <input type="number" 
                               name="jumlah_peserta" 
                               id="checkJumlah"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                               min="1"
                               max="{{ $ruangan->kapasitas }}"
                               value="1"
                               required>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle mr-1"></i> 
                            Maksimal {{ $ruangan->kapasitas }} orang
                        </p>
                        <p class="text-xs text-red-500 mt-1 hidden" id="jumlahError">Jumlah peserta melebihi kapasitas ruangan</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Peminjaman</label>
                        <input type="date" 
                               name="tanggal" 
                               id="checkTanggal"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                               min="{{ date('Y-m-d') }}"
                               required>
                        <p class="text-xs text-red-500 mt-1 hidden" id="tanggalError">Tanggal tidak valid</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jam Mulai</label>
                            <input type="time" 
                                   name="jam_mulai" 
                                   id="checkJamMulai"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                   min="00:00"
                                   max="23:45"
                                   step="15"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jam Selesai</label>
                            <input type="time" 
                                   name="jam_selesai" 
                                   id="checkJamSelesai"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                   min="00:15"
                                   max="23:59"
                                   step="15"
                                   required>
                            <p class="text-xs text-red-500 mt-1 hidden" id="jamError">Jam selesai harus setelah jam mulai</p>
                        </div>
                    </div>

                    <!-- Informasi Penting -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-600 mr-2 mt-1"></i>
                            <div>
                                <p class="text-xs text-blue-800">
                                    <span class="font-bold">Perhatian:</span> Peminjaman akan diproses oleh admin maksimal 2x24 jam.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-600 mr-2 mt-1"></i>
                            <div>
                                <p class="text-xs text-yellow-800">
                                    <span class="font-bold">Ketentuan:</span> 
                                    Ruangan harus dikembalikan tepat waktu dalam kondisi bersih dan baik.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div id="availabilityResult" class="hidden"></div>

                    <button type="submit" 
                            id="checkButton"
                            class="w-full bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-check-circle mr-2"></i> Cek Ketersediaan
                    </button>
                </form>
            </div>

            <!-- Tombol Pinjam & Wishlist -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-calendar-plus mr-2 text-primary-600"></i>
                    Aksi Cepat
                </h3>
                
                <div class="space-y-3">
                    @if($ruangan->status == 'tersedia')
                    <a href="{{ route('user.peminjaman-ruangan.create', ['ruangan' => $ruangan->id]) }}" 
                       class="w-full bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center justify-center">
                        <i class="fas fa-calendar-plus mr-2"></i> Pinjam Ruangan
                    </a>
                    @else
                    <button class="w-full bg-gray-200 text-gray-500 px-6 py-3 rounded-lg font-semibold cursor-not-allowed flex items-center justify-center" disabled>
                        <i class="fas fa-ban mr-2"></i> Ruangan Tidak Tersedia
                    </button>
                    @endif

                    <button class="wishlist-btn w-full border border-gray-300 hover:border-pink-500 text-gray-600 hover:text-pink-500 px-6 py-3 rounded-lg font-semibold transition-colors flex items-center justify-center
                           {{ isset($ruangan->is_wishlisted) && $ruangan->is_wishlisted ? 'bg-pink-50 border-pink-500 text-pink-500' : '' }}"
                           data-room-id="{{ $ruangan->id }}">
                        <i class="fas fa-heart {{ isset($ruangan->is_wishlisted) && $ruangan->is_wishlisted ? 'text-pink-500' : '' }} mr-2"></i>
                        {{ isset($ruangan->is_wishlisted) && $ruangan->is_wishlisted ? 'Di Wishlist' : 'Tambah ke Wishlist' }}
                    </button>

                    <a href="{{ route('user.peminjaman-ruangan.riwayat') }}" 
                       class="w-full bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-3 rounded-lg font-medium transition-colors flex items-center justify-center">
                        <i class="fas fa-history mr-2"></i> Lihat Riwayat Peminjaman Saya
                    </a>

                    <a href="{{ route('user.ruangan.index') }}" 
                       class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-3 rounded-lg font-medium transition-colors flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Ruangan
                    </a>
                </div>
            </div>

            <!-- Ruangan Terkait -->
            @if(isset($relatedRooms) && $relatedRooms->count() > 0)
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-building mr-2 text-primary-600"></i>
                    Ruangan Lainnya
                </h3>
                
                <div class="space-y-3">
                    @foreach($relatedRooms as $room)
                    <a href="{{ route('user.ruangan.show', $room->id) }}" 
                       class="block p-3 border border-gray-200 rounded-lg hover:border-primary-300 hover:bg-primary-50 transition-all">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-door-open text-primary-600"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800">{{ $room->nama_ruangan }}</h4>
                                <p class="text-xs text-gray-500">{{ $room->kode_ruangan }}</p>
                                <div class="flex items-center mt-1">
                                    <span class="text-xs text-green-600">
                                        <i class="fas fa-check-circle mr-1"></i> Kapasitas {{ $room->kapasitas }} orang
                                    </span>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400"></i>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Info Kontak -->
            <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl shadow-sm p-6 mt-6 text-white">
                <h3 class="font-bold text-lg mb-3">Butuh Bantuan?</h3>
                <p class="text-primary-100 mb-4">Hubungi admin untuk informasi lebih lanjut</p>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <i class="fas fa-envelope mr-2"></i>
                        <span>admin@roombooking.com</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone mr-2"></i>
                        <span>(024) 1234567</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2"></i>
                        <span>Senin - Jumat, 08:00 - 16:00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Cek Ketersediaan dan Wishlist -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== CEK KETERSEDIAAN ==========
    const jumlahInput = document.getElementById('checkJumlah');
    const tanggalInput = document.getElementById('checkTanggal');
    const jamMulaiInput = document.getElementById('checkJamMulai');
    const jamSelesaiInput = document.getElementById('checkJamSelesai');
    const checkButton = document.getElementById('checkButton');
    
    const jumlahError = document.getElementById('jumlahError');
    const tanggalError = document.getElementById('tanggalError');
    const jamError = document.getElementById('jamError');
    const resultDiv = document.getElementById('availabilityResult');
    
    const maxJumlah = parseInt(jumlahInput?.max || 0);
    const today = new Date().toISOString().split('T')[0];
    
    // Set default tanggal (besok)
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const tomorrowFormatted = tomorrow.toISOString().split('T')[0];
    if (tanggalInput) tanggalInput.value = tomorrowFormatted;
    if (tanggalInput) tanggalInput.min = today;
    
    // Set default jam (1 jam dari sekarang, dibulatkan ke 15 menit)
    const now = new Date();
    let defaultHour = now.getHours();
    let defaultMinute = Math.ceil(now.getMinutes() / 15) * 15;
    if (defaultMinute >= 60) {
        defaultHour += 1;
        defaultMinute = 0;
    }
    if (defaultHour >= 24) defaultHour = 23;
    
    const defaultJamMulai = `${defaultHour.toString().padStart(2, '0')}:${defaultMinute.toString().padStart(2, '0')}`;
    if (jamMulaiInput) jamMulaiInput.value = defaultJamMulai;
    
    // Set default jam selesai (jam mulai + 1 jam)
    if (jamMulaiInput && jamSelesaiInput) {
        const [startHour, startMinute] = defaultJamMulai.split(':').map(Number);
        let endHour = startHour + 1;
        let endMinute = startMinute;
        if (endHour >= 24) {
            endHour = 23;
            endMinute = 59;
        }
        jamSelesaiInput.value = `${endHour.toString().padStart(2, '0')}:${endMinute.toString().padStart(2, '0')}`;
    }
    
    function validateInputs() {
        const jumlah = parseInt(jumlahInput?.value || 0);
        const tanggal = tanggalInput?.value;
        const jamMulai = jamMulaiInput?.value;
        const jamSelesai = jamSelesaiInput?.value;
        
        if (jumlahError) jumlahError.classList.add('hidden');
        if (tanggalError) tanggalError.classList.add('hidden');
        if (jamError) jamError.classList.add('hidden');
        
        let isValid = true;
        
        // Validasi jumlah
        if (isNaN(jumlah) || jumlah < 1) {
            if (jumlahError) {
                jumlahError.textContent = 'Jumlah minimal 1';
                jumlahError.classList.remove('hidden');
            }
            isValid = false;
        } else if (jumlah > maxJumlah) {
            if (jumlahError) {
                jumlahError.textContent = `Jumlah maksimal ${maxJumlah} orang`;
                jumlahError.classList.remove('hidden');
            }
            isValid = false;
        }
        
        // Validasi tanggal
        if (!tanggal) {
            if (tanggalError) {
                tanggalError.textContent = 'Tanggal harus diisi';
                tanggalError.classList.remove('hidden');
            }
            isValid = false;
        } else if (tanggal < today) {
            if (tanggalError) {
                tanggalError.textContent = 'Tanggal tidak boleh kurang dari hari ini';
                tanggalError.classList.remove('hidden');
            }
            isValid = false;
        }
        
        // Validasi jam
        if (jamMulai && jamSelesai && jamSelesai <= jamMulai) {
            if (jamError) {
                jamError.textContent = 'Jam selesai harus setelah jam mulai';
                jamError.classList.remove('hidden');
            }
            isValid = false;
        }
        
        if (checkButton) checkButton.disabled = !isValid;
        return isValid;
    }
    
    if (jumlahInput) jumlahInput.addEventListener('input', validateInputs);
    if (tanggalInput) tanggalInput.addEventListener('change', validateInputs);
    if (jamMulaiInput) jamMulaiInput.addEventListener('change', validateInputs);
    if (jamSelesaiInput) jamSelesaiInput.addEventListener('change', validateInputs);
    
    validateInputs();
    
    // Fungsi Cek Ketersediaan
    window.checkAvailability = function() {
        if (!validateInputs()) {
            alert('Harap isi semua field dengan benar.');
            return;
        }
        
        const jumlah = jumlahInput.value;
        const tanggal = tanggalInput.value;
        const jamMulai = jamMulaiInput.value;
        const jamSelesai = jamSelesaiInput.value;
        
        // Tampilkan loading
        if (resultDiv) {
            resultDiv.classList.remove('hidden');
            resultDiv.innerHTML = `
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center justify-center">
                        <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600 mr-3"></div>
                        <div>
                            <h4 class="font-bold text-blue-800">Memeriksa Ketersediaan...</h4>
                            <p class="text-blue-600 text-sm">Mohon tunggu sebentar</p>
                        </div>
                    </div>
                </div>
            `;
        }
        
        if (checkButton) {
            checkButton.disabled = true;
            checkButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        }
        
        fetch('{{ route("user.ruangan.check-availability", $ruangan->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                jumlah_peserta: jumlah,
                tanggal: tanggal,
                jam_mulai: jamMulai,
                jam_selesai: jamSelesai
            })
        })
        .then(response => response.json())
        .then(data => {
            if (checkButton) {
                checkButton.disabled = false;
                checkButton.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Cek Ketersediaan';
            }
            
            const formattedTanggal = formatDate(tanggal);
            
            if (data.success) {
                if (resultDiv) {
                    resultDiv.innerHTML = `
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-green-800">Ruangan Tersedia!</h4>
                                    <p class="text-green-600 text-sm">${data.message || 'Ruangan dapat dipinjam pada waktu tersebut'}</p>
                                </div>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
                                <div class="bg-green-100 p-2 rounded">
                                    <span class="text-green-800 font-medium">Jumlah Peserta:</span>
                                    <p>${jumlah} orang</p>
                                </div>
                                <div class="bg-green-100 p-2 rounded">
                                    <span class="text-green-800 font-medium">Waktu:</span>
                                    <p>${jamMulai} - ${jamSelesai}</p>
                                </div>
                                <div class="bg-green-100 p-2 rounded col-span-2">
                                    <span class="text-green-800 font-medium">Tanggal:</span>
                                    <p>${formattedTanggal}</p>
                                </div>
                            </div>
                            
                            <a href="{{ route('user.peminjaman-ruangan.create', ['ruangan' => $ruangan->id]) }}?tanggal=${tanggal}&jam_mulai=${jamMulai}&jam_selesai=${jamSelesai}&jumlah_peserta=${jumlah}"
                               class="mt-4 w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center">
                                <i class="fas fa-calendar-plus mr-2"></i> Lanjutkan Peminjaman
                            </a>
                        </div>
                    `;
                }
            } else {
                let conflictHtml = '';
                if (data.conflict) {
                    conflictHtml = `
                        <div class="mt-3 p-3 bg-red-100 rounded-lg border border-red-200">
                            <p class="text-sm text-red-800 font-medium mb-1">Konflik dengan:</p>
                            <p class="text-xs text-red-700">Acara: ${data.conflict.acara || '-'}</p>
                            <p class="text-xs text-red-700">Waktu: ${data.conflict.jam_mulai} - ${data.conflict.jam_selesai}</p>
                            <p class="text-xs text-red-700">Peminjam: ${data.conflict.peminjam || '-'}</p>
                        </div>
                    `;
                }
                
                if (resultDiv) {
                    resultDiv.innerHTML = `
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-times text-red-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-red-800">Ruangan Tidak Tersedia</h4>
                                    <p class="text-red-600 text-sm">${data.message || 'Ruangan tidak tersedia pada waktu tersebut'}</p>
                                </div>
                            </div>
                            ${conflictHtml}
                            <div class="mt-3 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                                <p class="text-xs text-yellow-800">
                                    <span class="font-bold">Tips:</span> Coba pilih tanggal atau jam yang berbeda.
                                </p>
                            </div>
                        </div>
                    `;
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (checkButton) {
                checkButton.disabled = false;
                checkButton.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Cek Ketersediaan';
            }
            
            if (resultDiv) {
                resultDiv.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-red-800">Gagal Memeriksa Ketersediaan</h4>
                                <p class="text-red-600 text-sm">Terjadi kesalahan koneksi. Silakan coba lagi.</p>
                            </div>
                        </div>
                        <button onclick="checkAvailability()" class="mt-3 w-full bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg font-medium transition-colors">
                            <i class="fas fa-sync-alt mr-2"></i> Coba Lagi
                        </button>
                    </div>
                `;
            }
        });
    };
    
    function formatDate(dateString) {
        try {
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            
            const date = new Date(dateString + 'T12:00:00');
            const dayName = days[date.getDay()];
            const day = date.getDate();
            const month = months[date.getMonth()];
            const year = date.getFullYear();
            
            return `${dayName}, ${day} ${month} ${year}`;
        } catch (e) {
            return dateString;
        }
    }
    
    // ========== WISHLIST ==========
    const wishlistBtn = document.querySelector('.wishlist-btn');
    if (wishlistBtn) {
        wishlistBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const button = this;
            const roomId = button.dataset.roomId;
            
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
            
            fetch('{{ route("user.wishlist.toggle", "") }}/' + roomId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                button.disabled = false;
                
                if (data.success) {
                    if (data.is_wishlisted) {
                        button.classList.add('bg-pink-50', 'border-pink-500', 'text-pink-500');
                        button.innerHTML = '<i class="fas fa-heart text-pink-500 mr-2"></i> Di Wishlist';
                        showNotification('success', data.message);
                    } else {
                        button.classList.remove('bg-pink-50', 'border-pink-500', 'text-pink-500');
                        button.innerHTML = '<i class="fas fa-heart mr-2"></i> Tambah ke Wishlist';
                        showNotification('success', data.message);
                    }
                } else {
                    button.innerHTML = '<i class="fas fa-heart mr-2"></i> Tambah ke Wishlist';
                    showNotification('error', data.message || 'Terjadi kesalahan');
                }
            })
            .catch(error => {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-heart mr-2"></i> Tambah ke Wishlist';
                console.error('Error:', error);
                showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
            });
        });
    }
    
    function showNotification(type, message) {
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white ' + 
            (type === 'success' ? 'bg-green-500' : 'bg-red-500');
        notification.style.animation = 'slideIn 0.3s ease-out';
        notification.innerHTML = '<div class="flex items-center">' +
            '<i class="fas ' + (type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle') + ' mr-2"></i>' +
            '<span>' + message + '</span>' +
            '</div>';
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.3s';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
});
</script>

<style>
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .animate-spin {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endpush
@endsection