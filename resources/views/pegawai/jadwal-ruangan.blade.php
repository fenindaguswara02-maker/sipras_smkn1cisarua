@extends('layouts.pegawai')

@section('title', 'Jadwal - Pegawai')
@section('page-title', 'Jadwal Peminjaman')

@section('content')
@php
    // Buat alias untuk kompatibilitas
    $peminjaman = $peminjamanForDate;
    
    // Filter peminjaman hanya yang status disetujui untuk ditampilkan di jadwal
    $peminjamanDisetujui = $peminjaman->filter(function($booking) {
        return in_array($booking->status, ['disetujui', 'approved']);
    });
    
    // Hitung alat yang terpakai per jam untuk kalender alat
$alatTerpakai = [];
if(isset($peminjamanAlat) && $peminjamanAlat) {
    foreach($peminjamanAlat as $booking) {
        // Pastikan status 'digunakan' termasuk
        if(!in_array($booking->status, ['disetujui', 'approved', 'digunakan'])) {
            continue;
        }
        
        $alatId = $booking->alat_id;
        if(!isset($alatTerpakai[$alatId])) {
            $alatTerpakai[$alatId] = [];
        }
        
        $tanggalMulai = date('Y-m-d', strtotime($booking->tanggal_mulai));
        $tanggalSelesai = date('Y-m-d', strtotime($booking->tanggal_selesai));
        $selectedDateForAlat = request('tanggal_mulai', date('Y-m-d'));
        
        // Cek apakah tanggal yang dipilih dalam range peminjaman
        if($selectedDateForAlat >= $tanggalMulai && $selectedDateForAlat <= $tanggalSelesai) {
            // Ambil jam mulai dan selesai (jika ada)
            $startHour = (int)date('H', strtotime($booking->tanggal_mulai));
            $endHour = (int)date('H', strtotime($booking->tanggal_selesai));
            
            // Jika tidak ada jam spesifik, gunakan range default 8-17
            if($startHour == 0 && $endHour == 0) {
                $startHour = 8;
                $endHour = 17;
            }
            
            for($jam = $startHour; $jam < $endHour; $jam++) {
                if(!isset($alatTerpakai[$alatId][$jam])) {
                    $alatTerpakai[$alatId][$jam] = [];
                }
                $alatTerpakai[$alatId][$jam][] = [
                    'id' => $booking->id,
                    'keperluan' => $booking->keperluan,
                    'jumlah' => $booking->jumlah,
                    'status' => $booking->status,
                    'peminjam' => $booking->username ?? $booking->user->name ?? 'Unknown',
                    'jam_mulai' => date('H:i', strtotime($booking->tanggal_mulai)),
                    'jam_selesai' => date('H:i', strtotime($booking->tanggal_selesai))
                ];
            }
        }
    }
}
@endphp

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-3xl font-bold text-primary-900 elegant-font">Jadwal Peminjaman</h1>
                <p class="text-gray-600">Lihat dan kelola jadwal peminjaman ruangan dan alat</p>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button onclick="switchTab('ruangan')" id="tabRuanganBtn" class="tab-button active px-6 py-3 text-sm font-medium border-b-2 border-blue-500 text-blue-600 hover:text-blue-800 transition-colors">
                    <i class="fas fa-door-open mr-2"></i> Jadwal Ruangan
                </button>
                <button onclick="switchTab('alat')" id="tabAlatBtn" class="tab-button px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors">
                    <i class="fas fa-tools mr-2"></i> Jadwal Alat
                </button>
            </nav>
        </div>
    </div>

    <!-- TAB JADWAL RUANGAN -->
    <div id="tabRuangan" class="tab-content active">
        <!-- Filter Section Ruangan -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" id="filter-date-ruangan" value="{{ $selectedDate }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ruangan</label>
                    <select id="filter-ruangan" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                        <option value="">Semua Ruangan</option>
                        @foreach($ruangan as $room)
                            <option value="{{ $room->id }}" {{ $selectedRuangan == $room->id ? 'selected' : '' }}>
                                {{ $room->kode_ruangan }} - {{ $room->nama_ruangan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Ruangan</label>
                    <select id="filter-status-ruangan" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                        <option value="">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="dibooking">Dibooking</option>
                        <option value="dipakai">Dipakai</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button onclick="applyFiltersRuangan()" class="w-full bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center justify-center space-x-2 transition-colors">
                        <i class="fas fa-filter"></i>
                        <span>Filter Jadwal</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Kalender/Grid Jadwal Ruangan -->
        <div class="bg-white rounded-lg shadow-lg mb-6">
            <div class="p-4 border-b">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">Jadwal Ruangan untuk <span id="selectedDateRuangan">{{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM YYYY') }}</span></h2>
                    <div class="flex space-x-2">
                        <button onclick="previousDateRuangan()" class="p-2 border rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-left"></i></button>
                        <button onclick="todayDateRuangan()" class="px-4 py-2 border rounded-lg bg-primary-50 text-primary-600 hover:bg-primary-100 text-sm font-medium">Hari Ini</button>
                        <button onclick="nextDateRuangan()" class="p-2 border rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ruangan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kapasitas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Ruangan</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            @for($i = 7; $i <= 17; $i++)
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">{{ sprintf('%02d:00', $i) }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="ruangan-table-body">
                        @foreach($ruangan as $room)
                        @php
                            $peminjamanRuangan = $peminjamanForDate->where('ruangan_id', $room->id)->filter(function($booking) {
                                return in_array($booking->status, ['disetujui', 'approved']);
                            });
                            $currentTime = now();
                        @endphp
                        <tr class="hover:bg-gray-50" id="room-row-{{ $room->id }}">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-medium text-gray-900">{{ $room->kode_ruangan }}</div>
                                <div class="text-sm text-gray-500">{{ $room->nama_ruangan }}</div>
                              </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $room->kapasitas }} orang</span>
                              </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($room->status == 'tersedia')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800" id="status-badge-{{ $room->id }}"><i class="fas fa-check-circle mr-1"></i>Tersedia</span>
                                @elseif($room->status == 'dibooking')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800" id="status-badge-{{ $room->id }}"><i class="fas fa-calendar-alt mr-1"></i>Dibooking</span>
                                @elseif($room->status == 'dipakai')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 animate-pulse" id="status-badge-{{ $room->id }}"><i class="fas fa-users mr-1"></i>Dipakai</span>
                                @elseif($room->status == 'maintenance')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800" id="status-badge-{{ $room->id }}"><i class="fas fa-tools mr-1"></i>Maintenance</span>
                                @endif
                              </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <button onclick="showEditStatusModal({{ $room->id }}, '{{ $room->status }}', '{{ addslashes($room->nama_ruangan) }}')" 
                                        class="text-blue-600 hover:text-blue-900 p-1 rounded-full hover:bg-blue-50" title="Edit Status Ruangan">
                                    <i class="fas fa-edit"></i>
                                </button>
                              </td>
                            @for($hour = 7; $hour <= 17; $hour++)
                                @php
                                    $hourStr = sprintf('%02d:00', $hour);
                                    $isBooked = false;
                                    $bookingInfo = null;
                                    $isCurrentHour = $hour == date('H');
                                    foreach($peminjamanRuangan as $booking) {
                                        if (!in_array($booking->status, ['disetujui', 'approved'])) continue;
                                        $startHour = (int) substr($booking->jam_mulai, 0, 2);
                                        $endHour = (int) substr($booking->jam_selesai, 0, 2);
                                        if ($hour >= $startHour && $hour < $endHour) {
                                            $isBooked = true;
                                            $bookingInfo = $booking;
                                            break;
                                        }
                                    }
                                @endphp
                                <td class="px-4 py-3 text-center border-l">
                                    @if($room->status == 'maintenance')
                                        <div class="w-full h-8 bg-red-50 border border-red-200 rounded flex items-center justify-center" title="Maintenance"><i class="fas fa-tools text-red-400 text-xs"></i></div>
                                    @elseif($isBooked && $bookingInfo)
                                        @php
                                            $cellColor = 'bg-yellow-50 border-yellow-200';
                                            $iconColor = 'text-yellow-500';
                                            $icon = 'fa-calendar-alt';
                                            if ($bookingInfo->status_real_time == 'akan_datang') { $cellColor = 'bg-blue-50 border-blue-200'; $iconColor = 'text-blue-500'; $icon = 'fa-clock'; }
                                            elseif ($bookingInfo->status_real_time == 'berlangsung') { $cellColor = 'bg-purple-50 border-purple-200 animate-pulse'; $iconColor = 'text-purple-500'; $icon = 'fa-users'; }
                                            elseif ($bookingInfo->status_real_time == 'selesai') { $cellColor = 'bg-green-50 border-green-200'; $iconColor = 'text-green-500'; $icon = 'fa-check-circle'; }
                                        @endphp
                                        <div class="w-full h-8 {{ $cellColor }} rounded flex items-center justify-center relative group cursor-pointer" 
                                             title="{{ $bookingInfo->acara }}"
                                             onclick="showDetailModalPegawai({{ $bookingInfo->id }})">
                                            <i class="fas {{ $icon }} {{ $iconColor }} text-xs"></i>
                                            @if($isCurrentHour && $selectedDate == date('Y-m-d'))<div class="absolute top-0 right-0 w-2 h-2 bg-blue-500 rounded-full"></div>@endif
                                            <div class="absolute z-10 invisible group-hover:visible bg-gray-900 text-white text-xs rounded py-1 px-2 bottom-full mb-2 left-1/2 transform -translate-x-1/2 whitespace-nowrap min-w-[200px]">
                                                <div class="font-semibold text-sm mb-1">{{ $bookingInfo->acara }}</div>
                                                <div class="text-gray-300"><i class="fas fa-user mr-1"></i>{{ $bookingInfo->nama_pengaju }}</div>
                                                <div class="text-gray-400"><i class="fas fa-clock mr-1"></i>{{ $bookingInfo->jam_mulai }} - {{ $bookingInfo->jam_selesai }}</div>
                                            </div>
                                        </div>
                                    @else
                                        @php $cellClass = ($isCurrentHour && $selectedDate == date('Y-m-d')) ? 'bg-primary-50 border-2 border-primary-300' : 'bg-gray-50 border border-gray-200'; @endphp
                                        <div class="w-full h-8 {{ $cellClass }} rounded flex items-center justify-center" title="Tersedia {{ $hourStr }}"></div>
                                    @endif
                                  </td>
                            @endfor
                         </tr>
                        @endforeach
                    </tbody>
                 </table>
            </div>
            @if($ruangan->isEmpty())
                <div class="text-center py-12"><i class="fas fa-door-closed text-4xl text-gray-300 mb-3"></i><p class="text-gray-500">Tidak ada data ruangan</p></div>
            @endif
        </div>

        <!-- Daftar Peminjaman Ruangan Hari Ini -->
        <div class="bg-white rounded-lg shadow-lg mb-6">
            <div class="p-4 border-b">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">Peminjaman Ruangan untuk <span id="selectedDateRuanganList">{{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM YYYY') }}</span></h2>
                    <button onclick="updateAllStatus()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-sm font-medium flex items-center"><i class="fas fa-sync-alt mr-2"></i> Update Status</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ruangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acara</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengaju</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peserta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Real-time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Riwayat Catatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="peminjamanTable">
                        @php $no = 1; @endphp
                        @foreach($peminjaman as $booking)
                            @if(!in_array($booking->status, ['disetujui', 'approved'])) @continue @endif
                            @php
                                $currentTime = now();
                                $bookingStart = \Carbon\Carbon::parse($selectedDate . ' ' . $booking->jam_mulai);
                                $bookingEnd = \Carbon\Carbon::parse($selectedDate . ' ' . $booking->jam_selesai);
                                $isActiveNow = $selectedDate == $currentTime->format('Y-m-d') && $currentTime->between($bookingStart, $bookingEnd) && $booking->status == 'disetujui';
                                
                                $bookingData = json_encode([
                                    'id' => $booking->id,
                                    'username' => $booking->user->username ?? '-',
                                    'pengaju' => $booking->nama_pengaju,
                                    'jenis' => $booking->jenis_pengaju,
                                    'nim' => $booking->nim_nip,
                                    'fakultas' => $booking->fakultas,
                                    'prodi' => $booking->prodi ?? '-',
                                    'email' => $booking->email,
                                    'telepon' => $booking->no_telepon,
                                    'ruangan' => $booking->ruangan->nama_ruangan,
                                    'kode_ruangan' => $booking->ruangan->kode_ruangan,
                                    'kapasitas' => $booking->ruangan->kapasitas,
                                    'lokasi' => $booking->ruangan->lokasi ?? '-',
                                    'acara' => $booking->acara,
                                    'hari' => $booking->hari,
                                    'tanggal' => \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('d F Y'),
                                    'tanggal_mulai' => \Carbon\Carbon::parse($booking->tanggal_mulai)->translatedFormat('d F Y'),
                                    'tanggal_selesai' => \Carbon\Carbon::parse($booking->tanggal_selesai)->translatedFormat('d F Y'),
                                    'jam_mulai' => $booking->jam_mulai,
                                    'jam_selesai' => $booking->jam_selesai,
                                    'peserta' => $booking->jumlah_peserta,
                                    'status' => $booking->status,
                                    'status_real_time' => $booking->status_real_time ?? 'akan_datang',
                                    'alasan_penolakan' => $booking->alasan_penolakan,
                                    'keterangan' => $booking->keterangan,
                                    'lampiran_surat' => $booking->lampiran_surat,
                                    'catatan' => $booking->catatan ?? '',
                                    'created_at' => \Carbon\Carbon::parse($booking->created_at)->translatedFormat('l, d F Y H:i'),
                                ]);
                            @endphp
                            <tr class="hover:bg-gray-50" id="booking-row-{{ $booking->id }}" data-detail="{{ $bookingData }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $no++ }}</td>
                                <td class="px-6 py-4 whitespace-nowrap"><div class="font-medium text-gray-900">{{ $booking->ruangan->kode_ruangan }}</div><div class="text-sm text-gray-500">{{ $booking->ruangan->nama_ruangan }}</div></td>
                                <td class="px-6 py-4"><div class="text-sm font-medium text-gray-900">{{ $booking->acara }}</div></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mr-3"><span class="text-white text-sm font-medium">{{ strtoupper(substr($booking->nama_pengaju, 0, 1)) }}</span></div>
                                        <div><div class="text-sm text-gray-900">{{ $booking->nama_pengaju }}</div><div class="text-xs text-cyan-600"><i class="fas fa-at mr-1"></i>{{ $booking->user->username ?? '-' }}</div></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm text-gray-900">{{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</div></td>
                                <td class="px-6 py-4 whitespace-nowrap"><span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $booking->jumlah_peserta }} orang</span></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Disetujui</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap" id="real-time-status-{{ $booking->id }}">
                                    @switch($booking->status_real_time)
                                        @case('akan_datang')<span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"><i class="fas fa-clock mr-1"></i>Akan Datang</span>@break
                                        @case('berlangsung')<span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 animate-pulse"><i class="fas fa-play-circle mr-1"></i>Berlangsung</span>@break
                                        @case('selesai')<span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Selesai</span>@break
                                        @default<span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"><i class="fas fa-clock mr-1"></i>Akan Datang</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($booking->catatan && $booking->catatan != '')
                                        <button onclick="showRiwayatCatatan({{ $booking->id }})" 
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800 hover:bg-teal-200 transition-colors cursor-pointer"
                                                title="Klik untuk lihat riwayat catatan">
                                            <i class="fas fa-history mr-1"></i>
                                            Lihat Riwayat
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium" id="action-cell-{{ $booking->id }}">
                                    <div class="flex space-x-2">
                                        <button onclick="showDetailModalPegawai({{ $booking->id }})" class="text-blue-600 hover:text-blue-900" title="Detail"><i class="fas fa-eye"></i></button>
                                        @if($booking->status_real_time != 'selesai')
                                            <button onclick="showEditStatusModalPeminjaman({{ $booking->id }})" class="text-purple-600 hover:text-purple-900" title="Edit Status"><i class="fas fa-edit"></i></button>
                                        @endif
                                        @if($booking->status_real_time != 'selesai')
                                            <button onclick="showCancelModal({{ $booking->id }}, '{{ addslashes($booking->acara) }}')" class="text-red-600 hover:text-red-900" title="Batalkan">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @else
                                            <span class="text-gray-400" title="Peminjaman sudah selesai, tidak dapat dibatalkan">
                                                <i class="fas fa-ban opacity-50"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                              </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($peminjamanDisetujui->isEmpty())
                    <div class="text-center py-8"><i class="fas fa-calendar-times text-3xl text-gray-300 mb-3"></i><p class="text-gray-500">Tidak ada peminjaman yang disetujui untuk tanggal ini</p></div>
                @endif
            </div>
        </div>
    </div>

    <!-- TAB JADWAL ALAT -->
    <div id="tabAlat" class="tab-content">
        <!-- Filter Section Alat -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" id="filter-date-alat" value="{{ $tanggalMulai ?? date('Y-m-d') }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alat</label>
                    <select id="filter-alat" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                        <option value="">Semua Alat</option>
                        @foreach($alatOptions ?? [] as $alat)
                            <option value="{{ $alat->id }}">{{ $alat->kode_alat }} - {{ $alat->nama_alat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Alat</label>
                    <select id="filter-status-alat" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                        <option value="">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button onclick="applyFiltersAlat()" class="w-full bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center justify-center space-x-2 transition-colors">
                        <i class="fas fa-filter"></i>
                        <span>Filter</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Kalender/Grid Jadwal Alat -->
        <div class="bg-white rounded-lg shadow-lg mb-6">
            <div class="p-4 border-b bg-gradient-to-r from-teal-50 to-cyan-50">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-calendar-alt text-teal-600 mr-2"></i>
                        Kalender Penggunaan Alat - {{ \Carbon\Carbon::parse($tanggalMulai ?? date('Y-m-d'))->isoFormat('dddd, D MMMM YYYY') }}
                    </h2>
                    <div class="flex space-x-2">
                        <button onclick="previousDateAlat()" class="p-2 border rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-left"></i></button>
                        <button onclick="todayDateAlat()" class="px-4 py-2 border rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 text-sm font-medium">Hari Ini</button>
                        <button onclick="nextDateAlat()" class="p-2 border rounded-lg hover:bg-gray-50"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50">Kode Alat</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-32 bg-gray-50">Nama Alat</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Alat</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            @for($i = 8; $i <= 17; $i++)
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ sprintf('%02d:00', $i) }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="scheduleTableAlat">
                        @forelse($alatOptions ?? [] as $item)
                        @php
                            $isBeingUsed = isset($alatTerpakai[$item->id]);
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors" id="alat-row-main-{{ $item->id }}">
                            <td class="px-4 py-3 whitespace-nowrap sticky left-0 bg-white font-medium text-gray-900">
                                {{ $item->kode_alat }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap sticky left-32 bg-white">
                                <div class="text-sm text-gray-900">{{ $item->nama_alat }}</div>
                                <div class="text-xs text-gray-500">{{ $item->merk ?? '-' }}</div>
                              </td>
                            <td class="px-4 py-3 whitespace-nowrap" id="alat-status-badge-{{ $item->id }}">
                                @if($item->status == 'tersedia')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>Tersedia
                                    </span>
                                @elseif($item->status == 'dipinjam')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>Dipinjam
                                    </span>
                                @elseif($item->status == 'maintenance')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-tools mr-1"></i>Maintenance
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $item->status ?? 'Tersedia' }}
                                    </span>
                                @endif
                              </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <button onclick="showEditStatusAlatModal({{ $item->id }}, '{{ $item->status }}', '{{ addslashes($item->nama_alat) }}', '{{ $item->kode_alat }}')" 
                                        class="text-teal-600 hover:text-teal-900 p-1 rounded-full hover:bg-teal-50" title="Edit Status Alat">
                                    <i class="fas fa-edit"></i>
                                </button>
                              </td>
                           @for($hour = 8; $hour <= 17; $hour++)
    @php
        $hourStr = sprintf('%02d:00', $hour);
        $isBooked = false;
        $bookingInfo = null;
        $isCurrentHour = $hour == date('H') && ($tanggalMulai ?? date('Y-m-d')) == date('Y-m-d');
        
        if (isset($alatTerpakai[$item->id][$hour])) {
            $bookings = $alatTerpakai[$item->id][$hour];
            if (count($bookings) > 0) {
                $isBooked = true;
                $bookingInfo = $bookings[0];
            }
        }
    @endphp
    <td class="px-4 py-3 text-center border-l relative group {{ $isCurrentHour ? 'bg-blue-50' : '' }}">
        @if($item->status == 'maintenance')
            <div class="w-full h-8 bg-red-50 border border-red-200 rounded flex items-center justify-center" 
                 title="Maintenance - Alat tidak dapat digunakan">
                <i class="fas fa-tools text-red-400 text-xs"></i>
            </div>
        @elseif($isBooked && $bookingInfo)
            @php
                // Tentukan warna dan icon berdasarkan status
                if($bookingInfo['status'] == 'digunakan') {
                    $cellColor = 'bg-green-100 border-green-400';
                    $iconColor = 'text-green-600';
                    $icon = 'fa-play-circle';
                    $statusText = 'SEDANG DIGUNAKAN';
                    $bgHover = 'hover:bg-green-200';
                } elseif(in_array($bookingInfo['status'], ['disetujui', 'approved'])) {
                    $cellColor = 'bg-yellow-100 border-yellow-400';
                    $iconColor = 'text-yellow-600';
                    $icon = 'fa-clock';
                    $statusText = 'TERJADWAL';
                    $bgHover = 'hover:bg-yellow-200';
                } else {
                    $cellColor = 'bg-orange-100 border-orange-400';
                    $iconColor = 'text-orange-600';
                    $icon = 'fa-toolbox';
                    $statusText = strtoupper($bookingInfo['status']);
                    $bgHover = 'hover:bg-orange-200';
                }
            @endphp
            <div class="w-full h-8 {{ $cellColor }} {{ $bgHover }} rounded flex items-center justify-center cursor-pointer transition-all duration-200 shadow-sm" 
                 title="{{ $bookingInfo['keperluan'] }} ({{ $bookingInfo['jumlah'] }} unit) - {{ $statusText }}"
                 onclick="showDetailAlatPegawai({{ $bookingInfo['id'] }})">
                <div class="flex items-center space-x-1">
                    <i class="fas {{ $icon }} {{ $iconColor }} text-xs"></i>
                    <span class="text-xs font-bold {{ $iconColor }}">{{ $bookingInfo['jumlah'] }}</span>
                </div>
                <!-- Tooltip lengkap -->
                <div class="absolute z-10 invisible group-hover:visible bg-gray-900 text-white text-xs rounded py-2 px-3 bottom-full mb-2 left-1/2 transform -translate-x-1/2 whitespace-nowrap min-w-[250px] shadow-xl">
                    <div class="font-semibold text-sm mb-1 border-b border-gray-700 pb-1">{{ Str::limit($bookingInfo['keperluan'], 40) }}</div>
                    <div class="text-gray-300 mt-1"><i class="fas fa-user mr-1"></i>{{ $bookingInfo['peminjam'] }}</div>
                    <div class="text-gray-300"><i class="fas fa-cubes mr-1"></i>{{ $bookingInfo['jumlah'] }} unit</div>
                    <div class="text-gray-300"><i class="far fa-clock mr-1"></i>{{ $bookingInfo['jam_mulai'] ?? '08:00' }} - {{ $bookingInfo['jam_selesai'] ?? '17:00' }}</div>
                    <div class="mt-1 pt-1 border-t border-gray-700">
                        @if($bookingInfo['status'] == 'digunakan')
                            <span class="text-green-400"><i class="fas fa-play-circle mr-1"></i>Status: SEDANG DIGUNAKAN</span>
                        @else
                            <span class="text-yellow-400"><i class="fas fa-clock mr-1"></i>Status: TERJADWAL</span>
                        @endif
                    </div>
                </div>
            </div>
        @else
            @php
                $cellClass = $isCurrentHour ? 'bg-teal-50 border-2 border-teal-300' : 'bg-gray-50 border border-gray-200';
            @endphp
            <div class="w-full h-8 {{ $cellClass }} rounded flex items-center justify-center"
                 title="{{ $item->kode_alat }} tersedia pada {{ $hourStr }}">
                @if($isCurrentHour && !$isBooked)
                    <div class="w-2 h-2 bg-teal-500 rounded-full animate-pulse"></div>
                @elseif(!$isBooked)
                    <i class="fas fa-check text-gray-400 text-xs"></i>
                @endif
            </div>
        @endif
    </td>
@endfor
</tr>
                        @empty
                            <tr>
                                <td colspan="{{ 4 + (17-8+1) }}" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-tools text-gray-400 text-2xl"></i>
                                        </div>
                                        <p class="text-gray-600 font-medium">Tidak ada data alat</p>
                                        <p class="text-sm text-gray-500">Silakan tambahkan alat terlebih dahulu</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar Peminjaman Alat (Detail) -->
        <div class="bg-white rounded-lg shadow-lg mb-6">
            <div class="p-4 border-b bg-gradient-to-r from-teal-50 to-cyan-50">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-list-alt text-teal-600 mr-2"></i>
                    Detail Peminjaman Alat - {{ \Carbon\Carbon::parse($tanggalMulai ?? date('Y-m-d'))->isoFormat('dddd, D MMMM YYYY') }}
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Alat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Alat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="alat-table-body">
                        @if(isset($peminjamanAlat) && $peminjamanAlat->count() > 0)
                            @php $noAlat = 1; @endphp
                            @foreach($peminjamanAlat as $item)
                            @php
                                $alatData = json_encode([
                                    'id' => $item->id,
                                    'kode_alat' => $item->alat->kode_alat ?? '-',
                                    'nama_alat' => $item->alat->nama_alat ?? '-',
                                    'spesifikasi' => $item->alat->spesifikasi ?? '-',
                                    'kondisi' => $item->alat->kondisi ?? '-',
                                    'keperluan' => $item->keperluan,
                                    'keterangan' => $item->keterangan,
                                    'nama_pengaju' => $item->nama_pengaju ?? $item->user->name ?? '-',
                                    'username' => $item->user->username ?? '-',
                                    'nis_nip' => $item->nis_nip ?? $item->user->nis_nip ?? '-',
                                    'jenis_pengaju' => $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? '-',
                                    'jurusan' => $item->jurusan ?? $item->user->jurusan ?? '-',
                                    'kelas' => $item->kelas ?? $item->user->kelas ?? '-',
                                    'email' => $item->email ?? $item->user->email ?? '-',
                                    'telepon' => $item->no_telepon ?? $item->user->no_telepon ?? '-',
                                    'tanggal_mulai' => \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('l, d F Y'),
                                    'tanggal_selesai' => \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('l, d F Y'),
                                    'jumlah' => $item->jumlah,
                                    'status' => $item->status,
                                    'alasan_penolakan' => $item->alasan_penolakan,
                                    'catatan' => $item->catatan_admin ?? '',
                                    'created_at' => \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d F Y H:i'),
                                    'tanggal_pengembalian' => $item->tanggal_pengembalian ?? '',
                                    'foto_dokumentasi' => $item->foto_dokumentasi ?? '',
                                ]);
                            @endphp
                            <tr class="hover:bg-gray-50" id="alat-row-{{ $item->id }}" data-alat-detail="{{ $alatData }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $noAlat++ }}</td>
                                <td class="px-6 py-4 whitespace-nowrap"><div class="font-medium text-gray-900">{{ $item->alat->kode_alat ?? '-' }}</div></td>
                                <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm text-gray-900">{{ $item->alat->nama_alat ?? '-' }}</div></td>
                                <td class="px-6 py-4"><div class="text-sm font-medium text-gray-900">{{ Str::limit($item->keperluan, 40) }}</div></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mr-3"><span class="text-white text-sm font-medium">{{ strtoupper(substr($item->nama_pengaju ?? $item->user->name ?? '-', 0, 1)) }}</span></div>
                                        <div><div class="text-sm text-gray-900">{{ $item->nama_pengaju ?? $item->user->name ?? '-' }}</div><div class="text-xs text-cyan-600"><i class="fas fa-at mr-1"></i>{{ $item->user->username ?? '-' }}</div></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ date('d/m/Y', strtotime($item->tanggal_mulai)) }}</div>
                                    <div class="text-xs text-gray-500">s.d. {{ date('d/m/Y', strtotime($item->tanggal_selesai)) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap"><span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $item->jumlah }} Unit</span></td>
                                <td class="px-6 py-4 whitespace-nowrap" id="alat-status-cell-{{ $item->id }}">
                                    @php
                                        $statusColors = [
                                            'menunggu' => 'bg-yellow-100 text-yellow-800',
                                            'disetujui' => 'bg-green-100 text-green-800',
                                            'digunakan' => 'bg-blue-100 text-blue-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                            'selesai' => 'bg-gray-100 text-gray-800',
                                            'dibatalkan' => 'bg-gray-100 text-gray-800',
                                        ];
                                        $statusIcons = [
                                            'menunggu' => 'fa-clock',
                                            'disetujui' => 'fa-check-circle',
                                            'digunakan' => 'fa-hand-peace',
                                            'ditolak' => 'fa-times-circle',
                                            'selesai' => 'fa-flag-checkered',
                                            'dibatalkan' => 'fa-ban',
                                        ];
                                        $statusLabels = [
                                            'menunggu' => 'Menunggu',
                                            'disetujui' => 'Disetujui',
                                            'digunakan' => 'Sedang Digunakan',
                                            'ditolak' => 'Ditolak',
                                            'selesai' => 'Selesai',
                                            'dibatalkan' => 'Dibatalkan',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        <i class="fas {{ $statusIcons[$item->status] ?? 'fa-info-circle' }} mr-1"></i>
                                        {{ $statusLabels[$item->status] ?? $item->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <button onclick="showDetailAlatPegawai({{ $item->id }})" class="text-blue-600 hover:text-blue-900" title="Detail"><i class="fas fa-eye"></i></button>
                                        @if(in_array($item->status, ['disetujui', 'digunakan']) && $item->status != 'selesai')
                                            <button onclick="showEditStatusPeminjamanAlatModal({{ $item->id }}, '{{ $item->status }}', '{{ addslashes($item->keperluan) }}', '{{ $item->alat->kode_alat ?? '' }} - {{ $item->alat->nama_alat ?? '' }}')" 
                                                    class="text-purple-600 hover:text-purple-900" title="Edit Status Peminjaman">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="showCancelAlatModal({{ $item->id }}, '{{ addslashes($item->keperluan) }}')" class="text-red-600 hover:text-red-900" title="Batalkan">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                             </tr>
                            @endforeach
                        @else
                            <tr><td colspan="9" class="text-center py-8 text-gray-500">Tidak ada data peminjaman alat</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL PEMINJAMAN RUANGAN -->
<div id="detailModalPegawai" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center flex-shrink-0">
            <h3 class="text-lg font-semibold text-gray-800">Detail Peminjaman Ruangan</h3>
            <button onclick="closeDetailModalPegawai()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-lg"></i></button>
        </div>
        <div class="p-6 overflow-y-auto flex-1" id="detailContentPegawai">
            <div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button onclick="closeDetailModalPegawai()" class="px-4 py-2 bg-gray-500 text-white rounded-lg">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL DETAIL PEMINJAMAN ALAT -->
<div id="detailAlatModalPegawai" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-teal-50 flex justify-between items-center flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center"><i class="fas fa-tools text-white"></i></div>
                <div><h3 class="text-lg font-semibold text-gray-800">Detail Peminjaman Alat</h3><p class="text-sm text-gray-600">Informasi lengkap peminjaman alat</p></div>
            </div>
            <button onclick="closeDetailAlatModalPegawai()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-lg"></i></button>
        </div>
        <div class="p-6 overflow-y-auto flex-1" id="detailAlatContentPegawai">
            <div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button onclick="closeDetailAlatModalPegawai()" class="px-4 py-2 bg-gray-500 text-white rounded-lg">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL EDIT STATUS PEMINJAMAN RUANGAN -->
<div id="editStatusModalPeminjaman" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-indigo-50 flex-shrink-0">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Edit Status Real-time</h3>
                    <p class="text-sm text-gray-600">Perubahan status akan tercatat di riwayat</p>
                </div>
                <button onclick="closeEditStatusModalPeminjaman()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-lg"></i></button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <input type="hidden" id="editBookingId">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Status Baru</label>
                <select id="newStatusPeminjamanSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                    <option value="akan_datang">Akan Datang</option>
                    <option value="berlangsung">Berlangsung</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2"><i class="fas fa-sticky-note mr-1 text-teal-600"></i> Catatan Perubahan Status</label>
                <textarea id="statusPeminjamanNote" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="Masukkan catatan untuk perubahan status ini..."></textarea>
                <p class="text-xs text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i> Catatan ini akan tersimpan dan dapat dilihat di riwayat catatan</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2"><i class="fas fa-camera mr-1 text-blue-600"></i> Upload Foto Dokumentasi</label>
                <input type="file" id="statusPhotoInput" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                <div id="photoPreview" class="mt-2 hidden">
                    <div class="relative inline-block">
                        <img id="photoPreviewImg" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border">
                        <button type="button" onclick="clearPhotoPreview()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i> Upload foto dokumentasi kegiatan (opsional)</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3 flex-shrink-0">
            <button onclick="closeEditStatusModalPeminjaman()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">Batal</button>
            <button onclick="saveStatusPeminjamanChange()" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex items-center space-x-2"><i class="fas fa-save"></i><span>Simpan Perubahan</span></button>
        </div>
    </div>
</div>

<!-- MODAL EDIT STATUS PEMINJAMAN ALAT -->
<div id="editStatusPeminjamanAlatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-indigo-50 flex-shrink-0">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Edit Status Peminjaman Alat</h3>
                    <p class="text-sm text-gray-600">Ubah status peminjaman alat dengan dokumentasi</p>
                </div>
                <button onclick="closeEditStatusPeminjamanAlatModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-lg"></i></button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <input type="hidden" id="editAlatPeminjamanId">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Informasi Peminjaman</label>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-sm" id="alatPeminjamanInfo">-</p>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Status Baru</label>
                <select id="newStatusAlatPeminjamanSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                    <option value="disetujui">Disetujui (Belum Diambil)</option>
                    <option value="digunakan">Sedang Digunakan (Barang Telah Diambil)</option>
                    <option value="selesai">Selesai & Dikembalikan (Barang Kembali)</option>
                </select>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    <span id="statusAlatDescription">Pilih status yang sesuai dengan kondisi peminjaman</span>
                </p>
            </div>
            
            <div class="mb-4" id="returnDateContainer" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-calendar-alt mr-1 text-green-600"></i> 
                    Tanggal Pengembalian Barang
                </label>
                <input type="date" id="returnDateInput" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                <p class="text-xs text-gray-500 mt-1">Tanggal saat barang benar-benar dikembalikan</p>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-sticky-note mr-1 text-teal-600"></i> 
                    Catatan Perubahan Status
                </label>
                <textarea id="statusAlatPeminjamanNote" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="Masukkan catatan untuk perubahan status ini..."></textarea>
                <p class="text-xs text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i> Catatan ini akan tersimpan dan dapat dilihat di riwayat</p>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-camera mr-1 text-blue-600"></i> 
                    Upload Foto Dokumentasi
                </label>
                <input type="file" id="alatStatusPhotoInput" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                <div id="alatPhotoPreview" class="mt-2 hidden">
                    <div class="relative inline-block">
                        <img id="alatPhotoPreviewImg" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border">
                        <button type="button" onclick="clearAlatPhotoPreview()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-info-circle mr-1"></i> 
                    <span id="photoDescription">Upload foto dokumentasi (wajib saat barang diambil/dikembalikan)</span>
                </p>
            </div>
            
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg hidden" id="alatStatusWarning">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5 mr-2"></i>
                    <div class="text-sm text-yellow-700" id="alatStatusWarningText"></div>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3 flex-shrink-0">
            <button onclick="closeEditStatusPeminjamanAlatModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">Batal</button>
            <button onclick="saveStatusAlatPeminjamanChange()" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex items-center space-x-2">
                <i class="fas fa-save"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </div>
</div>

<!-- MODAL EDIT STATUS ALAT -->
<div id="editStatusAlatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center flex-shrink-0">
            <h3 class="text-lg font-semibold text-gray-800">Edit Status Alat</h3>
            <button onclick="closeEditStatusAlatModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <input type="hidden" id="edit_alat_id">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Alat</label>
                <p class="text-gray-900 font-medium" id="edit_kode_alat"></p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Alat</label>
                <p class="text-gray-900 font-medium" id="edit_nama_alat"></p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Alat</label>
                <select id="edit_status_alat" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="tersedia">Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg hidden" id="editAlatStatusWarning">
                <p class="text-sm text-yellow-700" id="editAlatWarningText"></p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3 flex-shrink-0">
            <button onclick="closeEditStatusAlatModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg">Batal</button>
            <button onclick="saveStatusAlat()" class="px-4 py-2 bg-primary-600 text-white rounded-lg">Simpan</button>
        </div>
    </div>
</div>

<!-- MODAL EDIT STATUS RUANGAN -->
<div id="editStatusRuanganModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center flex-shrink-0">
            <h3 class="text-lg font-semibold text-gray-800">Edit Status Ruangan</h3>
            <button onclick="closeEditStatusRuanganModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <input type="hidden" id="edit_ruangan_id">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ruangan</label>
                <p class="text-gray-900 font-medium" id="edit_nama_ruangan"></p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Ruangan</label>
                <select id="edit_status_ruangan" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="tersedia">Tersedia</option>
                    <option value="dibooking">Dibooking</option>
                    <option value="dipakai">Dipakai</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg hidden" id="editStatusWarning"><p class="text-sm text-yellow-700" id="editWarningText"></p></div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3 flex-shrink-0">
            <button onclick="closeEditStatusRuanganModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg">Batal</button>
            <button onclick="saveStatusRuangan()" class="px-4 py-2 bg-primary-600 text-white rounded-lg">Simpan</button>
        </div>
    </div>
</div>

<!-- MODAL LIHAT RIWAYAT CATATAN -->
<div id="riwayatCatatanModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-[85vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-teal-50 to-cyan-50 flex-shrink-0">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-teal-600 rounded-full flex items-center justify-center"><i class="fas fa-history text-white"></i></div>
                    <div><h3 class="text-lg font-semibold text-gray-800">Riwayat Catatan Peminjaman</h3><p class="text-sm text-gray-600" id="riwayatCatatanAcara">-</p></div>
                </div>
                <button onclick="closeRiwayatCatatanModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-start space-x-3 mb-4"><i class="fas fa-info-circle text-teal-600 mt-1"></i><p class="text-sm text-gray-500">Riwayat semua perubahan status dan catatan yang tersimpan</p></div>
                <div class="bg-white rounded-lg p-4 border border-gray-200"><pre id="riwayatCatatanContent" class="text-gray-700 whitespace-pre-wrap font-mono text-sm" style="white-space: pre-wrap; word-wrap: break-word;">-</pre></div>
                <div class="mt-4 text-xs text-gray-400 text-center"><i class="fas fa-lock mr-1"></i> Catatan ini hanya dapat dilihat, tidak dapat diedit</div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button onclick="closeRiwayatCatatanModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL ALASAN PEMBATALAN PEMINJAMAN RUANGAN -->
<div id="cancelReasonModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-orange-50 flex-shrink-0">
            <div class="flex justify-between items-center">
                <div><h3 class="text-lg font-semibold text-gray-800">Konfirmasi Pembatalan</h3><p class="text-sm text-gray-600">Batalkan peminjaman ruangan</p></div>
                <button onclick="closeCancelModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <input type="hidden" id="cancelBookingId">
            <div class="mb-4">
                <div class="p-3 bg-gray-50 rounded-lg mb-4"><p class="text-sm text-gray-600 mb-1"><i class="fas fa-door-open mr-1 text-blue-500"></i> Ruangan:</p><p class="font-medium text-gray-900" id="cancelRuanganInfo">-</p></div>
                <div class="p-3 bg-gray-50 rounded-lg mb-4"><p class="text-sm text-gray-600 mb-1"><i class="fas fa-calendar-alt mr-1 text-green-500"></i> Acara:</p><p class="font-medium text-gray-900" id="cancelAcaraInfo">-</p></div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2"><i class="fas fa-edit mr-1 text-red-500"></i> Alasan Pembatalan <span class="text-red-500">*</span></label>
                <textarea id="cancelReasonText" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" placeholder="Masukkan alasan pembatalan dengan jelas dan detail..."></textarea>
                <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle mr-1"></i> Alasan pembatalan wajib diisi dan akan tercatat dalam riwayat</p>
            </div>
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg"><div class="flex items-start"><i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5 mr-2"></i><div class="text-sm text-yellow-700"><p class="font-semibold mb-1">Peringatan:</p><p>Pembatalan ini akan mengubah status peminjaman menjadi "dibatalkan". Tindakan ini tidak dapat dibatalkan!</p></div></div></div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3 flex-shrink-0">
            <button onclick="closeCancelModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">Batal</button>
            <button onclick="confirmCancel()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2"><i class="fas fa-check-circle"></i><span>Ya, Batalkan Peminjaman</span></button>
        </div>
    </div>
</div>

<!-- MODAL ALASAN PEMBATALAN PEMINJAMAN ALAT -->
<div id="cancelAlatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md max-h-[90vh] flex flex-col">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-orange-50 flex-shrink-0">
            <div class="flex justify-between items-center">
                <div><h3 class="text-lg font-semibold text-gray-800">Konfirmasi Pembatalan</h3><p class="text-sm text-gray-600">Batalkan peminjaman alat</p></div>
                <button onclick="closeCancelAlatModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <input type="hidden" id="cancelAlatId">
            <div class="mb-4">
                <div class="p-3 bg-gray-50 rounded-lg mb-4"><p class="text-sm text-gray-600 mb-1"><i class="fas fa-tools mr-1 text-green-500"></i> Alat:</p><p class="font-medium text-gray-900" id="cancelAlatInfo">-</p></div>
                <div class="p-3 bg-gray-50 rounded-lg mb-4"><p class="text-sm text-gray-600 mb-1"><i class="fas fa-calendar-alt mr-1 text-blue-500"></i> Kegiatan:</p><p class="font-medium text-gray-900" id="cancelKegiatanInfo">-</p></div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2"><i class="fas fa-edit mr-1 text-red-500"></i> Alasan Pembatalan <span class="text-red-500">*</span></label>
                <textarea id="cancelAlatReasonText" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" placeholder="Masukkan alasan pembatalan dengan jelas dan detail..."></textarea>
                <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle mr-1"></i> Alasan pembatalan wajib diisi dan akan tercatat dalam riwayat</p>
            </div>
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg"><div class="flex items-start"><i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5 mr-2"></i><div class="text-sm text-yellow-700"><p class="font-semibold mb-1">Peringatan:</p><p>Pembatalan ini akan mengubah status peminjaman alat menjadi "dibatalkan". Tindakan ini tidak dapat dibatalkan!</p></div></div></div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3 flex-shrink-0">
            <button onclick="closeCancelAlatModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">Batal</button>
            <button onclick="confirmCancelAlat()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2"><i class="fas fa-check-circle"></i><span>Ya, Batalkan Peminjaman</span></button>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
@keyframes modalFadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
.modal-animate { animation: modalFadeIn 0.3s ease-out; }
.loading-spinner { border: 3px solid rgba(0,0,0,0.1); border-radius: 50%; border-top: 3px solid #3b82f6; width: 40px; height: 40px; animation: spin 1s linear infinite; }
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
.animate-pulse { animation: pulse 2s cubic-bezier(0.4,0,0.6,1) infinite; }
@keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.5; } }
.group:hover .group-hover\:visible { visibility: visible; }
.tab-content { display: none; }
.tab-content.active { display: block; }
.sticky { position: sticky; z-index: 10; }
.sticky.left-0 { left: 0; }
.sticky.left-32 { left: 8rem; }

/* Perbaikan modal scroll */
.fixed.inset-0 {
    overflow-y: auto;
}

.max-h-\[90vh\] {
    max-height: 90vh;
}

.flex.flex-col {
    display: flex;
    flex-direction: column;
}

.flex-1 {
    flex: 1;
}

.flex-shrink-0 {
    flex-shrink: 0;
}

.overflow-y-auto {
    overflow-y: auto;
}

/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endpush

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
let currentBookingId = null;
let currentRoomId = null;
let currentAlatId = null;
let currentCancelId = null;
let currentCancelAlatId = null;
let currentAlatPeminjamanId = null;
let selectedPhotoFile = null;
let selectedAlatPhotoFile = null;

// ==================== TAB SWITCH FUNCTION ====================
function switchTab(tab) {
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('border-blue-500', 'text-blue-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    if (tab === 'ruangan') {
        document.getElementById('tabRuangan').classList.add('active');
        document.getElementById('tabRuanganBtn').classList.remove('border-transparent', 'text-gray-500');
        document.getElementById('tabRuanganBtn').classList.add('border-blue-500', 'text-blue-600');
    } else if (tab === 'alat') {
        document.getElementById('tabAlat').classList.add('active');
        document.getElementById('tabAlatBtn').classList.remove('border-transparent', 'text-gray-500');
        document.getElementById('tabAlatBtn').classList.add('border-blue-500', 'text-blue-600');
    }
}

// ==================== FUNGSI JADWAL RUANGAN ====================
function applyFiltersRuangan() {
    let url = '{{ route("pegawai.jadwal-ruangan.index") }}?date=' + document.getElementById('filter-date-ruangan').value;
    if (document.getElementById('filter-ruangan').value) url += '&ruangan=' + document.getElementById('filter-ruangan').value;
    if (document.getElementById('filter-status-ruangan').value) url += '&status=' + document.getElementById('filter-status-ruangan').value;
    window.location.href = url;
}

function previousDateRuangan() { 
    let d = new Date('{{ $selectedDate }}'); 
    d.setDate(d.getDate()-1); 
    window.location.href = '{{ route("pegawai.jadwal-ruangan.index") }}?date=' + d.toISOString().split('T')[0]; 
}

function todayDateRuangan() { 
    window.location.href = '{{ route("pegawai.jadwal-ruangan.index") }}?date=' + new Date().toISOString().split('T')[0]; 
}

function nextDateRuangan() { 
    let d = new Date('{{ $selectedDate }}'); 
    d.setDate(d.getDate()+1); 
    window.location.href = '{{ route("pegawai.jadwal-ruangan.index") }}?date=' + d.toISOString().split('T')[0]; 
}

// ==================== FUNGSI JADWAL ALAT ====================
function applyFiltersAlat() {
    const tanggal = document.getElementById('filter-date-alat').value;
    const alatId = document.getElementById('filter-alat').value;
    const statusAlat = document.getElementById('filter-status-alat').value;
    
    let url = '{{ route("pegawai.jadwal-ruangan.index") }}?tab=alat';
    if (tanggal) url += '&tanggal_mulai=' + tanggal + '&tanggal_selesai=' + tanggal;
    if (alatId) url += '&alat_id=' + alatId;
    if (statusAlat) url += '&status_alat=' + statusAlat;
    window.location.href = url;
}

function previousDateAlat() {
    let d = new Date('{{ $tanggalMulai ?? date("Y-m-d") }}');
    d.setDate(d.getDate() - 1);
    window.location.href = '{{ route("pegawai.jadwal-ruangan.index") }}?tab=alat&tanggal_mulai=' + d.toISOString().split('T')[0] + '&tanggal_selesai=' + d.toISOString().split('T')[0];
}

function todayDateAlat() {
    const today = new Date().toISOString().split('T')[0];
    window.location.href = '{{ route("pegawai.jadwal-ruangan.index") }}?tab=alat&tanggal_mulai=' + today + '&tanggal_selesai=' + today;
}

function nextDateAlat() {
    let d = new Date('{{ $tanggalMulai ?? date("Y-m-d") }}');
    d.setDate(d.getDate() + 1);
    window.location.href = '{{ route("pegawai.jadwal-ruangan.index") }}?tab=alat&tanggal_mulai=' + d.toISOString().split('T')[0] + '&tanggal_selesai=' + d.toISOString().split('T')[0];
}

// ==================== DETAIL PEMINJAMAN RUANGAN ====================
function showDetailModalPegawai(id) {
    const row = document.querySelector(`tr[data-detail*='"id":${id}']`);
    if (!row) return alert('Data tidak ditemukan');
    try {
        const data = JSON.parse(row.getAttribute('data-detail'));
        document.getElementById('detailContentPegawai').innerHTML = generateDetailHtml(data);
        document.getElementById('detailModalPegawai').classList.remove('hidden');
        document.getElementById('detailModalPegawai').classList.add('modal-animate');
        document.body.style.overflow = 'hidden';
    } catch(e) { alert('Gagal memuat data'); }
}

function generateDetailHtml(data) {
    const realTimeColor = { akan_datang:'yellow', berlangsung:'purple', selesai:'green' }[data.status_real_time] || 'yellow';
    const realTimeText = { akan_datang:'Akan Datang', berlangsung:'Berlangsung', selesai:'Selesai' }[data.status_real_time] || data.status_real_time;
    const hasCatatan = data.catatan && data.catatan.trim() !== '';
    
    return `<div class="space-y-6">
        <div class="text-center border-b pb-4"><span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full">ID: #${data.id}</span><h4 class="text-xl font-bold mt-2">${escapeHtml(data.acara)}</h4><p>${escapeHtml(data.kode_ruangan)} - ${escapeHtml(data.ruangan)}</p></div>
        <div class="bg-gray-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-user-circle mr-2 text-primary-600"></i>Informasi Pengaju</h5>
            <div class="grid grid-cols-2 gap-4"><div class="bg-cyan-50 p-2 rounded col-span-2"><label class="text-xs text-gray-500">Username</label><p class="font-medium text-cyan-800">${escapeHtml(data.username)}</p></div>
            <div><label class="text-xs text-gray-500">Nama</label><p>${escapeHtml(data.pengaju)}</p></div><div><label class="text-xs text-gray-500">NIM/NIP</label><p>${escapeHtml(data.nim)}</p></div>
            <div><label class="text-xs text-gray-500">Email</label><p>${escapeHtml(data.email)}</p></div><div><label class="text-xs text-gray-500">Telepon</label><p>${escapeHtml(data.telepon)}</p></div></div></div>
        <div class="bg-gray-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-door-open mr-2 text-primary-600"></i>Informasi Ruangan</h5>
            <div class="grid grid-cols-2 gap-4"><div><label class="text-xs text-gray-500">Kode</label><p>${escapeHtml(data.kode_ruangan)}</p></div>
            <div><label class="text-xs text-gray-500">Nama</label><p>${escapeHtml(data.ruangan)}</p></div><div><label class="text-xs text-gray-500">Kapasitas</label><p>${escapeHtml(data.kapasitas)} orang</p></div>
            <div><label class="text-xs text-gray-500">Lokasi</label><p>${escapeHtml(data.lokasi)}</p></div></div></div>
        <div class="bg-gray-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-calendar-alt mr-2 text-primary-600"></i>Jadwal</h5>
            <div class="grid grid-cols-2 gap-4"><div><label class="text-xs text-gray-500">Tanggal</label><p>${escapeHtml(data.tanggal)}</p></div>
            <div><label class="text-xs text-gray-500">Waktu</label><p>${escapeHtml(data.jam_mulai)} - ${escapeHtml(data.jam_selesai)}</p></div>
            <div><label class="text-xs text-gray-500">Peserta</label><p>${escapeHtml(data.peserta)} orang</p></div>
            <div><label class="text-xs text-gray-500">Status Real-time</label><span class="px-2 py-1 bg-${realTimeColor}-100 text-${realTimeColor}-800 rounded-full text-xs">${realTimeText}</span></div></div></div>
        <div class="bg-teal-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-history mr-2 text-teal-600"></i>Riwayat Catatan</h5>
            ${hasCatatan ? `<div class="bg-white p-4 rounded border border-teal-200"><pre class="whitespace-pre-wrap font-mono text-sm text-gray-700">${escapeHtml(data.catatan)}</pre></div>` : 
            `<div class="bg-white p-4 rounded border text-center"><p class="text-gray-500">Belum ada catatan</p></div>`}</div></div>`;
}

// ==================== DETAIL PEMINJAMAN ALAT ====================
function showDetailAlatPegawai(id) {
    let row = document.querySelector(`tr[data-alat-detail*='"id":${id}']`);
    if (!row) {
        row = document.querySelector(`#alat-row-${id}`);
        if (!row) return alert('Data tidak ditemukan');
    }
    try {
        const data = JSON.parse(row.getAttribute('data-alat-detail'));
        document.getElementById('detailAlatContentPegawai').innerHTML = generateDetailAlatHtml(data);
        document.getElementById('detailAlatModalPegawai').classList.remove('hidden');
        document.getElementById('detailAlatModalPegawai').classList.add('modal-animate');
        document.body.style.overflow = 'hidden';
    } catch(e) { alert('Gagal memuat data: ' + e.message); }
}

function generateDetailAlatHtml(data) {
    const statusColors = { 'menunggu':'yellow', 'disetujui':'green', 'digunakan':'blue', 'ditolak':'red', 'dibatalkan':'gray', 'selesai':'gray' };
    const statusColor = statusColors[data.status] || 'gray';
    const statusText = { 'menunggu':'Menunggu', 'disetujui':'Disetujui', 'digunakan':'Sedang Digunakan', 'ditolak':'Ditolak', 'dibatalkan':'Dibatalkan', 'selesai':'Selesai' }[data.status] || data.status;
    const hasCatatan = data.catatan && data.catatan.trim() !== '';
    const hasFoto = data.foto_dokumentasi && data.foto_dokumentasi.trim() !== '';
    
    return `<div class="space-y-6">
        <div class="text-center border-b pb-4"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full">ID: #${data.id}</span><h4 class="text-xl font-bold mt-2">${escapeHtml(data.keperluan)}</h4><p>${escapeHtml(data.kode_alat)} - ${escapeHtml(data.nama_alat)}</p></div>
        <div class="bg-gray-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-user-circle mr-2 text-green-600"></i>Informasi Pengaju</h5>
            <div class="grid grid-cols-2 gap-4"><div class="bg-cyan-50 p-2 rounded col-span-2"><label class="text-xs text-gray-500">Username</label><p class="font-medium text-cyan-800">${escapeHtml(data.username)}</p></div>
            <div><label class="text-xs text-gray-500">Nama</label><p>${escapeHtml(data.nama_pengaju)}</p></div><div><label class="text-xs text-gray-500">NIS/NIP</label><p>${escapeHtml(data.nis_nip)}</p></div>
            <div><label class="text-xs text-gray-500">Email</label><p>${escapeHtml(data.email)}</p></div><div><label class="text-xs text-gray-500">Telepon</label><p>${escapeHtml(data.telepon)}</p></div></div></div>
        <div class="bg-gray-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-tools mr-2 text-green-600"></i>Informasi Alat</h5>
            <div class="grid grid-cols-2 gap-4"><div><label class="text-xs text-gray-500">Kode Alat</label><p>${escapeHtml(data.kode_alat)}</p></div>
            <div><label class="text-xs text-gray-500">Nama Alat</label><p>${escapeHtml(data.nama_alat)}</p></div>
            <div><label class="text-xs text-gray-500">Spesifikasi</label><p>${escapeHtml(data.spesifikasi || '-')}</p></div>
            <div><label class="text-xs text-gray-500">Kondisi</label><p>${escapeHtml(data.kondisi || '-')}</p></div></div></div>
        <div class="bg-gray-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-calendar-alt mr-2 text-green-600"></i>Jadwal Peminjaman</h5>
            <div class="grid grid-cols-2 gap-4"><div><label class="text-xs text-gray-500">Tanggal Pinjam</label><p>${escapeHtml(data.tanggal_mulai)}</p></div>
            <div><label class="text-xs text-gray-500">Tanggal Kembali</label><p>${escapeHtml(data.tanggal_selesai)}</p></div>
            <div><label class="text-xs text-gray-500">Jumlah</label><p>${escapeHtml(data.jumlah)} Unit</p></div>
            <div><label class="text-xs text-gray-500">Status</label><span class="px-2 py-1 bg-${statusColor}-100 text-${statusColor}-800 rounded-full text-xs">${statusText}</span></div></div></div>
        ${data.tanggal_pengembalian ? `<div class="bg-blue-50 p-4 rounded-lg"><label class="text-xs font-semibold text-blue-800">Tanggal Pengembalian</label><p>${escapeHtml(data.tanggal_pengembalian)}</p></div>` : ''}
        ${hasFoto ? `<div class="bg-blue-50 p-4 rounded-lg"><label class="text-xs font-semibold text-blue-800">Foto Dokumentasi</label><div class="mt-2"><img src="/storage/${escapeHtml(data.foto_dokumentasi)}" alt="Dokumentasi" class="max-w-full h-auto rounded-lg border max-h-64"></div></div>` : ''}
        ${data.status === 'ditolak' && data.alasan_penolakan ? `<div class="bg-red-50 p-4 rounded-lg border border-red-200"><label class="text-xs font-semibold text-red-800">Alasan Penolakan</label><p>${escapeHtml(data.alasan_penolakan)}</p></div>` : ''}
        <div class="bg-teal-50 p-4 rounded-lg"><h5 class="font-semibold mb-3"><i class="fas fa-history mr-2 text-teal-600"></i>Riwayat Catatan</h5>
            ${hasCatatan ? `<div class="bg-white p-4 rounded border border-teal-200"><pre class="whitespace-pre-wrap font-mono text-sm text-gray-700">${escapeHtml(data.catatan)}</pre></div>` : 
            `<div class="bg-white p-4 rounded border text-center"><p class="text-gray-500">Belum ada catatan</p></div>`}</div>
        <div class="bg-gray-50 p-4 rounded-lg"><label class="text-xs text-gray-500">Diajukan pada</label><p>${escapeHtml(data.created_at)}</p></div>
    </div>`;
}

// ==================== EDIT STATUS PEMINJAMAN RUANGAN ====================
function showEditStatusModalPeminjaman(id) {
    currentBookingId = id;
    document.getElementById('editBookingId').value = id;
    
    const row = document.querySelector(`tr[data-detail*='"id":${id}']`);
    if (!row) return alert('Data tidak ditemukan');
    const data = JSON.parse(row.getAttribute('data-detail'));
    document.getElementById('newStatusPeminjamanSelect').value = data.status_real_time || 'akan_datang';
    document.getElementById('statusPeminjamanNote').value = '';
    
    selectedPhotoFile = null;
    document.getElementById('photoPreview').classList.add('hidden');
    document.getElementById('statusPhotoInput').value = '';
    
    document.getElementById('editStatusModalPeminjaman').classList.remove('hidden');
    document.getElementById('editStatusModalPeminjaman').classList.add('modal-animate');
    document.body.style.overflow = 'hidden';
}

function clearPhotoPreview() {
    selectedPhotoFile = null;
    document.getElementById('photoPreview').classList.add('hidden');
    document.getElementById('statusPhotoInput').value = '';
}

document.getElementById('statusPhotoInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        selectedPhotoFile = file;
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('photoPreviewImg').src = event.target.result;
            document.getElementById('photoPreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        clearPhotoPreview();
    }
});

function closeEditStatusModalPeminjaman() { 
    document.getElementById('editStatusModalPeminjaman').classList.add('hidden'); 
    document.body.style.overflow = 'auto';
    currentBookingId = null; 
    clearPhotoPreview();
}

async function saveStatusPeminjamanChange() {
    if (!currentBookingId) return;
    
    const newStatus = document.getElementById('newStatusPeminjamanSelect').value;
    const note = document.getElementById('statusPeminjamanNote').value;
    
    if (!confirm(`Ubah status menjadi "${newStatus}"?`)) return;
    
    const saveBtn = document.querySelector('#editStatusModalPeminjaman button[onclick="saveStatusPeminjamanChange()"]');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...';
    saveBtn.disabled = true;
    
    try {
        const formData = new FormData();
        formData.append('status_real_time', newStatus);
        formData.append('note', note);
        if (selectedPhotoFile) {
            formData.append('photo', selectedPhotoFile);
        }
        
        const response = await fetch(`/pegawai/peminjaman-ruangan/${currentBookingId}/update-status-real-time`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status diperbarui', showConfirmButton: false, timer: 1500 });
            closeEditStatusModalPeminjaman();
            setTimeout(() => window.location.reload(), 1500);
        } else { 
            Swal.fire('Gagal!', data.message, 'error'); 
            saveBtn.innerHTML = originalText; 
            saveBtn.disabled = false; 
        }
    } catch(e) { 
        Swal.fire('Gagal!', e.message, 'error'); 
        saveBtn.innerHTML = originalText; 
        saveBtn.disabled = false; 
    }
}

async function updateAllStatus() {
    if (!confirm('Update semua status real-time?')) return;
    try {
        const response = await fetch('{{ route("pegawai.peminjaman-ruangan.update-status") }}', { 
            method: 'POST', 
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' } 
        });
        const data = await response.json();
        if (data.success) Swal.fire('Berhasil!', `Update ${data.updated || 0} status`, 'success').then(() => location.reload());
        else Swal.fire('Gagal!', data.message, 'error');
    } catch(e) { Swal.fire('Gagal!', 'Terjadi kesalahan', 'error'); }
}

// ==================== EDIT STATUS PEMINJAMAN ALAT ====================
function showEditStatusPeminjamanAlatModal(id, currentStatus, kegiatan, alatInfo) {
    currentAlatPeminjamanId = id;
    document.getElementById('editAlatPeminjamanId').value = id;
    document.getElementById('alatPeminjamanInfo').innerHTML = `<strong>${escapeHtml(alatInfo)}</strong><br>Kegiatan: ${escapeHtml(kegiatan)}`;
    
    const statusSelect = document.getElementById('newStatusAlatPeminjamanSelect');
    if (currentStatus === 'disetujui') {
        statusSelect.value = 'disetujui';
    } else if (currentStatus === 'digunakan') {
        statusSelect.value = 'digunakan';
    } else {
        statusSelect.value = 'disetujui';
    }
    
    document.getElementById('statusAlatPeminjamanNote').value = '';
    document.getElementById('returnDateContainer').style.display = 'none';
    document.getElementById('returnDateInput').value = '';
    
    selectedAlatPhotoFile = null;
    document.getElementById('alatPhotoPreview').classList.add('hidden');
    document.getElementById('alatStatusPhotoInput').value = '';
    
    updateAlatStatusDescription();
    document.getElementById('alatStatusWarning').classList.add('hidden');
    
    document.getElementById('editStatusPeminjamanAlatModal').classList.remove('hidden');
    document.getElementById('editStatusPeminjamanAlatModal').classList.add('modal-animate');
    document.body.style.overflow = 'hidden';
}

function updateAlatStatusDescription() {
    const statusSelect = document.getElementById('newStatusAlatPeminjamanSelect');
    const selectedStatus = statusSelect.value;
    const descriptionSpan = document.getElementById('statusAlatDescription');
    const photoDescriptionSpan = document.getElementById('photoDescription');
    const returnDateContainer = document.getElementById('returnDateContainer');
    const warningDiv = document.getElementById('alatStatusWarning');
    const warningText = document.getElementById('alatStatusWarningText');
    
    if (selectedStatus === 'disetujui') {
        descriptionSpan.innerHTML = 'Status ini berarti peminjaman telah disetujui namun barang belum diambil oleh peminjam.';
        photoDescriptionSpan.innerHTML = 'Upload foto surat pengambilan barang (wajib)';
        returnDateContainer.style.display = 'none';
        warningDiv.classList.add('hidden');
    } else if (selectedStatus === 'digunakan') {
        descriptionSpan.innerHTML = 'Status ini berarti barang sudah diambil dan sedang digunakan oleh peminjam.';
        photoDescriptionSpan.innerHTML = 'Upload foto saat barang diambil/diserahkan ke peminjam (wajib)';
        returnDateContainer.style.display = 'none';
        warningDiv.classList.remove('hidden');
        warningText.innerHTML = 'Pastikan barang sudah benar-benar diambil oleh peminjam sebelum mengubah status ini.';
    } else if (selectedStatus === 'selesai') {
        descriptionSpan.innerHTML = 'Status ini berarti barang sudah dikembalikan dan peminjaman selesai.';
        photoDescriptionSpan.innerHTML = 'Upload foto saat barang dikembalikan (wajib)';
        returnDateContainer.style.display = 'block';
        if (!document.getElementById('returnDateInput').value) {
            document.getElementById('returnDateInput').value = new Date().toISOString().split('T')[0];
        }
        warningDiv.classList.remove('hidden');
        warningText.innerHTML = 'Pastikan barang sudah dikembalikan dalam kondisi baik sebelum mengubah status ini.';
    }
}

document.getElementById('newStatusAlatPeminjamanSelect')?.addEventListener('change', function() {
    updateAlatStatusDescription();
});

function clearAlatPhotoPreview() {
    selectedAlatPhotoFile = null;
    document.getElementById('alatPhotoPreview').classList.add('hidden');
    document.getElementById('alatStatusPhotoInput').value = '';
}

document.getElementById('alatStatusPhotoInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const maxSize = 5 * 1024 * 1024;
        if (file.size > maxSize) {
            Swal.fire('Gagal!', 'Ukuran file maksimal 5MB', 'error');
            this.value = '';
            return;
        }
        
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            Swal.fire('Gagal!', 'Format file harus JPG, JPEG, PNG, atau WEBP', 'error');
            this.value = '';
            return;
        }
        
        selectedAlatPhotoFile = file;
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('alatPhotoPreviewImg').src = event.target.result;
            document.getElementById('alatPhotoPreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        clearAlatPhotoPreview();
    }
});

function closeEditStatusPeminjamanAlatModal() {
    document.getElementById('editStatusPeminjamanAlatModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentAlatPeminjamanId = null;
    selectedAlatPhotoFile = null;
}

async function saveStatusAlatPeminjamanChange() {
    if (!currentAlatPeminjamanId) return;
    
    const newStatus = document.getElementById('newStatusAlatPeminjamanSelect').value;
    const note = document.getElementById('statusAlatPeminjamanNote').value;
    const returnDate = document.getElementById('returnDateInput').value;
    
    let confirmMessage = '';
    let requirePhoto = false;
    
    if (newStatus === 'disetujui') {
        confirmMessage = 'Ubah status menjadi "Disetujui (Belum Diambil)"?';
        requirePhoto = true;
    } else if (newStatus === 'digunakan') {
        confirmMessage = 'Ubah status menjadi "Sedang Digunakan (Barang Telah Diambil)"?\n\nPastikan barang sudah diserahkan ke peminjam.';
        requirePhoto = true;
    } else if (newStatus === 'selesai') {
        confirmMessage = 'Ubah status menjadi "Selesai & Dikembalikan"?\n\nPastikan barang sudah dikembalikan dalam kondisi baik.';
        requirePhoto = true;
    }
    
    if (requirePhoto && !selectedAlatPhotoFile) {
        Swal.fire({ 
            icon: 'warning', 
            title: 'Foto Wajib Diupload', 
            text: 'Silakan upload foto dokumentasi untuk perubahan status ini',
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
    if (!confirm(confirmMessage)) return;
    
    const saveBtn = document.querySelector('#editStatusPeminjamanAlatModal button[onclick="saveStatusAlatPeminjamanChange()"]');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...';
    saveBtn.disabled = true;
    
    try {
        const formData = new FormData();
        formData.append('status', newStatus);
        formData.append('note', note);
        if (returnDate && newStatus === 'selesai') {
            formData.append('tanggal_pengembalian', returnDate);
        }
        if (selectedAlatPhotoFile) {
            formData.append('photo', selectedAlatPhotoFile);
        }
        
        const response = await fetch(`/pegawai/peminjaman-alat/${currentAlatPeminjamanId}/update-status`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status peminjaman alat diperbarui', showConfirmButton: false, timer: 1500 });
            closeEditStatusPeminjamanAlatModal();
            setTimeout(() => window.location.reload(), 1500);
        } else {
            Swal.fire('Gagal!', data.message, 'error');
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        }
    } catch(e) {
        Swal.fire('Gagal!', e.message, 'error');
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    }
}

// ==================== EDIT STATUS ALAT ====================
function showEditStatusAlatModal(id, currentStatus, namaAlat, kodeAlat) {
    currentAlatId = id;
    document.getElementById('edit_alat_id').value = id;
    document.getElementById('edit_kode_alat').textContent = kodeAlat;
    document.getElementById('edit_nama_alat').textContent = namaAlat;
    document.getElementById('edit_status_alat').value = currentStatus;
    
    const warningDiv = document.getElementById('editAlatStatusWarning');
    const warningText = document.getElementById('editAlatWarningText');
    if (currentStatus === 'maintenance') {
        warningText.textContent = 'Alat sedang dalam maintenance. Ubah status jika perbaikan selesai.';
        warningDiv.classList.remove('hidden');
    } else if (currentStatus === 'dipinjam') {
        warningText.textContent = 'Alat sedang dipinjam. Pastikan alat sudah dikembalikan sebelum mengubah status.';
        warningDiv.classList.remove('hidden');
    } else {
        warningDiv.classList.add('hidden');
    }
    
    document.getElementById('editStatusAlatModal').classList.remove('hidden');
    document.getElementById('editStatusAlatModal').classList.add('modal-animate');
    document.body.style.overflow = 'hidden';
}

function closeEditStatusAlatModal() {
    document.getElementById('editStatusAlatModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentAlatId = null;
}

document.getElementById('edit_status_alat')?.addEventListener('change', function() {
    const warningDiv = document.getElementById('editAlatStatusWarning');
    const warningText = document.getElementById('editAlatWarningText');
    if (this.value === 'maintenance') {
        warningText.textContent = 'Status Maintenance akan menandai alat tidak tersedia untuk peminjaman.';
        warningDiv.classList.remove('hidden');
    } else if (this.value === 'dipinjam') {
        warningText.textContent = 'Status Dipinjam akan menandai alat sedang digunakan.';
        warningDiv.classList.remove('hidden');
    } else {
        warningDiv.classList.add('hidden');
    }
});

async function saveStatusAlat() {
    if (!currentAlatId) return;
    const status = document.getElementById('edit_status_alat').value;
    if (!confirm(`Ubah status alat menjadi "${status}"?`)) return;
    
    const saveBtn = document.querySelector('#editStatusAlatModal button[onclick="saveStatusAlat()"]');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
    saveBtn.disabled = true;
    
    try {
        const response = await fetch(`/pegawai/alat/${currentAlatId}/update-status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ status: status })
        });
        const data = await response.json();
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status alat diperbarui', showConfirmButton: false, timer: 1500 });
            closeEditStatusAlatModal();
            setTimeout(() => window.location.reload(), 1500);
        } else {
            Swal.fire('Gagal!', data.message || 'Gagal mengubah status', 'error');
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        }
    } catch(e) {
        Swal.fire('Gagal!', 'Terjadi kesalahan: ' + e.message, 'error');
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    }
}

// ==================== EDIT STATUS RUANGAN ====================
function showEditStatusModal(id, currentStatus, namaRuangan) {
    currentRoomId = id;
    document.getElementById('edit_ruangan_id').value = id;
    document.getElementById('edit_nama_ruangan').textContent = namaRuangan;
    document.getElementById('edit_status_ruangan').value = currentStatus;
    
    const warningDiv = document.getElementById('editStatusWarning');
    const warningText = document.getElementById('editWarningText');
    if (currentStatus === 'maintenance') {
        warningText.textContent = 'Ruangan sedang dalam maintenance. Ubah status jika perbaikan selesai.';
        warningDiv.classList.remove('hidden');
    } else if (currentStatus === 'dipakai') {
        warningText.textContent = 'Ruangan sedang dipakai. Pastikan tidak ada acara berlangsung sebelum mengubah status.';
        warningDiv.classList.remove('hidden');
    } else { warningDiv.classList.add('hidden'); }
    
    document.getElementById('editStatusRuanganModal').classList.remove('hidden');
    document.getElementById('editStatusRuanganModal').classList.add('modal-animate');
    document.body.style.overflow = 'hidden';
}

function closeEditStatusRuanganModal() { 
    document.getElementById('editStatusRuanganModal').classList.add('hidden'); 
    document.body.style.overflow = 'auto';
    currentRoomId = null; 
}

document.getElementById('edit_status_ruangan')?.addEventListener('change', function() {
    const warningDiv = document.getElementById('editStatusWarning');
    const warningText = document.getElementById('editWarningText');
    if (this.value === 'maintenance') {
        warningText.textContent = 'Status Maintenance akan menandai ruangan tidak tersedia untuk peminjaman.';
        warningDiv.classList.remove('hidden');
    } else if (this.value === 'dipakai') {
        warningText.textContent = 'Status Dipakai akan menandai ruangan sedang digunakan.';
        warningDiv.classList.remove('hidden');
    } else { warningDiv.classList.add('hidden'); }
});

async function saveStatusRuangan() {
    if (!currentRoomId) return;
    const status = document.getElementById('edit_status_ruangan').value;
    if (!confirm(`Ubah status ruangan menjadi "${status}"?`)) return;
    
    const saveBtn = document.querySelector('#editStatusRuanganModal button[onclick="saveStatusRuangan()"]');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
    saveBtn.disabled = true;
    
    try {
        const response = await fetch(`/pegawai/ruangan/${currentRoomId}/update-status`, {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ status: status })
        });
        const data = await response.json();
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status ruangan diperbarui', showConfirmButton: false, timer: 1500 });
            closeEditStatusRuanganModal();
            setTimeout(() => window.location.reload(), 1500);
        } else { Swal.fire('Gagal!', data.message || 'Gagal mengubah status', 'error'); saveBtn.innerHTML = originalText; saveBtn.disabled = false; }
    } catch(e) { Swal.fire('Gagal!', 'Terjadi kesalahan: ' + e.message, 'error'); saveBtn.innerHTML = originalText; saveBtn.disabled = false; }
}

// ==================== RIWAYAT CATATAN ====================
function showRiwayatCatatan(id) {
    const row = document.querySelector(`tr[data-detail*='"id":${id}']`);
    if (!row) return alert('Data tidak ditemukan');
    const data = JSON.parse(row.getAttribute('data-detail'));
    document.getElementById('riwayatCatatanAcara').textContent = data.acara;
    document.getElementById('riwayatCatatanContent').textContent = data.catatan || 'Belum ada catatan';
    document.getElementById('riwayatCatatanModal').classList.remove('hidden');
    document.getElementById('riwayatCatatanModal').classList.add('flex', 'modal-animate');
    document.body.style.overflow = 'hidden';
}

function closeRiwayatCatatanModal() { 
    document.getElementById('riwayatCatatanModal').classList.add('hidden'); 
    document.body.style.overflow = 'auto';
}

// ==================== PEMBATALAN PEMINJAMAN RUANGAN ====================
function showCancelModal(bookingId, acara) {
    currentCancelId = bookingId;
    const row = document.querySelector(`tr[data-detail*='"id":${bookingId}']`);
    if (row) {
        try {
            const data = JSON.parse(row.getAttribute('data-detail'));
            document.getElementById('cancelRuanganInfo').textContent = data.kode_ruangan + ' - ' + data.ruangan;
            document.getElementById('cancelAcaraInfo').textContent = data.acara;
        } catch(e) {
            document.getElementById('cancelRuanganInfo').textContent = '-';
            document.getElementById('cancelAcaraInfo').textContent = acara || '-';
        }
    } else {
        document.getElementById('cancelRuanganInfo').textContent = '-';
        document.getElementById('cancelAcaraInfo').textContent = acara || '-';
    }
    document.getElementById('cancelBookingId').value = bookingId;
    document.getElementById('cancelReasonText').value = '';
    document.getElementById('cancelReasonModal').classList.remove('hidden');
    document.getElementById('cancelReasonModal').classList.add('modal-animate');
    document.body.style.overflow = 'hidden';
}

function closeCancelModal() { 
    document.getElementById('cancelReasonModal').classList.add('hidden'); 
    document.body.style.overflow = 'auto';
    currentCancelId = null; 
}

async function confirmCancel() {
    const reason = document.getElementById('cancelReasonText').value.trim();
    if (!reason) { Swal.fire({ icon: 'warning', title: 'Alasan Wajib Diisi', text: 'Silakan isi alasan pembatalan terlebih dahulu', confirmButtonColor: '#ef4444' }); document.getElementById('cancelReasonText').focus(); return; }
    if (reason.length < 5) { Swal.fire({ icon: 'warning', title: 'Alasan Terlalu Pendek', text: 'Minimal 5 karakter untuk alasan pembatalan', confirmButtonColor: '#ef4444' }); return; }
    
    const saveBtn = document.querySelector('#cancelReasonModal button[onclick="confirmCancel()"]');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...';
    saveBtn.disabled = true;
    
    try {
        const response = await fetch(`/pegawai/peminjaman-ruangan/${currentCancelId}/cancel-with-reason`, {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ reason: reason })
        });
        const data = await response.json();
        if (data.success) { Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Peminjaman telah dibatalkan', showConfirmButton: false, timer: 1500 }); closeCancelModal(); setTimeout(() => window.location.reload(), 1500); }
        else { Swal.fire('Gagal!', data.message || 'Gagal membatalkan peminjaman', 'error'); saveBtn.innerHTML = originalText; saveBtn.disabled = false; }
    } catch(e) { Swal.fire('Gagal!', 'Terjadi kesalahan: ' + e.message, 'error'); saveBtn.innerHTML = originalText; saveBtn.disabled = false; }
}

// ==================== PEMBATALAN PEMINJAMAN ALAT ====================
function showCancelAlatModal(id, kegiatan) {
    currentCancelAlatId = id;
    const row = document.querySelector(`#alat-row-${id}`);
    if (row) {
        try {
            const data = JSON.parse(row.getAttribute('data-alat-detail'));
            document.getElementById('cancelAlatInfo').textContent = data.kode_alat + ' - ' + data.nama_alat;
            document.getElementById('cancelKegiatanInfo').textContent = data.keperluan;
        } catch(e) {
            document.getElementById('cancelAlatInfo').textContent = '-';
            document.getElementById('cancelKegiatanInfo').textContent = kegiatan || '-';
        }
    } else {
        document.getElementById('cancelAlatInfo').textContent = '-';
        document.getElementById('cancelKegiatanInfo').textContent = kegiatan || '-';
    }
    document.getElementById('cancelAlatId').value = id;
    document.getElementById('cancelAlatReasonText').value = '';
    document.getElementById('cancelAlatModal').classList.remove('hidden');
    document.getElementById('cancelAlatModal').classList.add('modal-animate');
    document.body.style.overflow = 'hidden';
}

function closeCancelAlatModal() { 
    document.getElementById('cancelAlatModal').classList.add('hidden'); 
    document.body.style.overflow = 'auto';
    currentCancelAlatId = null; 
}

async function confirmCancelAlat() {
    const reason = document.getElementById('cancelAlatReasonText').value.trim();
    if (!reason) { Swal.fire({ icon: 'warning', title: 'Alasan Wajib Diisi', text: 'Silakan isi alasan pembatalan terlebih dahulu' }); document.getElementById('cancelAlatReasonText').focus(); return; }
    if (reason.length < 5) { Swal.fire({ icon: 'warning', title: 'Alasan Terlalu Pendek', text: 'Minimal 5 karakter untuk alasan pembatalan' }); return; }
    
    const saveBtn = document.querySelector('#cancelAlatModal button[onclick="confirmCancelAlat()"]');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...';
    saveBtn.disabled = true;
    
    try {
        const response = await fetch(`/pegawai/peminjaman-alat/${currentCancelAlatId}/cancel-with-reason`, {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ reason: reason })
        });
        const data = await response.json();
        if (data.success) { Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Peminjaman alat telah dibatalkan', showConfirmButton: false, timer: 1500 }); closeCancelAlatModal(); setTimeout(() => window.location.reload(), 1500); }
        else { Swal.fire('Gagal!', data.message || 'Gagal membatalkan peminjaman', 'error'); saveBtn.innerHTML = originalText; saveBtn.disabled = false; }
    } catch(e) { Swal.fire('Gagal!', 'Terjadi kesalahan: ' + e.message, 'error'); saveBtn.innerHTML = originalText; saveBtn.disabled = false; }
}

// ==================== FUNGSI TUTUP MODAL ====================
function closeDetailModalPegawai() { 
    document.getElementById('detailModalPegawai').classList.add('hidden'); 
    document.body.style.overflow = 'auto';
}
function closeDetailAlatModalPegawai() { 
    document.getElementById('detailAlatModalPegawai').classList.add('hidden'); 
    document.body.style.overflow = 'auto';
}

function escapeHtml(t) { if(!t) return ''; const d=document.createElement('div'); d.textContent=t; return d.innerHTML; }

// ==================== EVENT LISTENERS ====================
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam === 'alat') {
        switchTab('alat');
    }
    
    const modals = ['detailModalPegawai', 'detailAlatModalPegawai', 'editStatusModalPeminjaman', 'editStatusRuanganModal', 'riwayatCatatanModal', 'cancelReasonModal', 'cancelAlatModal', 'editStatusAlatModal', 'editStatusPeminjamanAlatModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if(modal) modal.addEventListener('click', function(e) { if(e.target === this) { 
            if(modalId==='detailModalPegawai') closeDetailModalPegawai(); 
            else if(modalId==='detailAlatModalPegawai') closeDetailAlatModalPegawai();
            else if(modalId==='editStatusModalPeminjaman') closeEditStatusModalPeminjaman(); 
            else if(modalId==='editStatusRuanganModal') closeEditStatusRuanganModal(); 
            else if(modalId==='riwayatCatatanModal') closeRiwayatCatatanModal();
            else if(modalId==='cancelReasonModal') closeCancelModal();
            else if(modalId==='cancelAlatModal') closeCancelAlatModal();
            else if(modalId==='editStatusAlatModal') closeEditStatusAlatModal();
            else if(modalId==='editStatusPeminjamanAlatModal') closeEditStatusPeminjamanAlatModal();
        } });
    });
    
    document.addEventListener('keydown', e => { 
        if(e.key === 'Escape') { 
            closeDetailModalPegawai(); 
            closeDetailAlatModalPegawai();
            closeEditStatusModalPeminjaman(); 
            closeEditStatusRuanganModal(); 
            closeRiwayatCatatanModal();
            closeCancelModal();
            closeCancelAlatModal();
            closeEditStatusAlatModal();
            closeEditStatusPeminjamanAlatModal();
        } 
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush