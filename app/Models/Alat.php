<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'merk',
        'satuan',
        'jumlah_tersedia',
        'jumlah_rusak',
        'status',
        'kategori',
        'deskripsi',
        'foto',
        'lokasi_rak',
        'tanggal_pembelian',
        'harga_per_unit'
    ];

    protected $casts = [
        'tanggal_pembelian' => 'date',
        'harga_per_unit' => 'decimal:2',
        'jumlah_tersedia' => 'integer',
        'jumlah_rusak' => 'integer'
    ];

    // ========== RELATIONS ==========
    
    /**
     * Relasi ke peminjaman alat
     */
    public function peminjamanAlat(): HasMany
    {
        return $this->hasMany(PeminjamanAlat::class, 'alat_id');
    }

    /**
     * Alias untuk peminjaman (agar kompatibel dengan withCount)
     */
    public function peminjaman()
    {
        return $this->peminjamanAlat();
    }

    /**
     * Relasi ke tabel wishlist_alat
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function wishlists()
    {
        return $this->hasMany(WishlistAlat::class, 'alat_id');
    }

    /**
     * User yang mem-wishlist alat ini
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function wishlistedByUsers()
    {
        return $this->belongsToMany(User::class, 'wishlist_alat', 'alat_id', 'user_id')
                    ->withTimestamps();
    }

    /**
     * Cek apakah alat ini di-wishlist oleh user tertentu
     * 
     * @param int $userId
     * @return bool
     */
    public function isWishlistedBy($userId)
    {
        return $this->wishlists()->where('user_id', $userId)->exists();
    }

    /**
     * Hitung jumlah user yang mem-wishlist alat ini
     * 
     * @return int
     */
    public function getWishlistCountAttribute()
    {
        return $this->wishlists()->count();
    }

    // ========== STATUS METHODS ==========

    /**
     * Cek apakah alat tersedia untuk dipinjam
     * Alat tersedia jika status 'tersedia' DAN jumlah_tersedia > 0
     */
    public function isAvailable(): bool
    {
        return $this->status === 'tersedia' && $this->jumlah_tersedia > 0;
    }

    /**
     * Cek apakah alat sedang dipinjam
     */
    public function isBorrowed(): bool
    {
        return $this->status === 'dipinjam';
    }

    /**
     * Cek apakah alat rusak
     */
    public function isBroken(): bool
    {
        return $this->status === 'rusak';
    }

    /**
     * Cek apakah alat dalam maintenance
     */
    public function isMaintenance(): bool
    {
        return $this->status === 'maintenance';
    }

    /**
     * Accessor untuk status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'tersedia' => 'Tersedia',
            'dipinjam' => 'Dipinjam',
            'rusak' => 'Rusak',
            'maintenance' => 'Maintenance',
            default => ucfirst($this->status)
        };
    }

    /**
     * Accessor untuk status color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'tersedia' => 'green',
            'dipinjam' => 'yellow',
            'rusak' => 'red',
            'maintenance' => 'orange',
            default => 'gray'
        };
    }

    /**
     * Accessor untuk kondisi label
     */
    public function getKondisiLabelAttribute(): string
    {
        return match($this->kondisi) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => ucfirst($this->kondisi ?? 'Tidak diketahui')
        };
    }

    /**
     * Accessor untuk kondisi color
     */
    public function getKondisiColorAttribute(): string
    {
        return match($this->kondisi) {
            'baik' => 'green',
            'rusak_ringan' => 'yellow',
            'rusak_berat' => 'red',
            default => 'gray'
        };
    }

    // ========== STATISTICS METHODS ==========

    /**
     * Hitung total peminjaman
     */
    public function getTotalPeminjamanAttribute(): int
    {
        return $this->peminjamanAlat()->where('status', 'disetujui')->count();
    }

    /**
     * Hitung total stok (tersedia + rusak)
     */
    public function getTotalStokAttribute(): int
    {
        return ($this->jumlah_tersedia ?? 0) + ($this->jumlah_rusak ?? 0);
    }

    /**
     * Get peminjaman aktif saat ini
     */
    public function getPeminjamanAktifAttribute()
    {
        return $this->peminjamanAlat()
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->get();
    }

    /**
     * Get upcoming peminjaman
     */
    public function getUpcomingPeminjamanAttribute()
    {
        return $this->peminjamanAlat()
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai', 'asc')
            ->limit(5)
            ->get();
    }

    // ========== SCOPES ==========

    /**
     * Scope untuk alat yang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia')->where('jumlah_tersedia', '>', 0);
    }

    /**
     * Scope untuk alat yang dipinjam
     */
    public function scopeDipinjam($query)
    {
        return $query->where('status', 'dipinjam');
    }

    /**
     * Scope untuk alat yang rusak
     */
    public function scopeRusak($query)
    {
        return $query->where('status', 'rusak');
    }

    /**
     * Scope untuk alat dalam maintenance
     */
    public function scopeMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }

    /**
     * Scope untuk filter by kategori
     */
    public function scopeByKategori($query, $kategori)
    {
        if ($kategori) {
            return $query->where('kategori', $kategori);
        }
        return $query;
    }

    /**
     * Scope untuk filter by kondisi
     */
    public function scopeByKondisi($query, $kondisi)
    {
        if ($kondisi) {
            return $query->where('kondisi', $kondisi);
        }
        return $query;
    }

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                  ->orWhere('kode_alat', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }
        return $query;
    }
}