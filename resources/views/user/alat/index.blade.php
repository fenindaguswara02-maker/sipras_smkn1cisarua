@extends('layouts.user')

@section('title', 'Daftar Alat - RoomBooking')
@section('page-title', 'Daftar Alat')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">Total Alat</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-400 rounded-full flex items-center justify-center">
                    <i class="fas fa-tools text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">Tersedia</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['tersedia'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-400 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100">Dipinjam</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['dipinjam'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center">
                    <i class="fas fa-box-open text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-100">Maintenance</p>
                    <p class="text-3xl font-bold mt-2">{{ $stats['maintenance'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-400 rounded-full flex items-center justify-center">
                    <i class="fas fa-wrench text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist Navigation Link -->
    <div class="mb-6 flex justify-end">
        <a href="{{ route('user.wishlist-alat.index') }}" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg font-semibold transition-colors flex items-center">
            <i class="fas fa-heart mr-2"></i> Wishlist Alat Saya
            <span class="ml-2 bg-white text-pink-500 rounded-full px-2 py-0.5 text-xs wishlist-count" id="wishlistCount">
                {{ $wishlistCount ?? 0 }}
            </span>
        </a>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" action="{{ route('user.alat.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Alat</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                {{ ucfirst($kategori) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi</label>
                    <select name="kondisi" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua Kondisi</option>
                        <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan" {{ request('kondisi') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat" {{ request('kondisi') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Minimum</label>
                    <select name="jumlah_min" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Semua Jumlah</option>
                        <option value="1" {{ request('jumlah_min') == '1' ? 'selected' : '' }}>>= 1 unit</option>
                        <option value="5" {{ request('jumlah_min') == '5' ? 'selected' : '' }}>>= 5 unit</option>
                        <option value="10" {{ request('jumlah_min') == '10' ? 'selected' : '' }}>>= 10 unit</option>
                        <option value="20" {{ request('jumlah_min') == '20' ? 'selected' : '' }}>>= 20 unit</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan Berdasarkan</label>
                    <select name="sort" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="nama_alat" {{ request('sort') == 'nama_alat' ? 'selected' : '' }}>Nama Alat</option>
                        <option value="kode_alat" {{ request('sort') == 'kode_alat' ? 'selected' : '' }}>Kode Alat</option>
                        <option value="kategori" {{ request('sort') == 'kategori' ? 'selected' : '' }}>Kategori</option>
                        <option value="jumlah_tersedia" {{ request('sort') == 'jumlah_tersedia' ? 'selected' : '' }}>Jumlah Tersedia</option>
                        <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Status</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                    <select name="order" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>A-Z / Terkecil</option>
                        <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Z-A / Terbesar</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Alat</label>
                    <input type="text" 
                           name="search" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                           placeholder="Nama, kode, merk, kategori..."
                           value="{{ request('search') }}">
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors flex items-center">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
                <a href="{{ route('user.alat.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-semibold transition-colors flex items-center">
                    <i class="fas fa-redo mr-2"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Alat Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($alat as $item)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow relative group">
            <!-- Wishlist Button -->
            <button class="wishlist-btn-alat absolute top-4 right-4 z-10 bg-white rounded-full p-2 shadow-md hover:shadow-lg transition-all duration-200
                           {{ isset($item->is_wishlisted) && $item->is_wishlisted ? 'bg-pink-500 text-white' : 'bg-white text-gray-400 hover:text-pink-500' }}"
                    data-alat-id="{{ $item->id }}">
                <i class="fas fa-heart {{ isset($item->is_wishlisted) && $item->is_wishlisted ? 'text-white' : '' }}"></i>
            </button>

            @if($item->gambar)
            <div class="h-48 overflow-hidden">
                <img src="{{ asset('storage/' . $item->gambar) }}" 
                     alt="{{ $item->nama_alat }}" 
                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            @else
            <div class="h-48 bg-gradient-to-r from-primary-100 to-primary-200 flex items-center justify-center">
                <i class="fas fa-tools text-primary-400 text-6xl"></i>
            </div>
            @endif

            <div class="p-6">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $item->kode_alat }}</h3>
                        <h2 class="text-xl font-bold text-gray-800">{{ $item->nama_alat }}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-{{ $item->status_color }}-100 text-{{ $item->status_color }}-800">
                        {{ $item->status_label }}
                    </span>
                </div>

                <div class="space-y-3 mb-4">
                    @if($item->kategori)
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-tag mr-2 text-primary-600"></i>
                        <span><strong>Kategori:</strong> {{ ucfirst($item->kategori) }}</span>
                    </div>
                    @endif

                    @if($item->lokasi)
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2 text-primary-600"></i>
                        <span><strong>Lokasi:</strong> {{ $item->lokasi }}</span>
                    </div>
                    @endif

                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-cubes mr-2 text-primary-600"></i>
                        <span><strong>Tersedia:</strong> {{ $item->jumlah_tersedia }} / {{ $item->jumlah }} {{ $item->satuan }}</span>
                    </div>

                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-clipboard-list mr-2 text-primary-600"></i>
                        <span><strong>Kondisi:</strong> 
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-{{ $item->kondisi_color }}-100 text-{{ $item->kondisi_color }}-800">
                                {{ $item->kondisi_label }}
                            </span>
                        </span>
                    </div>

                    @if($item->merk)
                    <div class="flex items-start text-gray-600">
                        <i class="fas fa-industry mr-2 text-primary-600 mt-1"></i>
                        <span class="text-sm"><strong>Merk:</strong> {{ $item->merk }}</span>
                    </div>
                    @endif

                    @if($item->spesifikasi)
                    <div class="flex items-start text-gray-600">
                        <i class="fas fa-microchip mr-2 text-primary-600 mt-1"></i>
                        <span class="text-sm"><strong>Spesifikasi:</strong> {{ Str::limit($item->spesifikasi, 60) }}</span>
                    </div>
                    @endif
                </div>

                <div class="flex justify-between items-center mt-6">
                    <a href="{{ route('user.alat.show', $item->id) }}" 
                       class="text-primary-600 hover:text-primary-800 font-medium flex items-center">
                        <i class="fas fa-eye mr-2"></i> Lihat Detail
                    </a>
                    
                    @if($item->isAvailable())
                    <a href="{{ route('user.alat.pinjam-form', $item->id) }}" 
                       class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center">
                        <i class="fas fa-calendar-plus mr-2"></i> Pinjam
                    </a>
                    @else
                    <button class="bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed flex items-center" disabled>
                        <i class="fas fa-ban mr-2"></i> Tidak Tersedia
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                <i class="fas fa-tools text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Tidak ada alat ditemukan</h3>
            <p class="text-gray-500 mb-4">Coba ubah filter pencarian Anda.</p>
            <a href="{{ route('user.alat.index') }}" class="inline-flex items-center text-primary-600 hover:text-primary-800 font-medium">
                <i class="fas fa-redo mr-2"></i> Reset Filter
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($alat->hasPages())
    <div class="bg-white rounded-xl shadow-sm p-4">
        {{ $alat->links() }}
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl p-6 text-white">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-question-circle text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg">Butuh Bantuan?</h3>
                    <p class="text-primary-100">Kami siap membantu Anda</p>
                </div>
            </div>
            <a href="#" class="inline-flex items-center text-white hover:text-primary-100 font-medium">
                <i class="fas fa-headset mr-2"></i> Hubungi Admin
            </a>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg">Cek Ketersediaan</h3>
                    <p class="text-green-100">Cek ketersediaan alat secara real-time</p>
                </div>
            </div>
            <a href="{{ route('user.alat.index') }}" class="inline-flex items-center text-white hover:text-green-100 font-medium">
                <i class="fas fa-sync-alt mr-2"></i> Refresh Data
            </a>
        </div>
    </div>
</div>

<!-- JavaScript for Wishlist Alat -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to show notification
    function showNotification(type, message) {
        var notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white ' + 
            (type === 'success' ? 'bg-green-500' : 'bg-red-500');
        notification.style.animation = 'slideIn 0.3s ease-out';
        notification.style.zIndex = '9999';
        notification.innerHTML = '<div class="flex items-center">' +
            '<i class="fas ' + (type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle') + ' mr-2"></i>' +
            '<span>' + message + '</span>' +
            '</div>';
        
        document.body.appendChild(notification);
        
        setTimeout(function() {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.3s';
            setTimeout(function() {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
    
    // Function to update wishlist count
    function updateWishlistCount() {
        fetch('{{ route("user.wishlist-alat.count") }}', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            var countBadge = document.getElementById('wishlistCount');
            if (countBadge) {
                countBadge.textContent = data.count || 0;
            }
        })
        .catch(error => console.error('Failed to update wishlist count:', error));
    }
    
    // Toggle Wishlist Alat Function (Menggunakan route wishlist-alat)
    function toggleWishlistAlat(button, alatId) {
        fetch('{{ route("user.wishlist-alat.toggle", "") }}/' + alatId, {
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
            if (data.success) {
                if (data.is_wishlisted) {
                    button.classList.add('bg-pink-500', 'text-white');
                    button.classList.remove('bg-white', 'text-gray-400');
                    var icon = button.querySelector('i');
                    if (icon) icon.classList.add('text-white');
                    showNotification('success', data.message);
                    updateWishlistCount();
                } else {
                    button.classList.remove('bg-pink-500', 'text-white');
                    button.classList.add('bg-white', 'text-gray-400');
                    var icon = button.querySelector('i');
                    if (icon) icon.classList.remove('text-white');
                    showNotification('success', data.message);
                    updateWishlistCount();
                }
            } else {
                showNotification('error', data.message || 'Terjadi kesalahan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (error.message.includes('401')) {
                showNotification('error', 'Silakan login terlebih dahulu');
                setTimeout(() => window.location.href = '{{ route("login") }}', 1500);
            } else {
                showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
            }
        });
    }
    
    // Get all wishlist buttons for ALAT (class wishlist-btn-alat)
    var wishlistButtons = document.querySelectorAll('.wishlist-btn-alat');
    
    // Add click event to each button
    wishlistButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var alatId = this.getAttribute('data-alat-id');
            if (alatId) {
                toggleWishlistAlat(this, alatId);
            }
        });
    });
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
    
    .wishlist-btn-alat {
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .wishlist-btn-alat:hover {
        transform: scale(1.1);
    }
    
    .wishlist-btn-alat:active {
        transform: scale(0.95);
    }
</style>
@endpush
@endsection