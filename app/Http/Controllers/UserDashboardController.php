<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Statistik master data (global)
        $totalKategori = Kategori::count();
        $totalProduk   = Produk::count();

        // Statistik transaksi milik user yang login
        $totalTransaksi = Transaksi::where('user_id', $user->id)->count();
        $omzet = Transaksi::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->sum('total');

        // Transaksi terbaru milik user (5 data)
        $transaksiTerbaru = Transaksi::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $data = [
            'title'             => 'Dashboard User',
            'totalKategori'     => $totalKategori,
            'totalProduk'       => $totalProduk,
            'totalTransaksi'    => $totalTransaksi,
            'omzet'             => $omzet,
            'transaksiTerbaru'  => $transaksiTerbaru,
            'content'           => 'user.dashboard.index',
        ];

        return view('admin.layouts.wrapper', $data);
    }
}