<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count(); 
        $potensiOmzet = Product::sum('jastip_fee');

        // MENGAMBIL DATA PESANAN ASLI
        $orders = Order::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('totalUsers', 'totalProducts', 'totalOrders', 'potensiOmzet', 'orders'));
    }

    // FUNGSI UNTUK MENGUBAH STATUS PESANAN
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Status Resi ' . $order->tracking_number . ' berhasil diperbarui!');
    }
}