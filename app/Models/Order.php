<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Mengizinkan kolom-kolom ini diisi secara otomatis
    protected $fillable = [
        'tracking_number',
        'customer_id',
        'traveler_id',
        'product_name',
        'item_category',
        'quantity',
        'total_price',
        'status',
        'purchased_at',
        'arrived_at',
        'completed_at',
        'receipt_pdf_path',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function traveler()
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }
}