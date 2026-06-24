@extends('layouts.user')

@section('title', 'Detail Alat - RoomBooking')
@section('page-title', 'Detail Alat')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('user.alat.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600">
                    <i class="fas fa-tools mr-2"></i>
                    Daftar Alat
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 text-sm"></i>
                    <span class="ml-1 md:ml-2 text-sm font-medium text-gray-500">{{ $alat->nama_alat }}</span>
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
                <!-- Header -->
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">{{ $alat->nama_alat }}</h1>
                        <p class="text-gray-600">{{ $alat->kode_alat }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-4 py-2 rounded-full text-sm font-semibold 
                            {{ $alat->status == 'tersedia' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $alat->status == 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $alat->status == 'rusak' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $alat->status == 'maintenance' ? 'bg-gray-100 text-gray-800' : '' }}">
                            {{ $alat->status_label ?? ucfirst($alat->status) }}
                        </span>
                        <p class="text-sm text-gray-500 mt-1">Status Alat</p>
                    </div>
                </div>

                <!-- Gallery with Fallback -->
                @if($alat->gambar)
                <div class="mb-8">
                    <div class="rounded-lg overflow-hidden">
                        <img src="{{ asset('storage/' . $alat->gambar) }}" 
                             alt="{{ $alat->nama_alat }}" 
                             class="w-full h-64 object-cover"
                             onerror="this.onerror=null; this.src='https://placehold.co/800x400/3B82F6/FFFFFF?text={{ urlencode($alat->kode_alat) }}'; this.classList.add('object-contain', 'bg-blue-50');">
                    </div>
                </div>
                @else
                <div class="mb-8">
                    <div class="rounded-lg overflow-hidden bg-gradient-to-r from-primary-50 to-primary-100 flex items-center justify-center h-64">
                        <div class="text-center">
                            <i class="fas fa-tools text-primary-300 text-6xl mb-2"></i>
                            <p class="text-primary-600 font-medium">{{ $alat->kode_alat }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- SEMUA INFORMASI DETAIL ALAT -->
                <div class="border-b border-gray-200 pb-4 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-primary-600"></i>
                        Informasi Lengkap Alat
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Alat -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-barcode text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Kode Alat</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $alat->kode_alat }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Nama Alat -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-tag text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Nama Alat</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $alat->nama_alat }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-folder text-purple-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Kategori</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $alat->kategori ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Merk -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-industry text-orange-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Merk</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $alat->merk ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Jumlah Total -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-cubes text-indigo-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Jumlah Total</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $alat->jumlah }} {{ $alat->satuan }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Jumlah Tersedia -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Jumlah Tersedia</h3>
                                <p class="text-lg font-semibold text-green-600">{{ $alat->jumlah_tersedia }} {{ $alat->satuan }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Satuan -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-balance-scale text-teal-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Satuan</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $alat->satuan }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kondisi -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-{{ $alat->kondisi == 'baik' ? 'green' : ($alat->kondisi == 'rusak_ringan' ? 'yellow' : 'red') }}-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-clipboard-list text-{{ $alat->kondisi == 'baik' ? 'green' : ($alat->kondisi == 'rusak_ringan' ? 'yellow' : 'red') }}-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Kondisi</h3>
                                <p class="text-lg font-semibold text-gray-800">
                                    @if($alat->kondisi == 'baik')
                                        <span class="text-green-600">Baik</span>
                                    @elseif($alat->kondisi == 'rusak_ringan')
                                        <span class="text-yellow-600">Rusak Ringan</span>
                                    @elseif($alat->kondisi == 'rusak_berat')
                                        <span class="text-red-600">Rusak Berat</span>
                                    @else
                                        {{ $alat->kondisi }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Lokasi -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-map-marker-alt text-red-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Lokasi</h3>
                                <p class="text-lg font-semibold text-gray-800">{{ $alat->lokasi ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Spesifikasi -->
                @if($alat->spesifikasi)
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <h3 class="font-semibold text-gray-800 mb-2 flex items-center">
                        <i class="fas fa-microchip mr-2 text-blue-600"></i>
                        Spesifikasi
                    </h3>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($alat->spesifikasi)) !!}
                    </div>
                </div>
                @endif

                <!-- Keterangan -->
                @if($alat->keterangan)
                <div class="mt-6 p-4 bg-yellow-50 rounded-lg">
                    <h3 class="font-semibold text-gray-800 mb-2 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-yellow-600"></i>
                        Keterangan Tambahan
                    </h3>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($alat->keterangan)) !!}
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- CEK KETERSEDIAAN -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-search mr-2 text-primary-600"></i>
                    Cek Ketersediaan Alat
                </h3>
                
                @if($alat->status == 'tersedia' && $alat->jumlah_tersedia > 0)
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                        <span class="text-sm text-green-800">Alat tersedia untuk dipinjam</span>
                    </div>
                </div>

                <form id="availabilityForm" class="space-y-4">
                    @csrf
                    <input type="hidden" name="alat_id" value="{{ $alat->id }}">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Pinjam (Maks: {{ $alat->jumlah_tersedia }} {{ $alat->satuan }})
                        </label>
                        <input type="number" 
                               name="jumlah" 
                               id="jumlahPinjam"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500"
                               min="1"
                               max="{{ $alat->jumlah_tersedia }}"
                               value="1">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                        <input type="date" 
                               name="tanggal_mulai" 
                               id="tanggalMulai"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                        <input type="date" 
                               name="tanggal_selesai" 
                               id="tanggalSelesai"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500">
                    </div>

                    <div id="availabilityResult" class="hidden"></div>

                    <button type="button" 
                            id="checkButton"
                            class="w-full bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-search mr-2"></i> Cek Ketersediaan
                    </button>
                </form>
                @else
                <div class="text-center py-4">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-ban text-gray-400 text-2xl"></i>
                    </div>
                    <h4 class="font-bold text-gray-700">Alat Tidak Tersedia</h4>
                    <p class="text-sm text-gray-500 mt-1">
                        @if($alat->status == 'dipinjam')
                            Sedang dipinjam
                        @elseif($alat->status == 'maintenance')
                            Dalam perawatan
                        @elseif($alat->status == 'rusak')
                            Dalam kondisi rusak
                        @else
                            Stok habis
                        @endif
                    </p>
                </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('user.alat.index') }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                    </a>
                    <a href="{{ route('user.peminjaman-alat.riwayat') }}" class="w-full bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center">
                        <i class="fas fa-history mr-2"></i> Riwayat Peminjaman
                    </a>
                </div>
            </div>

            <!-- Info Kontak -->
            <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl shadow-sm p-6 mt-6 text-white">
                <h3 class="font-bold text-lg mb-3">Butuh Bantuan?</h3>
                <p class="text-primary-100 mb-4">Hubungi admin untuk informasi lebih lanjut</p>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <i class="fas fa-envelope mr-2"></i>
                        <span>admin@inventory.com</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone mr-2"></i>
                        <span>0895353340104</span>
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

<script>
// Set default values
document.addEventListener('DOMContentLoaded', function() {
    // Set tanggal default (besok)
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    const tomorrowStr = tomorrow.toISOString().split('T')[0];
    
    const tanggalMulai = document.getElementById('tanggalMulai');
    const tanggalSelesai = document.getElementById('tanggalSelesai');
    
    if (tanggalMulai) {
        tanggalMulai.min = tomorrowStr;
        tanggalMulai.value = tomorrowStr;
    }
    
    if (tanggalSelesai) {
        const dayAfter = new Date(tomorrow);
        dayAfter.setDate(dayAfter.getDate() + 1);
        tanggalSelesai.min = tomorrowStr;
        tanggalSelesai.value = dayAfter.toISOString().split('T')[0];
    }
    
    // Update min tanggal selesai saat tanggal mulai berubah
    if (tanggalMulai && tanggalSelesai) {
        tanggalMulai.addEventListener('change', function() {
            tanggalSelesai.min = this.value;
            if (tanggalSelesai.value < this.value) {
                tanggalSelesai.value = this.value;
            }
        });
    }
});

// Fungsi Cek Ketersediaan
document.getElementById('checkButton')?.addEventListener('click', function() {
    const alatId = document.querySelector('input[name="alat_id"]').value;
    const jumlah = document.getElementById('jumlahPinjam').value;
    const tanggalMulai = document.getElementById('tanggalMulai').value;
    const tanggalSelesai = document.getElementById('tanggalSelesai').value;
    const resultDiv = document.getElementById('availabilityResult');
    const checkButton = this;
    
    // Validasi
    if (!jumlah || jumlah < 1) {
        alert('Masukkan jumlah pinjam yang valid');
        return;
    }
    
    const maxJumlah = parseInt(document.getElementById('jumlahPinjam').max);
    if (parseInt(jumlah) > maxJumlah) {
        alert(`Jumlah maksimal ${maxJumlah}`);
        return;
    }
    
    if (!tanggalMulai) {
        alert('Pilih tanggal mulai');
        return;
    }
    
    if (!tanggalSelesai) {
        alert('Pilih tanggal selesai');
        return;
    }
    
    if (tanggalSelesai < tanggalMulai) {
        alert('Tanggal selesai harus setelah tanggal mulai');
        return;
    }
    
    // Tampilkan loading
    resultDiv.classList.remove('hidden');
    resultDiv.innerHTML = `
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
            <div class="flex items-center justify-center">
                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600 mr-2"></div>
                <span class="text-sm text-blue-800">Memeriksa ketersediaan...</span>
            </div>
        </div>
    `;
    
    checkButton.disabled = true;
    checkButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    
    // Kirim request
    fetch('{{ route("user.alat.cek-ketersediaan") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            alat_id: alatId,
            jumlah: jumlah,
            tanggal_mulai: tanggalMulai,
            tanggal_selesai: tanggalSelesai
        })
    })
    .then(response => response.json())
    .then(data => {
        checkButton.disabled = false;
        checkButton.innerHTML = '<i class="fas fa-search mr-2"></i> Cek Ketersediaan';
        
        if (data.available) {
            const formatTanggal = (dateStr) => {
                const date = new Date(dateStr);
                return date.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            };
            
            resultDiv.innerHTML = `
                <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mr-2 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-semibold text-green-800">Alat Tersedia!</p>
                            <p class="text-xs text-green-700 mt-1">
                                ${jumlah} ${data.satuan ?? '{{ $alat->satuan }}'} untuk periode:<br>
                                ${formatTanggal(tanggalMulai)} - ${formatTanggal(tanggalSelesai)}
                            </p>
                            <a href="{{ route('user.alat.pinjam-form', $alat->id) }}?jumlah=${jumlah}&tanggal_mulai=${tanggalMulai}&tanggal_selesai=${tanggalSelesai}"
                               class="mt-2 inline-block bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition-colors">
                                <i class="fas fa-calendar-plus mr-1"></i> Lanjutkan Peminjaman
                            </a>
                        </div>
                    </div>
                </div>
            `;
        } else {
            resultDiv.innerHTML = `
                <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                    <div class="flex items-start">
                        <i class="fas fa-times-circle text-red-600 mr-2 mt-0.5"></i>
                        <div>
                            <p class="text-sm font-semibold text-red-800">Alat Tidak Tersedia</p>
                            <p class="text-xs text-red-700 mt-1">${data.message}</p>
                        </div>
                    </div>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        checkButton.disabled = false;
        checkButton.innerHTML = '<i class="fas fa-search mr-2"></i> Cek Ketersediaan';
        
        resultDiv.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-red-600 mr-2 mt-0.5"></i>
                    <div>
                        <p class="text-sm font-semibold text-red-800">Gagal Memeriksa</p>
                        <p class="text-xs text-red-700 mt-1">Terjadi kesalahan. Silakan coba lagi.</p>
                    </div>
                </div>
            </div>
        `;
    });
});
</script>

<style>
.animate-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endsection