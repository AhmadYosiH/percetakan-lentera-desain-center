<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Carbon\Carbon;
use Midtrans\Snap;
use Midtrans\Config;
use App\Models\User;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Mail\ReceiptEmail;
use App\Models\CheckoutLog;
use App\Models\DetailPesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PesananController extends Controller
{
    public function create($id)
    {
        $layanan = Layanan::with(['formLayanans' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }])->find($id);
        return view('pesanan', compact('layanan'));
    }

    public function store(Request $request)
    {
        $layanan = Layanan::findOrFail($request->layanan_id);
        $jumlah = $request->jumlah ?? 1;
        $harga = floatval(preg_replace('/[^\d.]/', '', $request->total_harga));

        $emails = is_array($request->email) ? implode(', ', array_filter($request->email)) : $request->email;
        $noTelps = is_array($request->no_telp) ? implode(', ', array_filter($request->no_telp)) : $request->no_telp;

        $uploadedFiles = [];
        if ($request->hasFile('upload_file')) {
            foreach ($request->file('upload_file') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('uploads', 'public');
                    $uploadedFiles[] = $path;
                }
            }
        }

        $harga_per_item = $harga / $jumlah;
        $pesanan = Pesanan::create([
            'user_id' => Auth::id(),
            'layanan_id' => $layanan->id_layanan,
            'jumlah' => $jumlah,
            'harga' => $harga_per_item,
            'total_harga' => $harga,
            'status_pembayaran' => 'belum dibayar',
            'status_pesanan' => 'pending',
        ]);

        $isCustom = $request->has('custom') ? 1 : 0;
        $selectedCustom = $request->input('selected_custom');

        $user = User::find(Auth::id());
        DetailPesanan::create([
            'pesanan_id' => $pesanan->id_pesanan,
            'nama' => $request->nama ?? null,
            'instansi' => $request->instansi ?? null,
            'email' => $emails ?? null,
            'jenis' => $request->jenis ?? null,
            'ukuran' => $request->ukuran ?? null,
            'font' => $request->font ?? null,
            'warna' => $request->warna ?? null,
            'alamat' => $request->alamat ?? $user->alamat ?? null,
            'custom' => $isCustom,
            'custom_file' => $isCustom ? $selectedCustom : null, // 🆕 disimpan jika memilih desain
            'no_telp' => $noTelps,
            'keterangan' => $request->keterangan ?? null,
            'upload_file' => !empty($uploadedFiles) ? json_encode($uploadedFiles) : null,
            'pesan_antar' => $request->input('pesan-antar', 0),
        ]);

        return redirect()->route('layanan')
            ->with('success', 'Pesanan berhasil ditambahkan ke keranjang!');
    }

    public function keranjang()
    {
        $user = auth()->user();

        $pesanans = Pesanan::with('layanan')
            ->where('user_id', $user->id_user)
            ->where('status_pembayaran', 'belum dibayar')
            ->latest('created_at')
            ->get();

        $totalHarga = $pesanans->sum(function ($pesanan) {
            return $pesanan->total_harga ?? 0;
        });

        return view('keranjang', compact('pesanans', 'totalHarga'));
    }

    public function detailJson($id)
    {
        try {
            $pesanan = Pesanan::with(['layanan', 'detail'])
                ->where('id_pesanan', $id)
                ->where('user_id', auth()->user()->id_user) // <- pastikan ini benar
                ->first();

            if (!$pesanan) {
                return response()->json(['error' => 'Pesanan tidak ditemukan'], 404);
            }

            return response()->json([
                'layanan' => $pesanan->layanan->nama_layanan,
                'jumlah' => $pesanan->jumlah,
                'harga' => $pesanan->harga,
                'total_harga' => $pesanan->total_harga,
                'status_pembayaran' => $pesanan->status_pembayaran,
                'status_pesanan' => $pesanan->status_pesanan,
                'detail' => $pesanan->detail->map(function ($d) {
                    return collect($d)
                        ->except(['created_at', 'updated_at', 'id_detail', 'pesanan_id'])
                        ->filter(fn($value) => !is_null($value) && $value !== '')
                        ->toArray();
                }),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::where('id_pesanan', $id)->firstOrFail();

        if ($pesanan->user_id !== auth()->user()->id_user) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus pesanan ini.');
        }

        DetailPesanan::where('pesanan_id', $pesanan->id_pesanan)->delete();

        $pesanan->delete();

        return redirect()->route('user.keranjang')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function checkout(Request $request)
    {
        $user = auth()->user();

        $pesanans = Pesanan::with('layanan')
            ->where('user_id', $user->id_user)
            ->where('status_pembayaran', 'belum dibayar')
            ->get();

        $totalHarga = $pesanans->sum('total_harga');

        // Validasi awal: kalau tidak ada pesanan, arahkan ke keranjang
        if ($pesanans->isEmpty()) {
            return redirect()->route('user.keranjang');
        }

        // Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Buat order ID unik dan simpan di session
        $orderId = uniqid('ORDER-');
        session(['midtrans_order_id' => $orderId]);

        // Kirim ke Midtrans dengan detail item, quantity, dan harga per item
        $items = $pesanans->map(function ($pesanan) {
            return [
                'id'       => $pesanan->id_pesanan,
                'price'    => $pesanan->harga,
                'quantity' => $pesanan->jumlah,
                'name'     => $pesanan->layanan->nama_layanan ?? 'Layanan',
            ];
        })->toArray();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $totalHarga,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        CheckoutLog::create([
            'user_id'    => $user->id_user,
            'order_id'   => $orderId,
            'total'      => $totalHarga,
            'snap_token' => $snapToken,
        ]);

        return view('bayar', compact('snapToken', 'totalHarga', 'pesanans'));
    }

    public function handleCallback(Request $request)
    {
        $data = $request->all();

        $orderId = $data['order_id'] ?? null;
        $transactionStatus = $data['transaction_status'] ?? null;

        if ($orderId && $transactionStatus === 'settlement') {
            $userId = CheckoutLog::where('order_id', $orderId)->value('user_id');
            $user = User::find($userId);

            $pesanans = Pesanan::where('user_id', $userId)
                ->where('status_pembayaran', 'belum dibayar')
                ->get();

            $totalHarga = $pesanans->sum('total_harga');

            foreach ($pesanans as $pesanan) {
                Transaksi::create([
                    'nama'=> $user->name,
                    'order_id_midtrans' => $orderId,
                    'status' => $transactionStatus,
                    'tipe_pembayaran' => $data['payment_type'] ?? null,
                    'waktu_transaksi' => $data['transaction_time'] ?? now(),
                    'jumlah' => $pesanan->total_harga,
                    'pesanan_id' => $pesanan->id_pesanan,
                ]);
            }

            Pesanan::where('user_id', $userId)
                ->where('status_pembayaran', 'belum dibayar')
                ->update(['status_pembayaran' => 'sudah dibayar']);

                Mail::to($user->email)->send(
                    new ReceiptEmail($user, $pesanans, $orderId, $totalHarga)
                );
        }

        return response()->json(['message' => 'Transaksi diproses']);
    }

    // public function historyPesanan()
    // {
    //     $user = auth()->user();

    //     $pesananAktif = Pesanan::with('layanan')
    //         ->where('user_id', $user->id_user)
    //         ->where('status_pesanan', '!=', 'selesai')
    //         ->where('status_pembayaran', 'sudah dibayar') // hanya yang sudah dibayar
    //         ->orderByDesc('updated_at')
    //         ->get();

    //     $riwayatPesanan = Pesanan::with('layanan')
    //         ->where('user_id', $user->id_user)
    //         ->where('status_pesanan', 'selesai')
    //         ->orderByDesc('updated_at')
    //         ->get();

    //     return view('history', compact('pesananAktif', 'riwayatPesanan'));
    // }

    
    public function historyPesanan()
    {
        $user = auth()->user();

        $pesananAktif = Pesanan::with('layanan')
            ->where('user_id', $user->id_user)
            ->where('status_pesanan', '!=', 'selesai')
            ->where('status_pembayaran', 'sudah dibayar')
            ->orderByDesc('updated_at')
            ->get();

        $riwayatPesanan = Pesanan::with('layanan')
            ->where('user_id', $user->id_user)
            ->where('status_pesanan', 'selesai')
            ->orderByDesc('updated_at')
            ->get();

        // Ambil semua transaksi yang berhubungan dengan pesanan user ini
        $transaksis = Transaksi::whereHas('pesanan', function($q) use ($user) {
                $q->where('user_id', $user->id_user);
            })
            ->with(['pesanan.layanan'])
            ->orderByDesc('waktu_transaksi') // ambil recent dulu
            ->get();

        // Group by order_id_midtrans dan agregasi
        $transaksiGrouped = $transaksis
            ->groupBy('order_id_midtrans')
            ->map(function($group, $orderId) {
                // total jumlah (jumlah per baris transaksi)
                $totalAmount = $group->sum('jumlah');

                // ambil waktu transaksi terbaru di grup ini
                $latestTime = $group->pluck('waktu_transaksi')->filter()->max();
                if (!$latestTime) {
                    // fallback ke created_at
                    $latestTime = $group->pluck('created_at')->filter()->max();
                }

                // kumpulkan unique pesanan_id yang termasuk di order ini
                $pesananIds = $group->pluck('pesanan_id')->unique()->values()->all();

                // kumpulkan nama layanan (jika relasi tersedia) -> unique
                $layananNames = $group->map(function($tx){
                    return optional($tx->pesanan->layanan)->nama_layanan;
                })->filter()->unique()->values()->all();

                // tentukan status grup: jika ada 'settlement' / 'sukses' prioritaskan itu
                $statuses = $group->pluck('status')->filter()->unique()->values()->all();
                $status = collect($statuses)->contains('settlement') || collect($statuses)->contains('sukses')
                        ? 'settlement'
                        : ($statuses[0] ?? null);

                // ambil contoh order_id_midtrans (key)
                return (object) [
                    'order_id_midtrans' => $orderId,
                    'total_amount' => $totalAmount,
                    'waktu_transaksi' => $latestTime,
                    'pesanan_ids' => $pesananIds,
                    'layanan_names' => $layananNames,
                    'status' => $status,
                    // bila butuh, simpan juga semua transaksi anak
                    'items' => $group->values(),
                ];
            })
            ->values(); // reindex koleksi

        // (opsional) batasi ke 10 grup terakhir: uncomment jika mau
        // $transaksiGrouped = $transaksiGrouped->sortByDesc('waktu_transaksi')->values()->take(10);

        return view('history', compact('pesananAktif', 'riwayatPesanan', 'transaksiGrouped'));
    }

    public function downloadReceipt($orderId)
    {
        $user = auth()->user();

        // ambil transaksi untuk orderId yang berhubungan dengan pesanan milik user ini
        $transaksis = Transaksi::where('order_id_midtrans', $orderId)
            ->whereHas('pesanan', function($q) use ($user) {
                $q->where('user_id', $user->id_user);
            })
            ->with(['pesanan.layanan'])
            ->get();

        // jika kosong => 404 / abort
        if ($transaksis->isEmpty()) {
            abort(404, 'Struk tidak ditemukan atau Anda tidak berwenang mengaksesnya.');
        }

        // agregasi — mirip logic sebelumnya
        $totalAmount = $transaksis->sum('jumlah');

        $pesananIds = $transaksis->pluck('pesanan_id')->unique()->values()->all();

        $layananNames = $transaksis->map(function($tx){
            return optional($tx->pesanan->layanan)->nama_layanan;
        })->filter()->unique()->values()->all();

        $latestTime = $transaksis->pluck('waktu_transaksi')->filter()->max() ?? $transaksis->pluck('created_at')->filter()->max();

        $statuses = $transaksis->pluck('status')->filter()->unique()->values()->all();
        $status = collect($statuses)->contains('settlement') || collect($statuses)->contains('sukses')
                ? 'settlement'
                : ($statuses[0] ?? null);

        // siapkan data untuk view
        $data = [
            'user' => $user,
            'order_id_midtrans' => $orderId,
            'total_amount' => $totalAmount,
            'pesanan_ids' => $pesananIds,
            'layanan_names' => $layananNames,
            'waktu_transaksi' => $latestTime,
            'status' => $status,
            'items' => $transaksis, // semua baris asli, kalau perlu rincian tiap pesanan
        ];

        // load blade view untuk PDF (resources/views/pdf/receipt.blade.php)
        $pdf = Pdf::loadView('receipt', $data)
            ->setPaper('a4', 'landscape');

        // pilih stream (buka di tab baru) atau download
        // untuk buka di tab baru:
        return $pdf->stream("struk-{$orderId}.pdf");

        // atau untuk langsung download:
        // return $pdf->download("struk-{$orderId}.pdf");
    }

    public function formBayarDiTempat()
    {
        // Ambil semua pesanan user yang sedang login dan belum dibayar
        $pesanans = Pesanan::where('status_pembayaran', 'belum dibayar')
                            ->where('user_id', auth()->id())
                            ->get();

        // Hitung total harga hanya dari pesanan milik user tersebut
        $totalHarga = $pesanans->sum('total_harga');

        return view('admin.bayar-di-tempat', compact('pesanans', 'totalHarga'));
    }

    public function prosesBayarDiTempat(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jumlah_uang' => 'required',
        ]);

        $pesanans = Pesanan::where('status_pembayaran', 'belum dibayar')->get();

        if ($pesanans->isEmpty()) {
            return back()->with('error', 'Tidak ada pesanan yang belum dibayar.');
        }

        $totalHarga = $pesanans->sum('total_harga');
        $uangDibayar = (int) str_replace('.', '', $request->jumlah_uang);

        if ($uangDibayar < $totalHarga) {
            return back()->with('error', 'Uang yang dibayar kurang dari total harga semua pesanan.');
        }

        do {
            $orderId = 'ORDER-TEMPAT-' . strtoupper(Str::random(10)) . '-' . now()->format('YmdHis');
        } while (Transaksi::where('order_id_midtrans', $orderId)->exists());

        foreach ($pesanans as $pesanan) {
            Transaksi::create([
                'pesanan_id' => $pesanan->id_pesanan,
                'nama' => $request->nama,
                'order_id_midtrans' => $orderId,
                'status' => 'settlement',
                'tipe_pembayaran' => 'bayar di tempat',
                'waktu_transaksi' => now(),
                'jumlah' => $pesanan->total_harga,
            ]);

            $pesanan->update([
                'nama' => $request->nama,
                'status_pembayaran' => 'sudah dibayar',
            ]);
        }

        $kembalian = $uangDibayar - $totalHarga;

        return redirect()->route('admin.bayar_di_tempat')
            ->with('success', "Semua pesanan berhasil dibayar di tempat! Kembalian: Rp " . number_format($kembalian, 0, ',', '.'));
    }
    
}
