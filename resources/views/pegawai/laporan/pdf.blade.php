<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Ruangan & Alat</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            margin: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 4px;
            vertical-align: top;
        }

        th {
            background: #4F81BD;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        .status {
            font-size: 7px;
            font-weight: bold;
        }

        .catatan {
            font-size: 7px;
            font-style: italic;
        }

        .summary {
            margin-top: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            background: #f9f9f9;
            font-size: 8px;
        }

        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 7px;
            color: #777;
        }

        .header-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .header-title h3 {
            margin: 0;
            font-size: 14px;
        }

        .header-title p {
            margin: 5px 0 0;
            font-size: 9px;
            color: #555;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-secondary {
            background: #e2e3e5;
            color: #383d41;
        }

        .section-title {
            background: #e9ecef;
            padding: 8px;
            margin: 15px 0 10px;
            font-weight: bold;
            font-size: 10px;
            border-left: 4px solid #4F81BD;
        }

        hr {
            margin: 10px 0;
            border: none;
            border-top: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="header-title">
    <h3>LAPORAN PEMINJAMAN RUANGAN & ALAT</h3>
    <p>Sistem Manajemen Peminjaman Ruangan dan Alat</p>
</div>

<p>
    <strong>Periode:</strong> {{ $formattedStartDate ?? date('d M Y') }} - {{ $formattedEndDate ?? date('d M Y') }} <br>
    <strong>Dicetak:</strong> {{ $generatedAt ?? date('d M Y H:i:s') }} <br>
    <strong>Oleh:</strong> {{ $generatedBy ?? 'Pegawai' }}
</p>

<hr>

{{-- ================= PEMINJAMAN RUANGAN ================= --}}
<div class="section-title">
    📋 A. DATA PEMINJAMAN RUANGAN
</div>

<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th width="120">Ruangan</th>
            <th width="120">Peminjam</th>
            <th width="100">Kontak</th>
            <th width="70">Tanggal</th>
            <th width="70">Waktu</th>
            <th width="60">Durasi</th>
            <th width="60">Status</th>
            <th width="100">Acara</th>
            <th width="100">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjamanRuangan ?? [] as $i => $item)
        @php
            $mulai = \Carbon\Carbon::parse($item->jam_mulai);
            $selesai = \Carbon\Carbon::parse($item->jam_selesai);
            $durasi = $selesai->diffInMinutes($mulai);
            $jam = floor($durasi / 60);
            $menit = $durasi % 60;
            
            $statusClass = '';
            if (in_array($item->status, ['disetujui', 'approved'])) $statusClass = 'badge-success';
            elseif (in_array($item->status, ['menunggu', 'pending'])) $statusClass = 'badge-warning';
            elseif (in_array($item->status, ['ditolak', 'rejected'])) $statusClass = 'badge-danger';
            elseif ($item->status == 'selesai') $statusClass = 'badge-info';
            else $statusClass = 'badge-secondary';
        @endphp
        <tr>
            <td style="text-align:center">{{ $i+1 }}</td>
            <td>
                <strong>{{ $item->ruangan->nama_ruangan ?? $item->ruangan_nama ?? '-' }}</strong><br>
                <small>{{ $item->ruangan->kode_ruangan ?? $item->ruangan_kode ?? '' }}</small>
             </td>
            <td>
                {{ $item->nama_pengaju ?? $item->user->name ?? '-' }}<br>
                <small>{{ $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? 'Umum' }}</small><br>
                <small>@username: {{ $item->user->username ?? $item->username ?? '-' }}</small>
             </td>
            <td>
                {{ $item->email ?? $item->user->email ?? '-' }}<br>
                {{ $item->no_telepon ?? $item->user->no_telepon ?? '-' }}
             </td>
            <td>{{ date('d/m/Y', strtotime($item->tanggal)) }}</td>
            <td>{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
            <td><small>{{ $jam > 0 ? $jam.' jam' : '' }} {{ $menit > 0 ? $menit.' menit' : '' }}</small></td>
            <td class="status"><span class="badge {{ $statusClass }}">{{ ucfirst($item->status) }}</span></td>
            <td>{{ $item->acara ?? '-' }}</td>
            <td>{{ \Illuminate\Support\Str::limit($item->keterangan ?? '-', 50) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="10" style="text-align:center; color:#999;">Tidak ada data peminjaman ruangan</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- ================= PEMINJAMAN ALAT ================= --}}
<div class="section-title">
    🔧 B. DATA PEMINJAMAN ALAT
</div>

<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th width="120">Alat</th>
            <th width="120">Peminjam</th>
            <th width="100">Kontak</th>
            <th width="70">Tgl Pinjam</th>
            <th width="70">Tgl Kembali</th>
            <th width="60">Jumlah</th>
            <th width="60">Status</th>
            <th width="100">Keperluan</th>
            <th width="100">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjamanAlat ?? [] as $i => $item)
        @php
            $statusClass = '';
            if (in_array($item->status, ['disetujui', 'approved'])) $statusClass = 'badge-success';
            elseif (in_array($item->status, ['menunggu', 'pending'])) $statusClass = 'badge-warning';
            elseif (in_array($item->status, ['ditolak', 'rejected'])) $statusClass = 'badge-danger';
            elseif ($item->status == 'selesai') $statusClass = 'badge-info';
            else $statusClass = 'badge-secondary';
            
            $tglMulai = \Carbon\Carbon::parse($item->tanggal_mulai);
            $tglSelesai = \Carbon\Carbon::parse($item->tanggal_selesai);
            $lama = $tglMulai->diffInDays($tglSelesai);
        @endphp
        <tr>
            <td style="text-align:center">{{ $i+1 }}</td>
            <td>
                <strong>{{ $item->alat->nama_alat ?? $item->alat_nama ?? '-' }}</strong><br>
                <small>{{ $item->alat->kode_alat ?? $item->alat_kode ?? '' }}</small><br>
                <small>Kondisi: {{ ucfirst($item->alat->kondisi ?? 'Baik') }}</small>
             </td>
            <td>
                {{ $item->nama_pengaju ?? $item->user->name ?? '-' }}<br>
                <small>{{ $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? 'Umum' }}</small><br>
                <small>@username: {{ $item->user->username ?? $item->username ?? '-' }}</small>
             </td>
            <td>
                {{ $item->email ?? $item->user->email ?? '-' }}<br>
                {{ $item->no_telepon ?? $item->user->no_telepon ?? '-' }}
             </td>
            <td>{{ $tglMulai->format('d/m/Y') }}<br><small>{{ \Carbon\Carbon::parse($item->waktu_mulai ?? '08:00')->format('H:i') }}</small></td>
            <td>{{ $tglSelesai->format('d/m/Y') }}<br><small>{{ \Carbon\Carbon::parse($item->waktu_selesai ?? '17:00')->format('H:i') }}</small></td>
            <td><strong style="font-size:10px;">{{ number_format($item->jumlah) }} unit</strong><br><small>{{ $lama > 0 ? $lama.' hari' : '' }}</small></td>
            <td class="status"><span class="badge {{ $statusClass }}">{{ ucfirst($item->status) }}</span></td>
            <td>{{ $item->acara ?? $item->keperluan ?? '-' }}</td>
            <td>{{ \Illuminate\Support\Str::limit($item->keterangan ?? '-', 50) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="10" style="text-align:center; color:#999;">Tidak ada data peminjaman alat</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- ================= TOTAL / SUMMARY ================= --}}
<div class="summary">
    <table style="width:100%; border:none; background:transparent;">
        <tr>
            <td style="border:none; width:50%; vertical-align:top;">
                <strong>📊 RINGKASAN PEMINJAMAN RUANGAN</strong><br><br>
                Total Peminjaman Ruangan: <strong>{{ $totalPeminjamanRuangan ?? 0 }}</strong><br>
                ✅ Disetujui: {{ $statusCountsRuangan['disetujui'] ?? 0 }}<br>
                ⏳ Menunggu: {{ $statusCountsRuangan['menunggu'] ?? 0 }}<br>
                ❌ Ditolak: {{ $statusCountsRuangan['ditolak'] ?? 0 }}<br>
                🏁 Selesai: {{ $statusCountsRuangan['selesai'] ?? 0 }}<br>
                🔄 Dibatalkan: {{ $statusCountsRuangan['dibatalkan'] ?? 0 }}<br>
            </td>
            <td style="border:none; width:50%; vertical-align:top;">
                <strong>🔧 RINGKASAN PEMINJAMAN ALAT</strong><br><br>
                Total Peminjaman Alat: <strong>{{ $totalPeminjamanAlat ?? 0 }}</strong><br>
                ✅ Disetujui: {{ $statusCountsAlat['disetujui'] ?? 0 }}<br>
                ⏳ Menunggu: {{ $statusCountsAlat['menunggu'] ?? 0 }}<br>
                ❌ Ditolak: {{ $statusCountsAlat['ditolak'] ?? 0 }}<br>
                🏁 Selesai: {{ $statusCountsAlat['selesai'] ?? 0 }}<br>
                🔄 Dibatalkan: {{ $statusCountsAlat['dibatalkan'] ?? 0 }}<br>
            </td>
        </tr>
    </table>
    
    <hr>
    
    <table style="width:100%; border:none; background:transparent;">
        <tr>
            <td style="border:none; width:50%; vertical-align:top;">
                <strong>📈 RINGKASAN KESELURUHAN</strong><br><br>
                Total Semua Peminjaman: <strong>{{ $totalPeminjaman ?? 0 }}</strong><br>
                ✅ Total Disetujui: <strong>{{ ($statusCountsRuangan['disetujui'] ?? 0) + ($statusCountsAlat['disetujui'] ?? 0) }}</strong><br>
                ⏳ Total Menunggu: <strong>{{ ($statusCountsRuangan['menunggu'] ?? 0) + ($statusCountsAlat['menunggu'] ?? 0) }}</strong><br>
                ❌ Total Ditolak: <strong>{{ ($statusCountsRuangan['ditolak'] ?? 0) + ($statusCountsAlat['ditolak'] ?? 0) }}</strong><br>
            </td>
            <td style="border:none; width:50%; vertical-align:top;">
                @php
                    $totalApproved = ($statusCountsRuangan['disetujui'] ?? 0) + ($statusCountsAlat['disetujui'] ?? 0);
                    $totalAll = $totalPeminjaman ?? 0;
                    $rate = $totalAll > 0 ? round(($totalApproved / $totalAll) * 100) : 0;
                @endphp
                
                <strong>📈 TINGKAT PERSETUJUAN</strong><br><br>
                Tingkat Persetujuan: <strong>{{ $rate }}%</strong><br>
                
                @if(isset($ruanganTerbanyak) && $ruanganTerbanyak != '-')
                🏆 Ruangan Terbanyak: <strong>{{ $ruanganTerbanyak }}</strong><br>
                @endif
                
                @if(isset($alatTerbanyak) && $alatTerbanyak != '-')
                🏆 Alat Terbanyak: <strong>{{ $alatTerbanyak }}</strong>
                @endif
            </td>
        </tr>
    </table>
</div>

<div class="footer">
    <strong>Sistem Manajemen Peminjaman Ruangan & Alat</strong><br>
    Laporan ini digenerate secara otomatis pada {{ $generatedAt ?? date('d M Y H:i:s') }}<br>
    © {{ date('Y') }} - All Rights Reserved
</div>

</body>
</html>