<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'role',
        'no_telepon',
        'status',
        'nis_nip',
        'jurusan',
        'kelas',
        'jenis_pengaju',
        'foto',
        'last_login_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    // ========== RELASI WISHLIST RUANGAN ==========
    /**
     * Relasi ke tabel wishlists (ruangan)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Cek apakah user memiliki ruangan tertentu di wishlist
     * 
     * @param int $ruanganId
     * @return bool
     */
    public function hasWishlisted($ruanganId)
    {
        return $this->wishlists()->where('ruangan_id', $ruanganId)->exists();
    }

    /**
     * Ambil semua ruangan yang di-wishlist user
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function wishlistedRooms()
    {
        return $this->belongsToMany(Ruangan::class, 'wishlists', 'user_id', 'ruangan_id')
                    ->withTimestamps();
    }

    /**
     * Hitung jumlah wishlist ruangan user
     * 
     * @return int
     */
    public function wishlistCount()
    {
        return $this->wishlists()->count();
    }

    // ========== RELASI WISHLIST ALAT ==========
    /**
     * Relasi ke tabel wishlist_alat
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function wishlistAlat()
    {
        return $this->hasMany(WishlistAlat::class);
    }

    /**
     * Cek apakah user memiliki alat tertentu di wishlist
     * 
     * @param int $alatId
     * @return bool
     */
    public function hasWishlistAlat($alatId)
    {
        return $this->wishlistAlat()->where('alat_id', $alatId)->exists();
    }

    /**
     * Ambil semua alat yang di-wishlist user
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function wishlistedAlat()
    {
        return $this->belongsToMany(Alat::class, 'wishlist_alat', 'user_id', 'alat_id')
                    ->withTimestamps();
    }

    /**
     * Hitung jumlah wishlist alat user
     * 
     * @return int
     */
    public function wishlistAlatCount()
    {
        return $this->wishlistAlat()->count();
    }

    /**
     * Hitung total wishlist (ruangan + alat)
     * 
     * @return int
     */
    public function totalWishlistCount()
    {
        return $this->wishlistCount() + $this->wishlistAlatCount();
    }
    // ===============================================

    /**
     * Scope a query to search users.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('username', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('nis_nip', 'like', "%{$search}%")
              ->orWhere('jenis_pengaju', 'like', "%{$search}%");
        });
    }

    /**
     * Scope a query to filter by role.
     */
    public function scopeRole($query, $role)
    {
        if ($role) {
            return $query->where('role', $role);
        }
        return $query;
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Scope a query to filter by jenis pengaju.
     */
    public function scopeJenisPengaju($query, $jenisPengaju)
    {
        if ($jenisPengaju) {
            return $query->where('jenis_pengaju', $jenisPengaju);
        }
        return $query;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is pegawai
     */
    public function isPegawai(): bool
    {
        return $this->role === 'pegawai';
    }

    /**
     * Check if user is regular user
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }
    
    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if user has complete academic data
     */
    public function hasCompleteAcademicData(): bool
    {
        return !empty($this->nis_nip) && 
               !empty($this->jurusan) && 
               !empty($this->no_telepon) &&
               !empty($this->jenis_pengaju);
    }

    /**
     * Get the initial for avatar
     */
    public function getInitialsAttribute(): string
    {
        $names = explode(' ', $this->name);
        $initials = '';
        
        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
            if (strlen($initials) >= 2) break;
        }
        
        return $initials;
    }

    /**
     * Get the role badge color
     */
    public function getRoleBadgeColorAttribute(): string
    {
        return match($this->role) {
            'admin' => 'purple',
            'pegawai' => 'blue',
            default => 'green'
        };
    }

    /**
     * Get the status badge color
     */
    public function getStatusBadgeColorAttribute(): string
    {
        return $this->status === 'active' ? 'green' : 'red';
    }

    /**
     * Get the jenis pengaju badge color
     */
    public function getJenisPengajuBadgeColorAttribute(): string
    {
        return match($this->jenis_pengaju) {
            'mahasiswa' => 'blue',
            'dosen' => 'purple',
            'staff' => 'orange',
            default => 'gray'
        };
    }

    /**
     * Get the jenis pengaju label
     */
    public function getJenisPengajuLabelAttribute(): string
    {
        return match($this->jenis_pengaju) {
            'mahasiswa' => 'Mahasiswa',
            'dosen' => 'Dosen',
            'staff' => 'Staff',
            default => 'Belum Dipilih'
        };
    }

    /**
     * Get peminjaman ruangan relationship
     */
    public function peminjamanRuangan()
    {
        return $this->hasMany(PeminjamanRuangan::class);
    }

    /**
     * ========== LOG ACTIVITIES RELATIONSHIP ==========
     * Relasi ke log aktivitas
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function logActivities()
    {
        return $this->hasMany(LogActivity::class, 'user_id');
    }

    /**
     * Get formatted phone number
     */
    public function getFormattedPhoneAttribute(): string
    {
        return $this->no_telepon ?: 'Belum diisi';
    }

    /**
     * Get formatted NIM/NIP
     */
    public function getFormattedNimNipAttribute(): string
    {
        return $this->nis_nip ?: 'Belum diisi';
    }

    /**
     * Get formatted faculty
     */
    public function getFormattedjurusanAttribute(): string
    {
        return $this->jurusan ?: 'Belum diisi';
    }

    /**
     * Get formatted study program
     */
    public function getFormattedkelasAttribute(): string
    {
        return $this->kelas ?: 'Belum diisi';
    }

    /**
     * Get formatted jenis pengaju
     */
    public function getFormattedJenisPengajuAttribute(): string
    {
        return $this->jenis_pengaju ? ucfirst($this->jenis_pengaju) : 'Belum dipilih';
    }

    /**
     * Get formatted username
     */
    public function getFormattedUsernameAttribute(): string
    {
        return $this->username ?: 'Belum diisi';
    }

    /**
     * Get academic data completeness status
     */
    public function getAcademicDataCompletenessAttribute(): array
    {
        $data = [
            'nis_nip' => !empty($this->nis_nip),
            'jurusan' => !empty($this->jurusan),
            'no_telepon' => !empty($this->no_telepon),
            'jenis_pengaju' => !empty($this->jenis_pengaju),
        ];

        $completed = count(array_filter($data));
        $total = count($data);
        $percentage = ($completed / $total) * 100;

        return [
            'data' => $data,
            'completed' => $completed,
            'total' => $total,
            'percentage' => $percentage,
            'is_complete' => $completed === $total
        ];
    }

    /**
     * Get missing academic data
     */
    public function getMissingAcademicDataAttribute(): array
    {
        $missing = [];
        
        if (empty($this->nis_nip)) $missing[] = 'NIM/NIP';
        if (empty($this->jurusan)) $missing[] = 'Jurusan';
        if (empty($this->no_telepon)) $missing[] = 'Nomor Telepon';
        if (empty($this->jenis_pengaju)) $missing[] = 'Jenis Pengaju';
        
        return $missing;
    }

    /**
     * Check if user can make room booking
     */
    public function canMakeRoomBooking(): bool
    {
        return $this->hasCompleteAcademicData() && $this->isActive();
    }

    /**
     * Get user's active bookings
     */
    public function activePeminjaman()
    {
        return $this->peminjamanRuangan()
            ->whereIn('status', ['disetujui', 'menunggu'])
            ->orderBy('tanggal_mulai', 'desc');
    }

    /**
     * Get user's booking history
     */
    public function peminjamanHistory()
    {
        return $this->peminjamanRuangan()
            ->whereIn('status', ['selesai', 'ditolak', 'dibatalkan'])
            ->orderBy('tanggal_mulai', 'desc');
    }

    /**
     * Get user's recent activities
     */
    public function recentActivities($limit = 5)
    {
        return $this->logActivities()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get user's activity count by type
     */
    public function getActivityCountByType($type = null)
    {
        $query = $this->logActivities();
        
        if ($type) {
            $query->where('tipe', $type);
        }
        
        return $query->count();
    }

    /**
     * Get user's last activity
     */
    public function getLastActivityAttribute()
    {
        return $this->logActivities()->latest()->first();
    }

    /**
     * Get user's login count
     */
    public function getLoginCountAttribute()
    {
        return $this->logActivities()
            ->where('tipe', 'login')
            ->count();
    }

    /**
     * Check if user has logged in today
     */
    public function hasLoggedInToday()
    {
        return $this->logActivities()
            ->where('tipe', 'login')
            ->whereDate('created_at', today())
            ->exists();
    }

    /**
     * Get user's activity timeline
     */
    public function activityTimeline($days = 7)
    {
        return $this->logActivities()
            ->where('created_at', '>=', now()->subDays($days))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}