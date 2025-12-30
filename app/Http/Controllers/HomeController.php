<?php

namespace App\Http\Controllers;

use App\Mail\PendaftaranEventMail;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class HomeController extends Controller
{
    public function index(Request $request) 
    {
        $banner = Galeri::where('keygaleri', 'banner')->get();
        $website = DB::table('website')->first();
        
        $query = DB::table('events');

        // 1. FILTER KATEGORI (Hanya jika user memilih lewat dropdown)
        // Kita HAPUS default 'Pernikahan' agar Musik/Seminar tetap bisa muncul datanya
        if ($request->has('kategori') && $request->kategori != null) {
            $query->where('kategori', $request->kategori);
        }

        // 2. PENCARIAN NAMA (FIX ERROR)
        // Menggunakan kolom 'nama', BUKAN 'nama_event'
        if ($request->has('cari') && $request->cari != null) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }

        // Ambil data event
        $events = $query->orderBy('tanggal', 'desc')->get();

        // 3. DATA NAMA UNTUK SEARCH (Autocomplete)
        // Mengambil semua nama dari tabel events untuk saran pencarian
        $mempelaiList = DB::table('events')
                        ->select('nama')
                        ->distinct()
                        ->pluck('nama');

        // Ambil daftar kategori untuk filter
        $kategoriList = DB::table('events')
                        ->select('kategori')
                        ->whereNotNull('kategori')
                        ->distinct()
                        ->get();

        return view('index', [
            'title' => $website->nama,
            'active' => 'home',
            'banner' => $banner,
            'events' => $events,
            'kategoriList' => $kategoriList,
            'selectedKategori' => $request->kategori,
            'mempelaiList' => $mempelaiList 
        ]);
    }

    // ... (JANGAN HAPUS function event, registrasiSuccess, eventdaftar di bawahnya) ...
    
    public function event($id)
    {
        $event = DB::table('events')->where('id', $id)->first();
        if (!$event) abort(404, 'Event tidak ditemukan');
        $fields = DB::table('event_labels')->where('idevent', $id)->get();
        $website = DB::table('website')->first();
        return view('event', [
            'title' => $website->nama, 'active' => 'home', 'event' => $event, 'fields' => $fields,
        ]);
    }

    public function registrasiSuccess($id)
    {
        $event = DB::table('events')->where('id', $id)->first();
        if (!$event) abort(404, 'Event tidak ditemukan');
        $kode = session('registrasi_kode');
        $qrcode = session('registrasi_qrcode');
        $nama = session('registrasi_nama');
        $eventNama = session('registrasi_event');
        if (!$kode) return redirect()->route('event', ['id' => $id])->with('error', 'Session expired.');
        $website = DB::table('website')->first();
        return view('event_success', [
            'title' => 'Registrasi Berhasil', 'active' => 'home', 'event' => $event, 'kode' => $kode,
            'qrcode' => $qrcode, 'nama' => $nama, 'eventNama' => $eventNama, 'website' => $website,
        ]);
    }

    public function eventdaftar(Request $request, $id)
    {
        $idPeserta = null;
        try {
            @ini_set('max_execution_time', 300);
            @ini_set('memory_limit', '1024M');
            @set_time_limit(300);

            if (!is_numeric($id) || $id <= 0) {
                return redirect()->back()->with('error', 'ID Event tidak valid.');
            }

            DB::beginTransaction();

            // Ambil event & field
            $event = DB::table('events')->where('id', $id)->first();
            if (!$event) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Event tidak ditemukan.');
            }

            $fields = DB::table('event_labels')->where('idevent', $id)->get();
            $emailTujuan = null;
            $namaTujuan = null;
            $emailFieldId = null;

            foreach ($fields as $field) {
                $value = $request->input('field_' . $field->id);
                if (Str::lower($field->label) === 'email') {
                    $emailTujuan = $value;
                    $emailFieldId = $field->id;
                }
                if (Str::lower($field->label) === 'nama') {
                    $namaTujuan = $value;
                }
            }

            // Cek duplikasi email
            if ($emailTujuan && $emailFieldId) {
                $existingPeserta = DB::table('pesertas')
                    ->join('peserta_form', 'pesertas.id', '=', 'peserta_form.idpeserta')
                    ->where('pesertas.idevent', $id)
                    ->where('peserta_form.idfield', $emailFieldId)
                    ->where('peserta_form.jawaban', trim($emailTujuan))
                    ->first();

                if ($existingPeserta) {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', 'Email ini sudah terdaftar untuk event ini.')
                        ->withInput();
                }
            }

            // Simpan peserta
            $idPeserta = DB::table('pesertas')->insertGetId([
                'idevent' => $id,
                'tanggal' => date('Y-m-d'),
                'status' => 'Sudah Registrasi',
                'kategori' => $request->input('kategori', 'Reguler'),
                'tamuyangdibawa' => $request->input('tamuyangdibawa', 0),
            ]);

            $dataJawaban = [];
            foreach ($fields as $field) {
                $value = $request->input('field_' . $field->id);
                if (is_array($value)) $value = implode(', ', $value);
                $value = $value ?? '';
                $dataJawaban[$field->label] = $value;

                DB::table('peserta_form')->insert([
                    'idpeserta' => $idPeserta,
                    'idfield' => $field->id,
                    'jawaban' => $value,
                ]);
            }

            // 🔹 Generate kode unik & simpan QR ke file
            $kodeUnik = strtoupper(Str::random(8));
            $qrcodeFolder = public_path('uploads/qrcode/');
            if (!is_dir($qrcodeFolder)) mkdir($qrcodeFolder, 0755, true);

            $fileName = $kodeUnik . '.svg';
            $filePath = $qrcodeFolder . $fileName;
            $svg = QrCode::format('svg')->size(250)->generate($kodeUnik);
            file_put_contents($filePath, $svg); // simpan QR ke file

            // Update DB dengan path file QR
            DB::table('pesertas')->where('id', $idPeserta)->update([
                'kode' => $kodeUnik,
                'qrcode' => 'uploads/qrcode/' . $fileName,
            ]);

            DB::commit();

            // Generate PDF dari memory
            $qrcodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($svg);
            $pdf = Pdf::loadView('emails.qrcode_pdf', [
                'event' => $event,
                'dataJawaban' => $dataJawaban,
                'kode' => $kodeUnik,
                'qrcodeBase64' => $qrcodeBase64,
            ]);

            // Kirim email
            if ($emailTujuan) {
                $mail = new PendaftaranEventMail($event, $dataJawaban);
                $mail->attachData($pdf->output(), "Tiket_{$kodeUnik}.pdf", [
                    'mime' => 'application/pdf',
                ]);
                Mail::to($emailTujuan)->send($mail);
            }

            session([
                'registrasi_success' => true,
                'registrasi_kode' => $kodeUnik,
                'registrasi_qrcode' => 'data:image/svg+xml;base64,' . base64_encode($svg),
                'registrasi_nama' => $namaTujuan ?? 'Tamu',
                'registrasi_event' => $event->nama,
            ]);

            return redirect()->route('event.registrasi.success', ['id' => $id]);
        } catch (\Exception $e) {
            DB::rollBack();
            if ($idPeserta) {
                DB::table('peserta_form')->where('idpeserta', $idPeserta)->delete();
                DB::table('pesertas')->where('id', $idPeserta)->delete();
            }
            Log::error('Error eventdaftar: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.')
                ->withInput();
        }
    }
}