<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;

class BawaySeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@baway.id',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // 2. Buat Akun Traveler
        $traveler = User::create([
            'name' => 'Traveler Budi',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'traveler'
        ]);

        // 3. Buat Akun Customer
        User::create([
            'name' => 'Customer Andi',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer'
        ]);

        // 4. Buat Katalog Produk Singapura
        Product::create([
            'traveler_id' => $traveler->id,
            'name' => 'Garrett Popcorn - Macadamia',
            'origin_country' => 'Singapura',
            'price' => 150000,
            'jastip_fee' => 25000,
            'description' => 'Popcorn khas Singapura. Handcarry, tiba lusa di Batam Center.',
            'is_available' => true
        ]);

        // 5. Buat Katalog Produk Malaysia
        Product::create([
            'traveler_id' => $traveler->id,
            'name' => 'Panadol Extend 100s',
            'origin_country' => 'Malaysia',
            'price' => 120000,
            'jastip_fee' => 20000,
            'description' => 'Stok farmasi Johor Bahru. Ampuh untuk nyeri otot.',
            'is_available' => true
        ]);
    }
}