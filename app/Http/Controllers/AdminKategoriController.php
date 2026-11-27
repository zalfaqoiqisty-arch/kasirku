<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class AdminKategoriController extends Controller
{
    public function index()
    {
        //die('masuk');
        $data = [
            'title'    => 'Manajemen Kategori',
            'kategori' => Kategori::get(),
            'content'  => 'admin/kategori/index'
        ];
        return view('admin.layouts.wrapper', $data);
    }

    public function create()
    {
        $data = [
            'title'   => 'Tambah Kategori',
            'content' => 'admin/kategori/create'
        ];
        return view('admin.layouts.wrapper', $data);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:kategoris'
        ]);

        Kategori::create($data);
        return redirect()->back();
    }
}