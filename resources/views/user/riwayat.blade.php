@extends('layouts.user')

@section('title', 'Riwayat Peminjaman - RoomBooking')
@section('page-title', 'Riwayat Peminjaman')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Tab Navigation -->
    <div class="bg-white rounded-xl shadow-sm mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button onclick="switchTab('ruangan')" 
                        id="tabRuanganBtn"
                        class="py-4 px-6 text-center border-b-2 font-medium text-sm transition-all duration-200
                               border-primary-600 text-primary-600">
                    <i class="fas fa-door-open mr-2"></i>
                    Riwayat Peminjaman Ruangan
                    <span id="badgeRuangan" class="ml-2 px-2 py-0.5 text-xs rounded-full bg-primary-100 text-primary-700">{{ $stats['total'] ?? 0 }}</span>
                </button>
                <button onclick="switchTab('alat')" 
                        id="tabAlatBtn"
                        class="py-4 px-6 text-center border-b-2 font-medium text-sm transition-all duration-200
                               border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <i class="fas fa-tools mr-2"></i>
                    Riwayat Peminjaman Alat
                    <span id="badgeAlat" class="ml-2 px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-600">0</span>
                </button>
            </nav>
        </div>
    </div>

    <!-- TAB 1: Riwayat Ruangan -->
    <div id="tabRuangan" class="tab-content">
        <!-- Filter Section Ruangan -->
        <div class="bg-white rounded-xl shadow-sm mb-6">
            <div class="p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Riwayat Peminjaman Ruangan</h2>
                        <p class="text-sm text-gray-600 mt-1">Lihat semua riwayat peminjaman ruangan Anda</p>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        <div class="relative">
                            <select id="filter-status" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10 appearance-none">
                                <option value="">Semua Status</option>
                                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        
                        <div class="relative">
                            <input type="month" id="filter-bulan" value="{{ request('bulan') }}" 
                                   class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-calendar"></i>
                            </div>
                        </div>
                        
                        <button onclick="applyFilters()" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                            <i class="fas fa-filter"></i> Terapkan
                        </button>
                        
                        @if(request()->has('status') || request()->has('bulan'))
                        <a href="{{ route('user.peminjaman-ruangan.riwayat') }}" 
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards Ruangan -->
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-600">Total</h3>
                        <p class="text-xl font-bold text-blue-600">{{ $stats['total'] ?? 0 }}</p>
                    </div>
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-door-open text-blue-600 text-sm"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-600">Menunggu</h3>
                        <p class="text-xl font-bold text-yellow-600">{{ $stats['menunggu'] ?? 0 }}</p>
                    </div>
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 text-sm"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-600">Disetujui</h3>
                        <p class="text-xl font-bold text-green-600">{{ $stats['disetujui'] ?? 0 }}</p>
                    </div>
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600 text-sm"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-600">Ditolak</h3>
                        <p class="text-xl font-bold text-red-600">{{ $stats['ditolak'] ?? 0 }}</p>
                    </div>
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-red-600 text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-600">Selesai</h3>
                        <p class="text-xl font-bold text-purple-600">{{ $stats['selesai'] ?? 0 }}</p>
                    </div>
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-flag-checkered text-purple-600 text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-gray-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-600">Dibatalkan</h3>
                        <p class="text-xl font-bold text-gray-600">{{ $stats['dibatalkan'] ?? 0 }}</p>
                    </div>
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-ban text-gray-600 text-sm"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Table Ruangan -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-primary-900">Daftar Riwayat Peminjaman Ruangan</h3>
                    <div class="flex space-x-2">
                        <input type="text" id="search-input-ruangan" placeholder="Cari..." class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors w-64">
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                @if(isset($peminjamanRuangan) && $peminjamanRuangan->count() > 0)
                <table class="w-full">
                    <thead class="bg-primary-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Ruangan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Detail Acara</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Tanggal & Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Status Real-time</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200" id="peminjaman-table-body">
                        @foreach($peminjamanRuangan as $item)
                        @php
                            $statusRealTime = $item->status_real_time ?? 'akan_datang';
                            $statusRealTimeLabel = match($statusRealTime) {
                                'akan_datang' => 'Akan Datang',
                                'berlangsung' => 'Berlangsung',
                                'selesai' => 'Selesai',
                                default => 'Akan Datang'
                            };
                            $statusRealTimeColor = match($statusRealTime) {
                                'akan_datang' => 'blue',
                                'berlangsung' => 'orange',
                                'selesai' => 'green',
                                default => 'blue'
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors" 
                            data-id="{{ $item->id }}"
                            data-nama_pengaju="{{ $item->nama_pengaju }}"
                            data-acara="{{ $item->acara }}"
                            data-ruangan="{{ $item->ruangan->nama_ruangan ?? '-' }}"
                            data-kode_ruangan="{{ $item->ruangan->kode_ruangan ?? '-' }}"
                            data-tanggal_mulai="{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}"
                            data-tanggal_selesai="{{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}"
                            data-jam_mulai="{{ $item->jam_mulai }}"
                            data-jam_selesai="{{ $item->jam_selesai }}"
                            data-jumlah_peserta="{{ $item->jumlah_peserta }}"
                            data-status="{{ $item->status }}"
                            data-status_real_time="{{ $statusRealTime }}"
                            data-keterangan="{{ $item->keterangan ?? '-' }}"
                            data-alasan_penolakan="{{ $item->alasan_penolakan ?? '-' }}"
                            data-alasan_pembatalan="{{ $item->alasan_pembatalan ?? '-' }}"
                            data-lampiran_surat="{{ $item->lampiran_surat ?? '' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-door-open text-primary-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $item->ruangan->kode_ruangan ?? '-' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $item->ruangan->nama_ruangan ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                        @php
                                            $initial = strtoupper(substr($item->nama_pengaju, 0, 1));
                                        @endphp
                                        <span class="text-white text-sm font-medium">{{ $initial }}</span>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $item->acara }}</div>
                                        <div class="text-sm text-gray-600">{{ $item->nama_pengaju }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->jurusan }} • {{ $item->prodi ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 font-medium">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}
                                    @if($item->tanggal_mulai != $item->tanggal_selesai)
                                        - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}
                                    @endif
                                </div>
                                <div class="text-sm text-gray-500">
                                    <i class="far fa-clock mr-1"></i> {{ $item->jam_mulai }} - {{ $item->jam_selesai }}
                                </div>
                                <div class="text-xs text-gray-400 mt-1">
                                    Peserta: {{ $item->jumlah_peserta }} orang
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'menunggu' => 'bg-yellow-100 text-yellow-800',
                                        'disetujui' => 'bg-green-100 text-green-800',
                                        'ditolak' => 'bg-red-100 text-red-800',
                                        'selesai' => 'bg-purple-100 text-purple-800',
                                        'dibatalkan' => 'bg-gray-100 text-gray-800'
                                    ];
                                    $statusIcons = [
                                        'menunggu' => 'clock',
                                        'disetujui' => 'check',
                                        'ditolak' => 'times',
                                        'selesai' => 'flag-checkered',
                                        'dibatalkan' => 'ban'
                                    ];
                                    $colorClass = $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800';
                                    $icon = $statusIcons[$item->status] ?? 'circle';
                                @endphp
                                <span class="px-3 py-1 {{ $colorClass }} text-xs rounded-full inline-flex items-center w-fit">
                                    <i class="fas fa-{{ $icon }} mr-1 text-xs"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if(in_array($item->status, ['ditolak', 'dibatalkan']))
                                    <span class="px-3 py-1 bg-gray-100 text-gray-500 text-xs rounded-full inline-flex items-center w-fit">
                                        <i class="fas fa-minus-circle mr-1 text-xs"></i> -
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-{{ $statusRealTimeColor }}-100 text-{{ $statusRealTimeColor }}-800 text-xs rounded-full inline-flex items-center w-fit {{ $statusRealTime == 'berlangsung' ? 'animate-pulse' : '' }}">
                                        <i class="fas fa-{{ $statusRealTime == 'akan_datang' ? 'hourglass-start' : ($statusRealTime == 'berlangsung' ? 'play-circle' : 'check-circle') }} mr-1 text-xs"></i>
                                        {{ $statusRealTimeLabel }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button onclick="showDetailRuangan({{ $item->id }})" 
                                            class="text-blue-600 hover:text-blue-900 transition-colors p-2 rounded-lg hover:bg-blue-50" 
                                            title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    @if(in_array($item->status, ['menunggu', 'disetujui']) && $item->status_real_time != 'selesai')
                                    <button onclick="showCancelModalRuangan({{ $item->id }}, '{{ addslashes($item->acara) }}')" 
                                            class="text-red-600 hover:text-red-900 transition-colors p-2 rounded-lg hover:bg-red-50" 
                                            title="Batalkan Peminjaman">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($peminjamanRuangan->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $peminjamanRuangan->appends(request()->except('page'))->links() }}
                </div>
                @endif

                @else
                <div class="px-6 py-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-door-closed text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada riwayat peminjaman ruangan</h3>
                    <p class="text-gray-500 mb-6">Anda belum melakukan peminjaman ruangan</p>
                    <a href="{{ route('user.peminjaman-ruangan.create') }}" 
                       class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-plus"></i> Ajukan Peminjaman Ruangan
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- TAB 2: Riwayat Alat -->
    <div id="tabAlat" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm mb-6">
            <div class="p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Riwayat Peminjaman Alat</h2>
                        <p class="text-sm text-gray-600 mt-1">Lihat semua riwayat peminjaman alat Anda</p>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        <div class="relative">
                            <select id="filter-status-alat" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-10 appearance-none">
                                <option value="">Semua Status</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="selesai">Selesai</option>
                                <option value="dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                        <button onclick="loadAlatData()" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                            <i class="fas fa-filter"></i> Terapkan
                        </button>
                        <button onclick="resetAlatFilters()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards Alat -->
        <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6" id="alat-stats">
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div><h3 class="text-xs font-semibold text-gray-600">Total</h3><p class="text-xl font-bold text-blue-600" id="alat-stat-total">0</p></div>
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center"><i class="fas fa-tools text-blue-600 text-sm"></i></div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div><h3 class="text-xs font-semibold text-gray-600">Menunggu</h3><p class="text-xl font-bold text-yellow-600" id="alat-stat-menunggu">0</p></div>
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center"><i class="fas fa-clock text-yellow-600 text-sm"></i></div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div><h3 class="text-xs font-semibold text-gray-600">Disetujui</h3><p class="text-xl font-bold text-green-600" id="alat-stat-disetujui">0</p></div>
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center"><i class="fas fa-check text-green-600 text-sm"></i></div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div><h3 class="text-xs font-semibold text-gray-600">Ditolak</h3><p class="text-xl font-bold text-red-600" id="alat-stat-ditolak">0</p></div>
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center"><i class="fas fa-times text-red-600 text-sm"></i></div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div><h3 class="text-xs font-semibold text-gray-600">Selesai</h3><p class="text-xl font-bold text-purple-600" id="alat-stat-selesai">0</p></div>
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center"><i class="fas fa-flag-checkered text-purple-600 text-sm"></i></div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-gray-500">
                <div class="flex items-center justify-between">
                    <div><h3 class="text-xs font-semibold text-gray-600">Dibatalkan</h3><p class="text-xl font-bold text-gray-600" id="alat-stat-dibatalkan">0</p></div>
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center"><i class="fas fa-ban text-gray-600 text-sm"></i></div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-cyan-500">
        <div class="flex items-center justify-between">
            <div><h3 class="text-xs font-semibold text-gray-600">Sedang Digunakan</h3><p class="text-xl font-bold text-cyan-600" id="alat-stat-digunakan">0</p></div>
            <div class="w-8 h-8 bg-cyan-100 rounded-full flex items-center justify-center"><i class="fas fa-play-circle text-cyan-600 text-sm"></i></div>
        </div>
    </div>
        </div>

        <!-- Table Alat -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-primary-900">Daftar Riwayat Peminjaman Alat</h3>
                    <input type="text" id="search-input-alat" placeholder="Cari alat..." class="px-3 py-2 border border-gray-300 rounded-lg text-sm w-64">
                </div>
            </div>
            <div class="overflow-x-auto">
                <div id="alat-loading" class="px-6 py-12 text-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600 mx-auto mb-3"></div>
                    <p class="text-gray-500">Memuat data...</p>
                </div>
                <div id="alat-table-container" class="hidden">
                    <table class="w-full">
                        <thead class="bg-primary-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase">Alat</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase">Keperluan</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase">Jumlah</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="alat-table-body" class="divide-y divide-gray-200"></tbody>
                    </table>
                    <div id="alat-pagination" class="px-6 py-4 border-t border-gray-200"></div>
                </div>
                <div id="alat-empty" class="hidden px-6 py-12 text-center">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-tools text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada riwayat peminjaman alat</h3>
                    <p class="text-gray-500 mb-6">Anda belum melakukan peminjaman alat</p>
                    <a href="{{ route('user.alat.index') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold">
                        <i class="fas fa-tools"></i> Lihat Alat Tersedia
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cancel Ruangan -->
<div id="cancelModalRuangan" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-red-100 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-ban text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Batalkan Peminjaman</h3>
                    <p class="text-sm text-gray-600">Konfirmasi pembatalan</p>
                </div>
            </div>
            <button onclick="closeCancelModalRuangan()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <form id="cancelFormRuangan" method="POST">
            @csrf
            <div class="p-6">
                <p class="text-gray-700 mb-4">Apakah Anda yakin ingin membatalkan peminjaman ruangan <strong id="cancelAcaraName"></strong>?</p>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pembatalan <span class="text-red-500">*</span></label>
                    <textarea name="alasan_pembatalan" id="alasan_pembatalan" rows="4" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500"
                              placeholder="Masukkan alasan pembatalan..."></textarea>
                    <p class="text-xs text-gray-500 mt-1">Alasan pembatalan akan dicatat untuk keperluan administrasi.</p>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
                <button type="button" onclick="closeCancelModalRuangan()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Ya, Batalkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Cancel Alat -->
<div id="cancelModalAlat" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-red-100 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-ban text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Batalkan Peminjaman Alat</h3>
                    <p class="text-sm text-gray-600">Konfirmasi pembatalan</p>
                </div>
            </div>
            <button onclick="closeCancelModalAlat()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <form id="cancelFormAlat" method="POST">
            @csrf
            <div class="p-6">
                <p class="text-gray-700 mb-4">Apakah Anda yakin ingin membatalkan peminjaman alat <strong id="cancelAlatName"></strong>?</p>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pembatalan <span class="text-red-500">*</span></label>
                    <textarea name="alasan_pembatalan" id="alasan_pembatalan_alat" rows="4" 
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500"
                              placeholder="Masukkan alasan pembatalan..."></textarea>
                    <p class="text-xs text-gray-500 mt-1">Alasan pembatalan akan dicatat untuk keperluan administrasi.</p>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
                <button type="button" onclick="closeCancelModalAlat()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Ya, Batalkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail Ruangan -->
<div id="detailModalRuangan" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-primary-100 flex justify-between items-center flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Detail Peminjaman Ruangan</h3>
                    <p class="text-sm text-gray-600">Informasi lengkap peminjaman ruangan</p>
                </div>
            </div>
            <button onclick="closeDetailModalRuangan()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <div class="p-6 overflow-y-auto flex-1" id="detailContentRuangan">
            <div class="text-center py-8">
                <div class="loading-spinner mx-auto"></div>
                <p class="mt-4 text-gray-600">Memuat data...</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button onclick="closeDetailModalRuangan()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Detail Alat (DIPERBAIKI) -->
<div id="detailModalAlat" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-primary-100 flex justify-between items-center flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-tools text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Detail Peminjaman Alat</h3>
                    <p class="text-sm text-gray-600">Informasi lengkap peminjaman alat</p>
                </div>
            </div>
            <button onclick="closeDetailModalAlat()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <div class="p-6 overflow-y-auto flex-1" id="detailContentAlat">
            <div class="text-center py-8">
                <div class="loading-spinner mx-auto"></div>
                <p class="mt-4 text-gray-600">Memuat data...</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button onclick="closeDetailModalAlat()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
// ==================== SWITCH TAB ====================
function switchTab(tab) {
    const tabRuangan = document.getElementById('tabRuangan');
    const tabAlat = document.getElementById('tabAlat');
    const btnRuangan = document.getElementById('tabRuanganBtn');
    const btnAlat = document.getElementById('tabAlatBtn');
    
    if (tab === 'ruangan') {
        tabRuangan.classList.remove('hidden');
        tabAlat.classList.add('hidden');
        btnRuangan.classList.add('border-primary-600', 'text-primary-600');
        btnRuangan.classList.remove('border-transparent', 'text-gray-500');
        btnAlat.classList.remove('border-primary-600', 'text-primary-600');
        btnAlat.classList.add('border-transparent', 'text-gray-500');
    } else {
        tabRuangan.classList.add('hidden');
        tabAlat.classList.remove('hidden');
        btnAlat.classList.add('border-primary-600', 'text-primary-600');
        btnAlat.classList.remove('border-transparent', 'text-gray-500');
        btnRuangan.classList.remove('border-primary-600', 'text-primary-600');
        btnRuangan.classList.add('border-transparent', 'text-gray-500');
        loadAlatData();
    }
}

// ==================== CANCEL RUANGAN ====================
function showCancelModalRuangan(id, acara) {
    document.getElementById('cancelAcaraName').textContent = acara;
    const form = document.getElementById('cancelFormRuangan');
    form.action = `/user/peminjaman-ruangan/cancel/${id}`;
    document.getElementById('cancelModalRuangan').classList.remove('hidden');
    document.getElementById('cancelModalRuangan').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeCancelModalRuangan() {
    const modal = document.getElementById('cancelModalRuangan');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = 'auto';
    document.getElementById('alasan_pembatalan').value = '';
}

// ==================== CANCEL ALAT ====================
function showCancelModalAlat(id, namaAlat) {
    document.getElementById('cancelAlatName').textContent = namaAlat;
    const form = document.getElementById('cancelFormAlat');
    form.action = `/user/peminjaman-alat/cancel/${id}`;
    document.getElementById('cancelModalAlat').classList.remove('hidden');
    document.getElementById('cancelModalAlat').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeCancelModalAlat() {
    const modal = document.getElementById('cancelModalAlat');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = 'auto';
    document.getElementById('alasan_pembatalan_alat').value = '';
}

// ==================== DETAIL RUANGAN ====================
function showDetailRuangan(id) {
    const row = document.querySelector(`tr[data-id="${id}"]`);
    if (!row) {
        alert('Data tidak ditemukan');
        return;
    }
    
    const data = {
        id: id,
        nama_pengaju: row.getAttribute('data-nama_pengaju') || '-',
        acara: row.getAttribute('data-acara') || '-',
        ruangan: row.getAttribute('data-ruangan') || '-',
        kode_ruangan: row.getAttribute('data-kode_ruangan') || '-',
        tanggal_mulai: row.getAttribute('data-tanggal_mulai') || '-',
        tanggal_selesai: row.getAttribute('data-tanggal_selesai') || '-',
        jam_mulai: row.getAttribute('data-jam_mulai') || '-',
        jam_selesai: row.getAttribute('data-jam_selesai') || '-',
        jumlah_peserta: row.getAttribute('data-jumlah_peserta') || '-',
        status: row.getAttribute('data-status') || '-',
        status_real_time: row.getAttribute('data-status_real_time') || '-',
        keterangan: row.getAttribute('data-keterangan') || '-',
        alasan_penolakan: row.getAttribute('data-alasan_penolakan') || '-',
        alasan_pembatalan: row.getAttribute('data-alasan_pembatalan') || '-'
    };
    
    const statusColors = {
        menunggu: 'yellow', disetujui: 'green', ditolak: 'red', selesai: 'purple', dibatalkan: 'gray'
    };
    const statusIcons = {
        menunggu: 'clock', disetujui: 'check', ditolak: 'times', selesai: 'flag-checkered', dibatalkan: 'ban'
    };
    const realTimeLabels = { akan_datang: 'Akan Datang', berlangsung: 'Berlangsung', selesai: 'Selesai' };
    const realTimeColors = { akan_datang: 'blue', berlangsung: 'orange', selesai: 'green' };
    
    const html = `
        <div class="space-y-6">
            <div class="text-center border-b pb-4 mb-4">
                <div class="mb-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                        ID: #${data.id}
                    </span>
                </div>
                <h4 class="text-xl font-bold text-primary-900">${escapeHtml(data.acara)}</h4>
                <p class="text-gray-600">${escapeHtml(data.kode_ruangan)} - ${escapeHtml(data.ruangan)}</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-user-circle mr-2 text-primary-600"></i>
                    Informasi Pengaju
                </h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-cyan-50 p-3 rounded-lg border border-cyan-200 md:col-span-2">
                        <label class="block text-xs text-gray-500 mb-1">Nama Lengkap</label>
                        <p class="font-medium text-cyan-800 text-lg">${escapeHtml(data.nama_pengaju)}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-door-open mr-2 text-primary-600"></i>
                    Informasi Ruangan
                </h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Kode Ruangan</label><p class="font-medium">${escapeHtml(data.kode_ruangan)}</p></div>
                    <div><label class="block text-xs text-gray-500">Nama Ruangan</label><p class="font-medium">${escapeHtml(data.ruangan)}</p></div>
                    <div><label class="block text-xs text-gray-500">Kapasitas</label><p class="font-medium">${escapeHtml(data.jumlah_peserta)} orang</p></div>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-calendar-alt mr-2 text-primary-600"></i>
                    Jadwal Acara
                </h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Tanggal Mulai</label><p class="font-medium">${escapeHtml(data.tanggal_mulai)}</p></div>
                    <div><label class="block text-xs text-gray-500">Tanggal Selesai</label><p class="font-medium">${escapeHtml(data.tanggal_selesai)}</p></div>
                    <div><label class="block text-xs text-gray-500">Waktu</label><p class="font-medium">${escapeHtml(data.jam_mulai)} - ${escapeHtml(data.jam_selesai)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jumlah Peserta</label><p class="font-medium">${escapeHtml(data.jumlah_peserta)} orang</p></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="font-semibold text-gray-800 mb-3">Status Peminjaman</h5>
                    <div class="mb-4">
                        <label class="block text-xs text-gray-500 mb-1">Status Administrasi</label>
                        <span class="px-3 py-1.5 bg-${statusColors[data.status]}-100 text-${statusColors[data.status]}-800 text-sm font-semibold rounded-full inline-flex items-center">
                            <i class="fas fa-${statusIcons[data.status]} mr-2 text-xs"></i>
                            ${ucfirst(data.status)}
                        </span>
                    </div>
                    ${data.status === 'disetujui' ? `
                    <div class="mt-3 pt-3 border-t border-gray-200">
                        <label class="block text-xs text-gray-500 mb-1">Status Real-time</label>
                        <span class="px-3 py-1.5 bg-${realTimeColors[data.status_real_time]}-100 text-${realTimeColors[data.status_real_time]}-800 text-sm font-semibold rounded-full inline-flex items-center">
                            <i class="fas fa-${data.status_real_time === 'akan_datang' ? 'hourglass-start' : (data.status_real_time === 'berlangsung' ? 'play-circle' : 'check-circle')} mr-2 text-xs"></i>
                            ${realTimeLabels[data.status_real_time] || data.status_real_time}
                        </span>
                    </div>
                    ` : ''}
                    ${data.status === 'ditolak' && data.alasan_penolakan !== '-' ? `
                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <label class="block text-xs font-semibold text-red-800 mb-1">Alasan Penolakan</label>
                        <p class="text-sm text-red-700">${escapeHtml(data.alasan_penolakan)}</p>
                    </div>
                    ` : ''}
                    ${data.status === 'dibatalkan' && data.alasan_pembatalan !== '-' ? `
                    <div class="mt-4 p-3 bg-orange-50 border border-orange-200 rounded-lg">
                        <label class="block text-xs font-semibold text-orange-800 mb-1">Alasan Pembatalan</label>
                        <p class="text-sm text-orange-700">${escapeHtml(data.alasan_pembatalan)}</p>
                    </div>
                    ` : ''}
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="font-semibold text-gray-800 mb-3">Keterangan Tambahan</h5>
                    <p class="text-sm text-gray-700 bg-white p-3 rounded border">${escapeHtml(data.keterangan)}</p>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('detailContentRuangan').innerHTML = html;
    document.getElementById('detailModalRuangan').classList.remove('hidden');
    document.getElementById('detailModalRuangan').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeDetailModalRuangan() {
    const modal = document.getElementById('detailModalRuangan');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = 'auto';
}

// ==================== DATA ALAT AJAX ====================
let currentAlatPage = 1;
let alatFilters = { status: '', search: '' };

function loadAlatData(page = 1) {
    currentAlatPage = page;
    alatFilters.status = document.getElementById('filter-status-alat')?.value || '';
    alatFilters.search = document.getElementById('search-input-alat')?.value || '';
    
    document.getElementById('alat-loading').classList.remove('hidden');
    document.getElementById('alat-table-container').classList.add('hidden');
    document.getElementById('alat-empty').classList.add('hidden');
    
    const params = new URLSearchParams({ page, status: alatFilters.status, search: alatFilters.search });
    
    fetch(`/user/peminjaman-alat/data?${params}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('alat-loading').classList.add('hidden');
        
        if (data.success && data.data && data.data.length > 0) {
            renderAlatTable(data.data);
            renderAlatPagination(data);
            updateAlatStats(data.stats);
            document.getElementById('alat-table-container').classList.remove('hidden');
            document.getElementById('badgeAlat').textContent = data.stats?.total || 0;
        } else {
            document.getElementById('alat-empty').classList.remove('hidden');
            document.getElementById('badgeAlat').textContent = data.stats?.total || 0;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('alat-loading').classList.add('hidden');
        document.getElementById('alat-empty').classList.remove('hidden');
    });
}

function renderAlatTable(data) {
    const tbody = document.getElementById('alat-table-body');
    const statusColors = { 
        menunggu: 'yellow', 
        disetujui: 'green', 
        approved: 'green',
        digunakan: 'cyan',      // TAMBAHKAN - Sedang Digunakan
        ditolak: 'red', 
        selesai: 'purple', 
        dibatalkan: 'gray' 
    };
    const statusIcons = { 
        menunggu: 'clock', 
        disetujui: 'check', 
        approved: 'check',
        digunakan: 'play-circle', // TAMBAHKAN - Icon play untuk sedang digunakan
        ditolak: 'times', 
        selesai: 'flag-checkered', 
        dibatalkan: 'ban' 
    };
    const statusLabels = { 
        menunggu: 'Menunggu', 
        disetujui: 'Disetujui', 
        approved: 'Disetujui',
        digunakan: 'Sedang Digunakan', // TAMBAHKAN
        ditolak: 'Ditolak', 
        selesai: 'Selesai', 
        dibatalkan: 'Dibatalkan' 
    };
    
    tbody.innerHTML = data.map(item => {
        // Format tanggal dengan aman
        let tanggalMulaiFormatted = '-';
        let tanggalSelesaiFormatted = '-';
        try {
            if (item.tanggal_mulai) {
                const tglMulai = new Date(item.tanggal_mulai);
                tanggalMulaiFormatted = tglMulai.toLocaleDateString('id-ID');
            }
            if (item.tanggal_selesai && item.tanggal_selesai !== item.tanggal_mulai) {
                const tglSelesai = new Date(item.tanggal_selesai);
                tanggalSelesaiFormatted = tglSelesai.toLocaleDateString('id-ID');
            }
        } catch(e) { console.error('Date error:', e); }
        
        const tanggalDisplay = tanggalSelesaiFormatted !== '-' ? 
            `${tanggalMulaiFormatted} - ${tanggalSelesaiFormatted}` : 
            tanggalMulaiFormatted;
        
        // Tentukan status yang benar (handle 'approved' dan 'digunakan')
        let status = item.status;
        if (status === 'approved') status = 'disetujui';
        
        return `
            <tr class="hover:bg-gray-50 transition-colors" data-alat-id="${item.id}" data-alat-nama="${escapeHtml(item.alat?.nama_alat || '-')}">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tools text-primary-600"></i>
                        </div>
                        <div class="ml-3">
                            <div class="text-sm font-medium">${escapeHtml(item.alat?.kode_alat || '-')}</div>
                            <div class="text-sm text-gray-500">${escapeHtml(item.alat?.nama_alat || '-')}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm">${escapeHtml(item.keperluan?.substring(0, 50) || '-')}${item.keperluan?.length > 50 ? '...' : ''}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm">${tanggalDisplay}</div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm font-medium">${item.jumlah}</span> 
                    <span class="text-xs text-gray-500">${item.alat?.satuan || 'unit'}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 bg-${statusColors[status]}-100 text-${statusColors[status]}-800 text-xs rounded-full inline-flex items-center">
                        <i class="fas fa-${statusIcons[status]} mr-1 text-xs"></i>
                        ${statusLabels[status]}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-2">
                        <button onclick="showDetailAlat(${item.id})" 
                                class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50" 
                                title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </button>
                        ${(item.status === 'menunggu' || item.status === 'disetujui' || item.status === 'approved') ? `
                        <button onclick="showCancelModalAlat(${item.id}, '${escapeHtml(item.alat?.nama_alat || 'Alat')}')" 
                                class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" 
                                title="Batalkan Peminjaman">
                            <i class="fas fa-ban"></i>
                        </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function renderAlatPagination(data) {
    const pagination = document.getElementById('alat-pagination');
    if (!data.last_page || data.last_page <= 1) { pagination.innerHTML = ''; return; }
    
    let html = '<div class="flex justify-center items-center space-x-2">';
    if (data.prev_page_url) html += `<button onclick="loadAlatData(${data.current_page - 1})" class="px-3 py-1 border rounded hover:bg-gray-50">« Prev</button>`;
    else html += `<button class="px-3 py-1 border rounded text-gray-400" disabled>« Prev</button>`;
    
    let start = Math.max(1, data.current_page - 2), end = Math.min(data.last_page, data.current_page + 2);
    if (start > 1) { html += `<button onclick="loadAlatData(1)" class="px-3 py-1 border rounded hover:bg-gray-50">1</button>`; if (start > 2) html += `<span class="px-2">...</span>`; }
    for (let i = start; i <= end; i++) html += `<button onclick="loadAlatData(${i})" class="px-3 py-1 border rounded ${i === data.current_page ? 'bg-primary-600 text-white' : 'hover:bg-gray-50'}">${i}</button>`;
    if (end < data.last_page) { if (end < data.last_page - 1) html += `<span class="px-2">...</span>`; html += `<button onclick="loadAlatData(${data.last_page})" class="px-3 py-1 border rounded hover:bg-gray-50">${data.last_page}</button>`; }
    if (data.next_page_url) html += `<button onclick="loadAlatData(${data.current_page + 1})" class="px-3 py-1 border rounded hover:bg-gray-50">Next »</button>`;
    else html += `<button class="px-3 py-1 border rounded text-gray-400" disabled>Next »</button>`;
    html += '</div>';
    pagination.innerHTML = html;
}

function updateAlatStats(stats) {
    if (stats) {
        document.getElementById('alat-stat-total').textContent = stats.total || 0;
        document.getElementById('alat-stat-menunggu').textContent = stats.menunggu || 0;
        document.getElementById('alat-stat-disetujui').textContent = stats.disetujui || 0;
        document.getElementById('alat-stat-digunakan').textContent = stats.digunakan || 0; // TAMBAHKAN
        document.getElementById('alat-stat-ditolak').textContent = stats.ditolak || 0;
        document.getElementById('alat-stat-selesai').textContent = stats.selesai || 0;
        document.getElementById('alat-stat-dibatalkan').textContent = stats.dibatalkan || 0;
    }
}

// ==================== DETAIL ALAT (DIPERBAIKI) ====================
// ==================== DETAIL ALAT (DIPERBAIKI) ====================
function showDetailAlat(id) {
    // Tampilkan loading
    document.getElementById('detailContentAlat').innerHTML = `
        <div class="text-center py-8">
            <div class="loading-spinner mx-auto"></div>
            <p class="mt-4 text-gray-600">Memuat data...</p>
        </div>
    `;
    document.getElementById('detailModalAlat').classList.remove('hidden');
    document.getElementById('detailModalAlat').classList.add('flex');
    document.body.style.overflow = 'hidden';
    
    fetch(`/user/peminjaman-alat/detail/${id}`, { 
        headers: { 
            'X-Requested-With': 'XMLHttpRequest', 
            'Accept': 'application/json' 
        } 
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.data) {
            const item = data.data;
            
            // ============ PERBAIKAN: GUNakan DATA DARI SERVER ============
            // Gunakan status_label dan status_color dari server
            const statusLabel = item.status_label || (item.status === 'digunakan' ? 'Sedang Digunakan' : ucfirst(item.status));
            const statusColor = item.status_color || (item.status === 'digunakan' ? 'cyan' : (item.status === 'disetujui' ? 'green' : (item.status === 'menunggu' ? 'yellow' : (item.status === 'ditolak' ? 'red' : (item.status === 'selesai' ? 'purple' : 'gray')))));
            
            // Format tanggal dengan aman
            let tanggalMulaiFormatted = '-';
            let tanggalSelesaiFormatted = '-';
            try {
                if (item.tanggal_mulai) {
                    const tglMulai = new Date(item.tanggal_mulai);
                    tanggalMulaiFormatted = tglMulai.toLocaleDateString('id-ID') + ' ' + 
                        (tglMulai.getHours().toString().padStart(2,'0') + ':' + tglMulai.getMinutes().toString().padStart(2,'0'));
                }
                if (item.tanggal_selesai) {
                    const tglSelesai = new Date(item.tanggal_selesai);
                    tanggalSelesaiFormatted = tglSelesai.toLocaleDateString('id-ID') + ' ' + 
                        (tglSelesai.getHours().toString().padStart(2,'0') + ':' + tglSelesai.getMinutes().toString().padStart(2,'0'));
                }
            } catch(e) {
                console.error('Date format error:', e);
            }
            
            // Format informasi pembatalan
            let dibatalkanInfo = '';
            if (item.status === 'dibatalkan') {
                let cancelDate = '';
                let cancelBy = 'Anda';
                if (item.dibatalkan_pada) {
                    try {
                        const cancelDateObj = new Date(item.dibatalkan_pada);
                        cancelDate = cancelDateObj.toLocaleDateString('id-ID') + ' ' + 
                            (cancelDateObj.getHours().toString().padStart(2,'0') + ':' + cancelDateObj.getMinutes().toString().padStart(2,'0'));
                    } catch(e) {}
                }
                if (item.dibatalkan_oleh && item.pembatal_oleh) {
                    cancelBy = item.pembatal_oleh.name || item.pembatal_oleh.username || 'User';
                }
                
                dibatalkanInfo = `
                    <div class="mt-4 p-3 bg-orange-50 border border-orange-200 rounded-lg">
                        <label class="block text-xs font-semibold text-orange-800 mb-2">Informasi Pembatalan</label>
                        <div class="space-y-2 text-sm text-orange-700">
                            <div><strong>Alasan:</strong> ${escapeHtml(item.alasan_pembatalan || '-')}</div>
                            <div><strong>Dibatalkan pada:</strong> ${cancelDate || '-'}</div>
                            <div><strong>Dibatalkan oleh:</strong> ${escapeHtml(cancelBy)}</div>
                        </div>
                    </div>
                `;
            }
            
            const html = `
                <div class="space-y-6">
                    <div class="text-center border-b pb-4 mb-4">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">ID: #${item.id}</span>
                        <h4 class="text-xl font-bold text-primary-900 mt-2">${escapeHtml(item.alat?.nama_alat || '-')}</h4>
                        <p class="text-gray-600">${escapeHtml(item.alat?.kode_alat || '-')}</p>
                    </div>
                    
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-blue-800 mb-3 flex items-center"><i class="fas fa-info-circle mr-2"></i>Informasi Alat</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="text-xs text-gray-500">Kode Alat</label><p class="font-medium">${escapeHtml(item.alat?.kode_alat || '-')}</p></div>
                            <div><label class="text-xs text-gray-500">Nama Alat</label><p class="font-medium">${escapeHtml(item.alat?.nama_alat || '-')}</p></div>
                            <div><label class="text-xs text-gray-500">Merk</label><p>${escapeHtml(item.alat?.merk || '-')}</p></div>
                            <div><label class="text-xs text-gray-500">Kategori</label><p>${escapeHtml(item.alat?.kategori || '-')}</p></div>
                            <div><label class="text-xs text-gray-500">Jumlah Dipinjam</label><p>${item.jumlah} ${item.alat?.satuan || 'unit'}</p></div>
                            ${item.alat?.jumlah_tersedia !== undefined ? `
                            <div><label class="text-xs text-gray-500">Stok Tersedia Saat Ini</label><p>${item.alat.jumlah_tersedia} ${item.alat.satuan || 'unit'}</p></div>
                            ` : ''}
                        </div>
                    </div>
                    
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-green-800 mb-3 flex items-center"><i class="fas fa-calendar-alt mr-2"></i>Detail Peminjaman</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="text-xs text-gray-500">Tanggal Mulai</label><p>${tanggalMulaiFormatted}</p></div>
                            <div><label class="text-xs text-gray-500">Tanggal Selesai</label><p>${tanggalSelesaiFormatted}</p></div>
                            <div class="col-span-2"><label class="text-xs text-gray-500">Keperluan</label><p class="font-medium">${escapeHtml(item.keperluan)}</p></div>
                            ${item.keterangan ? `<div class="col-span-2"><label class="text-xs text-gray-500">Keterangan</label><p>${escapeHtml(item.keterangan)}</p></div>` : ''}
                            <div><label class="text-xs text-gray-500">Status</label>
                                <span class="inline-flex px-2 py-1 rounded-full text-xs bg-${statusColor}-100 text-${statusColor}-800">
                                    <i class="fas ${item.status === 'digunakan' ? 'fa-play-circle' : (item.status === 'disetujui' ? 'fa-check-circle' : (item.status === 'menunggu' ? 'fa-clock' : (item.status === 'ditolak' ? 'fa-times-circle' : (item.status === 'selesai' ? 'fa-flag-checkered' : 'fa-ban'))))} mr-1"></i>
                                    ${statusLabel}
                                </span>
                            </div>
                            ${item.status === 'ditolak' && item.alasan_penolakan ? `<div class="col-span-2"><label class="text-xs text-gray-500">Alasan Penolakan</label><p class="text-red-600">${escapeHtml(item.alasan_penolakan)}</p></div>` : ''}
                            ${dibatalkanInfo}
                        </div>
                    </div>
                    
                    ${item.status === 'disetujui' && new Date(item.tanggal_mulai) <= new Date() && new Date(item.tanggal_selesai) >= new Date() ? `
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <div class="flex items-center">
                            <i class="fas fa-hourglass-half text-blue-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-semibold text-blue-800">Peminjaman Sedang Berlangsung</p>
                                <p class="text-sm text-blue-700">Harap kembalikan alat tepat waktu.</p>
                            </div>
                        </div>
                    </div>
                    ` : ''}
                </div>
            `;
            document.getElementById('detailContentAlat').innerHTML = html;
        } else {
            document.getElementById('detailContentAlat').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-red-500 text-5xl mb-4"></i>
                    <p class="text-gray-600">Gagal memuat detail peminjaman</p>
                    <p class="text-sm text-gray-500">${data.message || 'Data tidak ditemukan'}</p>
                </div>
            `;
        }
    })
    .catch(error => { 
        console.error('Error:', error); 
        document.getElementById('detailContentAlat').innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-exclamation-triangle text-red-500 text-5xl mb-4"></i>
                <p class="text-gray-600">Terjadi kesalahan saat memuat data</p>
                <p class="text-sm text-gray-500">${error.message || 'Silakan coba lagi'}</p>
                <button onclick="showDetailAlat(${id})" class="mt-4 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                    <i class="fas fa-redo mr-2"></i>Coba Lagi
                </button>
            </div>
        `;
    });
}

function closeDetailModalAlat() {
    const modal = document.getElementById('detailModalAlat');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = 'auto';
}

function resetAlatFilters() {
    document.getElementById('filter-status-alat').value = '';
    document.getElementById('search-input-alat').value = '';
    loadAlatData(1);
}

function applyFilters() {
    const status = document.getElementById('filter-status')?.value;
    const bulan = document.getElementById('filter-bulan')?.value;
    const params = new URLSearchParams();
    if (status) params.append('status', status);
    if (bulan) params.append('bulan', bulan);
    window.location.href = `{{ route('user.peminjaman-ruangan.riwayat') }}?${params.toString()}`;
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function ucfirst(str) { 
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1); 
}

document.addEventListener('DOMContentLoaded', function() {
    // Search ruangan
    document.getElementById('search-input-ruangan')?.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        document.querySelectorAll('#peminjaman-table-body tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });
    
    // Search alat
    document.getElementById('search-input-alat')?.addEventListener('input', function() { loadAlatData(1); });
    
    // Load alat data when tab is clicked
    document.getElementById('tabAlatBtn')?.addEventListener('click', function() { loadAlatData(); });
});
</script>

<style>
    .animate-spin { animation: spin 1s linear infinite; }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    .animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
    .loading-spinner {
        border: 3px solid rgba(59, 130, 246, 0.1);
        border-radius: 50%;
        border-top: 3px solid #3b82f6;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }
    .overflow-y-auto {
        overflow-y: auto;
    }
    .flex-1 {
        flex: 1;
    }
    .flex-shrink-0 {
        flex-shrink: 0;
    }
    .flex-col {
        flex-direction: column;
    }
    .max-h-90vh {
        max-height: 90vh;
    }
</style>
@endsection