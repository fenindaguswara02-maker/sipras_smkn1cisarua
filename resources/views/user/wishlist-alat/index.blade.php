{{-- resources/views/user/wishlist-alat/index.blade.php --}}

@extends('layouts.user')

@section('title', 'Wishlist Alat - Scheduler')
@section('page-title', 'Wishlist Alat')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-heart text-pink-500 mr-2"></i> Wishlist Alat
                </h2>
                <p class="text-gray-600 mt-1">
                    Pilih alat yang ingin dipinjam, lalu klik "Pinjam yang Dipilih"
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('user.alat.index') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Alat
                </a>
                <a href="{{ route('user.wishlist.index') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors flex items-center">
                    <i class="fas fa-door-open mr-2"></i> Lihat Wishlist Ruangan
                </a>
            </div>
        </div>
    </div>

    @if($wishlists->isEmpty())
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="inline-flex items-center justify-center w-24 h-24 bg-teal-100 rounded-full mb-6">
            <i class="fas fa-heart text-teal-500 text-4xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Wishlist Alat Masih Kosong</h3>
        <p class="text-gray-600 mb-6">Tambahkan alat ke wishlist, lalu pilih dan pinjam!</p>
        <a href="{{ route('user.alat.index') }}" class="inline-flex items-center bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
            <i class="fas fa-search mr-2"></i> Jelajahi Alat
        </a>
    </div>
    @else
    <!-- Action Bar -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <div class="flex justify-between items-center flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <button id="selectAllBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center">
                    <i class="fas fa-check-double mr-2"></i> Pilih Semua
                </button>
                <button id="removeSelectedBtn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center">
                    <i class="fas fa-trash mr-2"></i> Hapus yang Dipilih
                </button>
            </div>
            <div>
                <span id="selectedCountBadge" class="bg-teal-100 text-teal-700 px-3 py-1 rounded-full text-sm">
                    0 alat dipilih
                </span>
            </div>
        </div>
    </div>

    <!-- Wishlist Alat Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8" id="wishlistGrid">
        @foreach($wishlists as $wishlist)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow relative group wishlist-card" data-id="{{ $wishlist->id }}">
            <!-- Checkbox Selection -->
            <div class="absolute top-4 left-4 z-10">
                <label class="relative cursor-pointer">
                    <input type="checkbox" class="item-checkbox w-5 h-5 rounded border-gray-300 text-teal-500 focus:ring-teal-500"
                           data-id="{{ $wishlist->id }}">
                    <span class="absolute -top-2 -right-2 bg-teal-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden selected-badge">✓</span>
                </label>
            </div>

            <!-- Remove Button -->
            <button class="remove-wishlist-btn absolute top-4 right-4 z-10 bg-red-500 text-white rounded-full p-2 shadow-md hover:bg-red-600 transition-all duration-200 opacity-0 group-hover:opacity-100"
                    data-wishlist-id="{{ $wishlist->id }}"
                    data-alat-name="{{ $wishlist->alat->nama_alat }}">
                <i class="fas fa-trash text-sm"></i>
            </button>

            <!-- Alat Image -->
            @if($wishlist->alat->foto)
            <div class="h-48 overflow-hidden">
                <img src="{{ asset('storage/' . $wishlist->alat->foto) }}" 
                     alt="{{ $wishlist->alat->nama_alat }}" 
                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            @else
            <div class="h-48 bg-gradient-to-r from-teal-100 to-teal-200 flex items-center justify-center">
                <i class="fas fa-tools text-teal-400 text-6xl"></i>
            </div>
            @endif

            <!-- Alat Info -->
            <div class="p-5">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $wishlist->alat->kode_alat }}</h3>
                        <h2 class="text-xl font-bold text-gray-800">{{ $wishlist->alat->nama_alat }}</h2>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $wishlist->alat->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($wishlist->alat->status) }}
                    </span>
                </div>

                <div class="space-y-2 mb-4">
                    @if($wishlist->alat->kategori)
                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-tag mr-2 text-teal-600 w-4"></i>
                        <span><strong>Kategori:</strong> {{ ucfirst($wishlist->alat->kategori) }}</span>
                    </div>
                    @endif

                    @if($wishlist->alat->merk)
                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-industry mr-2 text-teal-600 w-4"></i>
                        <span><strong>Merk:</strong> {{ $wishlist->alat->merk }}</span>
                    </div>
                    @endif

                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-cubes mr-2 text-teal-600 w-4"></i>
                        <span><strong>Tersedia:</strong> {{ $wishlist->alat->jumlah_tersedia }} / {{ $wishlist->alat->jumlah }} {{ $wishlist->alat->satuan }}</span>
                    </div>

                    @if($wishlist->alat->lokasi_rak)
                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-map-marker-alt mr-2 text-teal-600 w-4"></i>
                        <span><strong>Lokasi:</strong> {{ $wishlist->alat->lokasi_rak }}</span>
                    </div>
                    @endif

                    <div class="flex items-center text-gray-400 text-xs">
                        <i class="fas fa-clock mr-1"></i>
                        <span>Ditambahkan: {{ $wishlist->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="flex gap-2 mt-4">
                    <a href="{{ route('user.alat.show', $wishlist->alat->id) }}" 
                       class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium transition-colors text-center">
                        <i class="fas fa-eye mr-1"></i> Detail
                    </a>
                    
                    @if($wishlist->alat->status == 'tersedia' && $wishlist->alat->jumlah_tersedia > 0)
                    <a href="{{ route('user.alat.pinjam-form', $wishlist->alat->id) }}" 
                       class="flex-1 bg-teal-600 hover:bg-teal-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors text-center">
                        <i class="fas fa-calendar-plus mr-1"></i> Pinjam
                    </a>
                    @else
                    <button class="flex-1 bg-gray-200 text-gray-500 px-3 py-2 rounded-lg text-sm font-medium cursor-not-allowed" disabled>
                        <i class="fas fa-ban mr-1"></i> Tidak Tersedia
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Floating Action Button -->
    <div class="fixed bottom-8 right-8 z-50">
        <button id="pinjamSelectedBtn" 
                class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-full shadow-lg font-semibold transition-all flex items-center gap-2 hover:scale-105">
            <i class="fas fa-shopping-cart"></i>
            <span>Pinjam yang Dipilih (<span id="floatingCount">0</span>)</span>
        </button>
    </div>
    @endif
</div>

<!-- JavaScript for Wishlist Alat -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '{{ csrf_token() }}';
        
        // Update selected count display
        function updateSelectedCount() {
            const selectedCheckboxes = document.querySelectorAll('.item-checkbox:checked');
            const count = selectedCheckboxes.length;
            
            const selectedCountBadge = document.getElementById('selectedCountBadge');
            const floatingCount = document.getElementById('floatingCount');
            
            if (selectedCountBadge) {
                selectedCountBadge.textContent = count + ' alat dipilih';
            }
            if (floatingCount) {
                floatingCount.textContent = count;
            }
            
            // Update card highlight
            document.querySelectorAll('.wishlist-card').forEach(card => {
                const checkbox = card.querySelector('.item-checkbox');
                if (checkbox && checkbox.checked) {
                    card.classList.add('ring-2', 'ring-teal-500', 'shadow-lg');
                } else {
                    card.classList.remove('ring-2', 'ring-teal-500', 'shadow-lg');
                }
            });
        }
        
        // Toggle select item (AJAX)
        function toggleSelectItem(id, selected) {
            fetch('{{ route("user.wishlist-alat.toggle-select", "") }}/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ selected: selected })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateSelectedCount();
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Remove selected items
        function removeSelected() {
            const selectedCheckboxes = document.querySelectorAll('.item-checkbox:checked');
            const selectedCount = selectedCheckboxes.length;
            
            if (selectedCount === 0) {
                showNotification('error', 'Tidak ada alat yang dipilih');
                return;
            }
            
            if (confirm('Hapus ' + selectedCount + ' alat dari wishlist?')) {
                fetch('{{ route("user.wishlist-alat.remove-selected") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('success', data.message);
                        setTimeout(() => location.reload(), 1500);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
        
        // Select all items
        function selectAll() {
            fetch('{{ route("user.wishlist-alat.select-all") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.item-checkbox').forEach(cb => {
                        cb.checked = true;
                    });
                    updateSelectedCount();
                    showNotification('success', data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Pinjam selected items
        function pinjamSelected() {
            const selectedCheckboxes = document.querySelectorAll('.item-checkbox:checked');
            const selectedCount = selectedCheckboxes.length;
            
            if (selectedCount === 0) {
                showNotification('error', 'Pilih minimal 1 alat terlebih dahulu');
                return;
            }
            
            // Jika hanya 1 alat, redirect langsung ke form peminjaman
            if (selectedCount === 1) {
                const alatId = selectedCheckboxes[0].closest('.wishlist-card').dataset.id;
                const alatItem = {{ Js::from($wishlists->keyBy('id')) }};
                const alat = alatItem[alatId];
                if (alat) {
                    window.location.href = '{{ route("user.alat.pinjam-form", "") }}/' + alat.alat_id;
                    return;
                }
            }
            
            // Jika lebih dari 1, kirim via URL parameter
            const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.dataset.id);
            
            // Show loading state on button
            const pinjamBtn = document.getElementById('pinjamSelectedBtn');
            const originalText = pinjamBtn.innerHTML;
            pinjamBtn.disabled = true;
            pinjamBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
            
            fetch('{{ route("user.wishlist-alat.pinjam-selected") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ ids: selectedIds })
            })
            .then(response => response.json())
            .then(data => {
                pinjamBtn.disabled = false;
                pinjamBtn.innerHTML = originalText;
                
                if (data.success) {
                    showNotification('success', data.message);
                    if (data.redirect) {
                        setTimeout(() => window.location.href = data.redirect, 1500);
                    }
                } else {
                    showNotification('error', data.message);
                }
            })
            .catch(error => {
                pinjamBtn.disabled = false;
                pinjamBtn.innerHTML = originalText;
                console.error('Error:', error);
                showNotification('error', 'Terjadi kesalahan. Silakan coba lagi.');
            });
        }
        
        // Show notification
        function showNotification(type, message) {
            const notification = document.createElement('div');
            notification.className = 'fixed top-20 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white ' + 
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
        
        // Remove single item
        function removeItem(id, alatName) {
            if (confirm('Hapus "' + alatName + '" dari wishlist?')) {
                fetch('{{ route("user.wishlist-alat.remove", "") }}/' + id, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('success', data.message);
                        setTimeout(() => location.reload(), 1000);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
        
        // Event Listeners for checkboxes
        document.querySelectorAll('.item-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const id = this.dataset.id;
                const selected = this.checked;
                toggleSelectItem(id, selected);
                updateSelectedCount();
            });
        });
        
        // Event Listeners for remove buttons
        document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const id = this.dataset.wishlistId;
                const alatName = this.dataset.alatName;
                removeItem(id, alatName);
            });
        });
        
        // Button event listeners
        const selectAllBtn = document.getElementById('selectAllBtn');
        if (selectAllBtn) selectAllBtn.addEventListener('click', selectAll);
        
        const removeSelectedBtn = document.getElementById('removeSelectedBtn');
        if (removeSelectedBtn) removeSelectedBtn.addEventListener('click', removeSelected);
        
        const pinjamSelectedBtn = document.getElementById('pinjamSelectedBtn');
        if (pinjamSelectedBtn) pinjamSelectedBtn.addEventListener('click', pinjamSelected);
        
        // Initial update
        updateSelectedCount();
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
    
    .wishlist-card {
        transition: all 0.2s ease;
    }
    
    .remove-wishlist-btn {
        transition: all 0.2s ease;
    }
    
    .remove-wishlist-btn:hover {
        transform: scale(1.1);
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection