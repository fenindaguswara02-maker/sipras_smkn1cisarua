@extends('layouts.admin')

@section('title', 'Kelola Alat')
@section('page-title', 'Kelola Alat')

@section('content')
<!-- Modal Tambah/Edit Alat -->
<div id="alatModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-tools text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800" id="modalTitle">Tambah Alat</h3>
                        <p class="text-sm text-gray-600" id="modalSubtitle">Tambah data alat baru</p>
                    </div>
                </div>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <form id="alatForm" enctype="multipart/form-data" class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
            @csrf
            <input type="hidden" id="alat_id" name="id">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Alat <span class="text-red-500">*</span></label>
                    <input type="text" id="kode_alat" name="kode_alat" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Contoh: AL-001">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Alat <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_alat" name="nama_alat" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Contoh: Proyektor LCD">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select id="kategori" name="kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Kategori</option>
                        <option value="elektronik">📱 Elektronik</option>
                        <option value="audio">🎵 Audio</option>
                        <option value="furniture">🪑 Furniture</option>
                        <option value="perlengkapan">📦 Perlengkapan</option>
                        <option value="komputer">💻 Komputer</option>
                        <option value="olahraga">⚽ Olahraga</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Merk</label>
                    <input type="text" id="merk" name="merk"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                           placeholder="Contoh: Epson, Sony, LG">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tersedia</label>
                    <input type="number" id="jumlah_tersedia" name="jumlah_tersedia" min="0" readonly
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 cursor-not-allowed"
                           placeholder="Otomatis">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                    <select id="satuan" name="satuan" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="unit">Unit</option>
                        <option value="set">Set</option>
                        <option value="buah">Buah</option>
                        <option value="lembar">Lembar</option>
                        <option value="rol">Rol</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                    <select id="kondisi" name="kondisi" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="baik">✅ Baik</option>
                        <option value="rusak_ringan">⚠️ Rusak Ringan</option>
                        <option value="rusak_berat">❌ Rusak Berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="tersedia">🟢 Tersedia</option>
                        <option value="dipinjam">🟡 Dipinjam</option>
                        <option value="maintenance">🔧 Maintenance</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Penyimpanan</label>
                <input type="text" id="lokasi" name="lokasi"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                       placeholder="Contoh: Gudang Lt.1, Rak A-1">
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi</label>
                <textarea id="spesifikasi" name="spesifikasi" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500"
                          placeholder="Contoh: Resolusi 1080p, HDMI, USB"></textarea>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Alat</label>
                <div class="mt-1 flex items-center space-x-4">
                    <div id="gambarPreview" class="hidden">
                        <img id="previewImg" src="" alt="Preview" class="h-20 w-20 object-cover rounded-lg border">
                    </div>
                    <input type="file" id="gambar" name="gambar" accept="image/*"
                           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, JPEG. Maksimal 2MB</p>
            </div>
            
            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Alat -->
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
                        <p class="text-sm text-gray-600">Hapus data alat</p>
                    </div>
                </div>
                <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <p class="text-gray-700">Apakah Anda yakin ingin menghapus alat berikut?</p>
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
            <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Batal
            </button>
            <button onclick="confirmDelete()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                <i class="fas fa-trash-alt mr-2"></i> Hapus
            </button>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Alat</h1>
            <p class="text-gray-600">Kelola data inventaris alat dan perlengkapan</p>
        </div>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center space-x-2 shadow-md hover:shadow-lg">
            <i class="fas fa-plus"></i>
            <span>Tambah Alat</span>
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Alat</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] ?? $alat->total() }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-tools text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Tersedia</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['tersedia'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Dipinjam</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['dipinjam'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-hand-holding text-yellow-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Maintenance</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $stats['maintenance'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-wrench text-orange-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Rusak</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['rusak'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" action="{{ route('admin.alat.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nama alat, kode alat, merk..."
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">Semua Kategori</option>
                    <option value="elektronik" {{ request('kategori') == 'elektronik' ? 'selected' : '' }}>Elektronik</option>
                    <option value="audio" {{ request('kategori') == 'audio' ? 'selected' : '' }}>Audio</option>
                    <option value="furniture" {{ request('kategori') == 'furniture' ? 'selected' : '' }}>Furniture</option>
                    <option value="perlengkapan" {{ request('kategori') == 'perlengkapan' ? 'selected' : '' }}>Perlengkapan</option>
                    <option value="komputer" {{ request('kategori') == 'komputer' ? 'selected' : '' }}>Komputer</option>
                    <option value="olahraga" {{ request('kategori') == 'olahraga' ? 'selected' : '' }}>Olahraga</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i> Filter
                </button>
                <a href="{{ route('admin.alat.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition-colors flex items-center">
                    <i class="fas fa-redo mr-2"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Daftar Alat</h3>
                <span class="text-sm text-gray-500">
                    @if($alat->total() > 0)
                        {{ $alat->firstItem() }}-{{ $alat->lastItem() }} dari {{ $alat->total() }} alat
                    @endif
                </span>
            </div>
        </div>

        @if($alat->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Alat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kondisi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($alat as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $index + 1 + ($alat->currentPage() - 1) * $alat->perPage() }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded">
                                {{ $item->kode_alat }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                                         class="h-8 w-8 rounded-full object-cover mr-3" 
                                         alt="{{ $item->nama_alat }}">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                        <i class="fas fa-tools text-gray-400 text-sm"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ $item->nama_alat }}</div>
                                    @if($item->merk)
                                        <div class="text-xs text-gray-500">Merk: {{ $item->merk }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $kategoriLabels = [
                                    'elektronik' => '📱 Elektronik',
                                    'audio' => '🎵 Audio',
                                    'furniture' => '🪑 Furniture',
                                    'perlengkapan' => '📦 Perlengkapan',
                                    'komputer' => '💻 Komputer',
                                    'olahraga' => '⚽ Olahraga',
                                ];
                            @endphp
                            <span class="text-sm text-gray-700">
                                {{ $kategoriLabels[$item->kategori] ?? $item->kategori ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-1">
                                <span class="text-sm font-semibold text-green-600">{{ $item->jumlah_tersedia ?? $item->jumlah }}</span>
                                <span class="text-sm text-gray-400">/</span>
                                <span class="text-sm text-gray-600">{{ $item->jumlah }}</span>
                                <span class="text-xs text-gray-500 ml-1">{{ $item->satuan }}</span>
                            </div>
                            @if(($item->jumlah_tersedia ?? $item->jumlah) == 0)
                                <span class="text-xs text-red-500 block">Habis</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $kondisiColors = [
                                    'baik' => 'bg-green-100 text-green-800',
                                    'rusak_ringan' => 'bg-yellow-100 text-yellow-800',
                                    'rusak_berat' => 'bg-red-100 text-red-800',
                                ];
                                $kondisiLabels = [
                                    'baik' => '✅ Baik',
                                    'rusak_ringan' => '⚠️ Rusak Ringan',
                                    'rusak_berat' => '❌ Rusak Berat',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $kondisiColors[$item->kondisi] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $kondisiLabels[$item->kondisi] ?? $item->kondisi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'tersedia' => 'bg-green-100 text-green-800',
                                    'dipinjam' => 'bg-yellow-100 text-yellow-800',
                                    'maintenance' => 'bg-gray-100 text-gray-800',
                                ];
                                $statusLabels = [
                                    'tersedia' => '🟢 Tersedia',
                                    'dipinjam' => '🟡 Dipinjam',
                                    'maintenance' => '🔧 Maintenance',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $statusLabels[$item->status] ?? $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i>
                            {{ $item->lokasi ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex justify-center space-x-2">
                                <button onclick="editAlat({{ $item->id }})" 
                                        class="text-yellow-600 hover:text-yellow-900 px-2 py-1 rounded hover:bg-yellow-50 transition-colors"
                                        title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="showDeleteModal({{ $item->id }}, '{{ addslashes($item->nama_alat) }}', '{{ $item->kode_alat }}')" 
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

        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $alat->appends(request()->query())->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-tools text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Tidak ada data alat</p>
            @if(request()->hasAny(['search', 'kategori', 'status']))
                <p class="text-sm text-gray-400 mt-2">
                    Coba <a href="{{ route('admin.alat.index') }}" class="text-blue-600 hover:text-blue-800">reset filter</a>
                </p>
            @else
                <button onclick="openModal()" class="mt-4 text-blue-600 hover:text-blue-700 text-sm font-medium">
                    <i class="fas fa-plus mr-1"></i> Tambah Alat Baru
                </button>
            @endif
        </div>
        @endif
    </div>
</div>

<script>
// CSRF Token
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
let currentDeleteId = null;

// Buka Modal Tambah
function openModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Alat';
    document.getElementById('modalSubtitle').textContent = 'Tambah data alat baru';
    document.getElementById('alatForm').reset();
    document.getElementById('alat_id').value = '';
    document.getElementById('jumlah_tersedia').value = '';
    document.getElementById('gambarPreview').classList.add('hidden');
    document.getElementById('alatModal').classList.remove('hidden');
    document.getElementById('alatModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

// Tutup Modal
function closeModal() {
    document.getElementById('alatModal').classList.add('hidden');
    document.getElementById('alatModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

// Show Delete Modal
function showDeleteModal(id, nama, kode) {
    currentDeleteId = id;
    document.getElementById('deleteAlatName').innerHTML = `<i class="fas fa-tools mr-2"></i> ${nama} (${kode})`;
    document.getElementById('deleteAlatInfo').textContent = 'ID: #' + id;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

// Close Delete Modal
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
    currentDeleteId = null;
}

// Confirm Delete
function confirmDelete() {
    if (!currentDeleteId) return;
    
    fetch(`/admin/alat/${currentDeleteId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan: ' + error
        });
    });
    
    closeDeleteModal();
}

// Edit Alat
function editAlat(id) {
    fetch(`/admin/alat/get/${id}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const alat = data.data;
            document.getElementById('modalTitle').textContent = 'Edit Alat';
            document.getElementById('modalSubtitle').textContent = 'Ubah data alat yang sudah ada';
            document.getElementById('alat_id').value = alat.id;
            document.getElementById('kode_alat').value = alat.kode_alat;
            document.getElementById('nama_alat').value = alat.nama_alat;
            document.getElementById('kategori').value = alat.kategori || '';
            document.getElementById('merk').value = alat.merk || '';
            document.getElementById('jumlah').value = alat.jumlah;
            document.getElementById('jumlah_tersedia').value = alat.jumlah_tersedia || alat.jumlah;
            document.getElementById('satuan').value = alat.satuan || 'unit';
            document.getElementById('kondisi').value = alat.kondisi;
            document.getElementById('status').value = alat.status;
            document.getElementById('lokasi').value = alat.lokasi || '';
            document.getElementById('spesifikasi').value = alat.spesifikasi || '';
            
            if (alat.gambar) {
                document.getElementById('previewImg').src = alat.gambar_url || '/storage/' + alat.gambar;
                document.getElementById('gambarPreview').classList.remove('hidden');
            } else {
                document.getElementById('gambarPreview').classList.add('hidden');
            }
            
            document.getElementById('alatModal').classList.remove('hidden');
            document.getElementById('alatModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memuat data: ' + error
        });
    });
}

// Preview Gambar
document.getElementById('gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('previewImg').src = event.target.result;
            document.getElementById('gambarPreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Submit Form
document.getElementById('alatForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const id = document.getElementById('alat_id').value;
    const isEdit = id !== '';
    let url = isEdit ? `/admin/alat/${id}` : '/admin/alat';
    
    if (isEdit) {
        formData.append('_method', 'PUT');
    }
    
    Swal.fire({
        title: 'Menyimpan...',
        text: 'Mohon tunggu',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                closeModal();
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan: ' + error
        });
    });
});

// Auto hitung jumlah tersedia
document.getElementById('jumlah').addEventListener('input', function() {
    const jumlah = parseInt(this.value) || 0;
    const jumlahTersedia = document.getElementById('jumlah_tersedia');
    if (!jumlahTersedia.value || jumlahTersedia.value === '') {
        jumlahTersedia.value = jumlah;
    }
});

// Tutup modal klik di luar
document.getElementById('alatModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

// Escape key tutup modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
        closeDeleteModal();
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection