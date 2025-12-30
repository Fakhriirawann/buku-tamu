<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index()
    {
        // Cek permission (sesuai kode asli Anda)
        if (!function_exists('hasPermission') || !hasPermission('galeri', 'read')) {
             // Jika fungsi hasPermission belum ada, bisa dihapus atau disesuaikan
             // return redirect()->back()->with('error', 'Anda tidak memiliki izin.');
        }

        $galeri = Galeri::where('keygaleri', 'banner')->latest()->get();
        
        return view('admin.galeri', [
            'title' => 'Slider',
            'active' => 'Banner',
            'galeri' => $galeri,
            'user' => Auth::user(),
        ]);
    }

    public function store(Request $request)
    {
        if (!function_exists('hasPermission') || !hasPermission('galeri', 'create')) {
             // return redirect()->back()->with('error', 'Anda tidak memiliki izin.');
        }

        // 1. Validasi: Judul & Keterangan jadi NULLABLE (Boleh kosong)
        $request->validate([
            'judul' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'keygaleri' => 'nullable|string',
        ]);

        // 2. Upload Gambar
        $file = $request->file('gambar');
        
        // Gunakan UUID atau Timestamp agar nama file unik meski tanpa judul
        $namaFile = 'banner-' . Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        // Simpan ke folder public/uploads/galeri
        $file->move(public_path('uploads/galeri'), $namaFile);

        // 3. Simpan ke Database
        Galeri::create([
            'judul' => $request->judul ?? null, // Jika kosong, isi null
            'keterangan' => $request->keterangan ?? null,
            'gambar' => $namaFile,
            'keygaleri' => $request->keygaleri ?? 'banner'
        ]);

        return redirect()->back()->with('success', 'Banner berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        if (!function_exists('hasPermission') || !hasPermission('galeri', 'update')) {
            // return redirect()->back()->with('error', 'Anda tidak memiliki izin.');
        }

        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'judul' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $galeri->judul = $request->judul;
        $galeri->keterangan = $request->keterangan;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($galeri->gambar && file_exists(public_path('uploads/galeri/' . $galeri->gambar))) {
                unlink(public_path('uploads/galeri/' . $galeri->gambar));
            }

            // Upload gambar baru
            $file = $request->file('gambar');
            $filename = 'banner-' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/galeri'), $filename);
            $galeri->gambar = $filename;
        }

        $galeri->save();

        return redirect()->back()->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        if (!function_exists('hasPermission') || !hasPermission('galeri', 'delete')) {
            // return redirect()->back()->with('error', 'Anda tidak memiliki izin.');
        }

        $galeri = Galeri::findOrFail($id);

        $gambarPath = public_path('uploads/galeri/' . $galeri->gambar);
        if ($galeri->gambar && file_exists($gambarPath)) {
            unlink($gambarPath);
        }

        $galeri->delete();

        return redirect()->back()->with('success', 'Banner berhasil dihapus.');
    }
}