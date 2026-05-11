<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product; // Wajib dipanggil agar rute katalog bisa membaca database

// 1. Halaman Awal / Landing Page (Akses: http://127.0.0.1:8000/)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// 2. Halaman Utama / Katalog Jastip Dinamis (Akses: http://127.0.0.1:8000/katalog)
Route::get('/katalog', function () {
    // Mengambil semua produk yang 'is_available' bernilai true, beserta relasi traveler-nya
    $products = Product::with('traveler')->where('is_available', true)->get();
    
    return view('welcome', compact('products')); 
})->name('katalog');

// 3. Rute Tampilan Login & Register
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
// Tambahkan di baris paling atas (di bawah <?php bersama use lainnya)
use App\Http\Controllers\AdminController;

// ... (rute yang sudah ada sebelumnya biarkan saja) ...

// Rute Dashboard Admin
Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
use App\Http\Controllers\OrderController;

// ... rute lainnya ...

Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
use App\Models\Order;

// ... (rute-rute sebelumnya biarkan saja) ...

// Rute Pelacakan Pesanan Customer
Route::get('/pelacakan', function () {
    // Mengambil semua pesanan milik Customer (ID: 3) diurutkan dari yang terbaru
    $orders = Order::where('customer_id', 3)->orderBy('created_at', 'desc')->get();
    
    return view('customer.dashboard', compact('orders'));
})->name('pelacakan');
// Rute untuk memproses perubahan status pesanan oleh Admin
Route::post('/admin/order/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.order.update');