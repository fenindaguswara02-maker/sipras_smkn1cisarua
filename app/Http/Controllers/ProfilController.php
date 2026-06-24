<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LogActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    /**
     * Display user profile
     */
    public function index()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    /**
     * Update username via AJAX
     */
    public function updateUsername(Request $request)
    {
        try {
            $user = Auth::user();
            
            $validator = Validator::make($request->all(), [
                'username' => [
                    'required',
                    'string',
                    'min:3',
                    'max:255',
                    'regex:/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9]+$/',
                    'unique:users,username,' . $user->id
                ],
            ], [
                'username.required' => 'Username wajib diisi',
                'username.min' => 'Username minimal 3 karakter',
                'username.max' => 'Username maksimal 255 karakter',
                'username.regex' => 'Username harus mengandung huruf DAN angka (contoh: john123, andri90)',
                'username.unique' => 'Username sudah digunakan, silakan pilih username lain',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $oldUsername = $user->username;
            $user->username = strtolower($request->username);
            $user->save();
            
            // Log Activity
            try {
                LogActivity::create([
                    'user_id' => $user->id,
                    'tipe' => 'update',
                    'aktivitas' => 'Update Username',
                    'deskripsi' => 'User mengubah username dari "' . $oldUsername . '" menjadi "' . $user->username . '"',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
            } catch (\Exception $e) {}

            return response()->json([
                'success' => true,
                'message' => 'Username berhasil diperbarui!',
                'data' => ['username' => $user->username]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check username availability
     */
    public function checkUsernameAvailability(Request $request)
    {
        try {
            $username = $request->input('username');
            $userId = Auth::id();
            
            if (empty($username)) {
                return response()->json([
                    'available' => false,
                    'message' => 'Username tidak boleh kosong'
                ]);
            }
            
            if (!preg_match('/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z0-9]+$/', $username)) {
                return response()->json([
                    'available' => false,
                    'message' => 'Username harus mengandung huruf DAN angka'
                ]);
            }
            
            if (strlen($username) < 3) {
                return response()->json([
                    'available' => false,
                    'message' => 'Username minimal 3 karakter'
                ]);
            }
            
            $exists = User::where('username', strtolower($username))
                ->where('id', '!=', $userId)
                ->exists();
            
            return response()->json([
                'available' => !$exists,
                'message' => $exists ? 'Username sudah digunakan' : 'Username tersedia'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'available' => false,
                'message' => 'Terjadi kesalahan'
            ], 500);
        }
    }

    /**
     * Update personal data
     */
    public function updatePribadi(Request $request)
    {
        try {
            $user = Auth::user();
            
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'no_telepon' => 'nullable|string|max:15',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $user->name = $request->name;
            $user->email = $request->email;
            $user->no_telepon = $request->no_telepon;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Data pribadi berhasil diperbarui',
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'no_telepon' => $user->no_telepon
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * UPDATE DATA AKADEMIK - DIPERBAIKI
     * Field: jenis_pengaju, nis_nip, kelas, jurusan
     */
    public function updateAkademik(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Validasi data
            $validator = Validator::make($request->all(), [
                'jenis_pengaju' => 'nullable|string|in:siswa,guru,staf',
                'nis_nip' => 'nullable|string|max:50',
                'kelas' => 'nullable|string|max:100',
                'jurusan' => 'nullable|string|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Simpan data lama
            $oldData = [
                'jenis_pengaju' => $user->jenis_pengaju,
                'nis_nip' => $user->nis_nip,
                'kelas' => $user->kelas,
                'jurusan' => $user->jurusan
            ];
            
            // UPDATE DENGAN CARA YANG BENAR
            // Pastikan nilai yang diupdate adalah string, bukan array atau objek
            
            if ($request->filled('jenis_pengaju')) {
                $user->jenis_pengaju = (string) $request->jenis_pengaju;
            }
            
            if ($request->filled('nis_nip')) {
                $user->nis_nip = (string) $request->nis_nip;
            }
            
            if ($request->filled('kelas')) {
                $user->kelas = (string) $request->kelas;
            }
            
            if ($request->filled('jurusan')) {
                $user->jurusan = (string) $request->jurusan;
            }
            
            // Simpan ke database
            $user->save();
            
            // Log Activity
            try {
                $changes = [];
                if ($oldData['jenis_pengaju'] != $user->jenis_pengaju) {
                    $changes[] = 'Jenis Pengaju: "' . ($oldData['jenis_pengaju'] ?? '-') . '" → "' . ($user->jenis_pengaju ?? '-') . '"';
                }
                if ($oldData['nis_nip'] != $user->nis_nip) {
                    $changes[] = 'NIS/NIP: "' . ($oldData['nis_nip'] ?? '-') . '" → "' . ($user->nis_nip ?? '-') . '"';
                }
                if ($oldData['kelas'] != $user->kelas) {
                    $changes[] = 'Kelas: "' . ($oldData['kelas'] ?? '-') . '" → "' . ($user->kelas ?? '-') . '"';
                }
                if ($oldData['jurusan'] != $user->jurusan) {
                    $changes[] = 'Jurusan: "' . ($oldData['jurusan'] ?? '-') . '" → "' . ($user->jurusan ?? '-') . '"';
                }
                
                if (!empty($changes)) {
                    LogActivity::create([
                        'user_id' => $user->id,
                        'tipe' => 'update',
                        'aktivitas' => 'Update Data Akademik',
                        'deskripsi' => 'User ' . $user->username . ' memperbarui data akademik: ' . implode(', ', $changes),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent()
                    ]);
                }
            } catch (\Exception $e) {}

            return response()->json([
                'success' => true,
                'message' => 'Data akademik berhasil diperbarui!',
                'data' => [
                    'jenis_pengaju' => $user->jenis_pengaju,
                    'nis_nip' => $user->nis_nip,
                    'kelas' => $user->kelas,
                    'jurusan' => $user->jurusan
                ]
            ]);
            
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Database error:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Kesalahan database: ' . $e->getMessage()
            ], 500);
            
        } catch (\Exception $e) {
            Log::error('Error updating academic data:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload profile photo
     */
    public function uploadPhoto(Request $request)
    {
        try {
            $user = Auth::user();
            
            $validator = Validator::make($request->all(), [
                'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak valid. Gunakan JPG, PNG, GIF maksimal 2MB'
                ], 422);
            }

            if ($request->hasFile('foto')) {
                // Hapus foto lama
                if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                    Storage::disk('public')->delete($user->foto);
                }
                
                // Simpan foto baru
                $path = $request->file('foto')->store('foto-profil', 'public');
                $user->foto = $path;
                $user->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil diperbarui',
                    'photo_url' => asset('storage/' . $path)
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada file yang diupload'
            ], 400);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete profile photo
     */
    public function deletePhoto(Request $request)
    {
        try {
            $user = Auth::user();
            
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
                $user->foto = null;
                $user->save();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil dihapus'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada foto profil'
            ], 400);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        try {
            $user = Auth::user();
            
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'new_password' => 'required|string|min:8|confirmed',
            ], [
                'new_password.min' => 'Password minimal 8 karakter',
                'new_password.confirmed' => 'Konfirmasi password tidak cocok'
            ]);

            $validator->after(function ($validator) use ($request) {
                $password = $request->new_password;
                
                if (!preg_match('/[A-Z]/', $password)) {
                    $validator->errors()->add('new_password', 'Password harus mengandung huruf besar');
                }
                
                if (!preg_match('/[a-z]/', $password)) {
                    $validator->errors()->add('new_password', 'Password harus mengandung huruf kecil');
                }
                
                if (!preg_match('/[0-9]/', $password)) {
                    $validator->errors()->add('new_password', 'Password harus mengandung angka');
                }
            });

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Cek password lama
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'errors' => [
                        'current_password' => ['Password lama tidak sesuai']
                    ]
                ], 422);
            }

            // Update password
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}