@extends('layouts.pegawai')

@section('title', 'Peminjaman Alat - Pegawai Panel')
@section('page-title', 'Manajemen Peminjaman Alat')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header dan Filter -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-3xl font-bold text-primary-900 elegant-font">Manajemen Peminjaman Alat</h1>
                <p class="text-gray-600">Kelola semua permintaan peminjaman alat</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="refreshData()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center space-x-2 transition-colors">
                    <i class="fas fa-sync-alt"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="filter-status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="digunakan">Sedang Digunakan</option>
                        <option value="ditolak">Ditolak</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Alat</label>
                    <input type="text" id="filter-nama-alat" placeholder="Cari nama alat..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Peminjam</label>
                    <input type="text" id="filter-nama-peminjam" placeholder="Cari nama peminjam..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input type="text" id="filter-username" placeholder="Cari username..." class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div class="flex items-end">
                    <button onclick="applyFilters()" class="w-full bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center justify-center space-x-2 transition-colors">
                        <i class="fas fa-filter"></i>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-7 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600">Total</h3>
                    <p class="text-2xl font-bold text-blue-600" id="stat-total">{{ $stats['total'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-tools text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600">Menunggu</h3>
                    <p class="text-2xl font-bold text-yellow-600" id="stat-menunggu">{{ $stats['menunggu'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600">Disetujui</h3>
                    <p class="text-2xl font-bold text-green-600" id="stat-disetujui">{{ $stats['disetujui'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-check text-green-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-cyan-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600">Sedang Digunakan</h3>
                    <p class="text-2xl font-bold text-cyan-600" id="stat-digunakan">{{ $stats['digunakan'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-cyan-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-play-circle text-cyan-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600">Selesai</h3>
                    <p class="text-2xl font-bold text-purple-600" id="stat-selesai">{{ $stats['selesai'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-flag-checkered text-purple-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600">Ditolak</h3>
                    <p class="text-2xl font-bold text-red-600" id="stat-ditolak">{{ $stats['ditolak'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-times text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-gray-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600">Dibatalkan</h3>
                    <p class="text-2xl font-bold text-gray-600" id="stat-dibatalkan">{{ $stats['dibatalkan'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-ban text-gray-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h3 class="text-lg font-semibold mb-4 text-primary-900 flex items-center">
            <i class="fas fa-clock mr-2 text-yellow-500"></i>
            Permintaan Menunggu Persetujuan
        </h3>
        
        @php
            $pendingItems = $peminjaman->where('status', 'menunggu');
        @endphp
        
        @if($pendingItems->count() > 0)
            <div class="space-y-4">
                @foreach($pendingItems as $item)
                <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg border border-yellow-200 transition-colors hover:bg-yellow-100">
                    <div class="flex items-center space-x-4 flex-1">
                        <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-tools text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">{{ $item->alat->kode_alat ?? '-' }} - {{ $item->alat->nama_alat ?? '-' }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $item->user->name ?? $item->nama_pengaju ?? '-' }} 
                                <span class="px-1 py-0.5 bg-blue-100 text-blue-800 text-xs rounded ml-2">
                                    {{ ucfirst($item->user->jenis_pengaju ?? $item->jenis_pengaju ?? 'Mahasiswa') }}
                                </span>
                            </p>
                            <p class="text-xs text-cyan-600 mt-1">
                                <i class="fas fa-at mr-1"></i> Username: {{ $item->user->username ?? $item->username ?? '-' }}
                            </p>
                            <p class="text-sm text-gray-500">
                                Jumlah: {{ $item->jumlah }} {{ $item->alat->satuan ?? 'unit' }} • 
                                {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }} - 
                                {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}
                            </p>
                            @if($item->keperluan)
                                <p class="text-sm text-gray-500 mt-1">Keperluan: {{ \Illuminate\Support\Str::limit($item->keperluan, 100) }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="approveAlat({{ $item->id }})" class="px-4 py-2 bg-green-500 text-white rounded-lg font-semibold hover:bg-green-600 flex items-center space-x-2 transition-colors">
                            <i class="fas fa-check"></i>
                            <span>Setujui</span>
                        </button>
                        <button onclick="showRejectModalAlat({{ $item->id }})" class="px-4 py-2 bg-red-500 text-white rounded-lg font-semibold hover:bg-red-600 flex items-center space-x-2 transition-colors">
                            <i class="fas fa-times"></i>
                            <span>Tolak</span>
                        </button>
                        <button onclick="showDetailAlat({{ $item->id }})" class="px-4 py-2 bg-blue-500 text-white rounded-lg font-semibold hover:bg-blue-600 flex items-center space-x-2 transition-colors">
                            <i class="fas fa-eye"></i>
                            <span>Detail</span>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-check-circle text-4xl text-green-500 mb-4"></i>
                <p class="text-gray-600">Tidak ada permintaan yang menunggu persetujuan</p>
            </div>
        @endif
    </div>

    <!-- Main Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-primary-900">Daftar Semua Peminjaman Alat</h3>
                <div class="flex space-x-2">
                    <input type="text" id="search-input" placeholder="Cari..." class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors w-64">
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-primary-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Peminjam</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Informasi Kontak</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Alat & Detail</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Jadwal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-primary-900 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-primary-900 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="table-body">
                    @foreach($peminjaman as $item)
                    <tr class="hover:bg-gray-50 transition-colors" 
                        data-id="{{ $item->id }}"
                        data-user-name="{{ $item->user->name ?? $item->nama_pengaju ?? '-' }}"
                        data-user-username="{{ $item->user->username ?? $item->username ?? '-' }}"
                        data-user-email="{{ $item->user->email ?? $item->email ?? '-' }}"
                        data-user-telepon="{{ $item->user->no_telepon ?? $item->no_telepon ?? '-' }}"
                        data-user-jenis="{{ $item->user->jenis_pengaju ?? $item->jenis_pengaju ?? 'Mahasiswa' }}"
                        data-alat-nama="{{ $item->alat->nama_alat ?? '-' }}"
                        data-alat-kode="{{ $item->alat->kode_alat ?? '-' }}"
                        data-alat-merk="{{ $item->alat->merk ?? '-' }}"
                        data-alat-satuan="{{ $item->alat->satuan ?? 'unit' }}"
                        data-jumlah="{{ $item->jumlah }}"
                        data-tanggal_mulai="{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}"
                        data-tanggal_selesai="{{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }}"
                        data-jam_mulai="{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('H:i') }}"
                        data-jam_selesai="{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('H:i') }}"
                        data-keperluan="{{ $item->keperluan }}"
                        data-keterangan="{{ $item->keterangan ?? '-' }}"
                        data-status="{{ $item->status }}"
                        data-alasan_penolakan="{{ $item->alasan_penolakan ?? '-' }}"
                        data-alasan_pembatalan="{{ $item->alasan_pembatalan ?? '-' }}"
                        data-catatan_admin="{{ $item->catatan_admin ?? '-' }}"
                        data-created_at="{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y H:i') }}">
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                    @php
                                        $name = $item->user->name ?? $item->nama_pengaju ?? '-';
                                        $initial = strtoupper(substr($name, 0, 1));
                                    @endphp
                                    <span class="text-white text-sm font-medium">{{ $initial }}</span>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $item->user->name ?? $item->nama_pengaju ?? '-' }}</div>
                                    <div class="text-xs text-cyan-600">
                                        <i class="fas fa-at mr-1"></i> {{ $item->user->username ?? $item->username ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <span class="px-1 py-0.5 bg-blue-100 text-blue-800 text-xs rounded">
                                            {{ ucfirst($item->user->jenis_pengaju ?? $item->jenis_pengaju ?? 'Mahasiswa') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $item->user->email ?? $item->email ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ $item->user->no_telepon ?? $item->no_telepon ?? '-' }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $item->user->jurusan ?? $item->jurusan ?? '-' }} • {{ $item->user->kelas ?? $item->kelas ?? '-' }}</div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $item->alat->kode_alat ?? '-' }} - {{ $item->alat->nama_alat ?? '-' }}</div>
                            <div class="text-sm text-gray-500 mt-1">Merk: {{ $item->alat->merk ?? '-' }}</div>
                            <div class="text-sm text-gray-600 mt-1">Keperluan: {{ \Illuminate\Support\Str::limit($item->keperluan, 50) }}</div>
                        </td>
                        
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 font-medium">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y') }}</div>
                            <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('H:i') }}</div>
                            <div class="text-sm text-gray-500">s/d {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}</div>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm font-medium">{{ $item->jumlah }}</span>
                            <span class="text-xs text-gray-500"> {{ $item->alat->satuan ?? 'unit' }}</span>
                        </td>
                        
                        <td class="px-6 py-4">
                            @php
                                $statusConfig = [
                                    'menunggu' => ['bg' => 'yellow', 'icon' => 'clock', 'text' => 'Menunggu'],
                                    'disetujui' => ['bg' => 'green', 'icon' => 'check', 'text' => 'Disetujui'],
                                    'digunakan' => ['bg' => 'cyan', 'icon' => 'play-circle', 'text' => 'Sedang Digunakan'],
                                    'ditolak' => ['bg' => 'red', 'icon' => 'times', 'text' => 'Ditolak'],
                                    'selesai' => ['bg' => 'purple', 'icon' => 'flag-checkered', 'text' => 'Selesai'],
                                    'dibatalkan' => ['bg' => 'gray', 'icon' => 'ban', 'text' => 'Dibatalkan']
                                ];
                                $config = $statusConfig[$item->status] ?? $statusConfig['menunggu'];
                            @endphp
                            <span class="px-3 py-1 bg-{{ $config['bg'] }}-100 text-{{ $config['bg'] }}-800 text-xs rounded-full flex items-center w-fit">
                                <i class="fas fa-{{ $config['icon'] }} mr-1 text-xs"></i>
                                {{ $config['text'] }}
                            </span>
                            @if($item->status == 'ditolak' && $item->alasan_penolakan)
                                <div class="text-xs text-red-600 mt-1 cursor-help" title="{{ $item->alasan_penolakan }}">
                                    <i class="fas fa-info-circle"></i> Ada alasan
                                </div>
                            @endif
                            @if($item->status == 'dibatalkan' && $item->alasan_pembatalan)
                                <div class="text-xs text-orange-600 mt-1 cursor-help" title="{{ $item->alasan_pembatalan }}">
                                    <i class="fas fa-info-circle"></i> Ada alasan
                                </div>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center space-x-2">
                                <button onclick="showDetailAlat({{ $item->id }})" class="text-blue-600 hover:text-blue-900 transition-colors" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($item->status == 'menunggu')
                                    <button onclick="approveAlat({{ $item->id }})" class="text-green-600 hover:text-green-900 transition-colors" title="Setujui">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="showRejectModalAlat({{ $item->id }})" class="text-red-600 hover:text-red-900 transition-colors" title="Tolak">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($peminjaman->isEmpty())
        <div class="text-center py-12">
            <i class="fas fa-tools text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600">Belum ada data peminjaman alat</p>
        </div>
        @endif
        
        @if($peminjaman->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $peminjaman->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal Detail -->
<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col">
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
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-lg"></i></button>
        </div>
        <div id="detailContent" class="p-6 overflow-y-auto flex-1"></div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Tolak -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="rejectForm" method="POST">
            @csrf
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Tolak Peminjaman</h3>
            </div>
            <div class="p-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan *</label>
                <textarea name="alasan_penolakan" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500" placeholder="Masukkan alasan penolakan..." required></textarea>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Tolak</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Mulai Digunakan -->
<div id="startBorrowModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="startBorrowForm" method="POST">
            @csrf
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Konfirmasi Pengambilan Alat</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-4">Apakah Anda yakin alat sudah diambil oleh peminjam?</p>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                <textarea name="note" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500" placeholder="Catatan pengambilan alat..."></textarea>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" onclick="closeStartBorrowModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700">Ya, Mulai Digunakan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Pengembalian -->
<div id="returnModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <form id="returnForm" method="POST">
            @csrf
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Konfirmasi Pengembalian Alat</h3>
            </div>
            <div class="p-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi Alat *</label>
                <select name="kondisi_pengembalian" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 mb-4" required>
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                <textarea name="catatan_admin" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500" placeholder="Catatan pengembalian..."></textarea>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" onclick="closeReturnModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Selesaikan</button>
            </div>
        </form>
    </div>
</div>

<script>
// CSRF Token
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

// ==================== FILTER ====================
function applyFilters() {
    const status = document.getElementById('filter-status').value;
    const namaAlat = document.getElementById('filter-nama-alat').value;
    const namaPeminjam = document.getElementById('filter-nama-peminjam').value;
    const username = document.getElementById('filter-username').value;
    const search = document.getElementById('search-input').value;
    
    const params = new URLSearchParams();
    if (status) params.append('status', status);
    if (namaAlat) params.append('nama_alat', namaAlat);
    if (namaPeminjam) params.append('nama_peminjam', namaPeminjam);
    if (username) params.append('username', username);
    if (search) params.append('search', search);
    
    window.location.href = `{{ route('pegawai.peminjaman-alat.index') }}?${params.toString()}`;
}

function refreshData() {
    window.location.reload();
}

// ==================== APPROVE ====================
function approveAlat(id) {
    if (confirm('Apakah Anda yakin ingin menyetujui peminjaman alat ini?')) {
        fetch(`/pegawai/peminjaman-alat/approve/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Gagal: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error);
        });
    }
}

// ==================== REJECT ====================
let currentRejectId = null;

function showRejectModalAlat(id) {
    currentRejectId = id;
    document.getElementById('rejectForm').action = `/pegawai/peminjaman-alat/reject/${id}`;
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

document.getElementById('rejectForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const alasan = this.querySelector('textarea[name="alasan_penolakan"]').value.trim();
    if (alasan.length < 5) {
        alert('Alasan penolakan minimal 5 karakter');
        return;
    }
    if (confirm('Apakah Anda yakin ingin menolak peminjaman ini?')) {
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ alasan_penolakan: alasan })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Gagal: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error);
        });
    }
});

// ==================== START BORROW ====================
let currentStartBorrowId = null;

function showStartBorrowModalAlat(id) {
    currentStartBorrowId = id;
    document.getElementById('startBorrowForm').action = `/pegawai/peminjaman-alat/start-borrow/${id}`;
    document.getElementById('startBorrowModal').classList.remove('hidden');
    document.getElementById('startBorrowModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeStartBorrowModal() {
    document.getElementById('startBorrowModal').classList.add('hidden');
    document.getElementById('startBorrowModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

document.getElementById('startBorrowForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const note = this.querySelector('textarea[name="note"]').value;
    if (confirm('Konfirmasi bahwa alat sudah diambil oleh peminjam?')) {
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ note: note })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Gagal: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error);
        });
    }
});

// ==================== RETURN ====================
let currentReturnId = null;

function showReturnModalAlat(id) {
    currentReturnId = id;
    document.getElementById('returnForm').action = `/pegawai/peminjaman-alat/return/${id}`;
    document.getElementById('returnModal').classList.remove('hidden');
    document.getElementById('returnModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeReturnModal() {
    document.getElementById('returnModal').classList.add('hidden');
    document.getElementById('returnModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

document.getElementById('returnForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const kondisi = this.querySelector('select[name="kondisi_pengembalian"]').value;
    const catatan = this.querySelector('textarea[name="catatan_admin"]').value;
    
    if (confirm('Apakah Anda yakin alat sudah dikembalikan?')) {
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ kondisi_pengembalian: kondisi, catatan_admin: catatan })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Gagal: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error);
        });
    }
});

// ==================== DETAIL ====================
function showDetailAlat(id) {
    const row = document.querySelector(`tr[data-id="${id}"]`);
    if (!row) {
        alert('Data tidak ditemukan');
        return;
    }
    
    const data = {
        id: id,
        user_name: row.getAttribute('data-user-name') || '-',
        user_username: row.getAttribute('data-user-username') || '-',
        user_email: row.getAttribute('data-user-email') || '-',
        user_telepon: row.getAttribute('data-user-telepon') || '-',
        user_jenis: row.getAttribute('data-user-jenis') || 'Mahasiswa',
        alat_nama: row.getAttribute('data-alat-nama') || '-',
        alat_kode: row.getAttribute('data-alat-kode') || '-',
        alat_merk: row.getAttribute('data-alat-merk') || '-',
        alat_satuan: row.getAttribute('data-alat-satuan') || 'unit',
        jumlah: row.getAttribute('data-jumlah') || '0',
        tanggal_mulai: row.getAttribute('data-tanggal_mulai') || '-',
        tanggal_selesai: row.getAttribute('data-tanggal_selesai') || '-',
        jam_mulai: row.getAttribute('data-jam_mulai') || '-',
        jam_selesai: row.getAttribute('data-jam_selesai') || '-',
        keperluan: row.getAttribute('data-keperluan') || '-',
        keterangan: row.getAttribute('data-keterangan') || '-',
        status: row.getAttribute('data-status') || '-',
        alasan_penolakan: row.getAttribute('data-alasan_penolakan') || '-',
        alasan_pembatalan: row.getAttribute('data-alasan_pembatalan') || '-',
        catatan_admin: row.getAttribute('data-catatan_admin') || '-',
        created_at: row.getAttribute('data-created_at') || '-'
    };
    
    const statusConfig = {
        menunggu: { bg: 'yellow', icon: 'clock', text: 'Menunggu' },
        disetujui: { bg: 'green', icon: 'check', text: 'Disetujui' },
        digunakan: { bg: 'cyan', icon: 'play-circle', text: 'Sedang Digunakan' },
        ditolak: { bg: 'red', icon: 'times', text: 'Ditolak' },
        selesai: { bg: 'purple', icon: 'flag-checkered', text: 'Selesai' },
        dibatalkan: { bg: 'gray', icon: 'ban', text: 'Dibatalkan' }
    };
    const config = statusConfig[data.status] || statusConfig.menunggu;
    
    const html = `
        <div class="space-y-6">
            <div class="text-center border-b pb-4 mb-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">ID: #${data.id}</span>
                <h4 class="text-xl font-bold text-primary-900 mt-2">${escapeHtml(data.alat_nama)}</h4>
                <p class="text-gray-600">${escapeHtml(data.alat_kode)}</p>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-user-circle mr-2 text-primary-600"></i>Informasi Peminjam</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-cyan-50 p-3 rounded-lg border border-cyan-200 md:col-span-2">
                        <label class="block text-xs text-gray-500 mb-1"><i class="fas fa-at mr-1 text-cyan-600"></i>Username</label>
                        <p class="font-medium text-cyan-800 text-lg">${escapeHtml(data.user_username)}</p>
                    </div>
                    <div><label class="block text-xs text-gray-500">Nama Lengkap</label><p class="font-medium">${escapeHtml(data.user_name)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jenis Pengaju</label><span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">${escapeHtml(data.user_jenis)}</span></div>
                    <div><label class="block text-xs text-gray-500">Email</label><p class="font-medium">${escapeHtml(data.user_email)}</p></div>
                    <div><label class="block text-xs text-gray-500">No. Telepon</label><p class="font-medium">${escapeHtml(data.user_telepon)}</p></div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-tools mr-2 text-primary-600"></i>Informasi Alat</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Kode Alat</label><p class="font-medium">${escapeHtml(data.alat_kode)}</p></div>
                    <div><label class="block text-xs text-gray-500">Nama Alat</label><p class="font-medium">${escapeHtml(data.alat_nama)}</p></div>
                    <div><label class="block text-xs text-gray-500">Merk</label><p class="font-medium">${escapeHtml(data.alat_merk)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jumlah Dipinjam</label><p class="font-medium">${data.jumlah} ${data.alat_satuan}</p></div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-calendar-alt mr-2 text-primary-600"></i>Jadwal Peminjaman</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Tanggal Mulai</label><p class="font-medium">${escapeHtml(data.tanggal_mulai)} (${escapeHtml(data.jam_mulai)} WIB)</p></div>
                    <div><label class="block text-xs text-gray-500">Tanggal Selesai</label><p class="font-medium">${escapeHtml(data.tanggal_selesai)} (${escapeHtml(data.jam_selesai)} WIB)</p></div>
                    <div class="col-span-2"><label class="block text-xs text-gray-500">Keperluan</label><p class="text-sm">${escapeHtml(data.keperluan)}</p></div>
                    ${data.keterangan !== '-' ? `<div class="col-span-2"><label class="block text-xs text-gray-500">Keterangan</label><p class="text-sm">${escapeHtml(data.keterangan)}</p></div>` : ''}
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="font-semibold text-gray-800 mb-3">Status Peminjaman</h5>
                    <span class="px-3 py-1.5 bg-${config.bg}-100 text-${config.bg}-800 text-sm font-semibold rounded-full inline-flex items-center">
                        <i class="fas fa-${config.icon} mr-2 text-xs"></i>
                        ${config.text}
                    </span>
                    ${data.status === 'ditolak' && data.alasan_penolakan !== '-' ? `<div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg"><label class="block text-xs font-semibold text-red-800 mb-1">Alasan Penolakan</label><p class="text-sm text-red-700">${escapeHtml(data.alasan_penolakan)}</p></div>` : ''}
                    ${data.status === 'dibatalkan' && data.alasan_pembatalan !== '-' ? `<div class="mt-4 p-3 bg-orange-50 border border-orange-200 rounded-lg"><label class="block text-xs font-semibold text-orange-800 mb-1">Alasan Pembatalan</label><p class="text-sm text-orange-700">${escapeHtml(data.alasan_pembatalan)}</p></div>` : ''}
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="font-semibold text-gray-800 mb-3">Informasi Pengajuan</h5>
                    <div><label class="block text-xs text-gray-500 mb-1">Diajukan pada</label><p class="text-sm">${escapeHtml(data.created_at)}</p></div>
                    ${data.catatan_admin !== '-' ? `<div class="mt-3"><label class="block text-xs text-gray-500 mb-1">Catatan Admin</label><p class="text-sm bg-white p-2 rounded border">${escapeHtml(data.catatan_admin)}</p></div>` : ''}
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('detailContent').innerHTML = html;
    document.getElementById('detailModal').classList.remove('hidden');
    document.getElementById('detailModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
    document.getElementById('detailModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Search input
document.getElementById('search-input')?.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#table-body tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Enter key untuk filter
document.getElementById('filter-nama-alat')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') applyFilters();
});
document.getElementById('filter-nama-peminjam')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') applyFilters();
});
document.getElementById('filter-username')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') applyFilters();
});

// Tutup modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDetailModal();
        closeRejectModal();
        closeStartBorrowModal();
        closeReturnModal();
    }
});

// Tutup modal klik di luar
document.getElementById('detailModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeDetailModal();
});
document.getElementById('rejectModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});
document.getElementById('startBorrowModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeStartBorrowModal();
});
document.getElementById('returnModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeReturnModal();
});
</script>

<style>
    .animate-spin {
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endsection