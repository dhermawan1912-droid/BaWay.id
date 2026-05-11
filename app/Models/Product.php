<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Mengizinkan pengisian data massal untuk kolom-kolom ini
    protected $fillable = [
        'traveler_id',
        'name',
        'origin_country',
        'price',
        'jastip_fee',
        'description',
        'is_available'
    ];

    // Relasi: Setiap produk dimiliki oleh satu Traveler (User)
    public function traveler()
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }
}