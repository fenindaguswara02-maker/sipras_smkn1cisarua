{{-- resources/views/admin/dashboard.blade.php --}}

@extends('layouts.admin')

@section('title', 'Admin Dashboard - RoomBooking')
@section('page-title', 'Admin Dashboard')

@section('content')
<style>
    .dashboard-stat {
        transition: all 0.3s ease;
    }
    
    .dashboard-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .quick-action-card {
        transition: all 0.3s ease;
        border-left: 4px solid;
    }
    
    .quick-action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .activity-item {
        transition: all 0.2s ease;
    }
    
    .activity-item:hover {
        background-color: #f8fafc;
    }
    
    /* Ranking badge colors */
    .ranking-1 {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    }
    
    .ranking-2 {
        background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
    }
    
    .ranking-3 {
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
    }
    
    .ranking-default {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }
    
    /* Chart Container */
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
</style>

<!-- Header -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Selamat Datang, Admin</h1>
            <div class="flex items-center mt-2">
                <i class="fas fa-at text-cyan-500 mr-1 text-sm"></i>
                <p class="text-cyan-600 font-mono text-sm">{{ auth()->user()->username ?? 'Username belum diatur' }}</p>
            </div>
            <p class="text-gray-600 mt-1">Sistem Peminjaman Ruangan & Alat Digital - RoomBooking</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="text-right">
                <p class="text-sm text-gray-600">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                <p class="text-lg font-semibold text-primary-600" id="currentTime">{{ \Carbon\Carbon::now()->format('H:i:s') }}</p>
            </div>
            <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield text-primary-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Users -->
    <div class="dashboard-stat bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Pengguna</p>
                <h3 class="text-3xl font-bold text-primary-700 mt-2">{{ $totalUsers ?? 0 }}</h3>
                <p class="text-xs text-gray-400 mt-1">Pengguna terdaftar</p>
            </div>
            <div class="w-14 h-14 bg-primary-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-primary-600 text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-user-check text-green-500 mr-2"></i>
                <span>Aktif: {{ $activeUsers ?? 0 }}</span>
                <span class="mx-2">•</span>
                <i class="fas fa-user-plus text-blue-500 mr-2"></i>
                <span>Baru bulan ini: {{ $newUsersThisMonth ?? 0 }}</span>
            </div>
        </div>
    </div>
    
    <!-- Total Ruangan & Alat -->
    <div class="dashboard-stat bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Ruangan & Alat</p>
                <h3 class="text-3xl font-bold text-blue-700 mt-2">{{ ($totalRuangan ?? 0) + ($totalAlat ?? 0) }}</h3>
                <p class="text-xs text-gray-400 mt-1">Fasilitas tersedia</p>
            </div>
            <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-building text-blue-600 text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-door-open text-green-500 mr-2"></i>
                <span>Ruangan: {{ $totalRuangan ?? 0 }}</span>
                <span class="mx-2">•</span>
                <i class="fas fa-tools text-teal-500 mr-2"></i>
                <span>Alat: {{ $totalAlat ?? 0 }}</span>
            </div>
        </div>
    </div>
    
    <!-- Peminjaman Bulan Ini -->
    <div class="dashboard-stat bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Peminjaman Bulan Ini</p>
                <h3 class="text-3xl font-bold text-green-700 mt-2">{{ ($peminjamanRuanganBulanIni ?? 0) + ($peminjamanAlatBulanIni ?? 0) }}</h3>
                <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
            </div>
            <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-alt text-green-600 text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-door-open text-blue-500 mr-2"></i>
                <span>Ruangan: {{ $peminjamanRuanganBulanIni ?? 0 }}</span>
                <span class="mx-2">•</span>
                <i class="fas fa-tools text-teal-500 mr-2"></i>
                <span>Alat: {{ $peminjamanAlatBulanIni ?? 0 }}</span>
            </div>
        </div>
    </div>
    
    <!-- Total Peminjaman -->
    <div class="dashboard-stat bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Peminjaman</p>
                <h3 class="text-3xl font-bold text-purple-700 mt-2">{{ ($totalPeminjamanRuangan ?? 0) + ($totalPeminjamanAlat ?? 0) }}</h3>
                <p class="text-xs text-gray-400 mt-1">Semua waktu</p>
            </div>
            <div class="w-14 h-14 bg-purple-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-clipboard-check text-purple-600 text-2xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="flex items-center text-sm text-gray-600">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                <span>Disetujui: {{ ($totalDisetujuiRuangan ?? 0) + ($totalDisetujuiAlat ?? 0) }}</span>
                <span class="mx-2">•</span>
                <i class="fas fa-chart-line text-blue-500 mr-2"></i>
                <span>Rata-rata: {{ $avgPerMonth ?? 0 }}/bulan</span>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Grafik Peminjaman per Bulan -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Statistik Peminjaman per Bulan</h2>
                <p class="text-sm text-gray-600 mt-1">Trend peminjaman {{ \Carbon\Carbon::now()->year }}</p>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="monthlyChart" style="height: 300px; width: 100%;"></canvas>
        </div>
    </div>
    
    <!-- Grafik Status Peminjaman -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Status Peminjaman</h2>
                <p class="text-sm text-gray-600 mt-1">Distribusi status peminjaman</p>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="statusChart" style="height: 300px; width: 100%;"></canvas>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow-sm p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-900">Aksi Cepat</h2>
        <div class="flex items-center space-x-2">
            <i class="fas fa-bolt text-yellow-500"></i>
            <span class="text-sm text-gray-600">Akses cepat ke fitur utama</span>
        </div>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('admin.users.index') }}" class="quick-action-card bg-gradient-to-r from-primary-50 to-primary-100 p-4 rounded-lg border-l-4 border-primary-500">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-users-cog text-white text-base"></i>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-primary-900 text-sm">Manajemen Akun</h3>
                <p class="text-xs text-primary-600 mt-0.5">Kelola pengguna</p>
            </div>
            <i class="fas fa-chevron-right text-primary-400 text-xs flex-shrink-0"></i>
        </div>
    </a>
    
    <a href="{{ route('admin.ruangan.index') }}" class="quick-action-card bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-lg border-l-4 border-blue-500">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-door-open text-white text-base"></i>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-blue-900 text-sm">Manajemen Ruangan</h3>
                <p class="text-xs text-blue-600 mt-0.5">Tambah/edit ruangan</p>
            </div>
            <i class="fas fa-chevron-right text-blue-400 text-xs flex-shrink-0"></i>
        </div>
    </a>
    
    <a href="{{ route('admin.alat.index') }}" class="quick-action-card bg-gradient-to-r from-teal-50 to-teal-100 p-4 rounded-lg border-l-4 border-teal-500">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-teal-500 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-tools text-white text-base"></i>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-teal-900 text-sm">Manajemen Alat</h3>
                <p class="text-xs text-teal-600 mt-0.5">Tambah/edit alat</p>
            </div>
            <i class="fas fa-chevron-right text-teal-400 text-xs flex-shrink-0"></i>
        </div>
    </a>
    
    <a href="{{ route('admin.jadwal-peminjaman') }}" class="quick-action-card bg-gradient-to-r from-purple-50 to-purple-100 p-4 rounded-lg border-l-4 border-purple-500">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-calendar-alt text-white text-base"></i>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-purple-900 text-sm">Jadwal</h3>
                <p class="text-xs text-purple-600 mt-0.5">Lihat jadwal</p>
            </div>
            <i class="fas fa-chevron-right text-purple-400 text-xs flex-shrink-0"></i>
        </div>
    </a>
</div>
<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Ruangan & Alat Paling Populer -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Ruangan & Alat Paling Populer</h2>
                <p class="text-sm text-gray-600 mt-1">Fasilitas dengan peminjaman terbanyak</p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                    <i class="fas fa-trophy mr-1 text-yellow-500"></i> Top Popular
                </span>
            </div>
        </div>
        
        <div class="mb-4">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-4">
                    <button onclick="showRuanganTab()" id="tabRuanganBtn" class="py-2 px-4 text-sm font-medium text-blue-600 border-b-2 border-blue-600">
                        <i class="fas fa-door-open mr-1"></i> Ruangan
                    </button>
                    <button onclick="showAlatTab()" id="tabAlatBtn" class="py-2 px-4 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700">
                        <i class="fas fa-tools mr-1"></i> Alat
                    </button>
                </nav>
            </div>
        </div>
        
        <div id="ruanganList" class="space-y-4 max-h-[500px] overflow-y-auto pr-2">
            @if(isset($popularRooms) && $popularRooms->count() > 0)
                @foreach($popularRooms as $index => $room)
                    @php
                        $totalPeminjaman = $room->peminjaman_count ?? 0;
                        $popularityPercentage = ($maxPeminjamanRuangan ?? 1) > 0 ? round(($totalPeminjaman / max($maxPeminjamanRuangan, 1)) * 100) : 0;
                    @endphp
                    
                    <div class="activity-item p-4 rounded-lg border transition-all duration-200 hover:shadow-md bg-white">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 flex items-center justify-center rounded-full text-white font-bold text-lg {{ $index == 0 ? 'ranking-1' : ($index == 1 ? 'ranking-2' : ($index == 2 ? 'ranking-3' : 'ranking-default')) }}">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">{{ $room->nama_ruangan }}</h4>
                                    <div class="flex items-center space-x-3 mt-1">
                                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">{{ $room->kode_ruangan }}</span>
                                        <span class="text-sm text-gray-600"><i class="fas fa-users text-blue-500 mr-1"></i>{{ $room->kapasitas }} orang</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-bold text-primary-700">{{ $totalPeminjaman }}</span>
                                <span class="text-sm text-gray-500">kali</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="flex justify-between text-xs text-gray-600 mb-1">
                                <span>Popularitas</span>
                                <span class="font-medium">{{ $popularityPercentage }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full transition-all duration-500 ease-out" style="width: {{ $popularityPercentage }}%; background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%);"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-8">
                    <i class="fas fa-door-closed text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500">Belum ada data ruangan</p>
                </div>
            @endif
        </div>
        
        <div id="alatList" class="space-y-4 max-h-[500px] overflow-y-auto pr-2" style="display: none;">
            @if(isset($popularAlat) && $popularAlat->count() > 0)
                @foreach($popularAlat as $index => $alat)
                    @php
                        $totalPeminjaman = $alat->peminjaman_count ?? 0;
                        $popularityPercentage = ($maxPeminjamanAlat ?? 1) > 0 ? round(($totalPeminjaman / max($maxPeminjamanAlat, 1)) * 100) : 0;
                    @endphp
                    
                    <div class="activity-item p-4 rounded-lg border transition-all duration-200 hover:shadow-md bg-white">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 flex items-center justify-center rounded-full text-white font-bold text-lg {{ $index == 0 ? 'ranking-1' : ($index == 1 ? 'ranking-2' : ($index == 2 ? 'ranking-3' : 'ranking-default')) }}">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg">{{ $alat->nama_alat }}</h4>
                                    <div class="flex items-center space-x-3 mt-1">
                                        <span class="text-xs px-2 py-1 bg-teal-100 text-teal-800 rounded-full">{{ $alat->kode_alat }}</span>
                                        <span class="text-sm text-gray-600"><i class="fas fa-boxes text-teal-500 mr-1"></i>{{ $alat->satuan ?? 'unit' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-bold text-teal-700">{{ $totalPeminjaman }}</span>
                                <span class="text-sm text-gray-500">kali</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="flex justify-between text-xs text-gray-600 mb-1">
                                <span>Popularitas</span>
                                <span class="font-medium">{{ $popularityPercentage }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full transition-all duration-500 ease-out" style="width: {{ $popularityPercentage }}%; background: linear-gradient(90deg, #14b8a6 0%, #0d9488 100%);"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-8">
                    <i class="fas fa-tools text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500">Belum ada data alat</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Jadwal Hari Ini -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Jadwal Hari Ini</h2>
                <p class="text-sm text-gray-600 mt-1">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                {{ $jadwalHariIniCount ?? 0 }} acara
            </span>
        </div>
        
        <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2">
            @if(isset($jadwalHariIni) && $jadwalHariIni->count() > 0)
                @foreach($jadwalHariIni as $jadwal)
                @php
                    $jamMulai = '--:--';
                    $jamSelesai = '--:--';
                    
                    if (!empty($jadwal->jam_mulai)) {
                        $jamMulai = date('H:i', strtotime($jadwal->jam_mulai));
                    }
                    if (!empty($jadwal->jam_selesai)) {
                        $jamSelesai = date('H:i', strtotime($jadwal->jam_selesai));
                    }
                    
                    $now = \Carbon\Carbon::now();
                    $statusClass = 'bg-yellow-100 text-yellow-800';
                    $statusText = 'Akan Datang';
                    
                    if (!empty($jadwal->tanggal) && !empty($jadwal->jam_mulai) && !empty($jadwal->jam_selesai)) {
                        try {
                            $waktuMulai = \Carbon\Carbon::parse($jadwal->tanggal . ' ' . date('H:i:s', strtotime($jadwal->jam_mulai)));
                            $waktuSelesai = \Carbon\Carbon::parse($jadwal->tanggal . ' ' . date('H:i:s', strtotime($jadwal->jam_selesai)));
                            
                            if ($now->between($waktuMulai, $waktuSelesai)) {
                                $statusClass = 'bg-blue-100 text-blue-800';
                                $statusText = 'Berlangsung';
                            } elseif ($now->gt($waktuSelesai)) {
                                $statusClass = 'bg-gray-100 text-gray-800';
                                $statusText = 'Selesai';
                            }
                        } catch (\Exception $e) {
                            // Biarkan default
                        }
                    }
                @endphp
                
                <div class="activity-item p-4 rounded-lg border border-gray-100 hover:border-green-200 transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center shadow-sm">
                                <i class="fas fa-door-open text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $jadwal->ruangan->nama_ruangan ?? 'Ruangan' }}</h4>
                                <div class="flex items-center space-x-2 mt-1">
                                    <span class="text-sm text-green-600 font-medium">{{ $jamMulai }} - {{ $jamSelesai }}</span>
                                    <span class="text-xs px-2 py-1 rounded-full {{ $statusClass }}">{{ $statusText }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ $jadwal->nama_pengaju ?? '-' }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ ucfirst($jadwal->jenis_pengaju ?? 'user') }}</p>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-green-100">
                        <p class="text-sm font-medium text-gray-900">{{ $jadwal->acara ?? '-' }}</p>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-day text-green-300 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak Ada Jadwal Hari Ini</h3>
                    <p class="text-gray-600">Tidak ada peminjaman yang dijadwalkan untuk hari ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Recent Users -->
<div class="bg-white rounded-xl shadow-sm p-6 mt-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Pengguna Terbaru</h2>
            <p class="text-sm text-gray-600 mt-1">Pengguna yang baru terdaftar</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-primary-600 hover:text-primary-800 font-medium text-sm flex items-center space-x-1">
            <span>Lihat semua</span>
            <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                    <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                    <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                    <th class="px-4 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @if(isset($recentUsers) && $recentUsers->count() > 0)
                    @foreach($recentUsers as $user)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 text-white font-medium text-sm {{ $user->role == 'admin' ? 'bg-gradient-to-r from-purple-500 to-purple-600' : ($user->role == 'pegawai' ? 'bg-gradient-to-r from-blue-500 to-blue-600' : 'bg-gradient-to-r from-green-500 to-green-600') }}">
                                    @php
                                        $initials = '';
                                        if (!empty($user->name)) {
                                            $names = explode(' ', $user->name);
                                            foreach ($names as $name) {
                                                if (!empty($name)) {
                                                    $initials .= strtoupper(substr($name, 0, 1));
                                                    if (strlen($initials) >= 2) break;
                                                }
                                            }
                                        }
                                        $initials = $initials ?: 'U';
                                    @endphp
                                    <span>{{ $initials }}</span>
                                </div>
                                <span class="font-medium text-gray-900">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                <i class="fas fa-at text-cyan-500 text-xs mr-1"></i>
                                <span class="text-sm text-cyan-600 font-mono">{{ $user->username ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : ($user->role == 'pegawai' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $user->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $user->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <p class="text-gray-900 font-medium">Belum ada pengguna terdaftar</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Data dari server
const monthlyRuanganData = @json($monthlyRuanganStats ?? []);
const monthlyAlatData = @json($monthlyAlatStats ?? []);
const statusStats = @json($statusStats ?? []);

// Inisialisasi Chart Bulanan
function initMonthlyChart() {
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    
    // Data untuk 12 bulan
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const ruanganValues = [];
    const alatValues = [];
    
    for (let i = 1; i <= 12; i++) {
        ruanganValues.push(monthlyRuanganData[i] || 0);
        alatValues.push(monthlyAlatData[i] || 0);
    }
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Peminjaman Ruangan',
                    data: ruanganValues,
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderColor: '#3b82f6',
                    borderWidth: 1,
                    borderRadius: 8
                },
                {
                    label: 'Peminjaman Alat',
                    data: alatValues,
                    backgroundColor: 'rgba(20, 184, 166, 0.7)',
                    borderColor: '#14b8a6',
                    borderWidth: 1,
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, boxWidth: 10 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.dataset.label}: ${context.raw} kali`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah Peminjaman' },
                    ticks: { stepSize: 1, precision: 0 }
                },
                x: {
                    title: { display: true, text: 'Bulan' }
                }
            }
        }
    });
}

// Inisialisasi Chart Status (Donut)
function initStatusChart() {
    const ctx = document.getElementById('statusChart').getContext('2d');
    
    const labels = ['Disetujui', 'Menunggu', 'Ditolak', 'Selesai', 'Dibatalkan'];
    const data = [
        statusStats.disetujui || 0,
        statusStats.menunggu || 0,
        statusStats.ditolak || 0,
        statusStats.selesai || 0,
        statusStats.dibatalkan || 0
    ];
    const colors = ['#22c55e', '#eab308', '#ef4444', '#3b82f6', '#6b7280'];
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors,
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, boxWidth: 10 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.label}: ${context.raw} peminjaman`;
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
}

// Update waktu real-time
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID');
    const timeElement = document.getElementById('currentTime');
    if (timeElement) timeElement.textContent = timeString;
}

// Tab functions
function showRuanganTab() {
    document.getElementById('ruanganList').style.display = 'block';
    document.getElementById('alatList').style.display = 'none';
    document.getElementById('tabRuanganBtn').classList.add('text-blue-600', 'border-blue-600');
    document.getElementById('tabRuanganBtn').classList.remove('text-gray-500', 'border-transparent');
    document.getElementById('tabAlatBtn').classList.remove('text-teal-600', 'border-teal-600');
    document.getElementById('tabAlatBtn').classList.add('text-gray-500', 'border-transparent');
}

function showAlatTab() {
    document.getElementById('ruanganList').style.display = 'none';
    document.getElementById('alatList').style.display = 'block';
    document.getElementById('tabAlatBtn').classList.add('text-teal-600', 'border-teal-600');
    document.getElementById('tabAlatBtn').classList.remove('text-gray-500', 'border-transparent');
    document.getElementById('tabRuanganBtn').classList.remove('text-blue-600', 'border-blue-600');
    document.getElementById('tabRuanganBtn').classList.add('text-gray-500', 'border-transparent');
}

// Animasi hover untuk statistik
document.querySelectorAll('.dashboard-stat').forEach(stat => {
    stat.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.1)';
    });
    stat.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 1px 3px rgba(0, 0, 0, 0.1)';
    });
});

// Inisialisasi semua
document.addEventListener('DOMContentLoaded', function() {
    initMonthlyChart();
    initStatusChart();
    updateTime();
    setInterval(updateTime, 1000);
});
</script>
@endsection