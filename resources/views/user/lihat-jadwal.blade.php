@extends('layouts.user')

@section('title', 'Lihat Jadwal - Scheduler')
@section('page-title', 'Lihat Jadwal')

@section('content')
@php
    // Helper functions
    $helpers = [
        'getKegiatanName' => function($data) {
            if (isset($data->acara)) return $data->acara;
            if (isset($data->nama_kegiatan)) return $data->nama_kegiatan;
            if (isset($data->keperluan)) return $data->keperluan;
            return 'Kegiatan';
        },
        
        'getWaktuMulai' => function($data) {
            if (isset($data->jam_mulai)) return $data->jam_mulai;
            if (isset($data->start_time)) return $data->start_time;
            return null;
        },
        
        'getWaktuSelesai' => function($data) {
            if (isset($data->jam_selesai)) return $data->jam_selesai;
            if (isset($data->end_time)) return $data->end_time;
            return null;
        },
        
        'getStatus' => function($data) {
            if (isset($data->status)) return $data->status;
            return 'menunggu';
        },
        
        'getStatusRealTime' => function($data) {
            // 🔥 PERBAIKAN: Tampilkan status real-time untuk SEMUA status peminjaman
            // Kecuali status yang dibatalkan atau ditolak
            if (isset($data->status)) {
                if (in_array($data->status, ['ditolak', 'dibatalkan'])) {
                    return null;
                }
            }
            
            if (isset($data->status_real_time)) return $data->status_real_time;
            
            // Jika tidak ada status real-time, tentukan berdasarkan waktu
            $currentTime = now();
            $tanggalMulai = $data->tanggal_mulai ?? $data->tanggal ?? $data->created_at;
            $tanggalSelesai = $data->tanggal_selesai ?? $data->tanggal_mulai ?? $data->created_at;
            $jamMulai = $helpers['getWaktuMulai']($data);
            $jamSelesai = $helpers['getWaktuSelesai']($data);
            
            if ($tanggalMulai && $jamMulai && $tanggalSelesai && $jamSelesai) {
                $startDateTime = \Carbon\Carbon::parse($tanggalMulai . ' ' . $jamMulai);
                $endDateTime = \Carbon\Carbon::parse($tanggalSelesai . ' ' . $jamSelesai);
                
                if ($currentTime->lt($startDateTime)) {
                    return 'akan_datang';
                } elseif ($currentTime->between($startDateTime, $endDateTime)) {
                    return 'berlangsung';
                } elseif ($currentTime->gt($endDateTime)) {
                    return 'selesai';
                }
            }
            
            return 'akan_datang';
        },
        
        'getKodeRuangan' => function($data) {
            if (isset($data->ruangan->kode_ruangan)) return $data->ruangan->kode_ruangan;
            if (isset($data->kode_ruangan)) return $data->kode_ruangan;
            return '';
        },
        
        'getNamaRuangan' => function($data) {
            if (isset($data->ruangan->nama_ruangan)) return $data->ruangan->nama_ruangan;
            if (isset($data->nama_ruangan)) return $data->nama_ruangan;
            return 'Ruangan';
        },
        
        'getKapasitas' => function($data) {
            if (isset($data->ruangan->kapasitas)) return $data->ruangan->kapasitas;
            if (isset($data->kapasitas)) return $data->kapasitas;
            return 0;
        }
    ];

    // Ambil tanggal dari URL atau gunakan hari ini
    $selectedDate = request('date', now()->format('Y-m-d'));
    $selectedDateObj = \Carbon\Carbon::parse($selectedDate);
    $selectedTab = request('tab', 'ruangan');
    
    // Ambil semua ruangan
    $ruangan = \App\Models\Ruangan::orderBy('kode_ruangan')->get();
    
    // Ambil semua alat
    $alat = \App\Models\Alat::orderBy('kode_alat')->get();
    
    // ============================================
    // DATA UNTUK TABEL JADWAL RUANGAN (SEMUA USER)
    // ============================================
    // 🔥 PERBAIKAN: Tampilkan semua status kecuali ditolak dan dibatalkan
    $allPeminjamanForDate = \App\Models\PeminjamanRuangan::with('ruangan')
        ->whereNotIn('status', ['ditolak', 'dibatalkan'])  // 🔥 SEMUA STATUS KECUALI DITOLAK & DIBATALKAN
        ->where(function($query) use ($selectedDate) {
            $query->whereDate('tanggal_mulai', '<=', $selectedDate)
                  ->whereDate('tanggal_selesai', '>=', $selectedDate);
        })
        ->get();
    
    // ============================================
    // DATA UNTUK JADWAL ALAT PER JAM (KALENDER)
    // ============================================
    // 🔥 PERBAIKAN: Tampilkan semua status kecuali ditolak dan dibatalkan
    $allPeminjamanAlatForDate = \App\Models\PeminjamanAlat::with('alat', 'user')
        ->whereNotIn('status', ['ditolak', 'dibatalkan'])  // 🔥 SEMUA STATUS KECUALI DITOLAK & DIBATALKAN
        ->where(function($query) use ($selectedDate) {
            $query->whereDate('tanggal_mulai', '<=', $selectedDate)
                  ->whereDate('tanggal_selesai', '>=', $selectedDate);
        })
        ->get();
    
    // Hitung alat yang terpakai per jam (untuk kalender)
    $alatTerpakai = [];
    foreach ($allPeminjamanAlatForDate as $booking) {
        $alatId = $booking->alat_id;
        if (!isset($alatTerpakai[$alatId])) {
            $alatTerpakai[$alatId] = [];
        }
        
        // Parse tanggal untuk menentukan jam penggunaan
        $tanggalMulai = $booking->tanggal_mulai;
        $tanggalSelesai = $booking->tanggal_selesai;
        
        // Jika peminjaman mencakup tanggal yang dipilih
        if ($selectedDate >= $tanggalMulai && $selectedDate <= $tanggalSelesai) {
            // Untuk alat, kita asumsikan penggunaan sepanjang hari (08:00 - 17:00)
            for ($jam = 8; $jam <= 17; $jam++) {
                if (!isset($alatTerpakai[$alatId][$jam])) {
                    $alatTerpakai[$alatId][$jam] = [];
                }
                
                $alatTerpakai[$alatId][$jam][] = [
                    'id' => $booking->id,
                    'keperluan' => $booking->keperluan,
                    'jumlah' => $booking->jumlah,
                    'status' => $booking->status,
                    'peminjam' => $booking->user->name ?? 'Unknown'
                ];
            }
        }
    }
    
    // ============================================
    // DATA UNTUK BAGIAN "KEGIATAN SAYA" (HANYA USER LOGIN) - RUANGAN
    // ============================================
    $user = auth()->user();
    
    // 🔥 PERBAIKAN: Tampilkan semua status kecuali ditolak dan dibatalkan
    $myPeminjamanForDate = \App\Models\PeminjamanRuangan::with('ruangan')
        ->where('user_id', $user->id)
        ->whereNotIn('status', ['ditolak', 'dibatalkan'])  // 🔥 SEMUA STATUS KECUALI DITOLAK & DIBATALKAN
        ->where(function($query) use ($selectedDate) {
            $query->whereDate('tanggal_mulai', '<=', $selectedDate)
                  ->whereDate('tanggal_selesai', '>=', $selectedDate);
        })
        ->orderBy('jam_mulai')
        ->get();
    
    // ============================================
    // DATA UNTUK BAGIAN "KEGIATAN SAYA" (HANYA USER LOGIN) - ALAT
    // ============================================
    // 🔥 PERBAIKAN: Tampilkan semua status kecuali ditolak dan dibatalkan
    $myPeminjamanAlatForDate = \App\Models\PeminjamanAlat::with('alat', 'user')
        ->where('user_id', $user->id)
        ->whereNotIn('status', ['ditolak', 'dibatalkan'])  // 🔥 SEMUA STATUS KECUALI DITOLAK & DIBATALKAN
        ->where(function($query) use ($selectedDate) {
            $query->whereDate('tanggal_mulai', '<=', $selectedDate)
                  ->whereDate('tanggal_selesai', '>=', $selectedDate);
        })
        ->orderBy('tanggal_mulai')
        ->orderBy('created_at', 'desc')
        ->get();
    
    // Hitung ruangan yang terpakai per jam (untuk semua user)
    $ruanganTerpakai = [];
    $currentTime = now();
    
    foreach ($allPeminjamanForDate as $booking) {
        $ruanganId = $booking->ruangan_id;
        if (!isset($ruanganTerpakai[$ruanganId])) {
            $ruanganTerpakai[$ruanganId] = [];
        }
        
        // Parse jam mulai dan selesai
        $jamMulai = (int) substr($booking->jam_mulai, 0, 2);
        $jamSelesai = (int) substr($booking->jam_selesai, 0, 2);
        
        // Tentukan status real-time
        $statusRealTime = $helpers['getStatusRealTime']($booking);
        
        // Hanya tambahkan ke jadwal jika status real-time tidak null
        if ($statusRealTime !== null) {
            for ($jam = $jamMulai; $jam < $jamSelesai; $jam++) {
                if (!isset($ruanganTerpakai[$ruanganId][$jam])) {
                    $ruanganTerpakai[$ruanganId][$jam] = [];
                }
                
                $ruanganTerpakai[$ruanganId][$jam][] = [
                    'id' => $booking->id,
                    'acara' => $booking->acara,
                    'jam_mulai' => $booking->jam_mulai,
                    'jam_selesai' => $booking->jam_selesai,
                    'status' => $booking->status,
                    'status_real_time' => $statusRealTime
                ];
            }
        }
    }
    
    // Helper untuk styling status
    $statusColors = [
        'akan_datang' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'berlangsung' => 'bg-purple-100 text-purple-800 border-purple-200 animate-pulse',
        'selesai' => 'bg-green-100 text-green-800 border-green-200'
    ];
    
    $statusIcons = [
        'akan_datang' => 'fa-clock',
        'berlangsung' => 'fa-play-circle',
        'selesai' => 'fa-check-circle'
    ];
    
    $statusTexts = [
        'akan_datang' => 'Akan Datang',
        'berlangsung' => 'Sedang Berlangsung',
        'selesai' => 'Selesai'
    ];
    
    // Helper untuk styling status peminjaman (semua status yang muncul)
    $peminjamanStatusColors = [
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'disetujui' => 'bg-green-100 text-green-800',
        'digunakan' => 'bg-blue-100 text-blue-800',
        'selesai' => 'bg-gray-100 text-gray-800',
    ];
    
    $peminjamanStatusIcons = [
        'menunggu' => 'fa-clock',
        'disetujui' => 'fa-check-circle',
        'digunakan' => 'fa-play-circle',
        'selesai' => 'fa-flag-checkered',
    ];
    
    $peminjamanStatusTexts = [
        'menunggu' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'digunakan' => 'Sedang Digunakan',
        'selesai' => 'Selesai',
    ];
    
    // Untuk alat
    $alatStatusColors = [
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'disetujui' => 'bg-green-100 text-green-800',
        'digunakan' => 'bg-blue-100 text-blue-800',
        'selesai' => 'bg-gray-100 text-gray-800',
    ];
    
    $alatStatusIcons = [
        'menunggu' => 'fa-clock',
        'disetujui' => 'fa-check-circle',
        'digunakan' => 'fa-play-circle',
        'selesai' => 'fa-flag-checkered',
    ];
    
    $alatStatusTexts = [
        'menunggu' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'digunakan' => 'Sedang Digunakan',
        'selesai' => 'Selesai',
    ];
@endphp

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Jadwal Peminjaman</h1>
                <p class="text-gray-600">Lihat jadwal ruangan dan alat yang sudah diajukan</p>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button onclick="switchTab('ruangan')" id="tabRuanganBtn" class="tab-button {{ $selectedTab == 'ruangan' ? 'active' : '' }} px-6 py-3 text-sm font-medium border-b-2 transition-colors">
                    <i class="fas fa-door-open mr-2"></i> Jadwal Ruangan
                </button>
                <button onclick="switchTab('alat')" id="tabAlatBtn" class="tab-button {{ $selectedTab == 'alat' ? 'active' : '' }} px-6 py-3 text-sm font-medium border-b-2 transition-colors">
                    <i class="fas fa-tools mr-2"></i> Jadwal Alat
                </button>
            </nav>
        </div>
    </div>

    <!-- TAB JADWAL RUANGAN -->
    <div id="tabRuangan" class="tab-content {{ $selectedTab == 'ruangan' ? 'active' : '' }}">
        <!-- Filter Section Ruangan -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" id="filter-date-ruangan" value="{{ $selectedDate }}" 
                           min="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ruangan</label>
                    <select id="filter-ruangan" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                        <option value="">Semua Ruangan</option>
                        @foreach($ruangan as $room)
                            <option value="{{ $room->id }}" {{ request('ruangan') == $room->id ? 'selected' : '' }}>
                                {{ $room->kode_ruangan }} - {{ $room->nama_ruangan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button onclick="applyFiltersRuangan()" class="w-full bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center justify-center space-x-2 transition-colors">
                        <i class="fas fa-filter"></i>
                        <span>Lihat Jadwal</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistik Singkat Ruangan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-door-open text-blue-500 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-gray-500">Total Ruangan</p>
                        <p class="text-xl font-bold text-gray-800">{{ $ruangan->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-check text-purple-500 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-gray-500">Total Peminjaman (Hari Ini)</p>
                        <p class="text-xl font-bold text-gray-800">{{ $allPeminjamanForDate->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user text-green-500 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-gray-500">Peminjaman Saya</p>
                        <p class="text-xl font-bold text-gray-800">{{ $myPeminjamanForDate->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Real-time Info -->
        <div class="mb-6 bg-white rounded-xl shadow-sm p-4 border-l-4 border-primary-500">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                        <span class="text-sm text-gray-700">Akan Datang</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-purple-500 rounded-full animate-pulse"></div>
                        <span class="text-sm text-gray-700">Sedang Berlangsung</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="text-sm text-gray-700">Selesai</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                        <span class="text-sm text-gray-700">Tersedia</span>
                    </div>
                </div>
                <div class="text-sm text-gray-600">
                    <i class="fas fa-sync-alt text-primary-600 mr-1"></i>
                    Update real-time setiap 30 detik
                </div>
            </div>
        </div>

        <!-- Kalender/Grid Jadwal Ruangan -->
        <div class="bg-white rounded-lg shadow-lg mb-6" id="scheduleTableRuanganContainer">
            <div class="p-4 border-b">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">Jadwal Semua Ruangan - {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM YYYY') }}</h2>
                    <div class="flex space-x-2">
                        <button onclick="previousDateRuangan()" class="p-2 border rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button onclick="todayDateRuangan()" class="px-4 py-2 border rounded-lg bg-primary-50 text-primary-600 hover:bg-primary-100 text-sm font-medium">
                            Hari Ini
                        </button>
                        <button onclick="nextDateRuangan()" class="p-2 border rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50">Ruangan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-32 bg-gray-50">Kapasitas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            @for($i = 7; $i <= 17; $i++)
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ sprintf('%02d:00', $i) }}
                                </th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="scheduleTableRuangan">
                        @foreach($ruangan as $room)
                        @php
                            $bookingsForRoom = $allPeminjamanForDate->where('ruangan_id', $room->id);
                            
                            // Cek apakah ruangan sedang digunakan saat ini
                            $isBeingUsedNow = false;
                            $currentBookingInfo = null;
                            $currentTime = now();
                            
                            foreach($bookingsForRoom as $booking) {
                                $startDateTime = \Carbon\Carbon::parse($selectedDate . ' ' . $booking->jam_mulai);
                                $endDateTime = \Carbon\Carbon::parse($selectedDate . ' ' . $booking->jam_selesai);
                                
                                if ($selectedDate == $currentTime->format('Y-m-d') && 
                                    $currentTime->between($startDateTime, $endDateTime)) {
                                    $isBeingUsedNow = true;
                                    $currentBookingInfo = $booking;
                                    break;
                                }
                            }
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap sticky left-0 bg-white">
                                <div class="font-medium text-gray-900">{{ $room->kode_ruangan }}</div>
                                <div class="text-sm text-gray-500">{{ $room->nama_ruangan }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap sticky left-32 bg-white">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $room->kapasitas }} orang
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($room->status == 'tersedia')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Tersedia
                                    </span>
                                @elseif($room->status == 'maintenance')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-tools mr-1"></i>
                                        Maintenance
                                    </span>
                                @endif
                            </td>
                            
                            @for($hour = 7; $hour <= 17; $hour++)
                                @php
                                    $hourStr = sprintf('%02d:00', $hour);
                                    $isBooked = false;
                                    $bookingInfo = null;
                                    $isCurrentHour = $hour == date('H') && $selectedDate == date('Y-m-d');
                                    
                                    // Cek apakah ada peminjaman di jam ini
                                    if (isset($ruanganTerpakai[$room->id][$hour])) {
                                        $bookings = $ruanganTerpakai[$room->id][$hour];
                                        if (count($bookings) > 0) {
                                            $isBooked = true;
                                            $bookingInfo = $bookings[0];
                                        }
                                    }
                                @endphp
                                
                                <td class="px-4 py-3 text-center border-l relative group {{ $isCurrentHour ? 'bg-blue-50' : '' }}">
                                    @if($room->status == 'maintenance')
                                        <div class="w-full h-8 bg-red-50 border border-red-200 rounded flex items-center justify-center" 
                                             title="Maintenance - Ruangan tidak dapat digunakan">
                                            <i class="fas fa-tools text-red-400 text-xs"></i>
                                        </div>
                                    @elseif($isBooked && $bookingInfo)
                                        @php
                                            $statusRealTime = $bookingInfo['status_real_time'];
                                            $cellColor = match($statusRealTime) {
                                                'akan_datang' => 'bg-yellow-50 border-yellow-200',
                                                'berlangsung' => 'bg-purple-50 border-purple-200 animate-pulse',
                                                'selesai' => 'bg-green-50 border-green-200',
                                                default => 'bg-yellow-50 border-yellow-200'
                                            };
                                            $icon = $statusIcons[$statusRealTime] ?? 'fa-calendar-alt';
                                        @endphp
                                        
                                        <div class="w-full h-8 {{ $cellColor }} rounded flex items-center justify-center cursor-pointer" 
                                             title="{{ $bookingInfo['acara'] }} ({{ $statusTexts[$statusRealTime] ?? $statusRealTime }})"
                                             onclick="showBookingDetail({{ json_encode($bookingInfo) }})">
                                            <i class="fas {{ $icon }} text-xs"></i>
                                            
                                            <!-- Tooltip -->
                                            <div class="absolute z-10 invisible group-hover:visible bg-gray-900 text-white text-xs rounded py-1 px-2 bottom-full mb-2 left-1/2 transform -translate-x-1/2 whitespace-nowrap min-w-[150px]">
                                                <div class="font-semibold text-sm mb-1">{{ $bookingInfo['acara'] }}</div>
                                                <div class="text-gray-300 mb-1">
                                                    <i class="fas fa-clock mr-1"></i>{{ $bookingInfo['jam_mulai'] }} - {{ $bookingInfo['jam_selesai'] }}
                                                </div>
                                                <div class="capitalize {{ 
                                                    $statusRealTime == 'berlangsung' ? 'text-purple-400' : 
                                                    ($statusRealTime == 'akan_datang' ? 'text-yellow-400' : 'text-green-400') 
                                                }}">
                                                    <i class="fas fa-circle text-xs mr-1"></i>{{ $statusTexts[$statusRealTime] ?? $statusRealTime }}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        @php
                                            $cellClass = $isCurrentHour ? 'bg-primary-50 border-2 border-primary-300' : 'bg-gray-50 border border-gray-200';
                                        @endphp
                                        <div class="w-full h-8 {{ $cellClass }} rounded flex items-center justify-center"
                                             title="{{ $room->kode_ruangan }} tersedia pada {{ $hourStr }}">
                                            @if($isCurrentHour)
                                                <div class="w-2 h-2 bg-primary-500 rounded-full animate-pulse"></div>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($ruangan->isEmpty())
                <div class="text-center py-12">
                    <i class="fas fa-door-closed text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Tidak ada data ruangan</p>
                </div>
            @endif
        </div>

        <!-- Daftar Kegiatan Saya - Ruangan -->
        <div class="bg-white rounded-lg shadow-lg mb-6">
            <div class="p-4 border-b bg-gradient-to-r from-primary-50 to-blue-50">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-user-circle text-primary-600 mr-2"></i>
                        Kegiatan Saya (Ruangan) - {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM YYYY') }}
                    </h2>
                    <span class="text-sm bg-primary-100 text-primary-800 px-3 py-1 rounded-full">
                        {{ $myPeminjamanForDate->count() }} kegiatan
                    </span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ruangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acara</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peserta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Real-time</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($myPeminjamanForDate as $key => $booking)
                            @php
                                $statusRealTime = $helpers['getStatusRealTime']($booking);
                                $isActiveNow = $selectedDate == now()->format('Y-m-d') && 
                                               now()->between(
                                                   \Carbon\Carbon::parse($selectedDate . ' ' . $booking->jam_mulai),
                                                   \Carbon\Carbon::parse($selectedDate . ' ' . $booking->jam_selesai)
                                               );
                                $statusColor = $peminjamanStatusColors[$booking->status] ?? 'bg-gray-100 text-gray-800';
                                $statusIcon = $peminjamanStatusIcons[$booking->status] ?? 'fa-info-circle';
                                $statusText = $peminjamanStatusTexts[$booking->status] ?? ucfirst($booking->status);
                            @endphp
                            <tr class="hover:bg-gray-50 {{ $isActiveNow ? 'bg-purple-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $key + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">{{ $booking->ruangan->kode_ruangan }}</div>
                                    <div class="text-sm text-gray-500">{{ $booking->ruangan->nama_ruangan }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $booking->acara }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ substr($booking->jam_mulai, 0, 5) }} - {{ substr($booking->jam_selesai, 0, 5) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $booking->jumlah_peserta }} orang
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">
                                        <i class="fas {{ $statusIcon }} mr-1"></i>
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($statusRealTime !== null)
                                        @php
                                            $statusClass = $statusColors[$statusRealTime] ?? 'bg-gray-100 text-gray-800';
                                            $statusIcon = $statusIcons[$statusRealTime] ?? 'fa-info-circle';
                                            $statusText = $statusTexts[$statusRealTime] ?? ucfirst($statusRealTime);
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClass }}">
                                            <i class="fas {{ $statusIcon }} mr-1"></i>
                                            {{ $statusText }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                            <i class="fas fa-ban mr-1"></i>
                                            Tidak Berlaku
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>
                                        </div>
                                        <p class="text-gray-600 font-medium mb-2">Tidak ada kegiatan Anda pada tanggal ini</p>
                                        <p class="text-sm text-gray-500 mb-4">Anda belum memiliki peminjaman ruangan untuk tanggal {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('D MMMM YYYY') }}</p>
                                        <a href="{{ route('user.peminjaman-ruangan.create') }}" 
                                           class="inline-flex items-center bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                                            <i class="fas fa-plus-circle mr-2"></i> Ajukan Peminjaman
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB JADWAL ALAT -->
    <div id="tabAlat" class="tab-content {{ $selectedTab == 'alat' ? 'active' : '' }}">
        <!-- Filter Section Alat -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" id="filter-date-alat" value="{{ $selectedDate }}" 
                           min="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alat</label>
                    <select id="filter-alat" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                        <option value="">Semua Alat</option>
                        @foreach($alat as $item)
                            <option value="{{ $item->id }}" {{ request('alat_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_alat }} - {{ $item->nama_alat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button onclick="applyFiltersAlat()" class="w-full bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center justify-center space-x-2 transition-colors">
                        <i class="fas fa-filter"></i>
                        <span>Lihat Jadwal</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistik Singkat Alat -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-teal-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-tools text-teal-500 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-gray-500">Total Alat</p>
                        <p class="text-xl font-bold text-gray-800">{{ $alat->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calendar-check text-purple-500 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-gray-500">Total Peminjaman (Hari Ini)</p>
                        <p class="text-xl font-bold text-gray-800">{{ $allPeminjamanAlatForDate->count() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user text-green-500 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-gray-500">Peminjaman Saya</p>
                        <p class="text-xl font-bold text-gray-800">{{ $myPeminjamanAlatForDate->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kalender/Grid Jadwal Alat -->
        <div class="bg-white rounded-lg shadow-lg mb-6">
            <div class="p-4 border-b bg-gradient-to-r from-teal-50 to-cyan-50">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-calendar-alt text-teal-600 mr-2"></i>
                        Kalender Penggunaan Alat - {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM YYYY') }}
                    </h2>
                    <div class="flex space-x-2">
                        <button onclick="previousDateAlat()" class="p-2 border rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button onclick="todayDateAlat()" class="px-4 py-2 border rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 text-sm font-medium">
                            Hari Ini
                        </button>
                        <button onclick="nextDateAlat()" class="p-2 border rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50">Kode Alat</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-32 bg-gray-50">Nama Alat</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            @for($i = 8; $i <= 17; $i++)
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ sprintf('%02d:00', $i) }}
                                </th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="scheduleTableAlat">
                        @forelse($alat as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap sticky left-0 bg-white font-medium text-gray-900">
                                {{ $item->kode_alat }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap sticky left-32 bg-white">
                                <div class="text-sm text-gray-900">{{ $item->nama_alat }}</div>
                                <div class="text-xs text-gray-500">{{ $item->merk ?? '-' }}</div>
                             </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($item->status == 'tersedia')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Tersedia
                                    </span>
                                @elseif($item->status == 'dipinjam')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>
                                        Dipinjam
                                    </span>
                                @elseif($item->status == 'maintenance')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-tools mr-1"></i>
                                        Maintenance
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $item->status ?? 'Tersedia' }}
                                    </span>
                                @endif
                             </td>
                            
                            @for($hour = 8; $hour <= 17; $hour++)
                                @php
                                    $hourStr = sprintf('%02d:00', $hour);
                                    $isBooked = false;
                                    $bookingInfo = null;
                                    $isCurrentHour = $hour == date('H') && $selectedDate == date('Y-m-d');
                                    
                                    // Cek apakah ada peminjaman di jam ini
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
                                        <div class="w-full h-8 bg-orange-50 border border-orange-200 rounded flex items-center justify-center cursor-pointer hover:bg-orange-100 transition-colors" 
                                             title="{{ $bookingInfo['keperluan'] }} ({{ $bookingInfo['jumlah'] }} unit)"
                                             onclick="showAlatBookingDetail({{ json_encode($bookingInfo) }})">
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-toolbox text-orange-600 text-xs"></i>
                                                <span class="text-xs font-medium text-orange-700">{{ $bookingInfo['jumlah'] }}</span>
                                            </div>
                                            
                                            <!-- Tooltip -->
                                            <div class="absolute z-10 invisible group-hover:visible bg-gray-900 text-white text-xs rounded py-1 px-2 bottom-full mb-2 left-1/2 transform -translate-x-1/2 whitespace-nowrap min-w-[180px]">
                                                <div class="font-semibold text-sm mb-1">{{ Str::limit($bookingInfo['keperluan'], 30) }}</div>
                                                <div class="text-gray-300 mb-1">
                                                    <i class="fas fa-user mr-1"></i>{{ $bookingInfo['peminjam'] }}
                                                </div>
                                                <div class="text-gray-300">
                                                    <i class="fas fa-cubes mr-1"></i>{{ $bookingInfo['jumlah'] }} unit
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
                         </td>
                        @empty
                            <tr>
                                <td colspan="{{ 3 + (17-8+1) }}" class="px-6 py-12 text-center text-gray-500">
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

        <!-- Daftar Kegiatan Saya - Alat -->
        <div class="bg-white rounded-lg shadow-lg">
            <div class="p-4 border-b bg-gradient-to-r from-teal-50 to-cyan-50">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-user-circle text-teal-600 mr-2"></i>
                        Kegiatan Saya (Alat) - {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('dddd, D MMMM YYYY') }}
                    </h2>
                    <span class="text-sm bg-teal-100 text-teal-800 px-3 py-1 rounded-full">
                        {{ $myPeminjamanAlatForDate->count() }} kegiatan
                    </span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Alat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Alat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($myPeminjamanAlatForDate as $key => $item)
                            @php
                                $statusColor = $alatStatusColors[$item->status] ?? 'bg-gray-100 text-gray-800';
                                $statusIcon = $alatStatusIcons[$item->status] ?? 'fa-info-circle';
                                $statusText = $alatStatusTexts[$item->status] ?? ucfirst($item->status);
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $key + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">{{ $item->alat->kode_alat ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $item->alat->nama_alat ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ Str::limit($item->keperluan, 40) }}</div>
                                    @if($item->keterangan)
                                        <div class="text-xs text-gray-500 mt-1">{{ Str::limit($item->keterangan, 30) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ date('d/m/Y', strtotime($item->tanggal_mulai)) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ date('d/m/Y', strtotime($item->tanggal_selesai)) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $item->jumlah }} Unit
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">
                                        <i class="fas {{ $statusIcon }} mr-1"></i>
                                        {{ $statusText }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>
                                        </div>
                                        <p class="text-gray-600 font-medium mb-2">Tidak ada kegiatan Anda pada tanggal ini</p>
                                        <p class="text-sm text-gray-500 mb-4">Anda belum memiliki peminjaman alat untuk tanggal {{ \Carbon\Carbon::parse($selectedDate)->isoFormat('D MMMM YYYY') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Tab switching
    function switchTab(tab) {
        const url = new URL(window.location.href);
        url.searchParams.set('tab', tab);
        window.history.pushState({}, '', url);
        
        const ruanganBtn = document.getElementById('tabRuanganBtn');
        const alatBtn = document.getElementById('tabAlatBtn');
        const ruanganContent = document.getElementById('tabRuangan');
        const alatContent = document.getElementById('tabAlat');
        
        if (tab === 'ruangan') {
            ruanganBtn.classList.add('active');
            ruanganBtn.classList.remove('border-transparent', 'text-gray-500');
            ruanganBtn.classList.add('border-blue-500', 'text-blue-600');
            alatBtn.classList.remove('active');
            alatBtn.classList.remove('border-blue-500', 'text-blue-600');
            alatBtn.classList.add('border-transparent', 'text-gray-500');
            ruanganContent.classList.add('active');
            alatContent.classList.remove('active');
        } else {
            alatBtn.classList.add('active');
            alatBtn.classList.remove('border-transparent', 'text-gray-500');
            alatBtn.classList.add('border-blue-500', 'text-blue-600');
            ruanganBtn.classList.remove('active');
            ruanganBtn.classList.remove('border-blue-500', 'text-blue-600');
            ruanganBtn.classList.add('border-transparent', 'text-gray-500');
            alatContent.classList.add('active');
            ruanganContent.classList.remove('active');
        }
    }
    
    // Filter functions for Ruangan
    function applyFiltersRuangan() {
        const date = document.getElementById('filter-date-ruangan').value;
        const ruanganId = document.getElementById('filter-ruangan').value;
        
        let url = '{{ route("user.lihat-jadwal") }}?tab=ruangan&date=' + date;
        if (ruanganId) {
            url += '&ruangan=' + ruanganId;
        }
        window.location.href = url;
    }
    
    function previousDateRuangan() {
        const currentDate = new Date('{{ $selectedDate }}');
        currentDate.setDate(currentDate.getDate() - 1);
        const newDate = currentDate.toISOString().split('T')[0];
        
        let url = '{{ route("user.lihat-jadwal") }}?tab=ruangan&date=' + newDate;
        const ruanganId = document.getElementById('filter-ruangan').value;
        if (ruanganId) {
            url += '&ruangan=' + ruanganId;
        }
        window.location.href = url;
    }
    
    function todayDateRuangan() {
        const today = new Date().toISOString().split('T')[0];
        let url = '{{ route("user.lihat-jadwal") }}?tab=ruangan&date=' + today;
        const ruanganId = document.getElementById('filter-ruangan').value;
        if (ruanganId) {
            url += '&ruangan=' + ruanganId;
        }
        window.location.href = url;
    }
    
    function nextDateRuangan() {
        const currentDate = new Date('{{ $selectedDate }}');
        currentDate.setDate(currentDate.getDate() + 1);
        const newDate = currentDate.toISOString().split('T')[0];
        
        let url = '{{ route("user.lihat-jadwal") }}?tab=ruangan&date=' + newDate;
        const ruanganId = document.getElementById('filter-ruangan').value;
        if (ruanganId) {
            url += '&ruangan=' + ruanganId;
        }
        window.location.href = url;
    }
    
    // Filter functions for Alat
    function applyFiltersAlat() {
        const date = document.getElementById('filter-date-alat').value;
        const alatId = document.getElementById('filter-alat').value;
        
        let url = '{{ route("user.lihat-jadwal") }}?tab=alat&date=' + date;
        if (alatId) {
            url += '&alat_id=' + alatId;
        }
        window.location.href = url;
    }
    
    function previousDateAlat() {
        const currentDate = new Date('{{ $selectedDate }}');
        currentDate.setDate(currentDate.getDate() - 1);
        const newDate = currentDate.toISOString().split('T')[0];
        
        let url = '{{ route("user.lihat-jadwal") }}?tab=alat&date=' + newDate;
        const alatId = document.getElementById('filter-alat').value;
        if (alatId) {
            url += '&alat_id=' + alatId;
        }
        window.location.href = url;
    }
    
    function todayDateAlat() {
        const today = new Date().toISOString().split('T')[0];
        let url = '{{ route("user.lihat-jadwal") }}?tab=alat&date=' + today;
        const alatId = document.getElementById('filter-alat').value;
        if (alatId) {
            url += '&alat_id=' + alatId;
        }
        window.location.href = url;
    }
    
    function nextDateAlat() {
        const currentDate = new Date('{{ $selectedDate }}');
        currentDate.setDate(currentDate.getDate() + 1);
        const newDate = currentDate.toISOString().split('T')[0];
        
        let url = '{{ route("user.lihat-jadwal") }}?tab=alat&date=' + newDate;
        const alatId = document.getElementById('filter-alat').value;
        if (alatId) {
            url += '&alat_id=' + alatId;
        }
        window.location.href = url;
    }
    
    // Show booking detail
    function showBookingDetail(booking) {
        alert(`Detail Peminjaman Ruangan:\n\nAcara: ${booking.acara}\nWaktu: ${booking.jam_mulai} - ${booking.jam_selesai}\nStatus: ${booking.status_real_time}`);
    }
    
    // Show alat booking detail
    function showAlatBookingDetail(booking) {
        alert(`Detail Peminjaman Alat:\n\nKeperluan: ${booking.keperluan}\nJumlah: ${booking.jumlah} unit\nPeminjam: ${booking.peminjam}`);
    }
    
    // Highlight current hour
    document.addEventListener('DOMContentLoaded', function() {
        const currentHour = new Date().getHours();
        const today = new Date().toISOString().split('T')[0];
        const selectedDate = '{{ $selectedDate }}';
        
        if (selectedDate === today && currentHour >= 7 && currentHour <= 17) {
            const columnIndex = currentHour - 7 + 4;
            const cells = document.querySelectorAll(`#scheduleTableRuangan td:nth-child(${columnIndex})`);
            cells.forEach(cell => {
                cell.classList.add('bg-blue-50');
            });
        }
    });
</script>

<style>
    /* Tab styles */
    .tab-button {
        transition: all 0.2s ease;
    }
    
    .tab-button.active {
        border-bottom-width: 2px;
        border-color: #3b82f6;
        color: #2563eb;
    }
    
    .tab-button:not(.active) {
        border-color: transparent;
        color: #6b7280;
    }
    
    .tab-button:not(.active):hover {
        color: #374151;
        border-color: #d1d5db;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    /* Tooltip styling */
    .group:hover .group-hover\:visible {
        visibility: visible;
    }
    
    /* Sticky header */
    .sticky {
        position: sticky;
        z-index: 10;
    }
    
    .sticky.left-0 {
        left: 0;
    }
    
    .sticky.left-32 {
        left: 8rem;
    }
    
    /* Custom scrollbar */
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
</style>
@endsection