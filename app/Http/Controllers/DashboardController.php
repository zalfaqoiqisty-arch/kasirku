<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalKategori = Kategori::count();
        $totalProduk   = Produk::count();
        $totalTransaksi = Transaksi::count();

        // Omzet dari transaksi yang sudah selesai
        $omzet = Transaksi::where('status', 'selesai')->sum('total');

        // Transaksi terbaru (5 data)
        $transaksiTerbaru = Transaksi::latest()->take(5)->get();

        $data = [
            'title'             => 'Dashboard',
            'totalKategori'     => $totalKategori,
            'totalProduk'       => $totalProduk,
            'totalTransaksi'    => $totalTransaksi,
            'omzet'             => $omzet,
            'transaksiTerbaru'  => $transaksiTerbaru,
            'content'           => 'admin.dashboard.index',
        ];

        return view('admin.layouts.wrapper', $data);
    }
}