<?php
// app/Models/WishlistAlat.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WishlistAlat extends Model
{
    use HasFactory;

    protected $table = 'wishlist_alat';
    
    protected $fillable = [
        'user_id',
        'alat_id'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}