<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{

    public function index()
    {
        // jumlah produk
        $totalProduk = Product::count();

        // jumlah pesanan
        $totalPesanan = Order::count();

        // pesanan terbaru (5 data)
        $pesananTerbaru = Order::latest()->take(5)->get();

        // total penghasilan (hanya yang sudah bayar)
        $totalPenghasilan = Order::where('payment_status', 'sudah bayar')
            ->sum('total_price');

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'pesananTerbaru',
            'totalPenghasilan'
        ));
    }
}
