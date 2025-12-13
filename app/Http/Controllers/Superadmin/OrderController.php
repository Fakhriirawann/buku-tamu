<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $transaksi = Order::with('produk', 'kategori')->latest()->get();

        return view('superadmin.order', [
            'title' => 'Order',
            'active' => 'order',
            'transaksi' => $transaksi,
            'user' => Auth::user(),
        ]);
    }

    public function destroy(string $id)
    {
        $produk = Order::findOrFail($id);
        $produk->delete();

        return redirect()->back()->with('success', 'Order berhasil dihapus.');
    }
}
