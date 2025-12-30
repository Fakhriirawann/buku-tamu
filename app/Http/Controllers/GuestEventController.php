<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanEvent;
use App\Models\Website;
use Illuminate\Support\Str;

class GuestEventController extends Controller
{
    public function create()
    {
        $website = Website::first();
        return view('guest_event_create', [
            'title' => 'Ajukan Event',
            'active' => 'ajukan',
            'website' => $website
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengaju' => 'required',
            'email_pengaju' => 'required|email',
            'wa_pengaju' => 'required',
            'nama_event' => 'required',
            'kategori' => 'required',
            'tanggal' => 'required|date',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'poster' => 'nullable|image|max:2048'
        ]);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $filename = time() . '-' . Str::slug($request->nama_event) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pengajuan'), $filename);
            $posterPath = $filename;
        }

        PengajuanEvent::create([
            'nama_pengaju' => $request->nama_pengaju,
            'email_pengaju' => $request->email_pengaju,
            'wa_pengaju' => $request->wa_pengaju,
            'nama_event' => $request->nama_event,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'poster' => $posterPath,
            'status' => 'pending',
            'wajib_selfie' => $request->has('wajib_selfie') ? 1 : 0
        ]);

        return redirect()->route('ajukan.success')->with([
        'success' => 'Pengajuan berhasil!',
        'nama_pengaju' => $request->nama_pengaju, // Kirim nama agar tampil di halaman sukses
        'nama_event' => $request->nama_event      // Kirim nama event
    ]);
    }
}
