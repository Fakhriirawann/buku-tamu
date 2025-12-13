<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Kategori;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

class OrderController extends Controller
{
    protected $config;

    public function __construct()
    {
        $this->config = $config = config('midtrans');

        Config::$serverKey = $config['server_key'];
        Config::$isProduction = $config['is_production'];
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'nomor' => 'required|string',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'idproduk' => 'required|exists:produks,idproduk',
            'jumlah' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $jam = Carbon::parse($request->jam)->format('H:i');
        $kategori = Kategori::whereNot('namakategori', 'Paket Order')->get();
        $idkategori = [];

        $paketOrderId = Kategori::where('namakategori', 'Paket Order')->value('idkategori');
        if ($paketOrderId) {
            $idkategori[] = $paketOrderId;
        }

        foreach ($kategori as $k) {
            if (preg_match('/(\d{2}):(\d{2})\s*-\s*(\d{2}):(\d{2})/', $k->namakategori, $m)) {
                [$_, $sh, $sm, $eh, $em] = $m;
                $start = $sh * 60 + $sm;
                $end = $eh * 60 + $em;
                [$h, $mn] = explode(':', $jam);
                $total = $h * 60 + $mn;

                $inRange = $start < $end ? ($total >= $start && $total < $end) : ($total >= $start || $total < $end);

                if ($inRange) {
                    $idkategori[] = $k->idkategori;
                    break;
                }
            }
        }

        $produk = Produk::where('idproduk', $request->idproduk)
            ->whereIn('idkategori', $idkategori)
            ->first();

        if (!$produk) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan atau tidak tersedia.'
            ], 404);
        }

        $total = $produk->harga * $request->jumlah;

        $order = Order::create([
            'order_id' => md5($request->nomor . time()),
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor' => $request->nomor,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'idproduk' => $produk->idproduk,
            'idkategori' => $produk->idkategori,
            'jumlah' => $request->jumlah,
            'total' => $total,
            'status' => 'pending',
            'note' => $request->note,
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_id,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $order->nama,
                'email' => $order->email,
                'phone' => $order->nomor,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $order->update(['snap_token' => $snapToken]);

        return response()->json([
            'order_id' => $order->order_id,
            'snap_token' => $snapToken,
            'redirect_url' => sprintf('%s%s', $this->config['snap_url'], $snapToken),
        ]);
    }

    public function callback(Request $request)
    {
        /**
         * Callback & manual status check handler.
         *
         * Menerima notifikasi dari Midtrans (server-to-server)
         * atau digunakan untuk pengecekan manual status pembayaran.
         *
         * @param  \Illuminate\Http\Request  $request
         * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
         */
        $redirect = '/';
        $isAdmin = $request->query('is_admin');
        $isCheck = $request->query('is_check');

        if ($isAdmin) {
            $redirect = $isAdmin . '/order';
        }

        try {
            /** @var string|null $orderId */
            $orderId = $request->query('order_id');

            /** @var string|null $transactionStatus */
            /** @var string|null $fraudStatus */
            $transactionStatus = null;
            $fraudStatus = null;

            if ($request->isMethod('post')) {
                /**
                 * CASE 1: Callback langsung dari Midtrans.
                 * Midtrans mengirim payload JSON yang diproses oleh Notification().
                 *
                 * @var \Midtrans\Notification $notification
                 */
                $notification = new Notification();
                $orderId = $notification->order_id;
                $transactionStatus = $notification->transaction_status;
                $fraudStatus = $notification->fraud_status;

                $isCheck = true;
            } else {
                /**
                 * CASE 2: Pengecekan manual (GET request).
                 * Mengambil status transaksi dari API Midtrans.
                 *
                 * @var \stdClass $status
                 */
                $status = Transaction::status($orderId);
                $transactionStatus = $status->transaction_status;
                $fraudStatus = $status->fraud_status ?? null;
            }

            /** @var \App\Models\Order|null $payment */
            $payment = Order::where('order_id', $orderId)->first();
            if (!$payment) {
                throw new Exception('Order tidak ditemukan');
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());

            if ($isCheck) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memeriksa status pembayaran.',
                    'error' => $e->getMessage()
                ], 400);
            }

            return redirect($redirect)->with('error', 'Pembayaran gagal dicek');
        }

        $newStatus = match ($transactionStatus) {
            'capture' => $fraudStatus === 'challenge' ? 'challenge' : 'success',
            'settlement' => 'success',
            'pending' => 'pending',
            'deny' => 'deny',
            'expire' => 'expired',
            'cancel' => 'cancel',
            default => $payment->status,
        };

        if ($payment->status === $newStatus) {
            return redirect($redirect)->with('error', 'Status Pembayaran tidak berubah.');
        }

        $payment->update(['status' => $newStatus]);

        if ($isCheck) {
            return response()->json([
                'success' => true,
                'order_id' => $orderId,
                'status' => $newStatus,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
            ]);
        }

        return redirect($redirect)->with('success', 'Pembayaran berhasil diupdate.');
    }
}
