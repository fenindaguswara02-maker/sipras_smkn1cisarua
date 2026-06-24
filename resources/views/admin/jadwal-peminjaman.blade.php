@extends('layouts.admin')

@section('title', 'Jadwal Peminjaman')
@section('page-title', 'Jadwal Peminjaman')

@section('content')
<!-- Modal Detail Ruangan -->
<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Detail Peminjaman Ruangan</h3>
                        <p class="text-sm text-gray-600">Informasi lengkap peminjaman ruangan</p>
                    </div>
                </div>
                <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]" id="modalContent">
            <div class="text-center py-8">
                <div class="loading-spinner mx-auto"></div>
                <p class="mt-4 text-gray-600">Memuat data...</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Edit Ruangan -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-yellow-50 to-orange-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-yellow-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-edit text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Edit Peminjaman Ruangan</h3>
                        <p class="text-sm text-gray-600">Ubah data peminjaman ruangan</p>
                    </div>
                </div>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]" id="editModalContent">
            <div class="text-center py-8">
                <div class="loading-spinner mx-auto"></div>
                <p class="mt-4 text-gray-600">Memuat data...</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
            <button onclick="closeEditModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Batal
            </button>
            <button onclick="submitEditForm()" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </div>
</div>

<!-- Modal Hapus Ruangan -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-red-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-trash-alt text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Konfirmasi Hapus</h3>
                        <p class="text-sm text-gray-600">Hapus data peminjaman ruangan</p>
                    </div>
                </div>
                <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <p class="text-gray-700">Apakah Anda yakin ingin menghapus peminjaman berikut?</p>
            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                <p class="font-medium text-gray-900" id="deleteAcaraName">-</p>
                <p class="text-sm text-gray-500 mt-1" id="deleteInfo">ID: -</p>
            </div>
            <p class="text-sm text-red-600 mt-3 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Tindakan ini tidak dapat dibatalkan!
            </p>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
            <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Batal
            </button>
            <button onclick="confirmDeleteAction()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                <i class="fas fa-trash-alt mr-2"></i> Hapus
            </button>
        </div>
    </div>
</div>

<!-- Modal Detail Alat -->
<div id="detailAlatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-teal-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-tools text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Detail Peminjaman Alat</h3>
                        <p class="text-sm text-gray-600">Informasi lengkap peminjaman alat</p>
                    </div>
                </div>
                <button onclick="closeDetailAlatModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]" id="modalAlatContent">
            <div class="text-center py-8">
                <div class="loading-spinner mx-auto"></div>
                <p class="mt-4 text-gray-600">Memuat data...</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
            <button onclick="closeDetailAlatModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Edit Alat -->
<div id="editAlatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-yellow-50 to-orange-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-yellow-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-edit text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Edit Peminjaman Alat</h3>
                        <p class="text-sm text-gray-600">Ubah data peminjaman alat</p>
                    </div>
                </div>
                <button onclick="closeEditAlatModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]" id="editAlatModalContent">
            <div class="text-center py-8">
                <div class="loading-spinner mx-auto"></div>
                <p class="mt-4 text-gray-600">Memuat data...</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
            <button onclick="closeEditAlatModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Batal
            </button>
            <button onclick="submitEditAlatForm()" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </div>
</div>

<!-- Modal Hapus Alat -->
<div id="deleteAlatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-red-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-trash-alt text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Konfirmasi Hapus</h3>
                        <p class="text-sm text-gray-600">Hapus data peminjaman alat</p>
                    </div>
                </div>
                <button onclick="closeDeleteAlatModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <p class="text-gray-700">Apakah Anda yakin ingin menghapus peminjaman alat berikut?</p>
            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                <p class="font-medium text-gray-900" id="deleteAlatName">-</p>
                <p class="text-sm text-gray-500 mt-1" id="deleteAlatInfo">ID: -</p>
            </div>
            <p class="text-sm text-red-600 mt-3 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Tindakan ini tidak dapat dibatalkan!
            </p>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
            <button onclick="closeDeleteAlatModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Batal
            </button>
            <button onclick="confirmDeleteAlatAction()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                <i class="fas fa-trash-alt mr-2"></i> Hapus
            </button>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="space-y-6">
    <!-- Tab Navigation -->
    <div class="bg-white rounded-lg shadow">
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px">
                <button onclick="switchTab('ruangan')" id="tabRuanganBtn" class="tab-button active px-6 py-3 text-sm font-medium border-b-2 border-blue-500 text-blue-600 hover:text-blue-800 transition-colors">
                    <i class="fas fa-door-open mr-2"></i> Peminjaman Ruangan
                </button>
                <button onclick="switchTab('alat')" id="tabAlatBtn" class="tab-button px-6 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors">
                    <i class="fas fa-tools mr-2"></i> Peminjaman Alat
                </button>
            </nav>
        </div>
    </div>

    <!-- Tab Peminjaman Ruangan -->
    <div id="tabRuangan" class="tab-content active">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Jadwal Peminjaman Ruangan</h1>
                <p class="text-gray-600">Kelola jadwal dan status peminjaman ruangan</p>
            </div>
        </div>

        <!-- Filter Section Ruangan -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form method="GET" action="{{ route('admin.jadwal-peminjaman') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Acara, peminjam, ruangan..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Semua</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ruangan</label>
                    <select name="ruangan_id" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option value="all" {{ request('ruangan_id') == 'all' || !request('ruangan_id') ? 'selected' : '' }}>Semua</option>
                        @foreach($ruanganOptions ?? [] as $ruangan)
                            <option value="{{ $ruangan->id }}" {{ request('ruangan_id') == $ruangan->id ? 'selected' : '' }}>
                                {{ $ruangan->kode_ruangan }} - {{ $ruangan->nama_ruangan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg h-10">
                        Filter
                    </button>
                    <a href="{{ route('admin.jadwal-peminjaman') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg h-10 flex items-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Statistics Ruangan -->
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-600">Total</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ $overallStats['total_ruangan'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-door-open text-blue-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-600">Disetujui</h3>
                        <p class="text-2xl font-bold text-green-600">{{ $overallStats['disetujui_ruangan'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-600">Menunggu</h3>
                        <p class="text-2xl font-bold text-yellow-600">{{ $overallStats['menunggu_ruangan'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-600">Ditolak</h3>
                        <p class="text-2xl font-bold text-red-600">{{ $overallStats['ditolak_ruangan'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-red-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-600">Selesai</h3>
                        <p class="text-2xl font-bold text-purple-600">{{ $overallStats['selesai_ruangan'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-flag-checkered text-purple-600"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-gray-500">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-600">Dibatalkan</h3>
                        <p class="text-2xl font-bold text-gray-600">{{ $overallStats['dibatalkan_ruangan'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-ban text-gray-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table Ruangan -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Jadwal Ruangan</h3>
                    <span class="text-sm text-gray-500">
                        @if(isset($peminjamanRuangan) && $peminjamanRuangan->total() > 0)
                            {{ $peminjamanRuangan->firstItem() }}-{{ $peminjamanRuangan->lastItem() }} dari {{ $peminjamanRuangan->total() }}
                        @endif
                    </span>
                </div>
            </div>

            @if(isset($peminjamanRuangan) && $peminjamanRuangan->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acara</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ruangan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peminjam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal & Jam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Real-time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($peminjamanRuangan as $item)
                            @php
                                $statusRealTimeFromDb = $item->status_real_time;
                                $statusPeminjaman = $item->status;
                                $isRejectedOrCancelled = ($statusPeminjaman == 'ditolak' || $statusPeminjaman == 'dibatalkan');
                                $statusRealTimeLabels = [
                                    'akan_datang' => 'Akan Datang',
                                    'berlangsung' => 'Berlangsung',
                                    'selesai' => 'Selesai',
                                    'dibatalkan' => 'Dibatalkan',
                                    'menunggu' => 'Menunggu',
                                    'ditolak' => 'Ditolak'
                                ];
                                $statusRealTimeColors = [
                                    'akan_datang' => 'purple',
                                    'berlangsung' => 'orange',
                                    'selesai' => 'blue',
                                    'dibatalkan' => 'gray',
                                    'menunggu' => 'yellow',
                                    'ditolak' => 'red'
                                ];
                                $statusRealTimeIcons = [
                                    'akan_datang' => 'hourglass-start',
                                    'berlangsung' => 'play-circle',
                                    'selesai' => 'flag-checkered',
                                    'dibatalkan' => 'ban',
                                    'menunggu' => 'clock',
                                    'ditolak' => 'times-circle'
                                ];
                                
                                if ($isRejectedOrCancelled) {
                                    $statusRealTimeLabel = '-';
                                    $statusRealTimeColor = 'gray';
                                    $statusRealTimeIcon = 'minus-circle';
                                } else {
                                    $statusRealTimeLabel = $statusRealTimeLabels[$statusRealTimeFromDb] ?? 'Menunggu';
                                    $statusRealTimeColor = $statusRealTimeColors[$statusRealTimeFromDb] ?? 'gray';
                                    $statusRealTimeIcon = $statusRealTimeIcons[$statusRealTimeFromDb] ?? 'clock';
                                }
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors" data-id="{{ $item->id }}"
                                data-detail="{{ json_encode([
                                    'id' => $item->id,
                                    'acara' => $item->acara,
                                    'keterangan' => $item->keterangan,
                                    'catatan' => $item->catatan ?? '',
                                    'ruangan_id' => $item->ruangan_id,
                                    'kode_ruangan' => $item->ruangan->kode_ruangan ?? '-',
                                    'nama_ruangan' => $item->ruangan->nama_ruangan ?? '-',
                                    'lokasi_ruangan' => $item->ruangan->lokasi ?? '-',
                                    'kapasitas' => $item->ruangan->kapasitas ?? '-',
                                    'fasilitas' => $item->ruangan->fasilitas ?? '-',
                                    'nama_pengaju' => $item->nama_pengaju ?? $item->user->name ?? '-',
                                    'nis_nip' => $item->nis_nip ?? $item->user->nis_nip ?? '-',
                                    'jenis_pengaju' => $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? '-',
                                    'jurusan' => $item->jurusan ?? $item->user->jurusan ?? '-',
                                    'kelas' => $item->kelas ?? $item->user->kelas ?? '-',
                                    'email' => $item->email ?? $item->user->email ?? '-',
                                    'telepon' => $item->no_telepon ?? $item->user->no_telepon ?? '-',
                                    'hari' => $item->hari,
                                    'tanggal' => $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') : '-',
                                    'jam_mulai' => $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '-',
                                    'jam_selesai' => $item->jam_selesai ? substr($item->jam_selesai, 0, 5) : '-',
                                    'jumlah_peserta' => $item->jumlah_peserta ?? '0',
                                    'status' => $item->status,
                                    'status_real_time' => $statusRealTimeFromDb,
                                    'status_real_time_label' => $statusRealTimeLabel,
                                    'status_real_time_color' => $statusRealTimeColor,
                                    'status_real_time_icon' => $statusRealTimeIcon,
                                    'is_rejected_or_cancelled' => $isRejectedOrCancelled,
                                    'alasan_penolakan' => $item->alasan_penolakan,
                                    'lampiran_surat' => $item->lampiran_surat,
                                    'created_at' => \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d F Y H:i'),
                                    'updated_at' => \Carbon\Carbon::parse($item->updated_at)->translatedFormat('l, d F Y H:i'),
                                    'user_foto' => $item->user && $item->user->foto ? asset('storage/' . $item->user->foto) : null
                                ]) }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $loop->iteration + ($peminjamanRuangan->currentPage() - 1) * $peminjamanRuangan->perPage() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="font-mono text-sm font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded">
                                            <i class="fas fa-user-circle mr-1 text-blue-500"></i>
                                            {{ $item->user->username ?? $item->username ?? '-' }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ Str::limit($item->acara, 30) }}</div>
                                    @if($item->keterangan)
                                        <div class="text-sm text-gray-500">{{ Str::limit($item->keterangan, 20) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <i class="fas fa-door-open mr-1 text-gray-400"></i>
                                        {{ $item->ruangan->kode_ruangan ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $item->ruangan->nama_ruangan ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($item->user && $item->user->foto)
                                            <img src="{{ asset('storage/' . $item->user->foto) }}" 
                                                 class="h-8 w-8 rounded-full mr-3 object-cover" 
                                                 alt="{{ $item->nama_pengaju ?? $item->user->name }}">
                                        @else
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-gray-400"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $item->nama_pengaju ?? $item->user->name ?? '-' }}</div>
                                            <div class="text-sm text-gray-500">{{ $item->nis_nip ?? $item->user->nis_nip ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <i class="fas fa-calendar-alt mr-1 text-gray-400"></i>
                                        {{ $item->tanggal ? date('d/m/Y', strtotime($item->tanggal)) : '-' }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        <i class="fas fa-clock mr-1 text-gray-400"></i>
                                        @if($item->jam_mulai && $item->jam_selesai)
                                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}
                                        @else
                                            -
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'disetujui' => 'bg-green-100 text-green-800',
                                            'menunggu' => 'bg-yellow-100 text-yellow-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                            'selesai' => 'bg-blue-100 text-blue-800',
                                            'dibatalkan' => 'bg-gray-100 text-gray-800',
                                        ];
                                        $statusLabels = [
                                            'disetujui' => 'Disetujui',
                                            'menunggu' => 'Menunggu',
                                            'ditolak' => 'Ditolak',
                                            'selesai' => 'Selesai',
                                            'dibatalkan' => 'Dibatalkan',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusLabels[$item->status] ?? $item->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($isRejectedOrCancelled)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-400 flex items-center space-x-1 w-fit">
                                            <i class="fas fa-minus-circle mr-1"></i>
                                            <span>-</span>
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ $statusRealTimeColor }}-100 text-{{ $statusRealTimeColor }}-800 flex items-center space-x-1 w-fit">
                                            <i class="fas fa-{{ $statusRealTimeIcon }} mr-1"></i>
                                            <span>{{ $statusRealTimeLabel }}</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex space-x-2">
                                        <button onclick="showDetail({{ $item->id }})" 
                                                class="text-blue-600 hover:text-blue-900 px-2 py-1 rounded hover:bg-blue-50 transition-colors"
                                                title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="showEditModal({{ $item->id }})" 
                                                class="text-yellow-600 hover:text-yellow-900 px-2 py-1 rounded hover:bg-yellow-50 transition-colors"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="showDeleteModal({{ $item->id }}, '{{ addslashes($item->acara) }}')" 
                                                class="text-red-600 hover:text-red-900 px-2 py-1 rounded hover:bg-red-50 transition-colors"
                                                title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($peminjamanRuangan->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $peminjamanRuangan->appends(request()->query())->links() }}
                </div>
                @endif
            @else
                <div class="text-center py-12">
                    <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">Tidak ada data jadwal peminjaman ruangan</p>
                    @if(request()->hasAny(['status', 'ruangan_id', 'search']))
                        <p class="text-sm text-gray-400 mt-2">
                            Coba <a href="{{ route('admin.jadwal-peminjaman') }}" class="text-blue-600 hover:text-blue-800">reset filter</a>
                        </p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Tab Peminjaman Alat -->
    <div id="tabAlat" class="tab-content">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Jadwal Peminjaman Alat</h1>
                <p class="text-gray-600">Kelola jadwal dan status peminjaman alat</p>
            </div>
        </div>

        <!-- Filter Section Alat -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form method="GET" action="{{ route('admin.jadwal-peminjaman') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="hidden" name="tab" value="alat">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                    <input type="text" name="search_alat" value="{{ request('search_alat') }}" 
                           placeholder="Kegiatan, peminjam, alat..."
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status_alat" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500 focus:border-green-500">
                        <option value="all" {{ request('status_alat') == 'all' || !request('status_alat') ? 'selected' : '' }}>Semua Status</option>
                        <option value="menunggu" {{ request('status_alat') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ request('status_alat') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status_alat') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="selesai" {{ request('status_alat') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status_alat') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alat</label>
                    <select name="alat_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500 focus:border-green-500">
                        <option value="all" {{ request('alat_id') == 'all' || !request('alat_id') ? 'selected' : '' }}>Semua Alat</option>
                        @foreach($alatOptions ?? [] as $alat)
                            <option value="{{ $alat->id }}" {{ request('alat_id') == $alat->id ? 'selected' : '' }}>
                                {{ $alat->kode_alat }} - {{ $alat->nama_alat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-search mr-2"></i> Filter
                    </button>
                    <a href="{{ route('admin.jadwal-peminjaman') }}?tab=alat" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-undo mr-2"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Statistics Alat -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-xl shadow-sm border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Total</p>
                        <p class="text-2xl font-bold text-blue-800 mt-1">{{ $alatStats['total_alat'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-tools text-blue-700"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-xl shadow-sm border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-green-700 uppercase tracking-wide">Disetujui</p>
                        <p class="text-2xl font-bold text-green-800 mt-1">{{ $alatStats['disetujui_alat'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-700"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-4 rounded-xl shadow-sm border border-yellow-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-yellow-700 uppercase tracking-wide">Menunggu</p>
                        <p class="text-2xl font-bold text-yellow-800 mt-1">{{ $alatStats['menunggu_alat'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-700"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-red-50 to-red-100 p-4 rounded-xl shadow-sm border border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-red-700 uppercase tracking-wide">Ditolak</p>
                        <p class="text-2xl font-bold text-red-800 mt-1">{{ $alatStats['ditolak_alat'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-red-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-times-circle text-red-700"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-xl shadow-sm border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-purple-700 uppercase tracking-wide">Selesai</p>
                        <p class="text-2xl font-bold text-purple-800 mt-1">{{ $alatStats['selesai_alat'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-flag-checkered text-purple-700"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-4 rounded-xl shadow-sm border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Dibatalkan</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $alatStats['dibatalkan_alat'] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-ban text-gray-700"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table Alat -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-list-alt text-green-600 mr-2"></i>
                        Daftar Jadwal Alat
                    </h3>
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                        @if(isset($peminjamanAlat) && $peminjamanAlat->total() > 0)
                            {{ $peminjamanAlat->firstItem() }}-{{ $peminjamanAlat->lastItem() }} dari {{ $peminjamanAlat->total() }}
                        @endif
                    </span>
                </div>
            </div>

            @if(isset($peminjamanAlat) && $peminjamanAlat->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Username</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kegiatan</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Alat</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Peminjam</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Pinjam</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Kembali</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($peminjamanAlat as $index => $item)
                            <tr class="hover:bg-green-50 transition-colors duration-150" data-alat-id="{{ $item->id }}"
                                data-alat-detail="{{ json_encode([
                                    'id' => $item->id,
                                    'kegiatan' => $item->keperluan,
                                    'keterangan' => $item->keterangan,
                                    'catatan' => $item->catatan_admin ?? '',
                                    'alat_id' => $item->alat_id,
                                    'kode_alat' => $item->alat->kode_alat ?? '-',
                                    'nama_alat' => $item->alat->nama_alat ?? '-',
                                    'spesifikasi' => $item->alat->spesifikasi ?? '-',
                                    'kondisi' => $item->alat->kondisi ?? '-',
                                    'nama_pengaju' => $item->nama_pengaju ?? $item->user->name ?? '-',
                                    'nis_nip' => $item->nis_nip ?? $item->user->nis_nip ?? '-',
                                    'jenis_pengaju' => $item->jenis_pengaju ?? $item->user->jenis_pengaju ?? '-',
                                    'jurusan' => $item->jurusan ?? $item->user->jurusan ?? '-',
                                    'kelas' => $item->kelas ?? $item->user->kelas ?? '-',
                                    'email' => $item->email ?? $item->user->email ?? '-',
                                    'telepon' => $item->no_telepon ?? $item->user->no_telepon ?? '-',
                                    'tanggal_mulai' => $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('l, d F Y') : '-',
                                    'tanggal_selesai' => $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('l, d F Y') : '-',
                                    'jumlah' => $item->jumlah,
                                    'status' => $item->status,
                                    'alasan_penolakan' => $item->alasan_penolakan,
                                    'user_id' => $item->user_id,
                                    'user_name' => $item->user->name ?? '',
                                    'username' => $item->user->username ?? '',
                                    'created_at' => \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d F Y H:i'),
                                    'updated_at' => \Carbon\Carbon::parse($item->updated_at)->translatedFormat('l, d F Y H:i'),
                                    'user_foto' => $item->user && $item->user->foto ? asset('storage/' . $item->user->foto) : null
                                ]) }}">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">
                                    {{ $loop->iteration + ($peminjamanAlat->currentPage() - 1) * $peminjamanAlat->perPage() }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center shadow-sm">
                                            <i class="fas fa-user text-white text-xs"></i>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-800">{{ $item->user->username ?? $item->username ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ Str::limit($item->keperluan, 35) }}</div>
                                    @if($item->keterangan)
                                        <div class="text-xs text-gray-500 mt-1">{{ Str::limit($item->keterangan, 25) }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-microchip text-green-500 text-sm"></i>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $item->alat->kode_alat ?? '-' }}</div>
                                            <div class="text-xs text-gray-500">{{ $item->alat->nama_alat ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        @if($item->user && $item->user->foto)
                                            <img src="{{ asset('storage/' . $item->user->foto) }}" 
                                                 class="h-8 w-8 rounded-full mr-2 object-cover border border-gray-200" 
                                                 alt="{{ $item->nama_pengaju ?? $item->user->name }}">
                                        @else
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center mr-2">
                                                <i class="fas fa-user text-gray-400 text-sm"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $item->nama_pengaju ?? $item->user->name ?? '-' }}</div>
                                            <div class="text-xs text-gray-500">{{ $item->nis_nip ?? $item->user->nis_nip ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar-alt text-green-500 text-xs"></i>
                                        <span class="text-sm text-gray-700">{{ $item->tanggal_mulai ? date('d/m/Y', strtotime($item->tanggal_mulai)) : '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar-check text-orange-500 text-xs"></i>
                                        <span class="text-sm text-gray-700">{{ $item->tanggal_selesai ? date('d/m/Y', strtotime($item->tanggal_selesai)) : '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-boxes mr-1 text-xs"></i>
                                        {{ $item->jumlah }} Unit
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @php
                                        $statusColorsAlat = [
                                            'menunggu' => 'bg-yellow-100 text-yellow-800',
                                            'disetujui' => 'bg-green-100 text-green-800',
                                            'ditolak' => 'bg-red-100 text-red-800',
                                            'selesai' => 'bg-blue-100 text-blue-800',
                                            'dibatalkan' => 'bg-gray-100 text-gray-800',
                                        ];
                                        $statusLabelsAlat = [
                                            'menunggu' => 'Menunggu',
                                            'disetujui' => 'Disetujui',
                                            'ditolak' => 'Ditolak',
                                            'selesai' => 'Selesai',
                                            'dibatalkan' => 'Dibatalkan',
                                        ];
                                        $statusIconsAlat = [
                                            'menunggu' => 'clock',
                                            'disetujui' => 'check-circle',
                                            'ditolak' => 'times-circle',
                                            'selesai' => 'flag-checkered',
                                            'dibatalkan' => 'ban',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColorsAlat[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        <i class="fas fa-{{ $statusIconsAlat[$item->status] ?? 'info-circle' }} mr-1 text-xs"></i>
                                        {{ $statusLabelsAlat[$item->status] ?? $item->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                    <div class="flex items-center justify-center space-x-1">
                                        <button onclick="showDetailAlat({{ $item->id }})" 
                                                class="text-blue-600 hover:text-white hover:bg-blue-600 px-2 py-1 rounded transition-all duration-200"
                                                title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="showEditAlatModal({{ $item->id }})" 
                                                class="text-yellow-600 hover:text-white hover:bg-yellow-600 px-2 py-1 rounded transition-all duration-200"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="showDeleteAlatModal({{ $item->id }}, '{{ addslashes($item->keperluan) }}')" 
                                                class="text-red-600 hover:text-white hover:bg-red-600 px-2 py-1 rounded transition-all duration-200"
                                                title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($peminjamanAlat->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $peminjamanAlat->appends(request()->query())->links() }}
                </div>
                @endif
            @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tools text-4xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-lg">Tidak ada data jadwal peminjaman alat</p>
                    @if(request()->hasAny(['status_alat', 'alat_id', 'search_alat']))
                        <p class="text-sm text-gray-400 mt-2">
                            Coba <a href="{{ route('admin.jadwal-peminjaman') }}?tab=alat" class="text-green-600 hover:text-green-800 font-medium">reset filter</a>
                        </p>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Animations */
@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.modal-animate { 
    animation: modalFadeIn 0.3s ease-out; 
}

.loading-spinner {
    border: 3px solid rgba(0,0,0,0.1);
    border-radius: 50%;
    border-top: 3px solid #10b981;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
}

/* Tab styling */
.tab-content { display: none; }
.tab-content.active { display: block; }

/* Status colors */
.bg-purple-100 { background-color: #f3e8ff; }
.text-purple-800 { color: #6b21a5; }
.bg-orange-100 { background-color: #ffedd5; }
.text-orange-800 { color: #9a3412; }
.bg-blue-100 { background-color: #dbeafe; }
.text-blue-800 { color: #1e40af; }
.bg-yellow-100 { background-color: #fef3c7; }
.text-yellow-800 { color: #92400e; }
.bg-red-100 { background-color: #fee2e2; }
.text-red-800 { color: #991b1b; }
.bg-gray-100 { background-color: #f3f4f6; }
.text-gray-800 { color: #1f2937; }

/* Table hover effect */
.hover\:bg-green-50:hover {
    background-color: #f0fdf4;
}

/* Scrollbar styling */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .overflow-x-auto {
        -webkit-overflow-scrolling: touch;
    }
    table {
        min-width: 1000px;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const csrfToken = '{{ csrf_token() }}';
let currentDeleteId = null;
let currentEditId = null;
let currentDeleteAlatId = null;
let currentEditAlatId = null;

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

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam === 'alat') {
        switchTab('alat');
    }
});

// ==================== FUNGSI DETAIL RUANGAN ====================
function showDetail(id) {
    const row = document.querySelector(`tr[data-id="${id}"]`);
    if (!row) {
        Swal.fire({ icon: 'error', title: 'Error!', text: 'Data tidak ditemukan untuk ID: ' + id });
        return;
    }
    try {
        const detailData = JSON.parse(row.getAttribute('data-detail'));
        const html = generateDetailHtml(detailData);
        document.getElementById('modalContent').innerHTML = html;
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex', 'modal-animate');
        document.body.style.overflow = 'hidden';
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('modalContent').innerHTML = `<div class="text-center py-12"><i class="fas fa-exclamation-triangle text-5xl text-red-400"></i><p class="text-gray-600 mt-4">Gagal memuat data detail</p></div>`;
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function generateDetailHtml(data) {
    const statusColors = { 'menunggu': 'yellow', 'disetujui': 'green', 'ditolak': 'red', 'dibatalkan': 'gray', 'selesai': 'blue' };
    const statusColor = statusColors[data.status] || 'gray';
    const isRejectedOrCancelled = (data.status === 'ditolak' || data.status === 'dibatalkan');
    const displayStatusRealTime = isRejectedOrCancelled ? '-' : data.status_real_time_label;
    const displayStatusRealTimeColor = isRejectedOrCancelled ? 'gray' : data.status_real_time_color;
    const displayStatusRealTimeIcon = isRejectedOrCancelled ? 'minus-circle' : data.status_real_time_icon;
    
    function capitalize(str) { if (!str) return '-'; return str.charAt(0).toUpperCase() + str.slice(1); }
    function showValue(value) { return value && value !== '' && value !== '-' ? value : '<span class="text-gray-400 italic">Tidak ada</span>'; }
    
    return `
        <div class="space-y-6">
            <div class="text-center border-b pb-4 mb-4">
                <div class="mb-2"><span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">ID: #${data.id}</span></div>
                <h4 class="text-xl font-bold text-gray-900">${escapeHtml(data.acara)}</h4>
                <p class="text-gray-600">${escapeHtml(data.kode_ruangan)} - ${escapeHtml(data.nama_ruangan)}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-user-circle mr-2 text-blue-600"></i>Informasi Pengaju</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Nama Lengkap</label><p class="font-medium">${escapeHtml(data.nama_pengaju)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jenis Pengaju</label><span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">${capitalize(data.jenis_pengaju)}</span></div>
                    <div><label class="block text-xs text-gray-500">NIS/NIP</label><p class="font-medium">${escapeHtml(data.nis_nip)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jurusan</label><p class="font-medium">${escapeHtml(data.jurusan)}</p></div>
                    ${data.kelas && data.kelas !== '-' ? `<div><label class="block text-xs text-gray-500">Kelas</label><p class="font-medium">${escapeHtml(data.kelas)}</p></div>` : ''}
                    <div><label class="block text-xs text-gray-500">Email</label><p class="font-medium">${escapeHtml(data.email)}</p></div>
                    <div><label class="block text-xs text-gray-500">No. Telepon</label><p class="font-medium">${escapeHtml(data.telepon)}</p></div>
                </div>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-door-open mr-2 text-blue-600"></i>Informasi Ruangan</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Kode Ruangan</label><p class="font-medium">${escapeHtml(data.kode_ruangan)}</p></div>
                    <div><label class="block text-xs text-gray-500">Nama Ruangan</label><p class="font-medium">${escapeHtml(data.nama_ruangan)}</p></div>
                    <div><label class="block text-xs text-gray-500">Lokasi</label><p class="font-medium"><i class="fas fa-map-marker-alt text-blue-500 mr-1"></i>${showValue(data.lokasi_ruangan)}</p></div>
                    <div><label class="block text-xs text-gray-500">Kapasitas</label><p class="font-medium">${escapeHtml(data.kapasitas)} orang</p></div>
                </div>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Jadwal Acara</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Hari</label><p class="font-medium">${escapeHtml(data.hari)}</p></div>
                    <div><label class="block text-xs text-gray-500">Tanggal</label><p class="font-medium">${escapeHtml(data.tanggal)}</p></div>
                    <div><label class="block text-xs text-gray-500">Waktu</label><p class="font-medium">${escapeHtml(data.jam_mulai)} - ${escapeHtml(data.jam_selesai)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jumlah Peserta</label><p class="font-medium">${escapeHtml(data.jumlah_peserta)} orang</p></div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-info-circle mr-2 text-blue-600"></i>Status Peminjaman</h5>
                    <div class="mb-4"><label class="block text-xs text-gray-500 mb-1">Status Administrasi</label><span class="px-3 py-1.5 bg-${statusColor}-100 text-${statusColor}-800 text-sm font-semibold rounded-full">${capitalize(data.status)}</span></div>
                    <div class="mt-4 pt-4 border-t border-gray-200"><label class="block text-xs text-gray-500 mb-2">Status Real-time</label><span class="px-3 py-1.5 bg-${displayStatusRealTimeColor}-100 text-${displayStatusRealTimeColor}-800 text-sm font-semibold rounded-full"><i class="fas fa-${displayStatusRealTimeIcon} mr-1"></i>${displayStatusRealTime}</span></div>
                    ${data.status === 'ditolak' && data.alasan_penolakan ? `<div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg"><label class="text-xs font-semibold text-red-800">Alasan Penolakan</label><p class="font-medium text-red-700">${escapeHtml(data.alasan_penolakan)}</p></div>` : ''}
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-paperclip mr-2 text-blue-600"></i>Lampiran & Keterangan</h5>
                    ${data.lampiran_surat ? `<div class="mb-4"><a href="/admin/peminjaman-ruangan/download-surat/${data.id}" class="inline-flex items-center px-3 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors"><i class="fas fa-download mr-2"></i> Download Surat</a></div>` : ''}
                    ${data.keterangan ? `<div><label class="block text-xs text-gray-500">Keterangan</label><p class="font-medium bg-white p-3 rounded border">${escapeHtml(data.keterangan)}</p></div>` : ''}
                </div>
            </div>
            <div class="bg-gradient-to-r from-teal-50 to-cyan-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-sticky-note mr-2 text-teal-600"></i> Catatan Internal</h5>
                ${data.catatan && data.catatan.trim() !== '' ? `<div class="bg-white p-4 rounded-lg border border-teal-200"><p class="text-gray-700 whitespace-pre-wrap font-mono text-sm">${escapeHtml(data.catatan)}</p><div class="mt-3 text-right"><span class="text-xs text-gray-400"><i class="fas fa-lock mr-1"></i> Catatan internal</span></div></div>` : `<div class="bg-white p-4 rounded-lg border border-gray-200 text-center"><p class="text-gray-500">Belum ada catatan</p><p class="text-xs text-gray-400 mt-1">Catatan akan muncul jika ditambahkan</p></div>`}
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-clock mr-2 text-blue-600"></i>Informasi Pengajuan</h5>
                <div class="mt-4 pt-4 border-t"><label class="block text-xs text-gray-500">Diajukan pada</label><p class="font-medium">${escapeHtml(data.created_at)}</p></div>
            </div>
        </div>
    `;
}

// ==================== FUNGSI EDIT RUANGAN ====================
function showEditModal(id) {
    currentEditId = id;
    const modal = document.getElementById('editModal');
    const content = document.getElementById('editModalContent');
    content.innerHTML = `<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>`;
    modal.classList.remove('hidden');
    modal.classList.add('flex', 'modal-animate');
    document.body.style.overflow = 'hidden';
    
    fetch(`/admin/peminjaman-ruangan/${id}/edit-data`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) { renderEditForm(data.data, data.ruanganOptions); }
        else { content.innerHTML = `<div class="text-center py-8 text-red-500">Gagal memuat data: ${data.message}</div>`; }
    })
    .catch(error => { content.innerHTML = `<div class="text-center py-8 text-red-500">Terjadi kesalahan: ${error.message}</div>`; });
}

function renderEditForm(data, ruanganOptions) {
    const statusRealtimeOptions = [
        { value: 'akan_datang', label: 'Akan Datang' },
        { value: 'berlangsung', label: 'Berlangsung' },
        { value: 'selesai', label: 'Selesai' }
    ];
    const currentStatusRealtime = data.status_real_time || 'menunggu';
    const isRejectedOrCancelled = (data.status === 'ditolak' || data.status === 'dibatalkan');
    
    const ruanganOptionsArray = ruanganOptions || [];
    let ruanganSelectHtml = '<select name="ruangan_id" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>';
    ruanganSelectHtml += '<option value="">Pilih Ruangan</option>';
    for (let i = 0; i < ruanganOptionsArray.length; i++) {
        const ruangan = ruanganOptionsArray[i];
        const selected = (ruangan.id == data.ruangan_id) ? 'selected' : '';
        ruanganSelectHtml += `<option value="${ruangan.id}" ${selected}>${escapeHtml(ruangan.kode_ruangan)} - ${escapeHtml(ruangan.nama_ruangan)}</option>`;
    }
    ruanganSelectHtml += '</select>';
    
    let statusRealtimeHtml = '';
    if (isRejectedOrCancelled) {
        statusRealtimeHtml = `<div class="bg-gray-100 rounded-lg px-3 py-2 text-gray-500"><i class="fas fa-info-circle mr-1"></i> Status real-time tidak tersedia karena peminjaman ${data.status === 'ditolak' ? 'ditolak' : 'dibatalkan'}</div><input type="hidden" name="status_real_time" value="">`;
    } else {
        let optionsHtml = '';
        for (let i = 0; i < statusRealtimeOptions.length; i++) {
            const opt = statusRealtimeOptions[i];
            const selected = (opt.value == currentStatusRealtime) ? 'selected' : '';
            optionsHtml += `<option value="${opt.value}" ${selected}>${opt.label}</option>`;
        }
        statusRealtimeHtml = `<select name="status_real_time" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500">${optionsHtml}</select><p class="text-xs text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i> Status real-time dapat diubah kapan saja secara manual</p>`;
    }
    
    const html = `
        <form id="editForm" onsubmit="event.preventDefault(); submitEditForm();">
            <input type="hidden" name="_token" value="${csrfToken}">
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="id" value="${data.id}">
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Acara / Kegiatan <span class="text-red-500">*</span></label><input type="text" name="acara" value="${escapeHtml(data.acara)}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Ruangan <span class="text-red-500">*</span></label>${ruanganSelectHtml}</div>
                <div class="grid grid-cols-2 gap-4"><div><label class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-red-500">*</span></label><input type="date" name="tanggal" value="${data.tanggal || ''}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required></div><div><label class="block text-sm font-medium text-gray-700 mb-1">Hari <span class="text-red-500">*</span></label><input type="text" name="hari" value="${escapeHtml(data.hari)}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required></div></div>
                <div class="grid grid-cols-2 gap-4"><div><label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai <span class="text-red-500">*</span></label><input type="time" name="jam_mulai" value="${data.jam_mulai || ''}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required></div><div><label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai <span class="text-red-500">*</span></label><input type="time" name="jam_selesai" value="${data.jam_selesai || ''}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required></div></div>
                <div class="grid grid-cols-2 gap-4"><div><label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Peserta</label><input type="number" name="jumlah_peserta" value="${data.jumlah_peserta || 0}" class="w-full border border-gray-300 rounded-lg px-3 py-2" min="1"></div><div><label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label><select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 status-select" required><option value="menunggu" ${data.status == 'menunggu' ? 'selected' : ''}>Menunggu</option><option value="disetujui" ${data.status == 'disetujui' ? 'selected' : ''}>Disetujui</option><option value="ditolak" ${data.status == 'ditolak' ? 'selected' : ''}>Ditolak</option><option value="dibatalkan" ${data.status == 'dibatalkan' ? 'selected' : ''}>Dibatalkan</option><option value="selesai" ${data.status == 'selesai' ? 'selected' : ''}>Selesai</option></select></div></div>
                <div class="border-t border-gray-200 pt-4 mt-2" id="statusRealtimeContainer"><label class="block text-sm font-medium text-gray-700 mb-2"><i class="fas fa-clock text-teal-600 mr-1"></i> Status Real-Time</label>${statusRealtimeHtml}</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label><textarea name="keterangan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2">${escapeHtml(data.keterangan || '')}</textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1"><i class="fas fa-sticky-note mr-1 text-teal-600"></i> Catatan Internal</label><textarea name="catatan" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 font-mono text-sm">${escapeHtml(data.catatan || '')}</textarea><p class="text-xs text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i> Catatan internal untuk peminjaman ini</p></div>
                <div id="alasanPenolakanContainer" style="display: ${data.status == 'ditolak' ? 'block' : 'none'};"><label class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan</label><textarea name="alasan_penolakan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2">${escapeHtml(data.alasan_penolakan || '')}</textarea></div>
            </div>
        </form>
    `;
    document.getElementById('editModalContent').innerHTML = html;
    
    const statusSelect = document.querySelector('#editModalContent select[name="status"]');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            const alasanContainer = document.getElementById('alasanPenolakanContainer');
            if (alasanContainer) alasanContainer.style.display = this.value === 'ditolak' ? 'block' : 'none';
            const statusRealtimeContainer = document.getElementById('statusRealtimeContainer');
            if (statusRealtimeContainer) {
                if (this.value === 'ditolak' || this.value === 'dibatalkan') {
                    statusRealtimeContainer.innerHTML = `<label class="block text-sm font-medium text-gray-700 mb-2"><i class="fas fa-clock text-teal-600 mr-1"></i> Status Real-Time</label><div class="bg-gray-100 rounded-lg px-3 py-2 text-gray-500"><i class="fas fa-info-circle mr-1"></i> Status real-time tidak tersedia karena peminjaman ${this.value === 'ditolak' ? 'ditolak' : 'dibatalkan'}</div><input type="hidden" name="status_real_time" value="">`;
                } else {
                    statusRealtimeContainer.innerHTML = `<label class="block text-sm font-medium text-gray-700 mb-2"><i class="fas fa-clock text-teal-600 mr-1"></i> Status Real-Time</label><select name="status_real_time" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-teal-500 focus:border-teal-500"><option value="akan_datang">Akan Datang</option><option value="berlangsung">Berlangsung</option><option value="selesai">Selesai</option></select><p class="text-xs text-gray-500 mt-1"><i class="fas fa-info-circle mr-1"></i> Status real-time dapat diubah kapan saja secara manual</p>`;
                }
            }
        });
    }
}

function submitEditForm() {
    const form = document.getElementById('editForm');
    if (!form) { Swal.fire({ icon: 'error', title: 'Error!', text: 'Form edit tidak ditemukan.' }); return; }
    const formData = new FormData(form);
    const id = formData.get('id');
    Swal.fire({ title: 'Menyimpan...', text: 'Mohon tunggu', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
    fetch(`/admin/peminjaman-ruangan/${id}`, { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken }, body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) { Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data peminjaman berhasil diperbarui', showConfirmButton: false, timer: 1500 }).then(() => { closeEditModal(); location.reload(); }); }
        else { Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message || 'Terjadi kesalahan saat menyimpan data' }); }
    })
    .catch(error => { Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Terjadi kesalahan pada server: ' + error.message }); });
}

// ==================== FUNGSI HAPUS RUANGAN ====================
function showDeleteModal(id, acaraName) {
    currentDeleteId = id;
    document.getElementById('deleteAcaraName').textContent = acaraName;
    document.getElementById('deleteInfo').textContent = 'ID: #' + id;
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex', 'modal-animate');
    document.body.style.overflow = 'hidden';
}

function confirmDeleteAction() {
    if (!currentDeleteId) return;
    Swal.fire({ title: 'Menghapus...', text: 'Mohon tunggu', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
    fetch(`/admin/peminjaman-ruangan/api/${currentDeleteId}`, { method: 'DELETE', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json', 'Accept': 'application/json' } })
    .then(response => response.json())
    .then(data => {
        if (data.success) { Swal.fire({ icon: 'success', title: 'Terhapus!', text: 'Data peminjaman berhasil dihapus', showConfirmButton: false, timer: 1500 }).then(() => { closeDeleteModal(); location.reload(); }); }
        else { Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message || 'Terjadi kesalahan saat menghapus data' }); }
    })
    .catch(error => { Swal.fire({ icon: 'error', title: 'Gagal!', text: error.message || 'Terjadi kesalahan pada server' }); });
}

// ==================== FUNGSI DETAIL ALAT ====================
function showDetailAlat(id) {
    const row = document.querySelector(`tr[data-alat-id="${id}"]`);
    if (!row) {
        Swal.fire({ icon: 'error', title: 'Error!', text: 'Data tidak ditemukan untuk ID: ' + id });
        return;
    }
    try {
        const detailData = JSON.parse(row.getAttribute('data-alat-detail'));
        const html = generateDetailAlatHtml(detailData);
        document.getElementById('modalAlatContent').innerHTML = html;
        const modal = document.getElementById('detailAlatModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex', 'modal-animate');
        document.body.style.overflow = 'hidden';
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('modalAlatContent').innerHTML = `<div class="text-center py-12"><i class="fas fa-exclamation-triangle text-5xl text-red-400"></i><p class="text-gray-600 mt-4">Gagal memuat data detail</p></div>`;
        const modal = document.getElementById('detailAlatModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function generateDetailAlatHtml(data) {
    const statusColors = { 'menunggu': 'yellow', 'disetujui': 'green', 'ditolak': 'red', 'dibatalkan': 'gray', 'selesai': 'blue' };
    const statusColor = statusColors[data.status] || 'gray';
    
    function capitalize(str) { if (!str) return '-'; return str.charAt(0).toUpperCase() + str.slice(1); }
    function showValue(value) { return value && value !== '' && value !== '-' ? value : '<span class="text-gray-400 italic">Tidak ada</span>'; }
    
    return `
        <div class="space-y-6">
            <div class="text-center border-b pb-4 mb-4">
                <div class="mb-2"><span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">ID: #${data.id}</span></div>
                <h4 class="text-xl font-bold text-gray-900">${escapeHtml(data.kegiatan)}</h4>
                <p class="text-gray-600">${escapeHtml(data.kode_alat)} - ${escapeHtml(data.nama_alat)}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-user-circle mr-2 text-green-600"></i>Informasi Pengaju</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Nama Lengkap</label><p class="font-medium">${escapeHtml(data.nama_pengaju)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jenis Pengaju</label><span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">${capitalize(data.jenis_pengaju)}</span></div>
                    <div><label class="block text-xs text-gray-500">NIS/NIP</label><p class="font-medium">${escapeHtml(data.nis_nip)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jurusan</label><p class="font-medium">${escapeHtml(data.jurusan)}</p></div>
                    ${data.kelas && data.kelas !== '-' ? `<div><label class="block text-xs text-gray-500">Kelas</label><p class="font-medium">${escapeHtml(data.kelas)}</p></div>` : ''}
                    <div><label class="block text-xs text-gray-500">Email</label><p class="font-medium">${escapeHtml(data.email)}</p></div>
                    <div><label class="block text-xs text-gray-500">No. Telepon</label><p class="font-medium">${escapeHtml(data.telepon)}</p></div>
                </div>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-tools mr-2 text-green-600"></i>Informasi Alat</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Kode Alat</label><p class="font-medium">${escapeHtml(data.kode_alat)}</p></div>
                    <div><label class="block text-xs text-gray-500">Nama Alat</label><p class="font-medium">${escapeHtml(data.nama_alat)}</p></div>
                    <div><label class="block text-xs text-gray-500">Spesifikasi</label><p class="font-medium">${showValue(data.spesifikasi)}</p></div>
                    <div><label class="block text-xs text-gray-500">Kondisi</label><p class="font-medium">${showValue(data.kondisi)}</p></div>
                </div>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-calendar-alt mr-2 text-green-600"></i>Jadwal Peminjaman</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-xs text-gray-500">Tanggal Pinjam</label><p class="font-medium">${escapeHtml(data.tanggal_mulai)}</p></div>
                    <div><label class="block text-xs text-gray-500">Tanggal Kembali</label><p class="font-medium">${escapeHtml(data.tanggal_selesai)}</p></div>
                    <div><label class="block text-xs text-gray-500">Jumlah</label><p class="font-medium">${escapeHtml(data.jumlah)} Unit</p></div>
                </div>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-info-circle mr-2 text-green-600"></i>Status Peminjaman</h5>
                <div><label class="block text-xs text-gray-500 mb-1">Status</label><span class="px-3 py-1.5 bg-${statusColor}-100 text-${statusColor}-800 text-sm font-semibold rounded-full">${capitalize(data.status)}</span></div>
                ${data.status === 'ditolak' && data.alasan_penolakan ? `<div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg"><label class="text-xs font-semibold text-red-800">Alasan Penolakan</label><p class="font-medium text-red-700">${escapeHtml(data.alasan_penolakan)}</p></div>` : ''}
            </div>
            <div class="bg-gradient-to-r from-teal-50 to-cyan-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3 flex items-center"><i class="fas fa-sticky-note mr-2 text-teal-600"></i> Catatan Internal</h5>
                ${data.catatan && data.catatan.trim() !== '' ? `<div class="bg-white p-4 rounded-lg border border-teal-200"><p class="text-gray-700 whitespace-pre-wrap font-mono text-sm">${escapeHtml(data.catatan)}</p><div class="mt-3 text-right"><span class="text-xs text-gray-400"><i class="fas fa-lock mr-1"></i> Catatan internal</span></div></div>` : `<div class="bg-white p-4 rounded-lg border border-gray-200 text-center"><p class="text-gray-500">Belum ada catatan</p><p class="text-xs text-gray-400 mt-1">Catatan akan muncul jika ditambahkan</p></div>`}
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h5 class="font-semibold text-gray-800 mb-3"><i class="fas fa-clock mr-2 text-green-600"></i>Informasi Pengajuan</h5>
                <div><label class="block text-xs text-gray-500">Diajukan pada</label><p class="font-medium">${escapeHtml(data.created_at)}</p></div>
            </div>
        </div>
    `;
}

// ==================== FUNGSI EDIT ALAT ====================
function showEditAlatModal(id) {
    currentEditAlatId = id;
    const modal = document.getElementById('editAlatModal');
    const content = document.getElementById('editAlatModalContent');
    
    content.innerHTML = `<div class="text-center py-8">
        <div class="loading-spinner mx-auto"></div>
        <p class="mt-4 text-gray-600">Memuat data peminjaman alat...</p>
    </div>`;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex', 'modal-animate');
    document.body.style.overflow = 'hidden';
    
    fetch(`/admin/peminjaman-alat/${id}/edit-data`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(response => {
        if (response.success) {
            renderEditAlatForm(response.data, response.alatOptions);
        } else {
            content.innerHTML = `<div class="text-center py-8 text-red-500">
                <i class="fas fa-exclamation-triangle text-4xl mb-3"></i>
                <p>Gagal memuat data: ${response.message}</p>
                <button onclick="closeEditAlatModal()" class="mt-4 px-4 py-2 bg-gray-500 text-white rounded-lg">Tutup</button>
            </div>`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        content.innerHTML = `<div class="text-center py-8 text-red-500">
            <i class="fas fa-exclamation-triangle text-4xl mb-3"></i>
            <p>Terjadi kesalahan: ${error.message}</p>
            <button onclick="closeEditAlatModal()" class="mt-4 px-4 py-2 bg-gray-500 text-white rounded-lg">Tutup</button>
        </div>`;
    });
}

function renderEditAlatForm(data, alatOptions) {
    const alatOptionsArray = alatOptions || [];
    const selectedAlatId = data.alat_id;
    
    // Format tanggal untuk input date (YYYY-MM-DD)
    let tanggalMulai = data.tanggal_mulai || '';
    let tanggalSelesai = data.tanggal_selesai || '';
    
    // Jika masih kosong, coba dari data lain
    if (!tanggalMulai && data.tanggal_pinjam) {
        tanggalMulai = data.tanggal_pinjam;
    }
    if (!tanggalSelesai && data.tanggal_kembali) {
        tanggalSelesai = data.tanggal_kembali;
    }
    
    // Ambil user_id dari data
    const userId = data.user_id || '';
    const userName = data.user_name || data.username || 'Peminjam tidak diketahui';
    
    let alatSelectHtml = '<select name="alat_id" id="alat_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-yellow-500 focus:border-yellow-500" required>';
    alatSelectHtml += '<option value="">-- Pilih Alat --</option>';
    
    if (alatOptionsArray.length === 0) {
        alatSelectHtml += '<option value="" disabled class="text-red-500">⚠️ Belum ada data alat</option>';
    } else {
        for (let i = 0; i < alatOptionsArray.length; i++) {
            const alat = alatOptionsArray[i];
            const selected = (alat.id == selectedAlatId) ? 'selected' : '';
            alatSelectHtml += `<option value="${alat.id}" ${selected}>${escapeHtml(alat.kode_alat)} - ${escapeHtml(alat.nama_alat)}</option>`;
        }
    }
    alatSelectHtml += '</select>';
    
    let selectedAlatInfo = '';
    if (selectedAlatId && data.nama_alat) {
        selectedAlatInfo = `<div class="mt-2 text-sm text-green-600 bg-green-50 p-2 rounded">
            <i class="fas fa-check-circle mr-1"></i> 
            Alat saat ini: <strong>${escapeHtml(data.nama_alat)}</strong>
        </div>`;
    }
    
    const html = `
        <form id="editAlatForm" onsubmit="event.preventDefault(); submitEditAlatForm();">
            <input type="hidden" name="_token" value="${csrfToken}">
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="id" value="${data.id}">
            <input type="hidden" name="user_id" value="${userId}">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Peminjam <span class="text-red-500">*</span>
                    </label>
                    <div class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-gray-100">
                        <i class="fas fa-user mr-2 text-gray-500"></i>
                        ${escapeHtml(userName)} ${userId ? `(ID: ${userId})` : ''}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i> 
                        Peminjam tidak dapat diubah dari sini untuk menjaga integritas data
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kegiatan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="keperluan" value="${escapeHtml(data.keperluan || data.kegiatan || '')}" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-yellow-500 focus:border-yellow-500" 
                           placeholder="Masukkan nama kegiatan" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Alat <span class="text-red-500">*</span>
                    </label>
                    ${alatSelectHtml}
                    ${selectedAlatInfo}
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i> 
                        Pilih alat yang akan dipinjam
                    </p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Pinjam <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_mulai" value="${tanggalMulai}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-yellow-500 focus:border-yellow-500" 
                               required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Kembali <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai" value="${tanggalSelesai}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-yellow-500 focus:border-yellow-500" 
                               required>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Jumlah <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="jumlah" value="${data.jumlah || 1}" 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-yellow-500 focus:border-yellow-500" 
                               min="1" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="statusAlatSelect" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="menunggu" ${data.status == 'menunggu' ? 'selected' : ''}>Menunggu</option>
                            <option value="disetujui" ${data.status == 'disetujui' ? 'selected' : ''}>Disetujui</option>
                            <option value="ditolak" ${data.status == 'ditolak' ? 'selected' : ''}>Ditolak</option>
                            <option value="dibatalkan" ${data.status == 'dibatalkan' ? 'selected' : ''}>Dibatalkan</option>
                            <option value="selesai" ${data.status == 'selesai' ? 'selected' : ''}>Selesai</option>
                        </select>
                    </div>
                </div>
                
                <div id="alasanPenolakanAlatContainer" style="display: ${data.status == 'ditolak' ? 'block' : 'none'};">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Alasan Penolakan <span class="text-red-500" id="alasanPenolakanRequired" style="display: ${data.status == 'ditolak' ? 'inline' : 'none'};">*</span>
                    </label>
                    <textarea name="alasan_penolakan" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" 
                              placeholder="Masukkan alasan penolakan...">${escapeHtml(data.alasan_penolakan || '')}</textarea>
                    <p class="text-xs text-red-500 mt-1" id="alasanPenolakanWarning" style="display: none;">
                        <i class="fas fa-exclamation-triangle mr-1"></i> 
                        Alasan penolakan wajib diisi jika status ditolak
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Keterangan
                    </label>
                    <textarea name="keterangan" rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-yellow-500 focus:border-yellow-500" 
                              placeholder="Keterangan tambahan...">${escapeHtml(data.keterangan || '')}</textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-sticky-note mr-1 text-teal-600"></i> Catatan Internal
                    </label>
                    <textarea name="catatan_admin" rows="4" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 font-mono text-sm focus:ring-teal-500 focus:border-teal-500" 
                              placeholder="Catatan internal untuk admin...">${escapeHtml(data.catatan_admin || data.catatan || '')}</textarea>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i> Catatan internal hanya terlihat oleh admin
                    </p>
                </div>
            </div>
        </form>
    `;
    
    document.getElementById('editAlatModalContent').innerHTML = html;
    
    const statusSelect = document.getElementById('statusAlatSelect');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            const alasanContainer = document.getElementById('alasanPenolakanAlatContainer');
            const requiredSpan = document.getElementById('alasanPenolakanRequired');
            if (alasanContainer) {
                const isDitolak = this.value === 'ditolak';
                alasanContainer.style.display = isDitolak ? 'block' : 'none';
                if (requiredSpan) {
                    requiredSpan.style.display = isDitolak ? 'inline' : 'none';
                }
            }
        });
    }
}

function submitEditAlatForm() {
    const form = document.getElementById('editAlatForm');
    if (!form) { 
        Swal.fire({ icon: 'error', title: 'Error!', text: 'Form edit tidak ditemukan.' }); 
        return; 
    }
    
    // Validasi tambahan sebelum submit
    const keperluan = form.querySelector('[name="keperluan"]');
    if (keperluan && !keperluan.value.trim()) {
        Swal.fire({ icon: 'error', title: 'Validasi Gagal!', text: 'Kegiatan harus diisi.' });
        return;
    }
    
    const alatId = form.querySelector('[name="alat_id"]');
    if (alatId && !alatId.value) {
        Swal.fire({ icon: 'error', title: 'Validasi Gagal!', text: 'Alat harus dipilih.' });
        return;
    }
    
    const tanggalMulai = form.querySelector('[name="tanggal_mulai"]');
    const tanggalSelesai = form.querySelector('[name="tanggal_selesai"]');
    
    if (!tanggalMulai || !tanggalMulai.value) {
        Swal.fire({ icon: 'error', title: 'Validasi Gagal!', text: 'Tanggal pinjam harus diisi.' });
        return;
    }
    
    if (!tanggalSelesai || !tanggalSelesai.value) {
        Swal.fire({ icon: 'error', title: 'Validasi Gagal!', text: 'Tanggal kembali harus diisi.' });
        return;
    }
    
    if (new Date(tanggalMulai.value) > new Date(tanggalSelesai.value)) {
        Swal.fire({ icon: 'error', title: 'Validasi Gagal!', text: 'Tanggal pinjam tidak boleh lebih besar dari tanggal kembali.' });
        return;
    }
    
    const jumlah = form.querySelector('[name="jumlah"]');
    if (jumlah && (!jumlah.value || parseInt(jumlah.value) < 1)) {
        Swal.fire({ icon: 'error', title: 'Validasi Gagal!', text: 'Jumlah minimal 1.' });
        return;
    }
    
    // Validasi alasan penolakan jika status ditolak
    const statusSelect = form.querySelector('[name="status"]');
    const alasanPenolakan = form.querySelector('[name="alasan_penolakan"]');
    
    if (statusSelect && statusSelect.value === 'ditolak') {
        if (!alasanPenolakan || !alasanPenolakan.value.trim()) {
            Swal.fire({ icon: 'error', title: 'Validasi Gagal!', text: 'Alasan penolakan harus diisi ketika status ditolak.' });
            return;
        }
    }
    
    const formData = new FormData(form);
    const id = formData.get('id');
    
    Swal.fire({ 
        title: 'Menyimpan...', 
        text: 'Mohon tunggu', 
        allowOutsideClick: false, 
        didOpen: () => Swal.showLoading() 
    });
    
    fetch(`/admin/peminjaman-alat/${id}`, { 
        method: 'POST', 
        headers: { 
            'X-Requested-With': 'XMLHttpRequest', 
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }, 
        body: formData 
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.message || JSON.stringify(data.errors || {}));
        }
        return data;
    })
    .then(data => {
        if (data.success) { 
            Swal.fire({ 
                icon: 'success', 
                title: 'Berhasil!', 
                text: 'Data peminjaman alat berhasil diperbarui', 
                showConfirmButton: false, 
                timer: 1500 
            }).then(() => { 
                closeEditAlatModal(); 
                location.reload(); 
            }); 
        } else { 
            let errorMessage = data.message || 'Terjadi kesalahan saat menyimpan data';
            if (data.errors) {
                const errorList = Object.values(data.errors).flat().join('\n');
                errorMessage = `${errorMessage}\n\nDetail:\n${errorList}`;
            }
            Swal.fire({ 
                icon: 'error', 
                title: 'Gagal!', 
                text: errorMessage,
                confirmButtonText: 'OK'
            }); 
        }
    })
    .catch(error => { 
        console.error('Error:', error);
        Swal.fire({ 
            icon: 'error', 
            title: 'Gagal!', 
            text: 'Terjadi kesalahan pada server: ' + error.message 
        }); 
    });
}

// ==================== FUNGSI HAPUS ALAT ====================
function showDeleteAlatModal(id, kegiatanName) {
    currentDeleteAlatId = id;
    document.getElementById('deleteAlatName').textContent = kegiatanName;
    document.getElementById('deleteAlatInfo').textContent = 'ID: #' + id;
    const modal = document.getElementById('deleteAlatModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex', 'modal-animate');
    document.body.style.overflow = 'hidden';
}

function confirmDeleteAlatAction() {
    if (!currentDeleteAlatId) return;
    Swal.fire({ title: 'Menghapus...', text: 'Mohon tunggu', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
    fetch(`/admin/peminjaman-alat/api/${currentDeleteAlatId}`, { method: 'DELETE', headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json', 'Accept': 'application/json' } })
    .then(response => response.json())
    .then(data => {
        if (data.success) { Swal.fire({ icon: 'success', title: 'Terhapus!', text: 'Data peminjaman alat berhasil dihapus', showConfirmButton: false, timer: 1500 }).then(() => { closeDeleteAlatModal(); location.reload(); }); }
        else { Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message || 'Terjadi kesalahan saat menghapus data' }); }
    })
    .catch(error => { Swal.fire({ icon: 'error', title: 'Gagal!', text: error.message || 'Terjadi kesalahan pada server' }); });
}

// ==================== FUNGSI TUTUP MODAL ====================
function closeDetailModal() {
    const modal = document.getElementById('detailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex', 'modal-animate');
    document.getElementById('modalContent').innerHTML = `<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>`;
    document.body.style.overflow = 'auto';
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex', 'modal-animate');
    document.getElementById('editModalContent').innerHTML = `<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>`;
    document.body.style.overflow = 'auto';
    currentEditId = null;
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex', 'modal-animate');
    document.body.style.overflow = 'auto';
    currentDeleteId = null;
}

function closeDetailAlatModal() {
    const modal = document.getElementById('detailAlatModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex', 'modal-animate');
    document.getElementById('modalAlatContent').innerHTML = `<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>`;
    document.body.style.overflow = 'auto';
}

function closeEditAlatModal() {
    const modal = document.getElementById('editAlatModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex', 'modal-animate');
    document.getElementById('editAlatModalContent').innerHTML = `<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>`;
    document.body.style.overflow = 'auto';
    currentEditAlatId = null;
}

function closeDeleteAlatModal() {
    const modal = document.getElementById('deleteAlatModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex', 'modal-animate');
    document.body.style.overflow = 'auto';
    currentDeleteAlatId = null;
}

function escapeHtml(text) { 
    if (!text) return ''; 
    const div = document.createElement('div'); 
    div.textContent = text; 
    return div.innerHTML; 
}

// Event Listeners
document.addEventListener('keydown', (e) => { 
    if (e.key === 'Escape') { 
        closeDetailModal(); 
        closeEditModal(); 
        closeDeleteModal(); 
        closeDetailAlatModal(); 
        closeEditAlatModal(); 
        closeDeleteAlatModal(); 
    } 
});

window.addEventListener('click', (e) => { 
    const detailModal = document.getElementById('detailModal'); 
    const editModal = document.getElementById('editModal'); 
    const deleteModal = document.getElementById('deleteModal');
    const detailAlatModal = document.getElementById('detailAlatModal');
    const editAlatModal = document.getElementById('editAlatModal');
    const deleteAlatModal = document.getElementById('deleteAlatModal');
    
    if (detailModal && e.target === detailModal) closeDetailModal(); 
    if (editModal && e.target === editModal) closeEditModal(); 
    if (deleteModal && e.target === deleteModal) closeDeleteModal();
    if (detailAlatModal && e.target === detailAlatModal) closeDetailAlatModal();
    if (editAlatModal && e.target === editAlatModal) closeEditAlatModal();
    if (deleteAlatModal && e.target === deleteAlatModal) closeDeleteAlatModal();
});
</script>
@endpush