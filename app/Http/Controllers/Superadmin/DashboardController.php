<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Galeri;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $kategori = Kategori::count();
        $produk = Produk::count();
        $galeri = Galeri::count();

        return view('superadmin.dashboard', [
            'title' => 'Super Admin',
            'active' => 'dashboard',
            'kategori' => $kategori,
            'produk' => $produk,
            'galeri' => $galeri,
            'user' => Auth::user(),
        ]);
    }
}
