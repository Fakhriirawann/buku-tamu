<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengajuanEvent;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuan = PengajuanEvent::orderBy('created_at', 'desc')->get();
        return view('admin.pengajuan', [
            'title' => 'Daftar Pengajuan',
            'active' => 'pengajuan',
            'pengajuan' => $pengajuan,
            'user' => Auth::user()
        ]);
    }

  public function approve($id)
    {
        $pengajuan = \App\Models\PengajuanEvent::findOrFail($id);
        
        // 1. PINDAHKAN GAMBAR POSTER (Jika Ada)
        $backgroundPath = null;
        if ($pengajuan->poster) {
            $oldPath = public_path('uploads/pengajuan/' . $pengajuan->poster);
            
            // Cek apakah file ada sebelum copy
            if (file_exists($oldPath)) {
                $newFilename = 'approved-' . $pengajuan->poster;
                $newPath = public_path('storage/events/background/' . $newFilename); 
                
                // Pastikan folder tujuan ada
                if (!file_exists(dirname($newPath))) {
                    mkdir(dirname($newPath), 0755, true);
                }

                copy($oldPath, $newPath);
                $backgroundPath = 'events/background/' . $newFilename;
            }
        }

        // 2. BUAT EVENT BARU DI DATABASE
        $newEvent = \App\Models\Event::create([
            'nama' => $pengajuan->nama_event,
            'kategori' => $pengajuan->kategori,
            'deskripsi' => $pengajuan->deskripsi,
            'tanggal' => $pengajuan->tanggal,
            'lokasi' => $pengajuan->lokasi,
            'background' => $backgroundPath,
            'wajib_selfie' => 0 
        ]);

        // 3. 🔥 FIX UTAMA: GENERATE DEFAULT FIELDS (NAMA, EMAIL, HP) 🔥
        // Tanpa ini, form tambah peserta akan kosong!
        $defaultFields = [
            ['label' => 'Nama', 'type' => 'text', 'required' => 1],
            ['label' => 'Email', 'type' => 'email', 'required' => 1],
            ['label' => 'No Telepon', 'type' => 'number', 'required' => 1],
        ];

        foreach ($defaultFields as $field) {
            \Illuminate\Support\Facades\DB::table('event_labels')->insert([
                'idevent' => $newEvent->id,
                'label' => $field['label'],
                'type' => $field['type'],
                'required' => $field['required'],
                'options' => null
            ]);
        }

        // 4. UPDATE STATUS PENGAJUAN
        $pengajuan->update(['status' => 'diterima']);

        return redirect()->route('admin.event.index')->with('success', 'Event disetujui dan Form Pendaftaran berhasil dibuat!');
    }

    public function reject($id)
    {
        $pengajuan = PengajuanEvent::findOrFail($id);
        $pengajuan->update(['status' => 'ditolak']);
        
        return redirect()->back()->with('success', 'Pengajuan event ditolak.');
    }
    
    public function destroy($id)
    {
        $pengajuan = PengajuanEvent::findOrFail($id);
        if($pengajuan->poster && file_exists(public_path('uploads/pengajuan/'.$pengajuan->poster))){
            unlink(public_path('uploads/pengajuan/'.$pengajuan->poster));
        }
        $pengajuan->delete();
        return redirect()->back()->with('success', 'Data dihapus.');
    }
}