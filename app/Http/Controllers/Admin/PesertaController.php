<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PendaftaranEventMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;

class PesertaController extends Controller
{
    // 1. Function Index (Semua Event)
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = DB::table('pesertas')
                ->leftJoin('events', 'pesertas.idevent', '=', 'events.id')
                ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS nama FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'nama') AS f_nama"), 'pesertas.id', '=', 'f_nama.idpeserta')
                ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS email FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'email') AS f_email"), 'pesertas.id', '=', 'f_email.idpeserta')
                ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS telepon FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) LIKE '%telepon%' OR LOWER(el.label) LIKE '%wa%' OR LOWER(el.label) LIKE '%hp%' OR LOWER(el.label) LIKE '%whatsapp%') AS f_telepon"), 'pesertas.id', '=', 'f_telepon.idpeserta')
                ->select(
                    'pesertas.id', 'pesertas.tanggal', 'pesertas.status', 'pesertas.kategori', 'pesertas.jam_kedatangan', 'pesertas.kode', 'pesertas.qrcode', 
                    'pesertas.foto_kehadiran',
                    'events.nama as event_nama',
                    'events.wajib_selfie',
                    DB::raw('COALESCE(f_nama.nama, "-") as nama'),
                    DB::raw('COALESCE(f_email.email, "-") as email'),
                    DB::raw('COALESCE(f_telepon.telepon, "-") as telepon')
                );

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('jam_kedatangan', function ($row) { return $row->jam_kedatangan ?: '-'; })
                ->editColumn('email', function ($row) { return $row->email ?: '-'; })
                ->addColumn('telepon', function ($row) { return $row->telepon ?: '-'; })
                
                // Kolom Foto
                ->addColumn('foto', function ($row) {
                    if ($row->foto_kehadiran) {
                        $url = asset($row->foto_kehadiran);
                        return '<img src="'.$url.'" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; cursor: pointer;" onclick="window.open(this.src, \'_blank\')" title="Klik untuk memperbesar">';
                    }
                    return '<span class="text-muted text-xs">-</span>';
                })

                ->addColumn('aksi', function ($row) { return $this->btnAksi($row); })

                // --- PERBAIKAN SEARCH BAR (FILTER COLUMN) ---
                ->filterColumn('nama', function ($query, $keyword) {
                    $query->whereRaw('LOWER(f_nama.nama) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('email', function ($query, $keyword) {
                    $query->whereRaw('LOWER(f_email.email) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('telepon', function ($query, $keyword) {
                    $query->whereRaw('LOWER(f_telepon.telepon) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('event_nama', function ($query, $keyword) {
                    $query->whereRaw('LOWER(events.nama) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('kode', function ($query, $keyword) {
                    $query->whereRaw('LOWER(pesertas.kode) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                
                ->rawColumns(['aksi', 'foto']) 
                ->make(true);
        }
        return $this->viewStatistik();
    }

    // 2. Function Event Peserta (Per Event)
  // =========================================================================
    // 2. HALAMAN PER EVENT (TAB NAVIGASI)
    // =========================================================================
    public function eventpeserta(Request $request, $idevent)
    {
        if ($request->ajax()) {
            $query = DB::table('pesertas')
                ->leftJoin('events', 'pesertas.idevent', '=', 'events.id')
                ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS nama FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'nama') AS f_nama"), 'pesertas.id', '=', 'f_nama.idpeserta')
                ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS email FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'email') AS f_email"), 'pesertas.id', '=', 'f_email.idpeserta')
                ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS telepon FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) LIKE '%telepon%' OR LOWER(el.label) LIKE '%wa%' OR LOWER(el.label) LIKE '%hp%' OR LOWER(el.label) LIKE '%whatsapp%') AS f_telepon"), 'pesertas.id', '=', 'f_telepon.idpeserta')
                ->where('pesertas.idevent', $idevent)
                ->select(
                    'pesertas.id', 'pesertas.tanggal', 'pesertas.status', 'pesertas.kategori', 'pesertas.jam_kedatangan', 'pesertas.kode', 'pesertas.qrcode',
                    'pesertas.foto_kehadiran',
                    'events.nama as event_nama',
                    'events.wajib_selfie',
                    DB::raw('COALESCE(f_nama.nama, "-") as nama'),
                    DB::raw('COALESCE(f_email.email, "-") as email'),
                    DB::raw('COALESCE(f_telepon.telepon, "-") as telepon')
                );

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('jam_kedatangan', function ($row) { return $row->jam_kedatangan ?: '-'; })
                ->editColumn('email', function ($row) { return $row->email ?: '-'; })
                ->addColumn('telepon', function ($row) { return $row->telepon ?: '-'; })
                
                ->addColumn('foto', function ($row) {
                    if ($row->foto_kehadiran) {
                        $url = asset($row->foto_kehadiran);
                        return '<img src="'.$url.'" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; cursor: pointer;" onclick="window.open(this.src, \'_blank\')" title="Klik untuk memperbesar">';
                    }
                    return '<span class="text-muted text-xs">-</span>';
                })

                ->addColumn('aksi', function ($row) { return $this->btnAksi($row); })

                // --- SEARCH BAR FIX ---
                ->filterColumn('nama', function ($query, $keyword) {
                    $query->whereRaw('LOWER(f_nama.nama) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('email', function ($query, $keyword) {
                    $query->whereRaw('LOWER(f_email.email) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('telepon', function ($query, $keyword) {
                    $query->whereRaw('LOWER(f_telepon.telepon) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('kode', function ($query, $keyword) {
                    $query->whereRaw('LOWER(pesertas.kode) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw('LOWER(pesertas.status) LIKE ?', ["%".strtolower($keyword)."%"]);
                })
                ->filterColumn('kategori', function ($query, $keyword) {
                    $query->whereRaw('LOWER(pesertas.kategori) LIKE ?', ["%".strtolower($keyword)."%"]);
                })

                ->rawColumns(['aksi', 'foto']) 
                ->make(true);
        }

      // --- STATISTIK ---
        $totalRegistrasi = DB::table('pesertas')->where('idevent', $idevent)->where('status', 'Sudah Registrasi')->count();
        $totalHadir = DB::table('pesertas')->where('idevent', $idevent)->where('status', 'Hadir')->count();
        $totalTamu = DB::table('pesertas')->where('idevent', $idevent)->sum(DB::raw('COALESCE(tamuyangdibawa, 0)'));
        $totalUndangan = DB::table('pesertas')->where('idevent', $idevent)->count() + $totalTamu;

        $events = DB::table('events')->orderBy('nama')->get(); 

        return view('admin.eventpeserta', [
            'title' => 'Peserta', 
            'active' => 'peserta', 
            'idevent' => $idevent, 
            'user' => Auth::user(),
            
            // ✅ KUNCI PERBAIKAN: Mapping variabel agar sesuai dengan View ($jumlah...)
            'jumlahRegistrasi' => $totalRegistrasi, 
            'jumlahHadir' => $totalHadir,
            
            'totalTamu' => $totalTamu, 
            'totalUndangan' => $totalUndangan,
            'events' => $events 
        ]);
    }
    // =========================================================================
    // HELPER FUNCTIONS (Tombol Aksi, View Statistik, API Stats)
    // =========================================================================

    private function btnAksi($row) {
        $nomorHP = $row->telepon;
        $waLink = '#';
        $hpClean = '';
        
        if ($nomorHP != '-' && $nomorHP != '') {
            $hpClean = preg_replace('/[^0-9]/', '', $nomorHP); 
            if (substr($hpClean, 0, 1) == '0') $hpClean = '62' . substr($hpClean, 1);
            
            $pesan = "Halo *{$row->nama}*,\nBerikut adalah Tiket Digital Anda untuk event *{$row->event_nama}*.\nSilakan tunjukkan gambar ini saat registrasi.";
            $waLink = "https://wa.me/{$hpClean}?text=" . urlencode($pesan);
        }

        $btn = '<div class="btn-group">';
        
        // 1. Tombol Kirim WA (Generate Tiket JS)
        if ($hpClean) {
            $qrUrl = asset($row->qrcode);
            $btn .= '<button onclick="generateTiket(this)" 
                      class="btn btn-success btn-sm" 
                      title="Generate & Kirim Tiket"
                      data-nama="'.$row->nama.'"
                      data-event="'.$row->event_nama.'"
                      data-kode="'.$row->kode.'"
                      data-qr="'.$qrUrl.'"
                      data-wa="'.$waLink.'">
                      <i class="fab fa-whatsapp"></i>
                     </button>';
        }

        // 2. Detail
        $btn .= '<a href="' . url('admin/pesertadetail/' . $row->id) . '" class="btn btn-info btn-sm ms-1" title="Detail"><i class="fas fa-eye"></i></a>';

        // 3. Edit
        $btn .= '<a href="' . route('admin.peserta.edit', $row->id) . '" class="btn btn-warning btn-sm ms-1" title="Edit"><i class="fas fa-edit"></i></a>';

        // 4. Check In Manual
        if ($row->status != 'Hadir') {
             $btn .= '<a href="' . url('admin/eventhadir/' . $row->kode) . '" class="btn btn-primary btn-sm ms-1" onclick="return confirm(\'Check In peserta ini?\')" title="Check In"><i class="fas fa-check"></i></a>';
        }

        // 5. Hapus
      // 5. Hapus (Update: Tambahkan data-nama agar JS lebih stabil)
        $btn .= '<button class="btn btn-danger btn-sm btnHapus ms-1" 
                  data-id="' . $row->id . '" 
                  data-nama="' . htmlspecialchars($row->nama) . '" 
                  title="Hapus">
                  <i class="fas fa-trash"></i>
                 </button>';
        $btn .= '</div>';
        if ($row->status == 'Hadir') {
        $urlPrint = route('admin.peserta.print-struk', $row->id);
        $btn .= '<a href="'.$urlPrint.'" target="_blank" class="btn btn-dark btn-sm" title="Cetak Struk"><i class="fas fa-print"></i></a>';
    }
        return $btn;
    }

// --- 2. HELPER VIEW STATISTIK (UNTUK HALAMAN INDEX/SEMUA) ---
    private function viewStatistik() {
        $totalRegistrasi = DB::table('pesertas')->where('status', 'Sudah Registrasi')->count();
        $totalHadir = DB::table('pesertas')->where('status', 'Hadir')->count();
        $totalTamu = DB::table('pesertas')->sum('tamuyangdibawa');
        $totalUndangan = DB::table('pesertas')->count() + $totalTamu;
        $events = DB::table('events')->orderBy('nama')->get();
        
        return view('admin.eventpeserta', [
            'title' => 'Peserta', 
            'active' => 'peserta', 
            'user' => Auth::user(),
            'idevent' => 0, 
            
            // ✅ KUNCI PERBAIKAN: Disamakan juga di sini
            'jumlahRegistrasi' => $totalRegistrasi, 
            'jumlahHadir' => $totalHadir,
            
            'totalTamu' => $totalTamu, 
            'totalUndangan' => $totalUndangan, 
            'events' => $events,
        ]);
    }

    // --- API STATISTIK PER EVENT (AJAX) ---
    public function eventStats($id)
    {
        $jumlahRegistrasi = DB::table('pesertas')->where('idevent', $id)->where('status', 'Sudah Registrasi')->count();
        $totalHadir = DB::table('pesertas')->where('idevent', $id)->where('status', 'Hadir')->count();
        $totalTamu = DB::table('pesertas')->where('idevent', $id)->sum('tamuyangdibawa');
        $totalUndangan = DB::table('pesertas')->where('idevent', $id)->count() + $totalTamu;

        return response()->json([
            'jumlahRegistrasi' => $jumlahRegistrasi, 'totalHadir' => $totalHadir,
            'totalTamu' => $totalTamu, 'totalUndangan' => $totalUndangan,
        ]);
    }

    // --- FITUR LAINNYA ---
    public function exportExcel(Request $request)
    {
        $idevent = $request->input('idevent', null);
        $query = DB::table('pesertas')
            ->leftJoin('events', 'pesertas.idevent', '=', 'events.id')
            ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS nama FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'nama') AS f_nama"), 'pesertas.id', '=', 'f_nama.idpeserta')
            ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS email FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'email') AS f_email"), 'pesertas.id', '=', 'f_email.idpeserta')
            ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS telepon FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) LIKE '%telepon%' OR LOWER(el.label) LIKE '%wa%' OR LOWER(el.label) LIKE '%hp%') AS f_telepon"), 'pesertas.id', '=', 'f_telepon.idpeserta')
            ->select(
                'pesertas.id', 'pesertas.tanggal', 'pesertas.status', 'pesertas.kategori', 'pesertas.jam_kedatangan', 'pesertas.tamuyangdibawa',
                'events.nama as event_nama','events.wajib_selfie',
                DB::raw('COALESCE(f_nama.nama, "-") as nama'),
                DB::raw('COALESCE(f_email.email, "-") as email'),
                DB::raw('COALESCE(f_telepon.telepon, "-") as telepon')
            );

        if ($idevent) { $query->where('pesertas.idevent', $idevent); }
        $data = $query->get();

        $filename = 'Rekapan_Peserta_' . ($idevent ? 'Event_' . $idevent . '_' : '') . date('Y-m-d') . '.csv';
        $headers = [ 'Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="' . $filename . '"' ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8
            fputcsv($file, ['No', 'Nama', 'Email', 'No Telepon', 'Event', 'Tanggal Daftar', 'Kategori', 'Status', 'Jam Kedatangan', 'Tamu yang Dibawa']);
            $no = 1;
            foreach ($data as $row) {
                fputcsv($file, [
                    $no++, $row->nama, $row->email, $row->telepon, $row->event_nama, $row->tanggal, $row->kategori, $row->status,
                    $row->jam_kedatangan ?: '-', $row->tamuyangdibawa ?: 0
                ]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function destroy($id)
    {
        $peserta = DB::table('pesertas')->where('id', $id)->first();
        if ($peserta->qrcode && file_exists(public_path('uploads/qrcode/' . $peserta->qrcode))) {
            unlink(public_path('uploads/qrcode/' . $peserta->qrcode));
        }
        DB::table('peserta_form')->where('idpeserta', $id)->delete();
        DB::table('pesertas')->where('id', $id)->delete();
        return response()->json(['success' => 'Peserta berhasil dihapus']);
    }

    public function detail($id)
    {
        $peserta = DB::table('pesertas')
            ->leftJoin('events', 'pesertas.idevent', '=', 'events.id')
            ->select('pesertas.*', 'events.nama as event_nama', 'events.tanggal as event_tanggal')
            ->where('pesertas.id', $id)->first();

        if (!$peserta) { abort(404, 'Peserta tidak ditemukan'); }

        $nama = DB::table('peserta_form')
            ->join('event_labels', 'event_labels.id', '=', 'peserta_form.idfield')
            ->where('peserta_form.idpeserta', $id)->where('event_labels.label', 'Nama')->value('peserta_form.jawaban');

        $peserta->nama = $nama ?: 'Peserta-' . $peserta->id;
        $peserta->qrcodeUrl = asset($peserta->qrcode);

        $jawaban = DB::table('peserta_form')
            ->leftJoin('event_labels', 'peserta_form.idfield', '=', 'event_labels.id')
            ->select('event_labels.label', 'peserta_form.jawaban')
            ->where('peserta_form.idpeserta', $id)->get();

        return view('admin.peserta_detail', [
            'title' => 'Peserta', 'active' => 'peserta', 'user' => Auth::user(), 'peserta' => $peserta, 'jawaban' => $jawaban,
        ]);
    }
    public function eventpesertatambah($idevent)
    {
        $fields = DB::table('event_labels')->where('idevent', $idevent)->get();
        $event = DB::table('events')->where('id', $idevent)->first();
        return view('admin.eventpesertatambah', [
            'title' => 'Tambah Peserta', 'active' => 'peserta', 'fields' => $fields, 'event' => $event, 'user' => Auth::user(),
        ]);
    }

    public function search(Request $request)
    {
        $keyword = $request->input('keyword', '');
        if (strlen($keyword) < 2) { return response()->json(['data' => []]); }

        $query = DB::table('pesertas')
            ->leftJoin('events', 'pesertas.idevent', '=', 'events.id')
            ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS nama FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'nama') AS f_nama"), 'pesertas.id', '=', 'f_nama.idpeserta')
            ->leftJoin(DB::raw("(SELECT pf.idpeserta, pf.jawaban AS email FROM peserta_form pf JOIN event_labels el ON pf.idfield = el.id WHERE LOWER(el.label) = 'email') AS f_email"), 'pesertas.id', '=', 'f_email.idpeserta')
            ->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(f_nama.nama) LIKE ?', ["%".strtolower($keyword)."%"])
                  ->orWhereRaw('LOWER(f_email.email) LIKE ?', ["%".strtolower($keyword)."%"]);
            })
            ->select('pesertas.id', 'pesertas.kode', 'pesertas.status', 'events.nama as event_nama',
                DB::raw('COALESCE(f_nama.nama, "-") as nama'), DB::raw('COALESCE(f_email.email, "-") as email')
            )
            ->limit(20)->get();

        return response()->json(['data' => $query]);
    }

    public function tambah()
    {
        $events = DB::table('events')->orderBy('nama')->get();
        return view('admin.peserta_tambah', [
            'title' => 'Tambah Tamu', 'active' => 'peserta', 'events' => $events, 'user' => Auth::user(),
        ]);
    }

    public function getEventFields($idevent)
    {
        $fields = DB::table('event_labels')->where('idevent', $idevent)->get();
        return response()->json(['fields' => $fields]);
    }

    public function tambahSimpan(Request $request)
    {
        $request->validate([ 'idevent' => 'required|exists:events,id' ]);
        ini_set('max_execution_time', 180); ini_set('memory_limit', '512M');
        DB::beginTransaction();
        try {
            $idevent = $request->input('idevent');
            $event = DB::table('events')->where('id', $idevent)->first();
            if (!$event) { return redirect()->back()->with('error', 'Event tidak ditemukan.'); }

            $idPeserta = DB::table('pesertas')->insertGetId([
                'idevent' => $idevent, 'tanggal' => now(), 'status' => 'Sudah Registrasi',
                'tamuyangdibawa' => $request->input('tamuyangdibawa', 0), 'kategori' => $request->input('kategori', 'Reguler'),
            ]);

            $fields = DB::table('event_labels')->where('idevent', $idevent)->get();
            foreach ($fields as $field) {
                $value = $request->input('field_' . $field->id);
                if (is_array($value)) $value = implode(', ', $value);
                DB::table('peserta_form')->insert([
                    'idpeserta' => $idPeserta, 'idfield' => $field->id, 'jawaban' => $value ?? '',
                ]);
            }

            $kodeUnik = strtoupper(Str::random(8));
            $folderPath = public_path('uploads/qrcode/');
            if (!file_exists($folderPath)) mkdir($folderPath, 0777, true);
            $fileName = $kodeUnik . '.svg';
            $filePath = $folderPath . $fileName;
            $svg = QrCode::format('svg')->size(250)->errorCorrection('H')->generate($kodeUnik);
            file_put_contents($filePath, $svg);

            DB::table('pesertas')->where('id', $idPeserta)->update([ 'kode' => $kodeUnik, 'qrcode' => 'uploads/qrcode/' . $fileName ]);
            DB::commit();

            return redirect()->route('admin.peserta.index')->with('success', '✅ Tamu berhasil ditambahkan dan QR code dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function eventpesertasimpan(Request $request, $idevent)
    {
        ini_set('max_execution_time', 600); ini_set('memory_limit', '1024M');
        $submitToken = $request->input('submit_token');
        if (!$submitToken) { return redirect()->back()->with('error', '❌ Token tidak valid.'); }
        $cacheKey = 'submit_token_' . $submitToken;
        if (Cache::has($cacheKey)) { return redirect('admin/eventpeserta/' . $idevent)->with('warning', '⚠️ Data sedang diproses.'); }
        Cache::put($cacheKey, true, now()->addMinutes(10));

        $savedIds = [];
        DB::beginTransaction();
        try {
            $event = DB::table('events')->where('id', $idevent)->first();
            $fields = DB::table('event_labels')->where('idevent', $idevent)->get();
            $firstField = $fields->first();
            $pesertaCount = count($request->input('field_' . $firstField->id));
            $qrcodeFolder = public_path('uploads/qrcode/');
            if (!is_dir($qrcodeFolder)) { mkdir($qrcodeFolder, 0755, true); }

            for ($i = 0; $i < $pesertaCount; $i++) {
                $emailTujuan = null; $dataJawaban = [];
                foreach ($fields as $field) {
                    $values = $request->input('field_' . $field->id);
                    $value = $values[$i] ?? '';
                    if (is_array($value)) $value = implode(', ', $value);
                    $dataJawaban[$field->label] = $value;
                    if (Str::lower($field->label) === 'email') $emailTujuan = $value;
                }

                $idPeserta = DB::table('pesertas')->insertGetId([
                    'idevent' => $idevent, 'tanggal' => now(), 'status' => 'Sudah Registrasi',
                    'tamuyangdibawa' => $request->input('tamuyangdibawa')[$i] ?? 0,
                    'kategori' => $request->input('kategori')[$i] ?? 'Reguler',
                ]);
                $savedIds[] = $idPeserta;

                foreach ($fields as $field) {
                    DB::table('peserta_form')->insert([
                        'idpeserta' => $idPeserta, 'idfield' => $field->id, 'jawaban' => $dataJawaban[$field->label],
                    ]);
                }

                $kodeUnik = strtoupper(Str::random(8));
                $fileName = $kodeUnik . '.svg';
                $filePath = $qrcodeFolder . $fileName;
                $svg = QrCode::format('svg')->size(250)->generate($kodeUnik);
                file_put_contents($filePath, $svg);

                DB::table('pesertas')->where('id', $idPeserta)->update([ 'kode' => $kodeUnik, 'qrcode' => 'uploads/qrcode/' . $fileName ]);

                $qrcodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($svg);
                $pdf = Pdf::loadView('emails.qrcode_pdf', [ 'event' => $event, 'dataJawaban' => $dataJawaban, 'kode' => $kodeUnik, 'qrcodeBase64' => $qrcodeBase64 ]);

                if ($emailTujuan) {
                    $mail = new PendaftaranEventMail($event, $dataJawaban);
                    $mail->attachData($pdf->output(), "Tiket_{$kodeUnik}.pdf", [ 'mime' => 'application/pdf' ]);
                    Mail::to($emailTujuan)->send($mail);
                }
            }
            DB::commit();
            Cache::forget($cacheKey);
            return redirect('admin/eventpeserta/' . $idevent)->with('success', '✅ Data berhasil disimpan & Email terkirim.');
        } catch (\Exception $e) {
            DB::rollBack(); Cache::forget($cacheKey);
            if (!empty($savedIds)) {
                DB::table('peserta_form')->whereIn('idpeserta', $savedIds)->delete();
                DB::table('pesertas')->whereIn('id', $savedIds)->delete();
            }
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $peserta = DB::table('pesertas')
            ->leftJoin('events', 'pesertas.idevent', '=', 'events.id')
            ->select('pesertas.*', 'events.nama as event_nama')
            ->where('pesertas.id', $id)
            ->first();

        if (!$peserta) abort(404);

        $fields = DB::table('event_labels')->where('idevent', $peserta->idevent)->get();

        $jawabanRaw = DB::table('peserta_form')
                        ->where('idpeserta', $id)
                        ->pluck('jawaban', 'idfield')
                        ->toArray();

        return view('admin.peserta_edit', [
            'title' => 'Edit Peserta',
            'active' => 'peserta',
            'user' => Auth::user(),
            'peserta' => $peserta,
            'fields' => $fields,
            'jawaban' => $jawabanRaw
        ]);
    }

    // Tambahkan ini di PesertaController.php
public function checkInAjax(Request $request) 
{
    $kode = $request->kode;
    // Cari peserta berdasarkan kode
    $peserta = DB::table('pesertas')->where('kode', $kode)->first();

    if (!$peserta) {
        return response()->json(['status' => 'error', 'message' => '❌ Kode QR tidak ditemukan!']);
    }

    if ($peserta->status == 'Hadir') {
        return response()->json(['status' => 'warning', 'message' => '⚠️ Peserta ini SUDAH Check-In sebelumnya.']);
    }

    // Update Status jadi Hadir
    DB::table('pesertas')->where('id', $peserta->id)->update([
        'status' => 'Hadir',
        'jam_kedatangan' => now()
    ]);

    // Cari nama peserta untuk pesan sukses
    $nama = DB::table('peserta_form')
            ->join('event_labels', 'event_labels.id', '=', 'peserta_form.idfield')
            ->where('peserta_form.idpeserta', $peserta->id)
            ->where('event_labels.label', 'Nama')
            ->value('jawaban') ?? 'Peserta';

    return response()->json([
        'status' => 'success', 
        'message' => "✅ Berhasil! $nama dinyatakan HADIR."
    ]);
}

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            DB::table('pesertas')->where('id', $id)->update([
                'status' => $request->input('status'),
                'kategori' => $request->input('kategori'),
                'tamuyangdibawa' => $request->input('tamuyangdibawa', 0),
            ]);

            $fields = DB::table('event_labels')->where('idevent', $request->input('idevent'))->get();

            foreach ($fields as $field) {
                $newValue = $request->input('field_' . $field->id);
                
                $exists = DB::table('peserta_form')
                            ->where('idpeserta', $id)
                            ->where('idfield', $field->id)
                            ->exists();

                if ($exists) {
                    DB::table('peserta_form')
                        ->where('idpeserta', $id)
                        ->where('idfield', $field->id)
                        ->update(['jawaban' => $newValue ?? '']);
                } else {
                    DB::table('peserta_form')->insert([
                        'idpeserta' => $id,
                        'idfield' => $field->id,
                        'jawaban' => $newValue ?? ''
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.peserta.index')->with('success', '✅ Data peserta berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', '❌ Gagal update: ' . $e->getMessage());
        }
    }

    public function verifikasiWajah(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'image' => 'required',
        ]);

        try {
            $kode = $request->kode;
            $image = $request->image;

            $peserta = DB::table('pesertas')->where('kode', $kode)->first();

            if (!$peserta) {
                return response()->json(['status' => 'error', 'message' => 'Kode QR tidak ditemukan!']);
            }

            if ($peserta->status == 'Hadir') {
                return response()->json(['status' => 'warning', 'message' => 'Peserta ini sudah Check-In sebelumnya.']);
            }

            $image_parts = explode(";base64,", $image);
            $image_base64 = base64_decode($image_parts[1]);

            $fileName = 'selfie_' . $peserta->kode . '_' . time() . '.png';
            $folderPath = public_path('uploads/kehadiran/');

            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0777, true);
            }

            file_put_contents($folderPath . $fileName, $image_base64);

            DB::table('pesertas')->where('id', $peserta->id)->update([
                'status' => 'Hadir',
                'jam_kedatangan' => now(),
                'foto_kehadiran' => 'uploads/kehadiran/' . $fileName
            ]);

            return response()->json([
                'status' => 'success', 
                'message' => '✅ Verifikasi Wajah Berhasil! Peserta dinyatakan HADIR.'
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal: ' . $e->getMessage()]);
        }
    }
    public function printStruk($id)
{
    // 1. Ambil Data Peserta & Event
    $peserta = DB::table('pesertas')
        ->join('events', 'pesertas.idevent', '=', 'events.id')
        ->where('pesertas.id', $id)
        ->select('pesertas.*', 'events.nama as event_nama', 'events.lokasi', 'events.tanggal as event_tanggal')
        ->first();

    if (!$peserta) {
        return abort(404);
    }

    // 2. Ambil Nama Peserta (Dari tabel dinamis peserta_form)
    $nama = DB::table('peserta_form')
        ->join('event_labels', 'event_labels.id', '=', 'peserta_form.idfield')
        ->where('peserta_form.idpeserta', $id)
        ->where('event_labels.label', 'Nama') // Asumsi labelnya 'Nama'
        ->value('jawaban') ?? 'Peserta';

    return view('admin.struk_peserta', compact('peserta', 'nama'));
}
}