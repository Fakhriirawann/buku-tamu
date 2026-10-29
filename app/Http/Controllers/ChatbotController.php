<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Event;
use App\Models\Website;
use Carbon\Carbon;

class ChatbotController extends Controller
{
    public function index()
    {
        $website = Website::first() ?? new Website();
        return view('chatbot', [
            'title' => 'E-PASS Assistant',
            'active' => 'chatbot',
            'website' => $website
        ]);
    }

    public function handleChat(Request $request)
    {
        $userMessage = trim($request->input('message'));
        
        // --- 1. SIAPKAN KONTEKS DATA (RAG) ---
        $website = Website::first() ?? new Website();
        
        // Ambil 5 Event Terdekat dari Database Anda
        $events = Event::where('tanggal', '>=', now())
                        ->orderBy('tanggal', 'asc')
                        ->limit(5)
                        ->get();
        
        $eventContext = "";
        if ($events->count() > 0) {
            foreach ($events as $ev) {
                $harga = !empty($ev->harga) ? "Rp " . number_format((float)$ev->harga, 0, ',', '.') : "Gratis / RSVP";
                $lokasi = $ev->lokasi ?? 'Sesuai Undangan';
                $eventContext .= "- Event: {$ev->nama}\n  Tanggal: {$tgl}\n  Lokasi: {$lokasi}\n  Harga: {$harga}\n  Deskripsi: " . \Illuminate\Support\Str::limit(strip_tags($ev->deskripsi ?? ''), 100) . "\n\n";
            }
        } else {
            $eventContext = "Belum ada event mendatang yang terjadwal.";
        }

        // --- 2. INSTRUKSI SISTEM UNTUK AI ---
       // --- 2. INSTRUKSI SISTEM UNTUK AI (Format HTML) ---
        $systemPrompt = "
            Kamu adalah 'E-PASS Assistant', asisten virtual cerdas untuk platform tiket event.
            
            DATA PERUSAHAAN & EVENT KITA:
            - Nama Website: {$website->nama}
            - Kontak: {$website->wa}
            - DAFTAR EVENT AKTIF (Database):
            {$eventContext}
            
            TUGAS & KEPRIBADIAN:
            1. Kamu ramah, kreatif, dan suka membantu.
            2. JIKA user bertanya data event, jawab sesuai data di atas.
            3. JIKA user minta ide/saran (misal: 'nama event', 'ide acara'), berikan jawaban kreatif.
            
            ATURAN FORMATTING (WAJIB DIPATUHI):
            1. JANGAN gunakan format Markdown (seperti **bold**, ## Header, atau * list). Tampilan akan rusak.
            2. Gunakan tag HTML murni agar tampilan rapi:
               - Gunakan <b>Kata Penting</b> untuk menebalkan teks.
               - Gunakan <br> untuk ganti baris (enter).
               - Gunakan daftar (list) HTML untuk poin-poin:
                 <ul>
                    <li>Poin satu</li>
                    <li>Poin dua</li>
                 </ul>
            3. Berikan jarak antar paragraf menggunakan <br><br>.
            4. Jangan gunakan tag h1/h2/h3, cukup gunakan <b> untuk judul kecil.
        ";
        // --- 3. TANYA GEMINI ---
        $reply = $this->askGemini($systemPrompt, $userMessage);

        return response()->json([
            'status' => 'success',
            'reply' => $reply
        ]);
    }

    private function askGemini($systemPrompt, $userMessage)
    {
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            return "Maaf, API Key belum dikonfigurasi.";
        }

        // --- MENGGUNAKAN MODEL TERBARU DARI DAFTAR ANDA ---
        // Kita pakai 'gemini-2.5-flash' yang ada di daftar Anda.
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

        try {
            // Gunakan withoutVerifying() untuk mengatasi masalah SSL di Localhost
            $response = Http::withoutVerifying()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                    "contents" => [
                        [
                            "parts" => [
                                // Gabungkan System Prompt + Pertanyaan User
                                ["text" => $systemPrompt . "\n\nPERTANYAAN USER:\n" . $userMessage]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                // Ambil teks jawaban
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? "Maaf, saya tidak mengerti.";
            } else {
                // Jika masih error, tampilkan pesan error aslinya agar mudah dilacak
                return "AI Error ({$response->status()}): " . $response->body();
            }

        } catch (\Exception $e) {
            return "Koneksi Bermasalah: " . $e->getMessage();
        }
    }
}