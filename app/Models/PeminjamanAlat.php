<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PeminjamanAlat extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_alat';

    protected $fillable = [
        'user_id',
        'alat_id',
        'jumlah',
        'tanggal_mulai',
        'tanggal_selesai',
        'keperluan',
        'keterangan',
        'lampiran_surat',
        'status',
        'kode_peminjaman',
        'alasan_penolakan',
        'alasan_pembatalan',
        'dibatalkan_oleh',
        'dibatalkan_pada',
        'tanggal_pengembalian',
        'tanggal_kembali_aktual',
        'kondisi_pengembalian',
        'catatan_admin',
        'foto_dokumentasi'
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'tanggal_pengembalian' => 'datetime',
        'tanggal_kembali_aktual' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'dibatalkan_pada' => 'timestamp'
    ];

    /**
     * Relasi ke User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Alat
     */
    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class);
    }

    /**
     * Accessor untuk kategori (dari relasi alat)
     */
    public function getKategoriAttribute()
    {
        return $this->alat?->kategori;
    }

    /**
     * Accessor untuk kategori label (dari relasi alat)
     */
    public function getKategoriLabelAttribute(): string
    {
        $kategoriMap = [
            'elektronik' => 'Elektronik',
            'mekanik' => 'Mekanik',
            'laboratorium' => 'Laboratorium',
            'perkantoran' => 'Perkantoran',
            'lainnya' => 'Lainnya'
        ];
        
        $kategori = $this->alat?->kategori ?? '';
        return $kategoriMap[$kategori] ?? ucfirst($kategori) ?: '-';
    }

    /**
     * Accessor untuk nama alat (dari relasi alat)
     */
    public function getNamaAlatAttribute(): string
    {
        return $this->alat?->nama_alat ?? '-';
    }

    /**
     * Accessor untuk kode alat (dari relasi alat)
     */
    public function getKodeAlatAttribute(): string
    {
        return $this->alat?->kode_alat ?? '-';
    }

    /**
     * Accessor untuk status label (Bahasa Indonesia)
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'menunggu' => 'Menunggu Konfirmasi',
            'disetujui' => 'Disetujui',
            'digunakan' => 'Sedang Digunakan',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($this->status)
        };
    }

    /**
     * Accessor untuk status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'menunggu' => 'yellow',
            'disetujui' => 'green',
            'digunakan' => 'blue',
            'ditolak' => 'red',
            'selesai' => 'gray',
            'dibatalkan' => 'gray',
            default => 'gray'
        };
    }

    /**
     * Accessor untuk status icon
     */
    public function getStatusIconAttribute(): string
    {
        return match($this->status) {
            'menunggu' => 'fa-clock',
            'disetujui' => 'fa-check-circle',
            'digunakan' => 'fa-hand-peace',
            'ditolak' => 'fa-times-circle',
            'selesai' => 'fa-flag-checkered',
            'dibatalkan' => 'fa-ban',
            default => 'fa-info-circle'
        };
    }

    /**
     * Accessor untuk durasi (dalam hari)
     */
    public function getDurasiAttribute(): int
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) {
            return 0;
        }
        
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    /**
     * Accessor untuk durasi label
     */
    public function getDurasiLabelAttribute(): string
    {
        $durasi = $this->durasi;
        
        if ($durasi == 1) {
            return $durasi . ' Hari';
        }
        return $durasi . ' Hari';
    }

    /**
     * Accessor untuk jam mulai (format H:i)
     */
    public function getJamMulaiAttribute(): string
    {
        return $this->tanggal_mulai ? $this->tanggal_mulai->format('H:i') : '-';
    }

    /**
     * Accessor untuk jam selesai (format H:i)
     */
    public function getJamSelesaiAttribute(): string
    {
        return $this->tanggal_selesai ? $this->tanggal_selesai->format('H:i') : '-';
    }

    /**
     * Accessor untuk tanggal mulai (format d/m/Y)
     */
    public function getTanggalMulaiFormattedAttribute(): string
    {
        return $this->tanggal_mulai ? $this->tanggal_mulai->format('d/m/Y') : '-';
    }

    /**
     * Accessor untuk tanggal selesai (format d/m/Y)
     */
    public function getTanggalSelesaiFormattedAttribute(): string
    {
        return $this->tanggal_selesai ? $this->tanggal_selesai->format('d/m/Y') : '-';
    }

    /**
     * Accessor untuk periode peminjaman lengkap
     */
    public function getPeriodeAttribute(): string
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) {
            return '-';
        }
        
        $start = $this->tanggal_mulai->format('d/m/Y H:i');
        $end = $this->tanggal_selesai->format('d/m/Y H:i');
        return $start . ' - ' . $end;
    }

    /**
     * 🔥 Accessor untuk lampiran surat URL
     */
    public function getLampiranSuratUrlAttribute(): ?string
    {
        if ($this->lampiran_surat) {
            return Storage::url($this->lampiran_surat);
        }
        return null;
    }

    /**
     * 🔥 Accessor untuk cek apakah ada lampiran surat
     */
    public function getHasLampiranSuratAttribute(): bool
    {
        return !empty($this->lampiran_surat);
    }

    /**
     * 🔥 Accessor untuk nama file lampiran
     */
    public function getNamaFileLampiranAttribute(): string
    {
        if (!$this->lampiran_surat) {
            return '-';
        }
        return basename($this->lampiran_surat);
    }

    /**
     * Check apakah peminjaman terlambat (berdasarkan datetime)
     * INI HANYA UNTUK CEK, BUKAN UNTUK AUTO-UPDATE KE DATABASE
     */
    public function getIsTerlambatAttribute(): bool
    {
        if (!in_array($this->status, ['disetujui', 'digunakan'])) {
            return false;
        }
        
        $now = now();
        $tanggalSelesai = $this->tanggal_selesai;
        
        return $now > $tanggalSelesai;
    }

    /**
     * Hitung keterlambatan dalam hari
     */
    public function getKeterlambatanAttribute(): int
    {
        if (!$this->is_terlambat) {
            return 0;
        }
        
        $now = now();
        $tanggalSelesai = $this->tanggal_selesai;
        
        $diffInHours = $now->diffInHours($tanggalSelesai);
        
        return max(1, ceil($diffInHours / 24));
    }

    /**
     * Accessor untuk sisa waktu peminjaman
     */
    public function getSisaWaktuAttribute(): ?string
    {
        if (!in_array($this->status, ['disetujui', 'digunakan'])) {
            return null;
        }
        
        $now = now();
        $tanggalSelesai = $this->tanggal_selesai;
        
        if ($now > $tanggalSelesai) {
            return 'Terlambat ' . $this->keterlambatan . ' hari';
        }
        
        $diffInHours = $now->diffInHours($tanggalSelesai);
        $sisaHari = floor($diffInHours / 24);
        $sisaJam = $diffInHours % 24;
        
        if ($sisaHari == 0 && $sisaJam == 0) {
            return 'Hari terakhir peminjaman';
        }
        
        if ($sisaHari > 0) {
            return 'Sisa ' . $sisaHari . ' hari ' . $sisaJam . ' jam';
        }
        
        return 'Sisa ' . $sisaJam . ' jam';
    }

    /**
     * Scope untuk peminjaman aktif
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['menunggu', 'disetujui', 'digunakan']);
    }

    /**
     * Scope untuk peminjaman yang sedang berlangsung
     */
    public function scopeSedangBerlangsung($query)
    {
        return $query->whereIn('status', ['disetujui', 'digunakan'])
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_selesai', '>=', now());
    }

    /**
     * Scope untuk peminjaman yang akan datang
     */
    public function scopeAkanDatang($query)
    {
        return $query->where('status', 'disetujui')
            ->where('tanggal_mulai', '>', now());
    }

    /**
     * Scope untuk peminjaman yang sudah selesai
     */
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    /**
     * Scope untuk peminjaman yang terlambat (HANYA UNTUK QUERY, BUKAN AUTO-UPDATE)
     */
    public function scopeTerlambat($query)
    {
        return $query->whereIn('status', ['disetujui', 'digunakan'])
            ->where('tanggal_selesai', '<', now());
    }

    /**
     * Scope filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Scope filter berdasarkan rentang tanggal
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        if ($startDate && $endDate) {
            return $query->whereBetween('tanggal_mulai', [$startDate, $endDate]);
        }
        return $query;
    }

    /**
     * ⚠️ METHOD INI DINONAKTIFKAN - JANGAN GUNAKAN UNTUK AUTO-UPDATE
     * Update status menjadi terlambat jika diperlukan
     * METHOD INI TIDAK LAGI DIGUNAKAN SECARA OTOMATIS
     * Gunakan hanya jika dipanggil manual
     */
    public function updateStatusTerlambat(): bool
    {
        // METHOD DINONAKTIFKAN - TIDAK AKAN MENGUBAH STATUS
        // if (in_array($this->status, ['disetujui', 'digunakan']) && $this->is_terlambat) {
        //     $this->update(['status' => 'terlambat']);
        //     return true;
        // }
        return false;
    }

    /**
     * Hitung denda keterlambatan (Rp 5.000 per hari)
     */
    public function getDendaAttribute(): int
    {
        if (!$this->is_terlambat) {
            return 0;
        }
        
        $dendaPerHari = 5000;
        return $this->keterlambatan * $dendaPerHari;
    }

    /**
     * Accessor untuk format denda Rupiah
     */
    public function getDendaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->denda, 0, ',', '.');
    }

    /**
     * Boot method untuk event model
     * ⚠️ PERBAIKAN: Menghapus auto-update status menjadi 'terlambat'
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->kode_peminjaman)) {
                $model->kode_peminjaman = self::generateKodePeminjaman();
            }
        });
        
        // ⚠️ PERBAIKAN: Method updating DINONAKTIFKAN agar tidak auto-update ke 'terlambat'
        // Kode ini dihapus/dikomentari karena menyebabkan error
        /*
        static::updating(function ($model) {
            if (in_array($model->status, ['disetujui', 'digunakan']) && $model->tanggal_selesai < now()) {
                $model->status = 'terlambat';
            }
        });
        */
    }

    /**
     * Generate kode peminjaman unik
     */
    public static function generateKodePeminjaman(): string
    {
        $prefix = 'ALAT';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        
        $kode = $prefix . '-' . $date . '-' . $random;
        
        while (self::where('kode_peminjaman', $kode)->exists()) {
            $random = strtoupper(substr(uniqid(), -6));
            $kode = $prefix . '-' . $date . '-' . $random;
        }
        
        return $kode;
    }

    /**
     * Check apakah user bisa membatalkan peminjaman
     */
    public function getCanCancelAttribute(): bool
    {
        return in_array($this->status, ['menunggu', 'disetujui']) 
            && $this->tanggal_mulai > now();
    }

    /**
     * Check apakah user bisa mengembalikan alat
     */
    public function getCanReturnAttribute(): bool
    {
        return in_array($this->status, ['disetujui', 'digunakan']) 
            && $this->tanggal_mulai <= now();
    }

    /**
     * Hitung total jam peminjaman
     */
    public function getTotalJamAttribute(): float
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) {
            return 0;
        }
        
        $diffInHours = $this->tanggal_mulai->diffInHours($this->tanggal_selesai);
        return round($diffInHours, 1);
    }

    /**
     * Accessor untuk total jam label
     */
    public function getTotalJamLabelAttribute(): string
    {
        $totalJam = $this->total_jam;
        
        if ($totalJam >= 24) {
            $hari = floor($totalJam / 24);
            $jam = $totalJam % 24;
            return $hari . ' Hari ' . $jam . ' Jam';
        }
        
        return $totalJam . ' Jam';
    }

    /**
     * Accessor untuk foto dokumentasi URL
     */
    public function getFotoDokumentasiUrlAttribute(): ?string
    {
        if ($this->foto_dokumentasi) {
            return Storage::url($this->foto_dokumentasi);
        }
        return null;
    }

    /**
     * Accessor untuk status apakah sudah difoto
     */
    public function getHasFotoDokumentasiAttribute(): bool
    {
        return !empty($this->foto_dokumentasi);
    }
}