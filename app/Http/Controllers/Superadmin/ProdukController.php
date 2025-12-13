<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->latest()->get();
        $kategori = Kategori::get();

        return view('superadmin.produk', [
            'title' => 'Produk',
            'active' => 'produk',
            'produk' => $produk,
            'kategori' => $kategori,
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'namaproduk' => 'required|string|max:255',
            'idkategori' => 'required|exists:kategoris,idkategori',
            'harga' => 'required|numeric',
        ]);

        Produk::create($data);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $request->validate([
            'namaproduk' => 'required|string|max:255',
            'idkategori' => 'required|exists:kategoris,idkategori',
            'harga' => 'required|numeric',
        ]);

        $produk->update($data);

        return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }
}
