@extends('layouts.user')

@section('title', 'Dashboard - Peminjaman Ruangan & Alat')

@section('page-title', 'Dashboard Peminjaman')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Debug Info (Hapus setelah production) -->
    @if(config('app.debug'))
    <div class="mb-4 p-3 bg-gray-100 rounded-lg text-xs text-gray-600">
        <strong>Debug Info:</strong> 
        Aktif: {{ $activeBookings ?? 0 }} | 
        Menunggu: {{ $pendingBookings ?? 0 }} |
        Time: {{ now()->format('H:i:s') }}
    </div>
    @endif

    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl shadow-lg p-6 mb-8 text-white">
        <div class="flex items-center justify-between flex-wrap">
            <div>
                <h1 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p class="text-primary-100">Kelola peminjaman ruangan dan alat dengan mudah dan efisien</p>
            </div>
            <div class="text-right mt-4 sm:mt-0">
                <p class="text-primary-100 text-sm">Hari ini</p>
                <p class="text-xl font-semibold">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Quick Stats Overview - DIPASTIKAN TETAP MUNCUL MESKIPUN 0 -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform transition hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Peminjaman</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($totalBookings ?? 0) }}</p>
                    <p class="text-blue-100 text-xs mt-2">Semua peminjaman</p>
                </div>
                <div class="w-14 h-14 bg-blue-400 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform transition hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Peminjaman Aktif</p>
                    <p class="text-3xl font-bold mt-2">
                        <span id="activeCount">{{ number_format($activeBookings ?? 0) }}</span>
                    </p>
                    <p class="text-green-100 text-xs mt-2">Sedang berlangsung</p>
                </div>
                <div class="w-14 h-14 bg-green-400 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform transition hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">Menunggu Konfirmasi</p>
                    <p class="text-3xl font-bold mt-2">
                        <span id="pendingCount">{{ number_format($pendingBookings ?? 0) }}</span>
                    </p>
                    <p class="text-yellow-100 text-xs mt-2">Perlu diproses</p>
                </div>
                <div class="w-14 h-14 bg-yellow-400 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Detail Ruangan & Alat -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Statistik Ruangan -->
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-door-open text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Peminjaman Ruangan</h3>
                </div>
                <a href="{{ route('user.peminjaman-ruangan.riwayat') }}" class="text-blue-600 text-sm hover:underline">
                    Lihat Semua →
                </a>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-center p-3 bg-blue-50 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($totalBookingsRuangan ?? 0) }}</p>
                    <p class="text-xs text-gray-600 mt-1">Total</p>
                </div>
                <div class="text-center p-3 bg-green-50 rounded-lg">
                    <p class="text-2xl font-bold text-green-600">{{ number_format($activeBookingsRuangan ?? 0) }}</p>
                    <p class="text-xs text-gray-600 mt-1">Aktif</p>
                </div>
                <div class="text-center p-3 bg-yellow-50 rounded-lg">
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($pendingBookingsRuangan ?? 0) }}</p>
                    <p class="text-xs text-gray-600 mt-1">Menunggu</p>
                </div>
            </div>
        </div>

        <!-- Statistik Alat -->
        <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-tools text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Peminjaman Alat</h3>
                </div>
                <a href="{{ route('user.peminjaman-alat.riwayat') }}" class="text-purple-600 text-sm hover:underline">
                    Lihat Semua →
                </a>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="text-center p-3 bg-purple-50 rounded-lg">
                    <p class="text-2xl font-bold text-purple-600">{{ number_format($totalBookingsAlat ?? 0) }}</p>
                    <p class="text-xs text-gray-600 mt-1">Total</p>
                </div>
                <div class="text-center p-3 bg-green-50 rounded-lg">
                    <p class="text-2xl font-bold text-green-600">{{ number_format($activeBookingsAlat ?? 0) }}</p>
                    <p class="text-xs text-gray-600 mt-1">Aktif</p>
                </div>
                <div class="text-center p-3 bg-yellow-50 rounded-lg">
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($pendingBookingsAlat ?? 0) }}</p>
                    <p class="text-xs text-gray-600 mt-1">Menunggu</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('user.ruangan.index') }}" class="bg-white rounded-xl shadow-lg p-5 text-center hover:shadow-xl transition-all transform hover:scale-105 border-2 border-transparent hover:border-blue-200 group">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition">
                <i class="fas fa-door-open text-blue-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Pinjam Ruangan</h3>
            <p class="text-xs text-gray-500">Ajukan peminjaman ruangan</p>
        </a>

        <a href="{{ route('user.alat.index') }}" class="bg-white rounded-xl shadow-lg p-5 text-center hover:shadow-xl transition-all transform hover:scale-105 border-2 border-transparent hover:border-purple-200 group">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-purple-200 transition">
                <i class="fas fa-tools text-purple-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Pinjam Alat</h3>
            <p class="text-xs text-gray-500">Ajukan peminjaman alat</p>
        </a>

        <a href="{{ route('user.peminjaman-ruangan.riwayat') }}" class="bg-white rounded-xl shadow-lg p-5 text-center hover:shadow-xl transition-all transform hover:scale-105 border-2 border-transparent hover:border-green-200 group">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-green-200 transition">
                <i class="fas fa-history text-green-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Riwayat</h3>
            <p class="text-xs text-gray-500">Lihat semua riwayat</p>
        </a>

        <a href="{{ route('user.lihat-jadwal') }}" class="bg-white rounded-xl shadow-lg p-5 text-center hover:shadow-xl transition-all transform hover:scale-105 border-2 border-transparent hover:border-orange-200 group">
            <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-orange-200 transition">
                <i class="fas fa-calendar-alt text-orange-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-gray-800 mb-1">Cek Jadwal</h3>
            <p class="text-xs text-gray-500">Periksa ketersediaan</p>
        </a>
    </div>

    <!-- Rest of your content remains the same -->
    <!-- Recent Activities, Peminjaman Mendatang, Informasi Tambahan -->
    
</div>
@endsection

@push('scripts')
<script>
    // Optional: Jika ingin refresh data tanpa reload halaman (tambahkan jika perlu)
    // Set interval untuk refresh data setiap 60 detik
    let refreshInterval = null;
    
    function startAutoRefresh() {
        if (refreshInterval) clearInterval(refreshInterval);
        
        refreshInterval = setInterval(function() {
            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                const newActiveCount = doc.querySelector('#activeCount')?.innerText || '0';
                const newPendingCount = doc.querySelector('#pendingCount')?.innerText || '0';
                
                if (document.querySelector('#activeCount')) {
                    document.querySelector('#activeCount').innerText = newActiveCount;
                }
                if (document.querySelector('#pendingCount')) {
                    document.querySelector('#pendingCount').innerText = newPendingCount;
                }
            })
            .catch(error => console.log('Auto refresh error:', error));
        }, 60000); // Refresh setiap 60 detik
    }
    
    // Start auto refresh jika diperlukan (optional)
    // startAutoRefresh();
</script>
@endpush