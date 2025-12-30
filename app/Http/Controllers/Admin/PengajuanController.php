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
        // 1. Ambil Data Pengajuan
        $pengajuan = \App\Models\PengajuanEvent::findOrFail($id);
        
        // 2. Proses Pindahkan Poster (Jika Ada)
        $backgroundPath = null;
        if ($pengajuan->poster) {
            $oldPath = public_path('uploads/pengajuan/' . $pengajuan->poster);
            
            // Cek fisik file
            if (file_exists($oldPath)) {
                $newFilename = 'approved-' . $pengajuan->poster;
                $newPath = public_path('storage/events/background/' . $newFilename); 
                
                // Buat folder jika belum ada
                if (!file_exists(dirname($newPath))) {
                    mkdir(dirname($newPath), 0755, true);
                }

                // Copy file
                copy($oldPath, $newPath);
                $backgroundPath = 'events/background/' . $newFilename;
            }
        }

        // 3. BUAT EVENT BARU DI TABEL EVENTS
        // Gunakan DB Transaction agar aman
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $newEvent = \App\Models\Event::create([
                'nama' => $pengajuan->nama_event,
                'kategori' => $pengajuan->kategori,
                'deskripsi' => $pengajuan->deskripsi,
                'tanggal' => $pengajuan->tanggal,
                'lokasi' => $pengajuan->lokasi,
                'background' => $backgroundPath,
                'wajib_selfie' => $pengajuan->wajib_selfie
            ]);

            // 4. 🔥 FIX UTAMA: GENERATE KOLOM OTOMATIS (NAMA, EMAIL, HP) 🔥
            // Array kolom standar yang wajib ada
            $defaultFields = [
                ['label' => 'Nama', 'type' => 'text', 'required' => 1],
                ['label' => 'Email', 'type' => 'email', 'required' => 1], // <-- Pastikan ini ada
                ['label' => 'No Telepon', 'type' => 'number', 'required' => 1],
            ];

            // Masukkan ke tabel event_labels
            foreach ($defaultFields as $field) {
                \Illuminate\Support\Facades\DB::table('event_labels')->insert([
                    'idevent' => $newEvent->id,
                    'label' => $field['label'],
                    'type' => $field['type'],
                    'required' => $field['required'],
                    'options' => null
                ]);
            }

            // 5. Update Status Pengajuan Jadi Diterima
            $pengajuan->update(['status' => 'diterima']);
            
            \Illuminate\Support\Facades\DB::commit();

            return redirect()->route('admin.event.index')->with('success', 'Event berhasil disetujui dan Form Pendaftaran (Nama, Email, HP) telah dibuat!');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyetujui event: ' . $e->getMessage());
        }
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