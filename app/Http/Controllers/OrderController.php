<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Validasi sederhana (karena ini MVP, kita asumsikan user sudah login)
        $product = Product::findOrFail($request->product_id);

        // OTOMASI: Membuat Nomor Resi Unik Otomatis
        $trackingNumber = 'BWY-' . strtoupper(Str::random(6)) . rand(100, 999);

        // Simpan ke Database
        Order::create([
            'tracking_number' => $trackingNumber,
            'customer_id' => 3, // ID Customer Andi dari Seeder
            'traveler_id' => $product->traveler_id,
            'product_name' => $product->name,
            'item_category' => 'General',
            'quantity' => 1,
            'total_price' => $product->price + $product->jastip_fee,
            'status' => 'pending',
        ]);

        return redirect()->route('katalog')->with('success', 'Pesanan Berhasil! Nomor Resi Anda: ' . $trackingNumber);
    }
}