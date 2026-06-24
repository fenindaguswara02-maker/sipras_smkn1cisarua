<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Ruangan & Alat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }
        
        /* Header */
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 15px;
        }
        
        .header h1 {
            font-size: 20pt;
            color: #1F2937;
            margin-bottom: 5px;
        }
        
        .header h3 {
            font-size: 12pt;
            color: #6B7280;
            font-weight: normal;
            margin-bottom: 8px;
        }
        
        .header p {
            font-size: 9pt;
            color: #9CA3AF;
        }
        
        /* Info Section */
        .info-section {
            background: #F3F4F6;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 9pt;
        }
        
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .info-item {
            flex: 1;
        }
        
        .info-label {
            font-weight: 600;
            color: #4B5563;
            margin-right: 8px;
        }
        
        .info-value {
            color: #1F2937;
        }
        
        /* Stat Cards */
        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            flex: 1;
            background: white;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
        }
        
        .stat-label {
            font-size: 8pt;
            color: #6B7280;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .stat-value {
            font-size: 20pt;
            font-weight: bold;
            color: #1F2937;
        }
        
        .stat-sub {
            font-size: 7pt;
            color: #9CA3AF;
            margin-top: 5px;
        }
        
        /* Table Styles */
        .table-container {
            margin-bottom: 25px;
        }
        
        .table-title {
            font-size: 12pt;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #3B82F6;
            display: inline-block;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            margin-bottom: 15px;
        }
        
        .data-table th {
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            padding: 8px 6px;
            font-weight: 600;
            text-align: left;
            color: #374151;
        }
        
        .data-table td {
            border: 1px solid #E5E7EB;
            padding: 6px;
            vertical-align: top;
        }
        
        .data-table tr:hover {
            background: #F9FAFB;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 7pt;
            font-weight: 600;
        }
        
        .status-menunggu {
            background: #FEF3C7;
            color: #92400E;
        }
        
        .status-disetujui {
            background: #D1FAE5;
            color: #065F46;
        }
        
        .status-ditolak {
            background: #FEE2E2;
            color: #991B1B;
        }
        
        .status-selesai {
            background: #DBEAFE;
            color: #1E40AF;
        }
        
        /* Grafik Section */
        .charts-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .charts-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .chart-box {
            flex: 1;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 12px;
            page-break-inside: avoid;
        }
        
        .chart-title {
            font-size: 10pt;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 12px;
            text-align: center;
        }
        
        .chart-canvas {
            max-height: 200px;
            margin: 0 auto;
        }
        
        /* Legend */
        .legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 7pt;
        }
        
        .legend-color {
            width: 10px;
            height: 10px;
            border-radius: 2px;
        }
        
        /* Bar Chart Simple */
        .simple-bar-chart {
            margin-top: 10px;
        }
        
        .bar-item {
            margin-bottom: 8px;
        }
        
        .bar-label {
            font-size: 7pt;
            font-weight: 500;
            margin-bottom: 3px;
            display: flex;
            justify-content: space-between;
        }
        
        .bar-track {
            background: #E5E7EB;
            height: 16px;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .bar-fill {
            background: #3B82F6;
            height: 100%;
            border-radius: 8px;
            transition: width 0.3s ease;
        }
        
        .bar-fill-green {
            background: #10B981;
        }
        
        .bar-fill-orange {
            background: #F59E0B;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            font-size: 7pt;
            color: #9CA3AF;
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #E5E7EB;
        }
        
        /* Page Break */
        .page-break {
            page-break-before: always;
        }
        
        /* Warna teks */
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .font-bold {
            font-weight: bold;
        }
        
        .mb-1 {
            margin-bottom: 4px;
        }
        
        .mb-2 {
            margin-bottom: 8px;
        }
        
        .mt-2 {
            margin-top: 8px;
        }
    </style>
</head>
<body>
    @php
        // Default values
        $startDate = $startDate ?? request('start_date', date('Y-m-01'));
        $endDate = $endDate ?? request('end_date', date('Y-m-t'));
        $tipePeminjaman = $tipePeminjaman ?? request('tipe_peminjaman', 'all');
        $ruanganId = $ruanganId ?? request('ruangan_id', 'all');
        $alatId = $alatId ?? request('alat_id', 'all');
        
        $peminjamanRuangan = $peminjamanRuangan ?? collect();
        $peminjamanAlat = $peminjamanAlat ?? collect();
        $peminjaman = $peminjaman ?? collect();
        
        $totalPeminjaman = $totalPeminjaman ?? 0;
        $totalPeminjamanRuangan = $totalPeminjamanRuangan ?? 0;
        $totalPeminjamanAlat = $totalPeminjamanAlat ?? 0;
        
        $statusCounts = $statusCounts ?? collect();
        $approvedCount = $statusCounts['approved'] ?? $statusCounts['disetujui'] ?? 0;
        $pendingCount = $statusCounts['pending'] ?? $statusCounts['menunggu'] ?? 0;
        $rejectedCount = $statusCounts['rejected'] ?? $statusCounts['ditolak'] ?? 0;
        $completedCount = $statusCounts['completed'] ?? $statusCounts['selesai'] ?? 0;
        
        $ruanganTerbanyak = $ruanganTerbanyak ?? '-';
        $alatTerbanyak = $alatTerbanyak ?? '-';
        
        // Data untuk grafik
        $peminjamanPerHari = $peminjamanPerHari ?? collect();
        $alatTeratas = $alatTeratas ?? collect();
        $ruanganTeratas = $ruanganTeratas ?? collect();
        
        $formattedStartDate = date('d M Y', strtotime($startDate));
        $formattedEndDate = date('d M Y', strtotime($endDate));
        
        $approvalRate = $totalPeminjaman > 0 ? round(($approvedCount / $totalPeminjaman) * 100) : 0;
        
        // Fungsi untuk mendapatkan warna status
        function getStatusClass($status) {
            switch($status) {
                case 'menunggu': return 'status-menunggu';
                case 'disetujui': return 'status-disetujui';
                case 'ditolak': return 'status-ditolak';
                case 'selesai': return 'status-selesai';
                default: return 'status-menunggu';
            }
        }
        
        function getStatusLabel($status) {
            switch($status) {
                case 'menunggu': return 'Menunggu';
                case 'disetujui': return 'Disetujui';
                case 'ditolak': return 'Ditolak';
                case 'selesai': return 'Selesai';
                default: return ucfirst($status);
            }
        }
        
        // Hitung maksimum untuk bar chart
        $maxRuangan = $ruanganTeratas->max('total') ?? 1;
        $maxAlat = $alatTeratas->max('total') ?? 1;
        $maxPerHari = $peminjamanPerHari->max('total') ?? 1;
    @endphp
    
    <!-- HEADER -->
    <div class="header">
        <h1>Laporan Peminjaman Ruangan & Alat</h1>
        <h3>Sistem Manajemen Ruangan & Alat</h3>
        <p>Dicetak: {{ date('d M Y H:i:s') }}</p>
    </div>
    
    <!-- INFO PERIODE -->
    <div class="info-section">
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Periode:</span>
                <span class="info-value">{{ $formattedStartDate }} - {{ $formattedEndDate }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Tipe Laporan:</span>
                <span class="info-value">
                    @if($tipePeminjaman == 'ruangan') Peminjaman Ruangan
                    @elseif($tipePeminjaman == 'alat') Peminjaman Alat
                    @else Semua Peminjaman
                    @endif
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Total Data:</span>
                <span class="info-value">{{ number_format($peminjaman->count()) }} peminjaman</span>
            </div>
        </div>
    </div>
    
    <!-- STATISTIK CARD -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Peminjaman</div>
            <div class="stat-value">{{ number_format($totalPeminjaman) }}</div>
            <div class="stat-sub">Semua peminjaman</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Peminjaman Ruangan</div>
            <div class="stat-value">{{ number_format($totalPeminjamanRuangan) }}</div>
            <div class="stat-sub">{{ $totalPeminjaman > 0 ? round(($totalPeminjamanRuangan / $totalPeminjaman) * 100) : 0 }}% dari total</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Peminjaman Alat</div>
            <div class="stat-value">{{ number_format($totalPeminjamanAlat) }}</div>
            <div class="stat-sub">{{ $totalPeminjaman > 0 ? round(($totalPeminjamanAlat / $totalPeminjaman) * 100) : 0 }}% dari total</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tingkat Persetujuan</div>
            <div class="stat-value">{{ $approvalRate }}%</div>
            <div class="stat-sub">{{ number_format($approvedCount) }} dari {{ number_format($totalPeminjaman) }}</div>
        </div>
    </div>
    
    <!-- GRAFIK SECTION -->
    <div class="charts-section">
        <div class="charts-grid">
            <!-- Grafik Status Peminjaman (Pie Chart sederhana dengan CSS) -->
            <div class="chart-box">
                <div class="chart-title">📊 Statistik Status Peminjaman</div>
                <div style="text-align: center;">
                    <svg width="180" height="180" viewBox="0 0 200 200" style="margin: 0 auto;">
                        @php
                            $total = $approvedCount + $pendingCount + $rejectedCount + $completedCount;
                            $approvedDeg = $total > 0 ? ($approvedCount / $total) * 360 : 0;
                            $pendingDeg = $total > 0 ? ($pendingCount / $total) * 360 : 0;
                            $rejectedDeg = $total > 0 ? ($rejectedCount / $total) * 360 : 0;
                            $completedDeg = $total > 0 ? ($completedCount / $total) * 360 : 0;
                            
                            $approvedOffset = 0;
                            $pendingOffset = $approvedDeg;
                            $rejectedOffset = $approvedDeg + $pendingDeg;
                            $completedOffset = $approvedDeg + $pendingDeg + $rejectedDeg;
                            
                            function polarToCartesian($centerX, $centerY, $radius, $angleInDegrees) {
                                $angleInRadians = ($angleInDegrees - 90) * pi() / 180;
                                return [
                                    'x' => $centerX + ($radius * cos($angleInRadians)),
                                    'y' => $centerY + ($radius * sin($angleInRadians))
                                ];
                            }
                            
                            function describeArc($x, $y, $radius, $startAngle, $endAngle) {
                                $start = polarToCartesian($x, $y, $radius, $endAngle);
                                $end = polarToCartesian($x, $y, $radius, $startAngle);
                                $largeArcFlag = ($endAngle - $startAngle) <= 180 ? 0 : 1;
                                return "M {$start['x']} {$start['y']} A {$radius} {$radius} 0 {$largeArcFlag} 0 {$end['x']} {$end['y']}";
                            }
                        @endphp
                        
                        @if($approvedDeg > 0)
                        <path d="M 100 100 L 100 20 A 80 80 0 {{ $approvedDeg > 180 ? 1 : 0 }} 1 {{ 100 + 80 * cos(($approvedDeg - 90) * pi() / 180) }} {{ 20 + 80 * sin(($approvedDeg - 90) * pi() / 180) }} Z" 
                              fill="#10B981" stroke="white" stroke-width="2"/>
                        @endif
                        
                        <circle cx="100" cy="100" r="50" fill="white"/>
                    </svg>
                </div>
                <div class="legend">
                    <div class="legend-item"><div class="legend-color" style="background: #10B981;"></div><span>Disetujui ({{ $approvedCount }})</span></div>
                    <div class="legend-item"><div class="legend-color" style="background: #F59E0B;"></div><span>Menunggu ({{ $pendingCount }})</span></div>
                    <div class="legend-item"><div class="legend-color" style="background: #EF4444;"></div><span>Ditolak ({{ $rejectedCount }})</span></div>
                    <div class="legend-item"><div class="legend-color" style="background: #3B82F6;"></div><span>Selesai ({{ $completedCount }})</span></div>
                </div>
            </div>
            
            <!-- Grafik Tren Per Hari (Bar Chart Sederhana) -->
            <div class="chart-box">
                <div class="chart-title">📈 Tren Peminjaman Per Hari</div>
                <div class="simple-bar-chart">
                    @forelse($peminjamanPerHari->take(7) as $item)
                    @php
                        $percentage = $maxPerHari > 0 ? ($item->total / $maxPerHari) * 100 : 0;
                    @endphp
                    <div class="bar-item">
                        <div class="bar-label">
                            <span>{{ $item->tanggal }}</span>
                            <span>{{ $item->total }} peminjaman</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ $percentage }}%;"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-center" style="color: #9CA3AF; padding: 20px;">Belum ada data peminjaman</p>
                    @endforelse
                    
                    @if($peminjamanPerHari->count() > 7)
                    <p class="text-center" style="font-size: 7pt; color: #9CA3AF; margin-top: 8px;">
                        * Menampilkan 7 hari terakhir dari {{ $peminjamanPerHari->count() }} hari
                    </p>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="charts-grid">
            <!-- Grafik Ruangan Teratas -->
            <div class="chart-box">
                <div class="chart-title">🏢 Ruangan Paling Sering Dipinjam</div>
                <div class="simple-bar-chart">
                    @forelse($ruanganTeratas->take(5) as $item)
                    @php
                        $percentage = $maxRuangan > 0 ? ($item->total / $maxRuangan) * 100 : 0;
                    @endphp
                    <div class="bar-item">
                        <div class="bar-label">
                            <span>{{ Str::limit($item->nama, 25) }}</span>
                            <span>{{ $item->total }} kali</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill bar-fill-green" style="width: {{ $percentage }}%;"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-center" style="color: #9CA3AF; padding: 20px;">Belum ada data peminjaman ruangan</p>
                    @endforelse
                </div>
                @if($ruanganTerbanyak != '-')
                <div class="text-center mt-2" style="font-size: 7pt; color: #6B7280;">
                    🏆 Terbanyak: {{ $ruanganTerbanyak }}
                </div>
                @endif
            </div>
            
            <!-- Grafik Alat Teratas -->
            <div class="chart-box">
                <div class="chart-title">🔧 Alat Paling Sering Dipinjam</div>
                <div class="simple-bar-chart">
                    @forelse($alatTeratas->take(5) as $item)
                    @php
                        $percentage = $maxAlat > 0 ? ($item->total / $maxAlat) * 100 : 0;
                    @endphp
                    <div class="bar-item">
                        <div class="bar-label">
                            <span>{{ Str::limit($item->nama, 25) }}</span>
                            <span>{{ $item->total }} kali</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill bar-fill-orange" style="width: {{ $percentage }}%;"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-center" style="color: #9CA3AF; padding: 20px;">Belum ada data peminjaman alat</p>
                    @endforelse
                </div>
                @if($alatTerbanyak != '-')
                <div class="text-center mt-2" style="font-size: 7pt; color: #6B7280;">
                    🏆 Terbanyak: {{ $alatTerbanyak }}
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- TABEL PEMINJAMAN RUANGAN -->
    @if($tipePeminjaman == 'all' || $tipePeminjaman == 'ruangan')
    <div class="table-container">
        <div class="table-title">
            📋 Data Peminjaman Ruangan
            @if($ruanganId != 'all')
                @php $selectedRoom = $ruangan->firstWhere('id', $ruanganId); @endphp
                @if($selectedRoom)
                    - {{ $selectedRoom->nama_ruangan }}
                @endif
            @endif
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Ruangan</th>
                    <th>Peminjam</th>
                    <th>Username</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Keperluan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanRuangan as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        {{ $item->ruangan->nama_ruangan ?? $item->ruangan_nama ?? '-' }}
                        <br><small style="color: #6B7280;">{{ $item->ruangan->kode_ruangan ?? $item->ruangan_kode ?? '' }}</small>
                    </td>
                    <td>{{ $item->nama_pengaju ?? $item->user->name ?? '-' }}</td>
                    <td>{{ $item->user->username ?? $item->username ?? '-' }}</td>
                    <td>{{ date('d/m/Y', strtotime($item->tanggal)) }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - 
                        {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                    </td>
                    <td>
                        <span class="status-badge {{ getStatusClass($item->status ?? 'menunggu') }}">
                            {{ getStatusLabel($item->status ?? 'menunggu') }}
                        </span>
                    </td>
                    <td>{{ Str::limit($item->acara ?? $item->keperluan ?? '-', 30) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 30px; color: #9CA3AF;">
                        Tidak ada data peminjaman ruangan pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($peminjamanRuangan->count() > 0)
        <div style="font-size: 8pt; color: #6B7280; margin-top: 5px;">
            Total: {{ number_format($peminjamanRuangan->count()) }} data peminjaman ruangan
        </div>
        @endif
    </div>
    @endif
    
    <!-- TABEL PEMINJAMAN ALAT -->
    @if($tipePeminjaman == 'all' || $tipePeminjaman == 'alat')
    <div class="table-container">
        <div class="table-title">
            📋 Data Peminjaman Alat
            @if($alatId != 'all')
                @php $selectedAlat = $alat->firstWhere('id', $alatId); @endphp
                @if($selectedAlat)
                    - {{ $selectedAlat->nama_alat }}
                @endif
            @endif
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>Nama Alat</th>
                    <th>Kode Alat</th>
                    <th>Peminjam</th>
                    <th>Username</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Keperluan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanAlat as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->alat->nama_alat ?? $item->alat_nama ?? '-' }}</td>
                    <td>{{ $item->alat->kode_alat ?? $item->alat_kode ?? '-' }}</td>
                    <td>{{ $item->nama_pengaju ?? $item->user->name ?? '-' }}</td>
                    <td>{{ $item->user->username ?? $item->username ?? '-' }}</td>
                    <td>{{ date('d/m/Y', strtotime($item->tanggal_mulai)) }}</td>
                    <td>{{ date('d/m/Y', strtotime($item->tanggal_selesai)) }}</td>
                    <td class="text-center">{{ number_format($item->jumlah) }}</td>
                    <td>
                        <span class="status-badge {{ getStatusClass($item->status ?? 'menunggu') }}">
                            {{ getStatusLabel($item->status ?? 'menunggu') }}
                        </span>
                    </td>
                    <td>{{ Str::limit($item->acara ?? $item->keperluan ?? '-', 25) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 30px; color: #9CA3AF;">
                        Tidak ada data peminjaman alat pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($peminjamanAlat->count() > 0)
        <div style="font-size: 8pt; color: #6B7280; margin-top: 5px;">
            Total: {{ number_format($peminjamanAlat->count()) }} data peminjaman alat
        </div>
        @endif
    </div>
    @endif
    
    <!-- RINGKASAN EKSEKUTIF -->
    @if($peminjaman->count() > 0)
    <div class="info-section" style="background: #EFF6FF; margin-top: 10px;">
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">🏆 Ruangan Terbanyak:</span>
                <span class="info-value">{{ $ruanganTerbanyak }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">🏆 Alat Terbanyak:</span>
                <span class="info-value">{{ $alatTerbanyak }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">✅ Tingkat Persetujuan:</span>
                <span class="info-value">{{ $approvalRate }}% ({{ number_format($approvedCount) }} dari {{ number_format($totalPeminjaman) }})</span>
            </div>
        </div>
    </div>
    @endif
    
    <!-- FOOTER -->
    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh Sistem Manajemen Ruangan & Alat</p>
        <p>Dicetak pada: {{ date('d M Y H:i:s') }} | Periode: {{ $formattedStartDate }} - {{ $formattedEndDate }}</p>
        <p>© {{ date('Y') }} Sistem Manajemen Ruangan & Alat - Laporan Resmi</p>
    </div>
</body>
</html>