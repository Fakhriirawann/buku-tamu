<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Eventlabel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Image as Image;
use PclZip;
use Yajra\DataTables\Facades\DataTables;
use ZipArchive;

class EventController extends Controller
{
    public function index(Request $request)
    {
        // Jika request AJAX (DataTables)
        if ($request->ajax()) {
            $query = Event::query();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('logo', function ($row) {
                    return '<img src="' . asset('storage/' . $row->logo) . '" width="60" class="img-thumbnail">';
                })
                ->addColumn('background', function ($row) {
                    return '<img src="' . asset('storage/' . $row->background) . '" width="60" class="img-thumbnail">';
                })
                ->addColumn('deskripsi', function ($row) {
                    // ✅ tampilkan HTML penuh dari CKEditor
                    return $row->deskripsi ? $row->deskripsi : '<em>Tidak ada deskripsi</em>';
                })
                ->addColumn('link_pendaftaran', function ($row) {
                    $url = url('/event/' . $row->id);
                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-info">
                        <i class="fas fa-link"></i> Link
                    </a>
                    <button class="btn btn-sm btn-secondary" onclick="copyToClipboard(\'' . $url . '\')">
                        <i class="fas fa-copy"></i> Copy
                    </button>';
                })
                ->addColumn('aksi', function ($row) {
                    $btn = '';

                    // Untuk modal edit, kirim deskripsi mentah tapi escape kutip supaya tidak rusak
                    $deskripsiAttr = htmlspecialchars($row->deskripsi, ENT_QUOTES, 'UTF-8');

                    // Tombol Download QRCode
                    $btn .= '<a href="' . url('admin/event/download-qrcode/' . $row->id) . '"
                        class="btn btn-primary btn-sm">
                        <i class="fas fa-download"></i>
                    </a> ';


                    // Tombol Peserta
                    $btn .= '<a href="' . url('admin/eventpeserta/' . $row->id) . '"
                        class="btn btn-success btn-sm">
                        <i class="fas fa-users"></i>
                    </a> ';

                    // Tombol Edit
                    // Di dalam function index EventController.php
                    $btn .= '<button class="btn btn-warning btn-sm btnEdit"
                    data-id="' . $row->id . '"
                    data-nama="' . e($row->nama) . '"
                    data-kategori="' . e($row->kategori) . '"
                    data-deskripsi="' . $deskripsiAttr . '"
                    data-tanggal="' . $row->tanggal . '"
                    data-selfie="' . $row->wajib_selfie . '">  <i class="fas fa-edit"></i>
                    </button> ';

                    // Tombol Detail
                    $btn .= '<a href="' . url('admin/eventlabel/' . $row->id) . '"
                        class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i>
                    </a> ';

                    $btn .= '<a href="' . route('admin.printkartu', $row->id) . '"
                            target="_blank"
                            onclick="window.open(this.href, \'_blank\', \'width=1000,height=800\'); return false;"
                            class="btn btn-primary btn-sm me-1">
                            <i class="fas fa-id-card"></i> Cetak Kartu Semua
                        </a>';


                    // Tombol Hapus
                    $btn .= '<button class="btn btn-danger btn-sm btnHapus"
                        data-id="' . $row->id . '">
                        <i class="fas fa-trash"></i>
                    </button>';

                    return $btn;
                })
                // ✅ karena deskripsi berisi HTML, tambahkan ke rawColumns
                ->rawColumns(['logo', 'background', 'deskripsi', 'link_pendaftaran', 'aksi'])
                ->make(true);
        }


        return view('admin.event', [
            'title' => 'Event',
            'active' => 'event',
            'user' => Auth::user(),
        ]);
    }

    public function printKartu($idevent)
    {
        // Ambil semua peserta dari event
        $pesertas = DB::table('pesertas')
            ->where('idevent', $idevent)
            ->get();

        foreach ($pesertas as $peserta) {
            // Ambil nama dari peserta_form
            $nama = DB::table('peserta_form')
                ->join('event_labels', 'event_labels.id', '=', 'peserta_form.idfield')
                ->where('peserta_form.idpeserta', $peserta->id)
                ->whereRaw("LOWER(event_labels.label) = 'nama'")
                ->value('peserta_form.jawaban');

            $peserta->nama = $nama ?: 'Peserta-' . $peserta->id;
            $peserta->qrcodeUrl = asset($peserta->qrcode);
        }

        return view('admin.event_print_kartu', compact('pesertas'));
    }




    // public function downloadQRCodes($eventId)
    // {
    //     // Ambil peserta
    //     $peserta = DB::table('pesertas')->where('idevent', $eventId)->get();

    //     if ($peserta->isEmpty()) {
    //         return back()->with('error', 'Tidak ada peserta untuk event ini.');
    //     }

    //     // Temp folder (system temp)
    //     $sysTemp = sys_get_temp_dir();
    //     $tempFolder = rtrim($sysTemp, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'qr_temp_' . time();

    //     if (!is_dir($tempFolder)) {
    //         mkdir($tempFolder, 0777, true);
    //     }

    //     $filesForZip = [];

    //     foreach ($peserta as $p) {
    //         // Ambil nama peserta dari peserta_form -> label "Nama"
    //         $nama = DB::table('peserta_form')
    //             ->join('event_labels', 'event_labels.id', '=', 'peserta_form.idfield')
    //             ->where('peserta_form.idpeserta', $p->id)
    //             ->where('event_labels.label', 'Nama')
    //             ->value('peserta_form.jawaban');

    //         if (!$nama) {
    //             $nama = "Peserta-" . $p->id;
    //         }

    //         // Bersihkan nama agar aman untuk filename
    //         $safeName = preg_replace('/[^\w\- ]+/u', '', $nama);
    //         $safeName = trim($safeName);
    //         $safeName = str_replace(' ', '-', $safeName);
    //         $svgPath = public_path($p->qrcode);

    //         if (!file_exists($svgPath)) {
    //             continue;
    //         }

    //         // Nama file baru di temp folder
    //         $newFileName = $safeName . '-qr.svg';
    //         $tempFilePath = $tempFolder . DIRECTORY_SEPARATOR . $newFileName;

    //         // Copy ke temp (rename)
    //         copy($svgPath, $tempFilePath);

    //         $filesForZip[] = [
    //             'path' => $tempFilePath,
    //             'name' => $newFileName,
    //         ];
    //     }

    //     if (empty($filesForZip)) {
    //         // cleanup
    //         @rmdir($tempFolder);
    //         return back()->with('error', 'Tidak ada file QR yang ditemukan untuk di-zip.');
    //     }

    //     // Nama zip di temp
    //     $zipFileName = "qrcode-event-{$eventId}-" . time() . ".zip";
    //     $zipPath = $tempFolder . DIRECTORY_SEPARATOR . $zipFileName;

    //     // Jika ZipArchive tersedia, gunakan ZipArchive (direkomendasikan)
    //     if (class_exists('ZipArchive')) {
    //         $zip = new \ZipArchive();
    //         if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
    //             // cleanup temp files
    //             foreach ($filesForZip as $f) {
    //                 @unlink($f['path']);
    //             }
    //             @rmdir($tempFolder);
    //             return back()->with('error', 'Gagal membuat file ZIP dengan ZipArchive.');
    //         }

    //         // tambahkan file ke zip
    //         foreach ($filesForZip as $f) {
    //             $zip->addFile($f['path'], $f['name']);
    //         }
    //         $zip->close();
    //     } else {
    //         // fallback ke PclZip (pure PHP) — pastikan package pclzip terinstall
    //         if (!class_exists('\PclZip')) {
    //             // cleanup temp files
    //             foreach ($filesForZip as $f) {
    //                 @unlink($f['path']);
    //             }
    //             @rmdir($tempFolder);
    //             return back()->with('error', 'Tidak ada ZipArchive dan PclZip tidak terpasang.');
    //         }

    //         // PclZip expects array of file paths; we'll set PCLZIP_OPT_ADD_PATH to remove tempFolder prefix
    //         $archive = new \PclZip($zipPath);

    //         $addFiles = array_map(function ($f) {
    //             return $f['path'];
    //         }, $filesForZip);
    //         $v_list = $archive->create($addFiles, PCLZIP_OPT_REMOVE_PATH, $tempFolder);
    //         if ($v_list == 0) {
    //             // cleanup temp files
    //             foreach ($filesForZip as $f) {
    //                 @unlink($f['path']);
    //             }
    //             @rmdir($tempFolder);
    //             return back()->with('error', 'PclZip error: ' . $archive->errorInfo(true));
    //         }
    //     }

    //     // Setelah zip dibuat, kita boleh hapus file temp (zip sudah berisi salinan)
    //     foreach ($filesForZip as $f) {
    //         @unlink($f['path']);
    //     }
    //     // jangan hapus folder temp karena zip ada di sana; kita akan download lalu hapus zip setelah send

    //     if (!file_exists($zipPath)) {
    //         return back()->with('error', 'ZIP tidak ditemukan setelah proses pembuatan.');
    //     }

    //     // Kembalikan file zip dan hapus file zip setelah dikirim
    //     return response()->download($zipPath)->deleteFileAfterSend(true);
    // }

    public function showQrPage($eventId)
    {
        $peserta = DB::table('pesertas')
            ->where('idevent', $eventId)
            ->get();

        foreach ($peserta as $p) {
            $nama = DB::table('peserta_form')
                ->join('event_labels', 'event_labels.id', '=', 'peserta_form.idfield')
                ->where('peserta_form.idpeserta', $p->id)
                ->where('event_labels.label', 'Nama')
                ->value('peserta_form.jawaban');

            $p->nama = $nama ?: 'Peserta-' . $p->id;
            $p->qrcodeUrl = asset($p->qrcode); // URL publik SVG
        }

        return view('admin.qr-download', [
            'peserta' => $peserta,
            'eventId' => $eventId,
            'title' => 'Event',
            'active' => 'event',
            'user' => Auth::user(),
        ]);
    }

    // Terima file JPG dari JS dan buat ZIP
    public function downloadQRcodes(Request $request)
    {
        $eventId = $request->eventId;
        $files = $request->file('files'); // array file JPG

        if (!$files || count($files) === 0) {
            return back()->with('error', 'Tidak ada file yang dikirim.');
        }

        $zipPath = sys_get_temp_dir() . '/qrcode-event-' . $eventId . '-' . time() . '.zip';

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Gagal membuat ZIP.');
        }

        foreach ($files as $file) {
            $zip->addFile($file->getPathname(), $file->getClientOriginalName());
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:50', // <--- TAMBAHKAN INI
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png',
            'background' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        // Upload file
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('events/logo', 'public');
        }
        if ($request->hasFile('background')) {
            $data['background'] = $request->file('background')->store('events/background', 'public');
        }
        $data['wajib_selfie'] = $request->has('wajib_selfie') ? 1 : 0;
        // Simpan event
        $event = Event::create($data);

        // 🔹 Tambahkan label Nama dan Email otomatis jika belum ada
        $defaultLabels = [];

        // Cek apakah label Nama sudah ada
        if (!Eventlabel::where('idevent', $event->id)->where('label', 'Nama')->exists()) {
            $defaultLabels[] = [
                'idevent' => $event->id,
                'label' => 'Nama',
                'type' => 'text',
                'options' => null,
                'required' => 1,
            ];
        }

        // Cek apakah label Email sudah ada
        if (!Eventlabel::where('idevent', $event->id)->where('label', 'Email')->exists()) {
            $defaultLabels[] = [
                'idevent' => $event->id,
                'label' => 'Email',
                'type' => 'text',
                'options' => null,
                'required' => 0,
            ];
        }
        if (!Eventlabel::where('idevent', $event->id)->where('label', 'No Telepon')->exists()) {
            $defaultLabels[] = [
                'idevent' => $event->id,
                'label' => 'No Telepon', // Penamaan harus konsisten agar terdeteksi fitur WA
                'type' => 'number',      // Type number agar muncul keyboard angka di HP
                'options' => null,
                'required' => 1,         // Wajib diisi (1) atau tidak (0)
            ];
        }

        // Simpan semua label default sekaligus
        if (!empty($defaultLabels)) {
            Eventlabel::insert($defaultLabels);
        }

        return response()->json(['success' => 'Event berhasil ditambahkan dan label Nama & Email otomatis dibuat.']);
    }


    public function update(Request $request, $id)
    {

        $event = Event::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:50', // <--- TAMBAHKAN INI
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png',
            'background' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('events/logo', 'public');
        }
        if ($request->hasFile('background')) {
            $data['background'] = $request->file('background')->store('events/background', 'public');
        }
        $data['wajib_selfie'] = $request->has('wajib_selfie') ? 1 : 0;
        $event->update($data);

        return response()->json(['success' => 'Event berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        // Ambil event
        $event = Event::findOrFail($id);

        $pesertas = DB::table('pesertas')->where('idevent', $id)->pluck('id');

        DB::table('peserta_form')->whereIn('idpeserta', $pesertas)->delete();

        DB::table('pesertas')->where('idevent', $id)->delete();

        DB::table('event_labels')->where('idevent', $id)->delete();

        $event->delete();

        return response()->json(['success' => 'Event beserta semua data terkait berhasil dihapus.']);
    }


    public function show($id)
    {
        $event = Event::findOrFail($id);
        return response()->json($event);
    }

    // eventlabel
    public function eventlabel($idevent)
    {
        $eventlabel = Eventlabel::where('idevent', $idevent)->get();

        return view('admin.eventlabel', [
            'title' => 'Event Label',
            'active' => 'eventlabel',
            'eventlabel' => $eventlabel,
            'idevent' => $idevent,
            'user' => Auth::user(),
        ]);
    }

    public function eventlabelsimpan(Request $request)
    {
        $request->validate([
            'idevent' => 'required|integer',
            'label' => 'nullable|string',
            'type' => 'nullable|string',
        ]);

        $idevent = $request->idevent;

        // Cek apakah sudah ada label Nama & Email di DB
        $hasNama = Eventlabel::where('idevent', $idevent)->where('label', 'Nama')->exists();
        $hasEmail = Eventlabel::where('idevent', $idevent)->where('label', 'Email')->exists();

        // Buat array untuk label default
        $defaultLabels = [];

        if (!$hasNama) {
            $defaultLabels[] = [
                'idevent' => $idevent,
                'label' => 'Nama',
                'type' => 'text',
                'options' => null,
                'required' => 1,
            ];
        }

        if (!$hasEmail) {
            $defaultLabels[] = [
                'idevent' => $idevent,
                'label' => 'Email',
                'type' => 'text',
                'options' => null,
                'required' => 0,
            ];
        }

        // Simpan label tambahan jika user isi manual
        if ($request->filled('label')) {
            $defaultLabels[] = [
                'idevent' => $idevent,
                'label' => $request->label,
                'type' => $request->type,
                'options' => $request->options,
                'required' => $request->has('required') ? 1 : 0,
            ];
        }

        // Insert semua label sekaligus
        if (!empty($defaultLabels)) {
            Eventlabel::insert($defaultLabels);
        }

        return redirect()->back()->with('success', 'Label berhasil disimpan!');
    }


    public function eventlabelupdate(Request $request, $id)
    {
        $request->validate([
            'label' => 'required|string',
            'type' => 'required|string',
        ]);

        $label = Eventlabel::findOrFail($id);

        $label->update([
            'label' => $request->label,
            'type' => $request->type,
            'options' => $request->options,
            'required' => $request->has('required') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Label berhasil diperbarui!');
    }

    public function eventlabelhapus($id)
    {
        $label = Eventlabel::findOrFail($id);
        $label->delete();
        return redirect()->back()->with('success', 'Label berhasil dihapus!');
    }

    public function eventhadir($kode)
    {
        // Ambil data peserta berdasarkan kode
        $peserta = DB::table('pesertas')
            ->where('kode', $kode)
            ->first();

        if (!$peserta) {
            return redirect()->back()->with('error', 'Kode QR tidak valid!');
        }

        // Cek apakah sudah hadir
        if ($peserta->status == 'Hadir') {
            return redirect()->back()->with('info', 'Peserta sudah melakukan check-in sebelumnya.');
        }

        // Ambil nama dari peserta_form
        $namaField = DB::table('event_labels')
            ->where('idevent', $peserta->idevent)
            ->whereRaw('LOWER(label) = ?', ['nama'])
            ->first();

        $nama = '-';
        if ($namaField) {
            $namaData = DB::table('peserta_form')
                ->where('idpeserta', $peserta->id)
                ->where('idfield', $namaField->id)
                ->first();
            if ($namaData) {
                $nama = $namaData->jawaban;
            }
        }

        // Simpan kode di session untuk proses selanjutnya
        session(['qr_kode' => $kode, 'qr_nama' => $nama, 'qr_peserta_id' => $peserta->id]);

        // Redirect ke halaman konfirmasi tamu
        return redirect()->route('admin.eventhadir.confirm', ['kode' => $kode]);
    }

    public function eventhadirConfirm($kode)
    {
        // Ambil dari session
        $nama = session('qr_nama', 'Tamu');
        $pesertaId = session('qr_peserta_id');

        if (!$pesertaId) {
            return redirect()->back()->with('error', 'Session expired. Silakan scan ulang QR code.');
        }

        return view('admin.eventhadir_confirm', [
            'title' => 'Konfirmasi Kehadiran',
            'active' => 'peserta',
            'nama' => $nama,
            'kode' => $kode,
            'user' => Auth::user(),
        ]);
    }

    public function eventhadirSave(Request $request, $kode)
    {
        $request->validate([
            'tamuyangdibawa' => 'required|integer|min:0',
        ]);

        $pesertaId = session('qr_peserta_id');
        if (!$pesertaId) {
            return redirect()->back()->with('error', 'Session expired. Silakan scan ulang QR code.');
        }

        // Update status, jumlah tamu, dan jam kedatangan
        DB::table('pesertas')
            ->where('id', $pesertaId)
            ->update([
                'status' => 'Hadir',
                'tamuyangdibawa' => $request->tamuyangdibawa,
                'jam_kedatangan' => now()->format('H:i:s'),
            ]);

        // Clear session
        session()->forget(['qr_kode', 'qr_nama', 'qr_peserta_id']);

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil dihadirkan!');
    }
}
