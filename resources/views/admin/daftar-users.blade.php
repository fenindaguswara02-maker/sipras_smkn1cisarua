@extends('layouts.admin')

@section('title', 'Manajemen Akun')
@section('page-title', 'Manajemen Akun')

@section('content')
<!-- Header dengan Tombol Tambah -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-primary-900">Kelola Akun</h1>
        <p class="text-gray-600">Buat dan kelola akun user, pegawai, dan administrator</p>
    </div>
    <button onclick="showAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center space-x-2 transition-all duration-300">
        <i class="fas fa-plus"></i>
        <span>Tambah Akun Baru</span>
    </button>
</div>

<!-- Alert Messages -->
@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-3"></i>
        <span>{{ session('success') }}</span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-green-700">&times;</button>
</div>
@endif

@if(session('error'))
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle mr-3"></i>
        <span>{{ session('error') }}</span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-red-700">&times;</button>
</div>
@endif

@if($errors->any())
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
    <ul class="list-disc list-inside">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Filter dan Search -->
<div class="bg-white p-4 rounded-lg shadow mb-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Cari nama, username atau email..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <select name="role" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Role</option>
            <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
            <option value="pegawai" {{ request('role') == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
        </select>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
            <i class="fas fa-search mr-2"></i>Cari
        </button>
        @if(request()->hasAny(['search', 'role', 'status']))
        <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-semibold flex items-center">
            <i class="fas fa-times mr-2"></i>Reset
        </a>
        @endif
    </form>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Akun</p>
                <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] ?? 0 }}</p>
            </div>
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-blue-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Aktif</p>
                <p class="text-2xl font-bold text-green-600">{{ $stats['active'] ?? 0 }}</p>
            </div>
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-check text-green-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Nonaktif</p>
                <p class="text-2xl font-bold text-red-600">{{ $stats['inactive'] ?? 0 }}</p>
            </div>
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-times text-red-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Admin</p>
                <p class="text-2xl font-bold text-purple-600">{{ $stats['admin'] ?? 0 }}</p>
            </div>
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield text-purple-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-teal-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Pegawai</p>
                <p class="text-2xl font-bold text-teal-600">{{ $stats['pegawai'] ?? 0 }}</p>
            </div>
            <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-tie text-teal-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">User</p>
                <p class="text-2xl font-bold text-orange-600">{{ $stats['user'] ?? 0 }}</p>
            </div>
            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-orange-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Akun -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS/NIP</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Pengaju</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terdaftar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $index => $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-mono text-sm font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded">
                            <i class="fas fa-user-circle mr-1 text-blue-500"></i>
                            {{ $user->username ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 text-white text-sm font-medium
                                {{ $user->role === 'admin' ? 'bg-purple-500' : ($user->role === 'pegawai' ? 'bg-teal-500' : 'bg-orange-500') }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="font-medium text-gray-900">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->nis_nip ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : '' }}
                            {{ $user->role === 'pegawai' ? 'bg-teal-100 text-teal-800' : '' }}
                            {{ $user->role === 'user' ? 'bg-orange-100 text-orange-800' : '' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($user->role === 'user' && $user->jenis_pengaju)
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ ucfirst($user->jenis_pengaju) }}
                        </span>
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="toggleStatus({{ $user->id }}, '{{ $user->status }}')" 
                            class="px-2 py-1 text-xs font-semibold rounded-full transition-colors
                            {{ $user->status === 'active' ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                            {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <button onclick="showDetail({{ $user->id }})" 
                                    class="text-blue-600 hover:text-blue-900 transition-colors" title="Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="showEdit({{ $user->id }})" 
                                    class="text-yellow-600 hover:text-yellow-900 transition-colors" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="confirmDelete({{ $user->id }}, '{{ addslashes($user->username) }}')" 
                                    class="text-red-600 hover:text-red-900 transition-colors" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-users text-4xl text-gray-300 mb-3 block"></i>
                        Tidak ada data akun ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        {{ $users->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- MODAL TAMBAH AKUN -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white px-6 py-4 border-b border-gray-200 rounded-t-xl">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-plus text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Tambah Akun Baru</h3>
                        <p class="text-sm text-gray-500">Lengkapi form di bawah ini</p>
                    </div>
                </div>
                <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <form id="addUserForm" action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="addName" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="John Doe"
                       oninput="autoGenerateUsername()">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="text" name="username" id="addUsername" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                           placeholder="Username akan otomatis terisi">
                    <button type="button" onclick="regenerateUsername()" 
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-blue-600 hover:text-blue-800"
                            title="Generate ulang username">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-1">Username akan otomatis dibuat dari nama lengkap</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="addEmail" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="john@example.com">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIS/NIP</label>
                    <input type="text" name="nis_nip" id="addNisNip"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                           placeholder="NIS/NIP">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-red-500">*</span></label>
                    <input type="text" name="no_telepon" id="addPhone" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                           placeholder="08123456789">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                    <select name="role" id="addRole" onchange="toggleUserFields()" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">Pilih Role</option>
                        <option value="user">User</option>
                        <option value="pegawai">Pegawai</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="addStatus"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
            </div>

            <!-- Field Khusus User -->
            <div id="userFields" style="display: none;" class="space-y-4 border-t pt-4">
                <h4 class="font-semibold text-gray-700 flex items-center">
                    <i class="fas fa-graduation-cap text-blue-600 mr-2"></i>
                    Informasi User
                </h4>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pengaju <span class="text-red-500">*</span></label>
                    <select name="jenis_pengaju" id="addJenisPengaju" onchange="toggleUserDetailFields()"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">- Pilih Jenis Pengaju -</option>
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                        <option value="staf">Staf</option>
                    </select>
                </div>

                <!-- Field untuk Siswa -->
                <div id="siswaFields" style="display: none;" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                        <select name="jurusan" id="addJurusan"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Pilih Jurusan</option>
                            <option value="RPL">RPL (Rekayasa Perangkat Lunak)</option>
                            <option value="MPLB">MPLB (Manajemen Perkantoran)</option>
                            <option value="TKR">TKR (Teknik Kendaraan Ringan)</option>
                            <option value="Perhotelan">Perhotelan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <select name="kelas" id="addKelas"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Pilih Kelas</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>
                </div>
                
                <!-- Info untuk Guru dan Staf -->
                <div id="guruStafInfo" style="display: none;" class="bg-blue-50 rounded-lg p-3">
                    <p class="text-sm text-blue-700 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Untuk Guru dan Staf, Jurusan dan Kelas tidak diperlukan.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="password" name="password" id="addPassword" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 pr-10"
                               placeholder="Minimal 6 karakter">
                        <button type="button" onclick="togglePassword('addPassword', this)" 
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="addPasswordConfirmation" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 pr-10"
                               placeholder="Ulangi password">
                        <button type="button" onclick="togglePassword('addPasswordConfirmation', this)" 
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <button type="button" onclick="closeAddModal()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT AKUN -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white px-6 py-4 border-b border-gray-200 rounded-t-xl">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-yellow-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-edit text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Edit Akun</h3>
                        <p class="text-sm text-gray-500">Ubah data akun pengguna</p>
                    </div>
                </div>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <form id="editUserForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="editId">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="editName" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
                <input type="text" name="username" id="editUsername" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="editEmail" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIS/NIP</label>
                    <input type="text" name="nis_nip" id="editNisNip"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="no_telepon" id="editPhone"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                    <select name="role" id="editRole" onchange="toggleEditUserFields()" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="user">User</option>
                        <option value="pegawai">Pegawai</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="editStatus"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
            </div>

            <!-- Field Khusus User untuk Edit -->
            <div id="editUserFields" style="display: none;" class="space-y-4 border-t pt-4">
                <h4 class="font-semibold text-gray-700 flex items-center">
                    <i class="fas fa-graduation-cap text-blue-600 mr-2"></i>
                    Informasi User
                </h4>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pengaju <span class="text-red-500">*</span></label>
                    <select name="jenis_pengaju" id="editJenisPengaju" onchange="toggleEditSiswaFields()"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">- Pilih Jenis Pengaju -</option>
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                        <option value="staf">Staf</option>
                    </select>
                </div>

                <!-- Field untuk Siswa -->
                <div id="editSiswaFields" style="display: none;" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                        <select name="jurusan" id="editJurusan"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Pilih Jurusan</option>
                            <option value="RPL">RPL (Rekayasa Perangkat Lunak)</option>
                            <option value="MPLB">MPLB (Manajemen Perkantoran)</option>
                            <option value="TKR">TKR (Teknik Kendaraan Ringan)</option>
                            <option value="Perhotelan">Perhotelan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <select name="kelas" id="editKelas"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Pilih Kelas</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>
                </div>
                
                <!-- Info untuk Guru dan Staf -->
                <div id="editGuruStafInfo" style="display: none;" class="bg-blue-50 rounded-lg p-3">
                    <p class="text-sm text-blue-700 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Untuk Guru dan Staf, Jurusan dan Kelas tidak diperlukan.
                    </p>
                </div>
            </div>

            <div class="border-t pt-4">
                <h4 class="font-semibold text-gray-700 mb-3 flex items-center">
                    <i class="fas fa-key text-blue-600 mr-2"></i>
                    Ubah Password (Kosongkan jika tidak ingin mengubah)
                </h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                        <div class="relative">
                            <input type="password" name="password" id="editPassword"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg pr-10"
                                   placeholder="Minimal 6 karakter">
                            <button type="button" onclick="togglePassword('editPassword', this)" 
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="editPasswordConfirmation"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg pr-10"
                                   placeholder="Ulangi password baru">
                            <button type="button" onclick="togglePassword('editPasswordConfirmation', this)" 
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <button type="button" onclick="closeEditModal()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DETAIL AKUN -->
<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white px-6 py-4 border-b border-gray-200 rounded-t-xl bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Detail Akun</h3>
                        <p class="text-sm text-gray-600">Informasi lengkap pengguna</p>
                    </div>
                </div>
                <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <div id="detailContent" class="p-6">
            <div class="text-center py-8">
                <div class="loading-spinner mx-auto"></div>
                <p class="mt-4 text-gray-600">Memuat data...</p>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- MODAL HAPUS AKUN -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-red-100 rounded-t-xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-trash-alt text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
                        <p class="text-sm text-gray-600">Hapus data akun</p>
                    </div>
                </div>
                <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <p class="text-gray-700">Apakah Anda yakin ingin menghapus akun <strong id="deleteUserName" class="text-red-600"></strong>?</p>
            <p class="text-sm text-red-600 mt-3 flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Tindakan ini tidak dapat dibatalkan!
            </p>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3 rounded-b-xl">
            <button onclick="closeDeleteModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Batal
            </button>
            <form id="deleteForm" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    <i class="fas fa-trash-alt mr-2"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.loading-spinner {
    border: 3px solid rgba(0,0,0,0.1);
    border-radius: 50%;
    border-top: 3px solid #3b82f6;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const csrfToken = '{{ csrf_token() }}';

// ==================== FUNGSI GENERATE USERNAME OTOMATIS ====================
function generateUsernameFromName(fullName) {
    if (!fullName) return '';
    
    // Hilangkan spasi berlebih dan ubah ke lowercase
    let name = fullName.trim().toLowerCase();
    
    // Hapus karakter khusus (hanya huruf, angka, dan spasi yang diizinkan)
    name = name.replace(/[^a-z0-9\s]/g, '');
    
    // Pisahkan berdasarkan spasi
    let nameParts = name.split(/\s+/).filter(part => part.length > 0);
    
    let username = '';
    
    if (nameParts.length === 1) {
        // Jika hanya 1 kata: ambil 6 karakter pertama
        username = nameParts[0].substring(0, 6);
    } else if (nameParts.length === 2) {
        // Jika 2 kata: ambil kata pertama (3 karakter) + kata kedua (3 karakter)
        let first = nameParts[0].substring(0, 3);
        let last = nameParts[1].substring(0, 3);
        username = first + last;
    } else {
        // Jika lebih dari 2 kata: ambil kata pertama (2 karakter) + kata terakhir (3 karakter)
        let first = nameParts[0].substring(0, 2);
        let last = nameParts[nameParts.length - 1].substring(0, 3);
        username = first + last;
    }
    
    // Pastikan username minimal 4 karakter
    if (username.length < 4) {
        username = username.padEnd(4, '0');
    }
    
    // Batasi maksimal 12 karakter
    if (username.length > 12) {
        username = username.substring(0, 12);
    }
    
    // Hanya boleh huruf dan angka
    username = username.replace(/[^a-z0-9]/g, '');
    
    return username;
}

function autoGenerateUsername() {
    const nameInput = document.getElementById('addName');
    const usernameInput = document.getElementById('addUsername');
    const fullName = nameInput.value;
    
    if (fullName && (!usernameInput.value || usernameInput.value === '')) {
        let baseUsername = generateUsernameFromName(fullName);
        usernameInput.value = baseUsername;
        usernameInput.classList.add('bg-yellow-50');
        
        // Tambahkan angka random untuk keunikan
        const randomNum = Math.floor(Math.random() * 100);
        usernameInput.value = baseUsername + randomNum;
    }
}

function regenerateUsername() {
    const nameInput = document.getElementById('addName');
    const usernameInput = document.getElementById('addUsername');
    const fullName = nameInput.value;
    
    if (!fullName) {
        Swal.fire('Peringatan!', 'Isi nama lengkap terlebih dahulu', 'warning');
        return;
    }
    
    let baseUsername = generateUsernameFromName(fullName);
    const randomNum = Math.floor(Math.random() * 1000);
    usernameInput.value = baseUsername + randomNum;
    usernameInput.classList.add('bg-yellow-50');
    
    setTimeout(() => {
        usernameInput.classList.remove('bg-yellow-50');
    }, 1000);
}

// ==================== FUNGSI TOGGLE PASSWORD ====================
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// ==================== FUNGSI TOGGLE FIELD ====================
function toggleUserFields() {
    const role = document.getElementById('addRole').value;
    const userFields = document.getElementById('userFields');
    const jenisPengaju = document.getElementById('addJenisPengaju');
    const jurusan = document.getElementById('addJurusan');
    const kelas = document.getElementById('addKelas');
    
    if (role === 'user') {
        userFields.style.display = 'block';
        if (jenisPengaju) jenisPengaju.disabled = false;
        if (jurusan) jurusan.disabled = true;
        if (kelas) kelas.disabled = true;
    } else {
        userFields.style.display = 'none';
        if (jenisPengaju) jenisPengaju.disabled = true;
        if (jurusan) jurusan.disabled = true;
        if (kelas) kelas.disabled = true;
        if (jenisPengaju) jenisPengaju.value = '';
        if (jurusan) jurusan.value = '';
        if (kelas) kelas.value = '';
        document.getElementById('siswaFields').style.display = 'none';
        document.getElementById('guruStafInfo').style.display = 'none';
    }
}

function toggleUserDetailFields() {
    const jenisPengaju = document.getElementById('addJenisPengaju').value;
    const siswaFields = document.getElementById('siswaFields');
    const guruStafInfo = document.getElementById('guruStafInfo');
    const jurusan = document.getElementById('addJurusan');
    const kelas = document.getElementById('addKelas');
    
    if (jenisPengaju === 'siswa') {
        siswaFields.style.display = 'grid';
        guruStafInfo.style.display = 'none';
        jurusan.disabled = false;
        kelas.disabled = false;
    } else if (jenisPengaju === 'guru' || jenisPengaju === 'staf') {
        siswaFields.style.display = 'none';
        guruStafInfo.style.display = 'block';
        jurusan.disabled = true;
        kelas.disabled = true;
        jurusan.value = '';
        kelas.value = '';
    } else {
        siswaFields.style.display = 'none';
        guruStafInfo.style.display = 'none';
        jurusan.disabled = true;
        kelas.disabled = true;
    }
}

function toggleEditUserFields() {
    const role = document.getElementById('editRole').value;
    const userFields = document.getElementById('editUserFields');
    
    if (role === 'user') {
        userFields.style.display = 'block';
        document.getElementById('editJenisPengaju').disabled = false;
    } else {
        userFields.style.display = 'none';
        document.getElementById('editJenisPengaju').disabled = true;
        document.getElementById('editJurusan').disabled = true;
        document.getElementById('editKelas').disabled = true;
        document.getElementById('editJenisPengaju').value = '';
        document.getElementById('editJurusan').value = '';
        document.getElementById('editKelas').value = '';
        document.getElementById('editSiswaFields').style.display = 'none';
        document.getElementById('editGuruStafInfo').style.display = 'none';
    }
}

function toggleEditSiswaFields() {
    const jenisPengaju = document.getElementById('editJenisPengaju').value;
    const siswaFields = document.getElementById('editSiswaFields');
    const guruStafInfo = document.getElementById('editGuruStafInfo');
    const jurusan = document.getElementById('editJurusan');
    const kelas = document.getElementById('editKelas');
    
    if (jenisPengaju === 'siswa') {
        siswaFields.style.display = 'grid';
        guruStafInfo.style.display = 'none';
        jurusan.disabled = false;
        kelas.disabled = false;
    } else if (jenisPengaju === 'guru' || jenisPengaju === 'staf') {
        siswaFields.style.display = 'none';
        guruStafInfo.style.display = 'block';
        jurusan.disabled = true;
        kelas.disabled = true;
        jurusan.value = '';
        kelas.value = '';
    } else {
        siswaFields.style.display = 'none';
        guruStafInfo.style.display = 'none';
        jurusan.disabled = true;
        kelas.disabled = true;
    }
}

// ==================== MODAL FUNCTIONS ====================
function showAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
    document.getElementById('addUserForm').reset();
    document.getElementById('userFields').style.display = 'none';
    document.getElementById('siswaFields').style.display = 'none';
    document.getElementById('guruStafInfo').style.display = 'none';
    document.getElementById('addUsername').value = '';
    document.getElementById('addUsername').classList.remove('bg-yellow-50');
    
    const jenisPengaju = document.getElementById('addJenisPengaju');
    const jurusan = document.getElementById('addJurusan');
    const kelas = document.getElementById('addKelas');
    if (jenisPengaju) jenisPengaju.disabled = false;
    if (jurusan) jurusan.disabled = true;
    if (kelas) kelas.disabled = true;
}

function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
}

function showEdit(id) {
    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    
    fetch(`/admin/users/${id}/data`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const user = data.user;
            document.getElementById('editId').value = user.id;
            document.getElementById('editName').value = user.name || '';
            document.getElementById('editUsername').value = user.username || '';
            document.getElementById('editEmail').value = user.email || '';
            document.getElementById('editNisNip').value = user.nis_nip || '';
            document.getElementById('editPhone').value = user.no_telepon || '';
            document.getElementById('editRole').value = user.role || 'user';
            document.getElementById('editStatus').value = user.status || 'active';
            
            if (user.role === 'user') {
                document.getElementById('editUserFields').style.display = 'block';
                document.getElementById('editJenisPengaju').value = user.jenis_pengaju || '';
                document.getElementById('editJurusan').value = user.jurusan || '';
                document.getElementById('editKelas').value = user.kelas || '';
                document.getElementById('editJenisPengaju').disabled = false;
                
                if (user.jenis_pengaju === 'siswa') {
                    document.getElementById('editSiswaFields').style.display = 'grid';
                    document.getElementById('editGuruStafInfo').style.display = 'none';
                    document.getElementById('editJurusan').disabled = false;
                    document.getElementById('editKelas').disabled = false;
                } else if (user.jenis_pengaju === 'guru' || user.jenis_pengaju === 'staf') {
                    document.getElementById('editSiswaFields').style.display = 'none';
                    document.getElementById('editGuruStafInfo').style.display = 'block';
                    document.getElementById('editJurusan').disabled = true;
                    document.getElementById('editKelas').disabled = true;
                } else {
                    document.getElementById('editSiswaFields').style.display = 'none';
                    document.getElementById('editGuruStafInfo').style.display = 'none';
                    document.getElementById('editJurusan').disabled = true;
                    document.getElementById('editKelas').disabled = true;
                }
            } else {
                document.getElementById('editUserFields').style.display = 'none';
                document.getElementById('editJenisPengaju').disabled = true;
                document.getElementById('editJurusan').disabled = true;
                document.getElementById('editKelas').disabled = true;
            }
            
            document.getElementById('editPassword').value = '';
            document.getElementById('editPasswordConfirmation').value = '';
            document.getElementById('editUserForm').action = `/admin/users/${id}`;
        } else {
            Swal.fire('Error!', 'Gagal memuat data', 'error');
            closeEditModal();
        }
    })
    .catch(error => {
        Swal.fire('Error!', 'Terjadi kesalahan', 'error');
        closeEditModal();
    });
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

function showDetail(id) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('detailContent');
    modal.classList.remove('hidden');
    content.innerHTML = `<div class="text-center py-8"><div class="loading-spinner mx-auto"></div><p class="mt-4">Memuat data...</p></div>`;
    
    fetch(`/admin/users/${id}/data`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const user = data.user;
            const roleColor = user.role === 'admin' ? 'purple' : (user.role === 'pegawai' ? 'teal' : 'orange');
            const statusColor = user.status === 'active' ? 'green' : 'red';
            const createdDate = user.created_at ? new Date(user.created_at).toLocaleDateString('id-ID', {
                day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
            }) : '-';
            
            let html = `
                <div class="text-center border-b pb-4 mb-4">
                    <div class="w-20 h-20 mx-auto bg-${roleColor}-500 rounded-full flex items-center justify-center mb-3">
                        <i class="fas fa-user text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">${escapeHtml(user.name)}</h3>
                    <p class="text-gray-600">${escapeHtml(user.email)}</p>
                    <p class="text-sm text-blue-600 mt-1"><i class="fas fa-user-circle mr-1"></i> ${escapeHtml(user.username || '-')}</p>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="bg-gray-50 p-3 rounded-lg"><p class="text-xs text-gray-500">Role</p><p class="font-semibold">${ucfirst(user.role)}</p></div>
                    <div class="bg-gray-50 p-3 rounded-lg"><p class="text-xs text-gray-500">Status</p><span class="px-2 py-1 text-xs rounded-full bg-${statusColor}-100 text-${statusColor}-800">${user.status === 'active' ? 'Aktif' : 'Nonaktif'}</span></div>
                    <div class="bg-gray-50 p-3 rounded-lg"><p class="text-xs text-gray-500">NIS/NIP</p><p class="font-semibold">${escapeHtml(user.nis_nip) || '-'}</p></div>
                    <div class="bg-gray-50 p-3 rounded-lg"><p class="text-xs text-gray-500">No. Telepon</p><p class="font-semibold">${escapeHtml(user.no_telepon) || '-'}</p></div>
                </div>`;
            
            if (user.role === 'user') {
                html += `<div class="bg-gray-50 p-3 rounded-lg mb-4"><p class="text-xs text-gray-500">Jenis Pengaju</p><p class="font-semibold">${ucfirst(user.jenis_pengaju) || '-'}</p></div>`;
                if (user.jenis_pengaju === 'siswa') {
                    html += `<div class="grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 p-3 rounded-lg"><p class="text-xs text-gray-500">Jurusan</p><p class="font-semibold">${escapeHtml(user.jurusan) || '-'}</p></div>
                                <div class="bg-gray-50 p-3 rounded-lg"><p class="text-xs text-gray-500">Kelas</p><p class="font-semibold">${escapeHtml(user.kelas) || '-'}</p></div>
                            </div>`;
                } else if (user.jenis_pengaju === 'guru' || user.jenis_pengaju === 'staf') {
                    html += `<div class="bg-blue-50 p-3 rounded-lg"><p class="text-sm text-blue-700"><i class="fas fa-info-circle mr-2"></i> Untuk ${ucfirst(user.jenis_pengaju)}, Jurusan dan Kelas tidak diperlukan.</p></div>`;
                }
            }
            
            html += `<div class="mt-4 pt-3 border-t"><p class="text-xs text-gray-500">Terdaftar pada</p><p class="text-sm">${createdDate}</p></div>`;
            content.innerHTML = html;
        } else {
            content.innerHTML = `<div class="text-center py-8 text-red-500">Gagal memuat data</div>`;
        }
    })
    .catch(error => {
        content.innerHTML = `<div class="text-center py-8 text-red-500">Terjadi kesalahan</div>`;
    });
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

function confirmDelete(id, username) {
    document.getElementById('deleteUserName').textContent = username;
    document.getElementById('deleteForm').action = `/admin/users/${id}`;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

function toggleStatus(id, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    Swal.fire({
        title: 'Konfirmasi',
        text: `Apakah Anda yakin ingin ${newStatus === 'active' ? 'mengaktifkan' : 'menonaktifkan'} akun ini?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, ubah!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/users/${id}/toggle-status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal!', data.message, 'error');
                }
            })
            .catch(error => Swal.fire('Error!', 'Terjadi kesalahan', 'error'));
        }
    });
}

// ==================== VALIDASI SUBMIT ====================
document.getElementById('addUserForm')?.addEventListener('submit', function(e) {
    const role = document.getElementById('addRole').value;
    const jenisPengaju = document.getElementById('addJenisPengaju').value;
    const password = document.getElementById('addPassword');
    const passwordConfirmation = document.getElementById('addPasswordConfirmation');
    const username = document.getElementById('addUsername').value;
    
    if (!username) {
        e.preventDefault();
        Swal.fire('Error!', 'Username harus diisi!', 'error');
        return false;
    }
    
    if (password.value !== passwordConfirmation.value) {
        e.preventDefault();
        Swal.fire('Error!', 'Password dan konfirmasi password tidak cocok!', 'error');
        return false;
    }
    
    if (password.value.length < 6) {
        e.preventDefault();
        Swal.fire('Error!', 'Password minimal 6 karakter!', 'error');
        return false;
    }
    
    if (role === 'user') {
        if (!jenisPengaju) {
            e.preventDefault();
            Swal.fire('Error!', 'Jenis Pengaju wajib diisi untuk role User!', 'error');
            return false;
        }
        
        if (jenisPengaju === 'siswa') {
            const jurusan = document.getElementById('addJurusan').value;
            const kelas = document.getElementById('addKelas').value;
            if (!jurusan || !kelas) {
                e.preventDefault();
                Swal.fire('Error!', 'Jurusan dan Kelas wajib diisi untuk siswa!', 'error');
                return false;
            }
        }
    }
});

document.getElementById('editUserForm')?.addEventListener('submit', function(e) {
    const role = document.getElementById('editRole').value;
    const jenisPengaju = document.getElementById('editJenisPengaju').value;
    const password = document.getElementById('editPassword');
    const passwordConfirmation = document.getElementById('editPasswordConfirmation');
    
    if (password.value || passwordConfirmation.value) {
        if (password.value !== passwordConfirmation.value) {
            e.preventDefault();
            Swal.fire('Error!', 'Password dan konfirmasi password tidak cocok!', 'error');
            return false;
        }
        if (password.value.length < 6) {
            e.preventDefault();
            Swal.fire('Error!', 'Password minimal 6 karakter!', 'error');
            return false;
        }
    }
    
    if (role === 'user') {
        if (!jenisPengaju) {
            e.preventDefault();
            Swal.fire('Error!', 'Jenis Pengaju wajib diisi untuk role User!', 'error');
            return false;
        }
        
        if (jenisPengaju === 'siswa') {
            const jurusan = document.getElementById('editJurusan').value;
            const kelas = document.getElementById('editKelas').value;
            if (!jurusan || !kelas) {
                e.preventDefault();
                Swal.fire('Error!', 'Jurusan dan Kelas wajib diisi untuk siswa!', 'error');
                return false;
            }
        }
    }
});

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function ucfirst(string) {
    if (!string) return '';
    return string.charAt(0).toUpperCase() + string.slice(1);
}

// ==================== EVENT LISTENERS ====================
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeAddModal();
        closeEditModal();
        closeDetailModal();
        closeDeleteModal();
    }
});

[document.getElementById('addModal'), document.getElementById('editModal'), 
 document.getElementById('detailModal'), document.getElementById('deleteModal')].forEach(modal => {
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                if (modal.id === 'addModal') closeAddModal();
                if (modal.id === 'editModal') closeEditModal();
                if (modal.id === 'detailModal') closeDetailModal();
                if (modal.id === 'deleteModal') closeDeleteModal();
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    toggleUserFields();
    toggleEditUserFields();
    
    // Event listener untuk auto generate username
    const nameInput = document.getElementById('addName');
    if (nameInput) {
        nameInput.addEventListener('input', autoGenerateUsername);
    }
});
</script>
@endsection