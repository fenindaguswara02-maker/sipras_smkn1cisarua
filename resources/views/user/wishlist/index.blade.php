{{-- resources/views/user/wishlist/index.blade.php --}}

@extends('layouts.user')

@section('title', 'Wishlist Saya - Scheduler')
@section('page-title', 'Wishlist Saya')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-heart text-pink-500 mr-2"></i> Wishlist Saya
                </h2>
                <p class="text-gray-600 mt-1">
                    Pilih ruangan yang ingin dipinjam, lalu klik "Pinjam yang Dipilih"
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('user.ruangan.index') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Ruangan
                </a>
            </div>
        </div>
    </div>

    @if($wishlists->isEmpty())
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="inline-flex items-center justify-center w-24 h-24 bg-pink-100 rounded-full mb-6">
            <i class="fas fa-heart text-pink-500 text-4xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Wishlist Masih Kosong</h3>
        <p class="text-gray-600 mb-6">Tambahkan ruangan ke wishlist, lalu pilih dan pinjam!</p>
        <a href="{{ route('user.ruangan.index') }}" class="inline-flex items-center bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
            <i class="fas fa-search mr-2"></i> Jelajahi Ruangan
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
                <span id="selectedCountBadge" class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-sm">
                    {{ $selectedCount }} ruangan dipilih
                </span>
            </div>
        </div>
    </div>

    <!-- Wishlist Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8" id="wishlistGrid">
        @foreach($wishlists as $wishlist)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow relative group wishlist-card" data-id="{{ $wishlist->id }}">
            <!-- Checkbox Selection -->
            <div class="absolute top-4 left-4 z-10">
                <label class="relative cursor-pointer">
                    <input type="checkbox" class="item-checkbox w-5 h-5 rounded border-gray-300 text-pink-500 focus:ring-pink-500"
                           data-id="{{ $wishlist->id }}"
                           {{ $wishlist->is_selected ? 'checked' : '' }}>
                    <span class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden selected-badge">✓</span>
                </label>
            </div>

            <!-- Remove Button -->
            <button class="remove-wishlist-btn absolute top-4 right-4 z-10 bg-red-500 text-white rounded-full p-2 shadow-md hover:bg-red-600 transition-all duration-200 opacity-0 group-hover:opacity-100"
                    data-wishlist-id="{{ $wishlist->id }}"
                    data-room-name="{{ $wishlist->ruangan->nama_ruangan }}">
                <i class="fas fa-trash text-sm"></i>
            </button>

            <!-- Room Image -->
            @if($wishlist->ruangan->gambar)
            <div class="h-48 overflow-hidden">
                <img src="{{ asset('storage/' . $wishlist->ruangan->gambar) }}" 
                     alt="{{ $wishlist->ruangan->nama_ruangan }}" 
                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
            </div>
            @else
            <div class="h-48 bg-gradient-to-r from-primary-100 to-primary-200 flex items-center justify-center">
                <i class="fas fa-door-closed text-primary-400 text-6xl"></i>
            </div>
            @endif

            <!-- Room Info -->
            <div class="p-5">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">{{ $wishlist->ruangan->kode_ruangan }}</h3>
                        <h2 class="text-xl font-bold text-gray-800">{{ $wishlist->ruangan->nama_ruangan }}</h2>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $wishlist->ruangan->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($wishlist->ruangan->status) }}
                    </span>
                </div>

                <div class="space-y-2 mb-4">
                    @if($wishlist->ruangan->lokasi)
                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-map-marker-alt mr-2 text-primary-600 w-4"></i>
                        <span>{{ $wishlist->ruangan->lokasi }}</span>
                    </div>
                    @endif

                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-users mr-2 text-primary-600 w-4"></i>
                        <span>Kapasitas: {{ $wishlist->ruangan->kapasitas }} orang</span>
                    </div>
                    
                    @if($wishlist->ruangan->fasilitas)
                    <div class="flex items-start text-gray-600 text-sm">
                        <i class="fas fa-tools mr-2 text-primary-600 mt-0.5 w-4"></i>
                        <span class="line-clamp-2">{{ Str::limit($wishlist->ruangan->fasilitas, 60) }}</span>
                    </div>
                    @endif

                    <div class="flex items-center text-gray-400 text-xs">
                        <i class="fas fa-clock mr-1"></i>
                        <span>Ditambahkan: {{ $wishlist->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="flex gap-2 mt-4">
                    <a href="{{ route('user.ruangan.show', $wishlist->ruangan->id) }}" 
                       class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium transition-colors text-center">
                        <i class="fas fa-eye mr-1"></i> Detail
                    </a>
                    
                    @if($wishlist->ruangan->status == 'tersedia')
                    <a href="{{ route('user.peminjaman-ruangan.create', ['ruangan' => $wishlist->ruangan->id]) }}" 
                       class="flex-1 bg-primary-600 hover:bg-primary-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors text-center">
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
            <span>Pinjam yang Dipilih (<span id="floatingCount">{{ $selectedCount }}</span>)</span>
        </button>
    </div>
    @endif
</div>

<!-- JavaScript for Wishlist -->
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
                selectedCountBadge.textContent = count + ' ruangan dipilih';
            }
            if (floatingCount) {
                floatingCount.textContent = count;
            }
            
            // Update card highlight
            document.querySelectorAll('.wishlist-card').forEach(card => {
                const checkbox = card.querySelector('.item-checkbox');
                if (checkbox && checkbox.checked) {
                    card.classList.add('ring-2', 'ring-pink-500', 'shadow-lg');
                } else {
                    card.classList.remove('ring-2', 'ring-pink-500', 'shadow-lg');
                }
            });
        }
        
        // Toggle select item
        function toggleSelectItem(id, selected) {
            fetch('{{ route("user.wishlist.toggle-select", "") }}/' + id, {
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
            const selectedCount = document.querySelectorAll('.item-checkbox:checked').length;
            
            if (selectedCount === 0) {
                showNotification('error', 'Tidak ada ruangan yang dipilih');
                return;
            }
            
            if (confirm('Hapus ' + selectedCount + ' ruangan dari wishlist?')) {
                fetch('{{ route("user.wishlist.remove-selected") }}', {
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
            fetch('{{ route("user.wishlist.select-all") }}', {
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
            const selectedCount = document.querySelectorAll('.item-checkbox:checked').length;
            
            if (selectedCount === 0) {
                showNotification('error', 'Pilih minimal 1 ruangan terlebih dahulu');
                return;
            }
            
            window.location.href = '{{ route("user.wishlist.pinjam-selected") }}';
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
        function removeItem(id, roomName) {
            if (confirm('Hapus "' + roomName + '" dari wishlist?')) {
                fetch('{{ route("user.wishlist.remove", "") }}/' + id, {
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
        
        // Event Listeners
        document.querySelectorAll('.item-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const id = this.dataset.id;
                const selected = this.checked;
                toggleSelectItem(id, selected);
                updateSelectedCount();
            });
        });
        
        document.querySelectorAll('.remove-wishlist-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const id = this.dataset.wishlistId;
                const roomName = this.dataset.roomName;
                removeItem(id, roomName);
            });
        });
        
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