@extends('layouts.admin')

@section('title', 'Laporan Peminjaman Ruangan & Alat')
@section('page-title', 'Laporan & Statistik Peminjaman')

@section('content')
@php
    // Default values untuk menghindari error
    $startDate = $startDate ?? request('start_date', date('Y-m-01'));
    $endDate = $endDate ?? request('end_date', date('Y-m-t'));
    $tipePeminjaman = $tipePeminjaman ?? request('tipe_peminjaman', 'all');
    $ruanganId = $ruanganId ?? request('ruangan_id', 'all');
    $alatId = $alatId ?? request('alat_id', 'all');
    
    $ruangan = $ruangan ?? [];
    $alat = $alat ?? [];
    $peminjamanRuangan = $peminjamanRuangan ?? collect();
    $peminjamanAlat = $peminjamanAlat ?? collect();
    $peminjaman = $peminjaman ?? collect();
    
    $totalPeminjaman = $totalPeminjaman ?? 0;
    $totalPeminjamanRuangan = $totalPeminjamanRuangan ?? 0;
    $totalPeminjamanAlat = $totalPeminjamanAlat ?? 0;
    
    $statusCountsRuangan = $statusCountsRuangan ?? collect();
    $statusCountsAlat = $statusCountsAlat ?? collect();
    $statusCounts = $statusCounts ?? collect();
    
    $ruanganTerbanyak = $ruanganTerbanyak ?? '-';
    $alatTerbanyak = $alatTerbanyak ?? '-';
    
    // Data untuk grafik peminjaman per hari
    $peminjamanPerHari = $peminjamanPerHari ?? collect();
    $alatTeratas = $alatTeratas ?? collect();
    $ruanganTeratas = $ruanganTeratas ?? collect();
    
    // Format tanggal untuk display
    $formattedStartDate = date('d M Y', strtotime($startDate));
    $formattedEndDate = date('d M Y', strtotime($endDate));
    
    // Status counts untuk pie chart
    $approvedCount = $statusCounts['approved'] ?? $statusCounts['disetujui'] ?? 0;
    $pendingCount = $statusCounts['pending'] ?? $statusCounts['menunggu'] ?? 0;
    $rejectedCount = $statusCounts['rejected'] ?? $statusCounts['ditolak'] ?? 0;
    $completedCount = $statusCounts['completed'] ?? $statusCounts['selesai'] ?? 0;
@endphp

<style>
    .filter-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .stat-card {
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }
    
    /* Tabs Styles */
    .tab-container {
        display: flex;
        border-bottom: 2px solid #E5E7EB;
        margin-bottom: 20px;
    }
    
    .tab-button {
        padding: 10px 20px;
        font-size: 0.875rem;
        font-weight: 500;
        color: #6B7280;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .tab-button:hover {
        color: #3B82F6;
    }
    
    .tab-button.active {
        color: #3B82F6;
    }
    
    .tab-button.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 2px;
        background: #3B82F6;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    /* Status Badge Styles */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.5;
        letter-spacing: 0.02em;
        text-transform: capitalize;
        border: 1px solid transparent;
    }
    
    .status-badge i {
        margin-right: 6px;
        font-size: 0.7rem;
    }
    
    .status-badge.menunggu,
    .status-badge.pending {
        background-color: #FEF3C7;
        color: #92400E;
        border-color: #FCD34D;
    }
    
    .status-badge.disetujui,
    .status-badge.approved {
        background-color: #D1FAE5;
        color: #065F46;
        border-color: #6EE7B7;
    }
    
    .status-badge.ditolak,
    .status-badge.rejected {
        background-color: #FEE2E2;
        color: #991B1B;
        border-color: #FCA5A5;
    }
    
    .status-badge.selesai,
    .status-badge.completed {
        background-color: #DBEAFE;
        color: #1E40AF;
        border-color: #93C5FD;
    }
    
    .status-badge.dibatalkan,
    .status-badge.cancelled {
        background-color: #F3F4F6;
        color: #4B5563;
        border-color: #D1D5DB;
    }
    
    /* Chart Container */
    .chart-container {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .chart-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1F2937;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #E5E7EB;
    }
    
    .chart-title i {
        color: #3B82F6;
        margin-right: 8px;
    }
    
    /* Table Styles */
    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .data-table th {
        background-color: #F9FAFB;
        padding: 12px 16px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6B7280;
        border-bottom: 1px solid #E5E7EB;
        white-space: nowrap;
    }
    
    .data-table td {
        padding: 16px;
        font-size: 0.875rem;
        border-bottom: 1px solid #F3F4F6;
        vertical-align: middle;
    }
    
    .data-table tbody tr:hover {
        background-color: #F9FAFB;
    }
    
    /* Info Card Styles */
    .info-card {
        background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
        color: white;
        border-radius: 10px;
        padding: 16px 20px;
    }
    
    .info-card-alat {
        background: linear-gradient(135deg, #F59E0B 0%, #EF4444 100%);
    }
    
    /* Legend Styles */
    .chart-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-top: 16px;
        justify-content: center;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.75rem;
    }
    
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 3px;
    }
    
    /* Print Styles */
    @media print {
        .filter-card, .no-print, button, .action-buttons, .tab-container {
            display: none !important;
        }
        
        body {
            background: white;
            font-size: 11pt;
        }
        
        @page {
            size: landscape;
            margin: 1.5cm;
        }
        
        .bg-white {
            box-shadow: none !important;
            border: 1px solid #E5E7EB;
        }
        
        .status-badge {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .data-table th {
            background-color: #F3F4F6 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .tab-content {
            display: block !important;
        }
        
        .chart-container {
            break-inside: avoid;
            page-break-inside: avoid;
        }
    }
</style>

<!-- Header Section -->
<div class="mb-6 no-print">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan & Statistik Peminjaman</h1>
            <p class="text-gray-600 mt-1">Analisis data dan statistik peminjaman ruangan dan alat</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-500">
                <i class="far fa-calendar-alt mr-1"></i>
                {{ date('d M Y H:i') }}
            </span>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-card no-print">
    <form method="GET" action="{{ route('pegawai.laporan.index') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar-alt mr-1 text-primary-600"></i> Tgl Mulai
                </label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar-alt mr-1 text-primary-600"></i> Tgl Selesai
                </label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-filter mr-1 text-primary-600"></i> Tipe Peminjaman
                </label>
                <select name="tipe_peminjaman" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500" id="tipePeminjaman">
                    <option value="all" {{ $tipePeminjaman == 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="ruangan" {{ $tipePeminjaman == 'ruangan' ? 'selected' : '' }}>Ruangan</option>
                    <option value="alat" {{ $tipePeminjaman == 'alat' ? 'selected' : '' }}>Alat</option>
                </select>
            </div>

            <div class="col-span-1" id="ruanganFilterDiv" style="{{ $tipePeminjaman == 'alat' ? 'display: none;' : '' }}">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-door-open mr-1 text-primary-600"></i> Ruangan
                </label>
                <select name="ruangan_id" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500">
                    <option value="all" {{ $ruanganId == 'all' ? 'selected' : '' }}>Semua Ruangan</option>
                    @foreach($ruangan as $room)
                        <option value="{{ $room->id }}" {{ $ruanganId == $room->id ? 'selected' : '' }}>
                            {{ $room->nama_ruangan }} ({{ $room->kode_ruangan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-1" id="alatFilterDiv" style="{{ $tipePeminjaman == 'ruangan' ? 'display: none;' : '' }}">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-tools mr-1 text-primary-600"></i> Alat
                </label>
                <select name="alat_id" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500">
                    <option value="all" {{ $alatId == 'all' ? 'selected' : '' }}>Semua Alat</option>
                    @foreach($alat as $item)
                        <option value="{{ $item->id }}" {{ $alatId == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_alat }} ({{ $item->kode_alat }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-1 flex items-end space-x-2">
                <button type="submit" 
                        class="flex-1 bg-primary-600 hover:bg-primary-700 text-white rounded-lg px-4 py-2.5 transition flex items-center justify-center">
                    <i class="fas fa-filter mr-2"></i> Filter
                </button>
                <a href="{{ route('pegawai.laporan.index') }}" 
                   class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg px-4 py-2.5 transition flex items-center justify-center">
                    <i class="fas fa-redo mr-2"></i> Reset
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 stat-card border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-blue-50 text-blue-600">
                <i class="fas fa-chart-line text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Total Peminjaman</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalPeminjaman) }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $formattedStartDate }} - {{ $formattedEndDate }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 stat-card border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-green-50 text-green-600">
                <i class="fas fa-door-open text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Peminjaman Ruangan</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalPeminjamanRuangan) }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $totalPeminjaman > 0 ? round(($totalPeminjamanRuangan / $totalPeminjaman) * 100) : 0 }}% dari total</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 stat-card border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-purple-50 text-purple-600">
                <i class="fas fa-tools text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Peminjaman Alat</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($totalPeminjamanAlat) }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $totalPeminjaman > 0 ? round(($totalPeminjamanAlat / $totalPeminjaman) * 100) : 0 }}% dari total</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 stat-card border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-green-50 text-green-600">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Disetujui</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($approvedCount) }}</p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $totalPeminjaman > 0 ? round(($approvedCount / $totalPeminjaman) * 100) : 0 }}% dari total
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 stat-card border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-yellow-50 text-yellow-600">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Menunggu</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($pendingCount) }}</p>
                <p class="text-xs text-gray-400 mt-1">Perlu diproses</p>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK SECTION -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6 no-print">
    <!-- Pie Chart - Status Peminjaman -->
    <div class="chart-container">
        <div class="chart-title">
            <i class="fas fa-chart-pie"></i> Statistik Status Peminjaman
        </div>
        <canvas id="statusPieChart" style="max-height: 300px; width: 100%;"></canvas>
        <div class="chart-legend">
            <div class="legend-item">
                <div class="legend-color" style="background: #10B981;"></div>
                <span>Disetujui ({{ $approvedCount }})</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: #F59E0B;"></div>
                <span>Menunggu ({{ $pendingCount }})</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: #EF4444;"></div>
                <span>Ditolak ({{ $rejectedCount }})</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: #3B82F6;"></div>
                <span>Selesai ({{ $completedCount }})</span>
            </div>
        </div>
    </div>
    
    <!-- Bar Chart - Peminjaman Per Hari -->
    <div class="chart-container">
        <div class="chart-title">
            <i class="fas fa-chart-line"></i> Tren Peminjaman Per Hari
        </div>
        <canvas id="trendBarChart" style="max-height: 300px; width: 100%;"></canvas>
        @if($peminjamanPerHari->count() > 0)
        <div class="text-center text-xs text-gray-500 mt-3">
            <i class="fas fa-info-circle mr-1"></i>
            Menampilkan trend peminjaman {{ $formattedStartDate }} - {{ $formattedEndDate }}
        </div>
        @endif
    </div>
</div>

<!-- Bar Chart - Ruangan & Alat Teratas -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6 no-print">
    <!-- Ruangan Terbanyak Dipinjam -->
    <div class="chart-container">
        <div class="chart-title">
            <i class="fas fa-door-open"></i> Ruangan Paling Sering Dipinjam
        </div>
        <canvas id="ruanganBarChart" style="max-height: 300px; width: 100%;"></canvas>
        @if($ruanganTeratas->count() > 0)
        <div class="text-center text-xs text-gray-500 mt-3">
            <i class="fas fa-trophy mr-1 text-yellow-500"></i>
            Ruangan terbanyak: {{ $ruanganTerbanyak }}
        </div>
        @else
        <div class="text-center text-gray-500 py-8">
            <i class="fas fa-chart-bar text-4xl text-gray-300 mb-2 block"></i>
            <p>Belum ada data peminjaman ruangan</p>
        </div>
        @endif
    </div>
    
    <!-- Alat Terbanyak Dipinjam -->
    <div class="chart-container">
        <div class="chart-title">
            <i class="fas fa-tools"></i> Alat Paling Sering Dipinjam
        </div>
        <canvas id="alatBarChart" style="max-height: 300px; width: 100%;"></canvas>
        @if($alatTeratas->count() > 0)
        <div class="text-center text-xs text-gray-500 mt-3">
            <i class="fas fa-trophy mr-1 text-yellow-500"></i>
            Alat terbanyak: {{ $alatTerbanyak }}
        </div>
        @else
        <div class="text-center text-gray-500 py-8">
            <i class="fas fa-chart-bar text-4xl text-gray-300 mb-2 block"></i>
            <p>Belum ada data peminjaman alat</p>
        </div>
        @endif
    </div>
</div>

<!-- Informasi Ringkasan -->
@if($peminjaman->count() > 0)
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 no-print">
    <div class="info-card">
        <div class="flex flex-wrap items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="flex items-center">
                    <i class="fas fa-door-open mr-3 text-white opacity-90"></i>
                    <div>
                        <span class="text-xs text-white opacity-75">Ruangan Terbanyak</span>
                        <p class="font-semibold">{{ $ruanganTerbanyak }}</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3 text-white opacity-90"></i>
                    <div>
                        <span class="text-xs text-white opacity-75">Tingkat Persetujuan</span>
                        <p class="font-semibold">
                            @php
                                $approvalRate = $totalPeminjaman > 0 ? round(($approvedCount / $totalPeminjaman) * 100) : 0;
                            @endphp
                            {{ $approvalRate }}%
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="info-card info-card-alat">
        <div class="flex flex-wrap items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="flex items-center">
                    <i class="fas fa-tools mr-3 text-white opacity-90"></i>
                    <div>
                        <span class="text-xs text-white opacity-75">Alat Terbanyak</span>
                        <p class="font-semibold">{{ $alatTerbanyak }}</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-print mr-3 text-white opacity-90"></i>
                    <div class="action-buttons">
                        <button onclick="window.print()" 
                                class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-lg transition flex items-center text-sm">
                            <i class="fas fa-print mr-2"></i> Cetak Laporan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Tabs untuk Ruangan dan Alat -->
<div class="tab-container no-print">
    <button class="tab-button {{ $tipePeminjaman == 'all' || $tipePeminjaman == 'ruangan' ? 'active' : '' }}" data-tab="ruangan">
        <i class="fas fa-door-open mr-2"></i> Peminjaman Ruangan
    </button>
    <button class="tab-button {{ $tipePeminjaman == 'alat' ? 'active' : '' }}" data-tab="alat">
        <i class="fas fa-tools mr-2"></i> Peminjaman Alat
    </button>
</div>

<!-- Tabel Data Peminjaman Ruangan -->
<div id="tab-ruangan" class="tab-content {{ $tipePeminjaman == 'all' || $tipePeminjaman == 'ruangan' ? 'active' : '' }}">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-door-open mr-2 text-primary-600"></i>
                        Data Peminjaman Ruangan
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Periode: {{ $formattedStartDate }} - {{ $formattedEndDate }}
                        @if($ruanganId != 'all')
                            @php $selectedRoom = $ruangan->firstWhere('id', $ruanganId); @endphp
                            @if($selectedRoom)
                                • {{ $selectedRoom->nama_ruangan }}
                            @endif
                        @endif
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="bg-green-50 text-green-700 px-4 py-1.5 rounded-full text-xs font-semibold">
                        <i class="fas fa-database mr-1"></i>
                        {{ number_format($peminjamanRuangan->count()) }} Data
                    </span>
                    @if($totalPeminjamanRuangan > 0)
                    <a href="{{ route('pegawai.laporan.export.pdf') }}?start_date={{ $startDate }}&end_date={{ $endDate }}&ruangan_id={{ $ruanganId }}" 
                       class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-1.5 rounded-lg text-sm transition flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i> PDF
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>Ruangan</th>
                        <th>Peminjam & Username</th>
                        <th>Kontak</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Keperluan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanRuangan as $index => $item)
                    <tr>
                        <td class="font-medium text-gray-900">{{ $index + 1 }}</td>
                        
                        <td>
                            <div class="font-medium text-gray-900">
                                {{ $item->ruangan->nama_ruangan ?? $item->ruangan_nama ?? '-' }}
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5">
                                {{ $item->ruangan->kode_ruangan ?? $item->ruangan_kode ?? '' }}
                            </div>
                            @if(isset($item->ruangan->kapasitas))
                            <div class="text-xs text-gray-400 mt-0.5">
                                <i class="fas fa-users mr-1"></i> {{ number_format($item->ruangan->kapasitas) }} orang
                            </div>
                            @endif
                        </td>
                        
                        <td>
                            <div class="font-medium text-gray-900">
                                {{ $item->nama_pengaju ?? $item->user->name ?? '-' }}
                            </div>
                            <div class="text-xs text-cyan-600 flex items-center mt-1">
                                <i class="fas fa-at mr-1"></i>
                                <span class="font-mono">{{ $item->user->username ?? $item->username ?? '-' }}</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $item->nim_nip ?? $item->user->nim_nip ?? '' }}
                            </div>
                            <div class="text-xs text-gray-400 mt-1 capitalize">
                                <i class="fas fa-user-tag mr-1"></i>
                                {{ $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? 'Umum' }}
                            </div>
                        </td>
                        
                        <td>
                            <div class="space-y-1.5">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-envelope text-gray-400 w-4 mr-2 text-xs"></i>
                                    <span class="text-xs">{{ $item->email ?? $item->user->email ?? '-' }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-phone-alt text-gray-400 w-4 mr-2 text-xs"></i>
                                    <span class="text-xs">{{ $item->no_telepon ?? $item->user->no_telepon ?? '-' }}</span>
                                </div>
                            </div>
                        </td>
                        
                        <td>
                            <div class="flex items-center text-sm text-gray-900">
                                <i class="far fa-calendar-alt text-gray-400 mr-1.5"></i>
                                {{ date('d M Y', strtotime($item->tanggal)) }}
                            </div>
                        </td>
                        
                        <td>
                            <div class="flex items-center text-sm text-gray-900">
                                <i class="far fa-clock text-gray-400 mr-1.5"></i>
                                {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                            </div>
                            @php
                                $jamMulai = \Carbon\Carbon::parse($item->jam_mulai);
                                $jamSelesai = \Carbon\Carbon::parse($item->jam_selesai);
                                $durasi = $jamSelesai->diffInMinutes($jamMulai);
                                $jam = floor($durasi / 60);
                                $menit = $durasi % 60;
                            @endphp
                            <div class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-hourglass-half mr-1"></i>
                                {{ $jam > 0 ? $jam . ' jam' : '' }} {{ $menit > 0 ? $menit . ' menit' : '' }}
                            </div>
                        </td>
                        
                        <td>
                            @php
                                $status = $item->status ?? 'unknown';
                                $statusClass = '';
                                $icon = '';
                                
                                switch($status) {
                                    case 'menunggu':
                                        $statusClass = 'menunggu';
                                        $icon = 'fa-clock';
                                        $label = 'Menunggu';
                                        break;
                                    case 'disetujui':
                                        $statusClass = 'disetujui';
                                        $icon = 'fa-check-circle';
                                        $label = 'Disetujui';
                                        break;
                                    case 'ditolak':
                                        $statusClass = 'ditolak';
                                        $icon = 'fa-times-circle';
                                        $label = 'Ditolak';
                                        break;
                                    case 'selesai':
                                        $statusClass = 'selesai';
                                        $icon = 'fa-flag-checkered';
                                        $label = 'Selesai';
                                        break;
                                    default:
                                        $statusClass = 'menunggu';
                                        $icon = 'fa-clock';
                                        $label = ucfirst($status);
                                }
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                <i class="fas {{ $icon }}"></i>
                                {{ $label }}
                            </span>
                        </td>
                        
                        <td>
                            <div class="font-medium text-gray-900">
                                {{ $item->acara ?? $item->keperluan ?? '-' }}
                            </div>
                            @if($item->keterangan)
                                <div class="text-xs text-gray-500 mt-1 italic">
                                    <i class="fas fa-quote-left text-gray-300 mr-1"></i>
                                    {{ Str::limit($item->keterangan, 40) }}
                                </div>
                            @endif
                            @if($item->jumlah_peserta)
                                <div class="text-xs text-gray-400 mt-1">
                                    <i class="fas fa-users mr-1"></i> {{ number_format($item->jumlah_peserta) }} peserta
                                </div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-clock mr-1"></i> Pengajuan: {{ date('d/m/Y', strtotime($item->created_at)) }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-inbox text-4xl text-gray-400"></i>
                                </div>
                                <p class="text-lg font-medium text-gray-700">Tidak Ada Data Peminjaman Ruangan</p>
                                <p class="text-sm text-gray-500 mt-1">Belum ada data peminjaman ruangan pada periode ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($peminjamanRuangan->count() > 0)
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="text-sm text-gray-600">
                <i class="fas fa-info-circle text-gray-400 mr-2"></i>
                Menampilkan <span class="font-semibold">{{ number_format($peminjamanRuangan->count()) }}</span> data peminjaman ruangan
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Tabel Data Peminjaman Alat -->
<div id="tab-alat" class="tab-content {{ $tipePeminjaman == 'alat' ? 'active' : '' }}">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-tools mr-2 text-primary-600"></i>
                        Data Peminjaman Alat
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Periode: {{ $formattedStartDate }} - {{ $formattedEndDate }}
                        @if($alatId != 'all')
                            @php $selectedAlat = $alat->firstWhere('id', $alatId); @endphp
                            @if($selectedAlat)
                                • {{ $selectedAlat->nama_alat }}
                            @endif
                        @endif
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="bg-purple-50 text-purple-700 px-4 py-1.5 rounded-full text-xs font-semibold">
                        <i class="fas fa-database mr-1"></i>
                        {{ number_format($peminjamanAlat->count()) }} Data
                    </span>
                    @if($totalPeminjamanAlat > 0)
                    <a href="{{ route('pegawai.laporan.export.pdf') }}?start_date={{ $startDate }}&end_date={{ $endDate }}&alat_id={{ $alatId }}" 
                       class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-1.5 rounded-lg text-sm transition flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i> PDF
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>Alat</th>
                        <th>Peminjam & Username</th>
                        <th>Kontak</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Keperluan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanAlat as $index => $item)
                    <tr>
                        <td class="font-medium text-gray-900">{{ $index + 1 }}</td>
                        
                        <td>
                            <div class="font-medium text-gray-900">
                                {{ $item->alat->nama_alat ?? $item->alat_nama ?? '-' }}
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5">
                                {{ $item->alat->kode_alat ?? $item->alat_kode ?? '' }}
                            </div>
                            @if(isset($item->alat->kondisi))
                            <div class="text-xs text-gray-400 mt-0.5">
                                <i class="fas fa-info-circle mr-1"></i> {{ ucfirst($item->alat->kondisi ?? 'Baik') }}
                            </div>
                            @endif
                        </td>
                        
                        <td>
                            <div class="font-medium text-gray-900">
                                {{ $item->nama_pengaju ?? $item->user->name ?? '-' }}
                            </div>
                            <div class="text-xs text-cyan-600 flex items-center mt-1">
                                <i class="fas fa-at mr-1"></i>
                                <span class="font-mono">{{ $item->user->username ?? $item->username ?? '-' }}</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $item->nim_nip ?? $item->user->nim_nip ?? '' }}
                            </div>
                            <div class="text-xs text-gray-400 mt-1 capitalize">
                                <i class="fas fa-user-tag mr-1"></i>
                                {{ $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? 'Umum' }}
                            </div>
                        </td>
                        
                        <td>
                            <div class="space-y-1.5">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-envelope text-gray-400 w-4 mr-2 text-xs"></i>
                                    <span class="text-xs">{{ $item->email ?? $item->user->email ?? '-' }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-phone-alt text-gray-400 w-4 mr-2 text-xs"></i>
                                    <span class="text-xs">{{ $item->no_telepon ?? $item->user->no_telepon ?? '-' }}</span>
                                </div>
                            </div>
                        </td>
                        
                        <td>
                            <div class="flex items-center text-sm text-gray-900">
                                <i class="far fa-calendar-alt text-gray-400 mr-1.5"></i>
                                {{ date('d M Y', strtotime($item->tanggal_mulai)) }}
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                <i class="far fa-clock text-gray-400 mr-1"></i>
                                {{ \Carbon\Carbon::parse($item->waktu_mulai ?? '08:00')->format('H:i') }}
                            </div>
                        </td>
                        
                        <td>
                            <div class="flex items-center text-sm text-gray-900">
                                <i class="far fa-calendar-alt text-gray-400 mr-1.5"></i>
                                {{ date('d M Y', strtotime($item->tanggal_selesai)) }}
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                <i class="far fa-clock text-gray-400 mr-1"></i>
                                {{ \Carbon\Carbon::parse($item->waktu_selesai ?? '17:00')->format('H:i') }}
                            </div>
                            @php
                                $tglMulai = \Carbon\Carbon::parse($item->tanggal_mulai);
                                $tglSelesai = \Carbon\Carbon::parse($item->tanggal_selesai);
                                $lama = $tglMulai->diffInDays($tglSelesai);
                            @endphp
                            @if($lama > 0)
                            <div class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-calendar-week mr-1"></i> {{ $lama }} hari
                            </div>
                            @endif
                        </td>
                        
                        <td>
                            <div class="text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                                    <i class="fas fa-boxes mr-1"></i>
                                    {{ number_format($item->jumlah) }} unit
                                </span>
                            </div>
                        </td>
                        
                        <td>
                            @php
                                $status = $item->status ?? 'unknown';
                                $statusClass = '';
                                $icon = '';
                                
                                switch($status) {
                                    case 'menunggu':
                                        $statusClass = 'menunggu';
                                        $icon = 'fa-clock';
                                        $label = 'Menunggu';
                                        break;
                                    case 'disetujui':
                                        $statusClass = 'disetujui';
                                        $icon = 'fa-check-circle';
                                        $label = 'Disetujui';
                                        break;
                                    case 'ditolak':
                                        $statusClass = 'ditolak';
                                        $icon = 'fa-times-circle';
                                        $label = 'Ditolak';
                                        break;
                                    case 'selesai':
                                        $statusClass = 'selesai';
                                        $icon = 'fa-flag-checkered';
                                        $label = 'Selesai';
                                        break;
                                    default:
                                        $statusClass = 'menunggu';
                                        $icon = 'fa-clock';
                                        $label = ucfirst($status);
                                }
                            @endphp
                            <span class="status-badge {{ $statusClass }}">
                                <i class="fas {{ $icon }}"></i>
                                {{ $label }}
                            </span>
                          </td>
                        
                        <td>
                            <div class="font-medium text-gray-900">
                                {{ $item->acara ?? $item->keperluan ?? '-' }}
                            </div>
                            @if($item->keterangan)
                                <div class="text-xs text-gray-500 mt-1 italic">
                                    <i class="fas fa-quote-left text-gray-300 mr-1"></i>
                                    {{ Str::limit($item->keterangan, 40) }}
                                </div>
                            @endif
                            <div class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-clock mr-1"></i> Pengajuan: {{ date('d/m/Y', strtotime($item->created_at)) }}
                            </div>
                          </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-12">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-inbox text-4xl text-gray-400"></i>
                                </div>
                                <p class="text-lg font-medium text-gray-700">Tidak Ada Data Peminjaman Alat</p>
                                <p class="text-sm text-gray-500 mt-1">Belum ada data peminjaman alat pada periode ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($peminjamanAlat->count() > 0)
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="text-sm text-gray-600">
                <i class="fas fa-info-circle text-gray-400 mr-2"></i>
                Menampilkan <span class="font-semibold">{{ number_format($peminjamanAlat->count()) }}</span> data peminjaman alat
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Footer untuk Print -->
<div class="no-print mt-6 text-center text-xs text-gray-400">
    <p>Laporan dihasilkan pada {{ date('d M Y H:i') }} oleh {{ auth()->user()->name ?? 'Pegawai' }}</p>
    <p class="mt-1">© {{ date('Y') }} Sistem Manajemen Ruangan & Alat</p>
</div>

<!-- Hidden Print Footer -->
<div class="print-only hidden">
    <div class="text-xs text-gray-500 mt-4 text-center">
        <p>Laporan ini digenerate pada {{ date('d M Y H:i') }}</p>
        <p>Periode: {{ $formattedStartDate }} - {{ $formattedEndDate }}</p>
    </div>
</div>

@push('styles')
<style>
    @media print {
        .filter-card, .no-print, .action-buttons, button, 
        .info-card .action-buttons, .tab-container {
            display: none !important;
        }
        
        body {
            background: white;
            font-size: 10pt;
            line-height: 1.4;
        }
        
        @page {
            size: landscape;
            margin: 1cm;
        }
        
        .bg-white, .rounded-xl, .shadow-sm, .border {
            box-shadow: none !important;
            border: 1px solid #E5E7EB !important;
            background: white !important;
        }
        
        .data-table th {
            background-color: #F3F4F6 !important;
            color: black !important;
            font-weight: bold !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .status-badge {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            border: 1px solid currentColor !important;
        }
        
        .stat-card {
            border: 1px solid #E5E7EB !important;
            page-break-inside: avoid;
        }
        
        .tab-content {
            display: block !important;
        }
        
        .print-only {
            display: block !important;
        }
        
        .chart-container {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        
        canvas {
            max-height: 250px !important;
        }
    }
    
    .print-only {
        display: none;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = {
        ruangan: document.getElementById('tab-ruangan'),
        alat: document.getElementById('tab-alat')
    };
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tab = this.getAttribute('data-tab');
            
            // Update active class on buttons
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Show selected tab content
            if (tab === 'ruangan') {
                tabContents.ruangan.classList.add('active');
                tabContents.alat.classList.remove('active');
                // Update URL without reload
                const url = new URL(window.location.href);
                url.searchParams.set('tipe_peminjaman', 'ruangan');
                window.history.pushState({}, '', url);
            } else if (tab === 'alat') {
                tabContents.alat.classList.add('active');
                tabContents.ruangan.classList.remove('active');
                const url = new URL(window.location.href);
                url.searchParams.set('tipe_peminjaman', 'alat');
                window.history.pushState({}, '', url);
            }
        });
    });
    
    // Filter toggle based on tipe peminjaman
    const tipeSelect = document.getElementById('tipePeminjaman');
    if (tipeSelect) {
        tipeSelect.addEventListener('change', function() {
            const ruanganDiv = document.getElementById('ruanganFilterDiv');
            const alatDiv = document.getElementById('alatFilterDiv');
            
            if (this.value === 'ruangan') {
                ruanganDiv.style.display = 'block';
                alatDiv.style.display = 'none';
            } else if (this.value === 'alat') {
                ruanganDiv.style.display = 'none';
                alatDiv.style.display = 'block';
            } else {
                ruanganDiv.style.display = 'block';
                alatDiv.style.display = 'block';
            }
        });
    }
    
    // ============ GRAFIK 1: PIE CHART (Status Peminjaman) ============
    const pieCtx = document.getElementById('statusPieChart');
    if (pieCtx) {
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Disetujui', 'Menunggu', 'Ditolak', 'Selesai'],
                datasets: [{
                    data: [{{ $approvedCount }}, {{ $pendingCount }}, {{ $rejectedCount }}, {{ $completedCount }}],
                    backgroundColor: ['#10B981', '#F59E0B', '#EF4444', '#3B82F6'],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = {{ $totalPeminjaman }};
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }
    
    // ============ GRAFIK 2: BAR CHART (Trend Peminjaman Per Hari) ============
    const barCtx = document.getElementById('trendBarChart');
    if (barCtx) {
        const trendData = @json($peminjamanPerHari);
        const labels = trendData.map(item => item.tanggal);
        const counts = trendData.map(item => item.total);
        
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: counts,
                    backgroundColor: '#3B82F6',
                    borderRadius: 6,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 10
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `Jumlah: ${context.raw} peminjaman`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        title: {
                            display: true,
                            text: 'Jumlah Peminjaman',
                            font: {
                                size: 11
                            }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Tanggal',
                            font: {
                                size: 11
                            }
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }
    
    // ============ GRAFIK 3: BAR CHART (Ruangan Teratas) ============
    const ruanganBarCtx = document.getElementById('ruanganBarChart');
    if (ruanganBarCtx) {
        const ruanganData = @json($ruanganTeratas);
        const ruanganLabels = ruanganData.map(item => item.nama);
        const ruanganCounts = ruanganData.map(item => item.total);
        
        if (ruanganLabels.length > 0) {
            new Chart(ruanganBarCtx, {
                type: 'bar',
                data: {
                    labels: ruanganLabels,
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: ruanganCounts,
                        backgroundColor: '#10B981',
                        borderRadius: 6,
                        barPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `Dipinjam: ${context.raw} kali`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            },
                            title: {
                                display: true,
                                text: 'Jumlah Peminjaman',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Nama Ruangan',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }
    }
    
    // ============ GRAFIK 4: BAR CHART (Alat Teratas) ============
    const alatBarCtx = document.getElementById('alatBarChart');
    if (alatBarCtx) {
        const alatData = @json($alatTeratas);
        const alatLabels = alatData.map(item => item.nama);
        const alatCounts = alatData.map(item => item.total);
        
        if (alatLabels.length > 0) {
            new Chart(alatBarCtx, {
                type: 'bar',
                data: {
                    labels: alatLabels,
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: alatCounts,
                        backgroundColor: '#F59E0B',
                        borderRadius: 6,
                        barPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `Dipinjam: ${context.raw} kali`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            },
                            title: {
                                display: true,
                                text: 'Jumlah Peminjaman',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Nama Alat',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }
    }
    
    window.onbeforeprint = function() {};
    window.onafterprint = function() {};
});
</script>
@endpush

@endsection