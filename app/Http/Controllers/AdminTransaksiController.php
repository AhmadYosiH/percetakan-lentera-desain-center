<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminTransaksiController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->get('search');

        $pembayarans = Transaksi::selectRaw('
                order_id_midtrans,
                MAX(status) as status,
                MAX(tipe_pembayaran) as tipe_pembayaran,
                MAX(waktu_transaksi) as waktu_transaksi,
                SUM(jumlah) as total_jumlah
            ')
            ->with(['pesanan.user'])
            ->when($search, function ($query) use ($search) {
                $query->where('order_id_midtrans', 'like', "%{$search}%")
                    ->orWhereHas('pesanan.user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->groupBy('order_id_midtrans')
            ->latest('waktu_transaksi')
            ->paginate(10);

        return view('admin.history-transaksi', compact('pembayarans', 'search'));
    }

    public function show($order_id_midtrans)
    {
        $transaksis = Transaksi::with(['pesanan.user', 'pesanan.layanan'])
            ->where('order_id_midtrans', $order_id_midtrans)
            ->get();

        if ($transaksis->isEmpty()) {
            abort(404);
        }

        $pembayaranUtama = $transaksis->first();

        $totalJumlah = $transaksis->sum('jumlah');

        return view('admin.history-transaksi-detail', compact('pembayaranUtama', 'transaksis', 'totalJumlah'));
    }

    public function exportPdfAdmin($order_id_midtrans)
    {
        // ambil semua transaksi dengan order_id_midtrans yang diminta beserta relasinya
        $transaksis = Transaksi::with(['pesanan.user', 'pesanan.layanan'])
            ->where('order_id_midtrans', $order_id_midtrans)
            ->get();

        if ($transaksis->isEmpty()) {
            abort(404, 'Transaksi tidak ditemukan.');
        }

        // total keseluruhan
        $totalAmount = $transaksis->sum('jumlah');

        // daftar pesanan (unique) yang terkait
        $pesananIds = $transaksis->pluck('pesanan_id')->unique()->values()->all();

        // kumpulkan nama layanan unik (untuk ringkasan)
        $layananNames = $transaksis->map(function($tx){
            return optional($tx->pesanan->layanan)->nama_layanan ?? null;
        })->filter()->unique()->values()->all();

        // waktu transaksi terbaru (fallback ke created_at jika tidak ada waktu_transaksi)
        $latestTime = $transaksis->pluck('waktu_transaksi')->filter()->max()
            ?? $transaksis->pluck('created_at')->filter()->max();

        // tentukan status "utama" (anggap settlement/sukses lebih prioritas)
        $statuses = $transaksis->pluck('status')->filter()->unique()->values()->all();
        $status = collect($statuses)->contains('settlement') || collect($statuses)->contains('sukses')
                ? 'settlement'
                : ($statuses[0] ?? null);

        // Jika mau, rangkum per pesanan (mis. total per pesanan / item list)
        // $perPesanan = $transaksis->groupBy('pesanan_id')->map(function($group, $pesananId) {
        //     $first = $group->first();
        //     return [
        //         'pesanan_id' => $pesananId,
        //         'user' => optional($first->pesanan->user)->name ?? null,
        //         'alamat' => optional($first->pesanan->user)->alamat ?? null, // jika mau tampilkan alamat
        //         'layanan' => optional($first->pesanan->layanan)->nama_layanan ?? null,
        //         'jumlah_total' => $group->sum('jumlah'), // total nominal per pesanan (uang)
        //         'rows' => $group->map(function($tx){
        //             // ambil data dari relasi pesanan jika ada
        //             $pesanan = $tx->pesanan ?? null;
        //             return [
        //                 'id' => $tx->id,
        //                 'tx' => $tx, // simpan model jika butuh akses lain
        //                 // Ambil qty/harga/subtotal dari pesanan — fallback ke nilai wajar
        //                 'qty' => optional($pesanan)->jumlah ?? 1,
        //                 'harga' => optional($pesanan)->harga ?? 0,
        //                 'subtotal' => optional($pesanan)->total_harga ?? $tx->jumlah, // total_harga idealnya ada
        //                 'jumlah' => $tx->jumlah, // nominal transaksi (mis. 2250000) — bila perlu
        //                 'status' => $tx->status,
        //                 'tipe_pembayaran' => $tx->tipe_pembayaran,
        //                 'waktu_transaksi' => $tx->waktu_transaksi ?? $tx->created_at,
        //             ];
        //         })->values(),
        //     ];
        // })->values();

        $perPesanan = $transaksis->groupBy('pesanan_id')->map(function($group, $pesananId) {
            $first = $group->first();
            return [
                'pesanan_id' => $pesananId,
                'user' => optional($first->pesanan->user)->name ?? null,
                'email' => optional($first->pesanan->user)->email ?? null, // Ambil email pengguna
                'alamat' => optional($first->pesanan->user)->alamat ?? null, 
                'layanan' => optional($first->pesanan->layanan)->nama_layanan ?? null,
                'jumlah_total' => $group->sum('jumlah'), // total nominal per pesanan (uang)
                'rows' => $group->map(function($tx) {
                    // ambil data dari relasi pesanan jika ada
                    $pesanan = $tx->pesanan ?? null;
                    return [
                        'id' => $tx->id,
                        'tx' => $tx, // simpan model jika butuh akses lain
                        // Ambil qty/harga/subtotal dari pesanan — fallback ke nilai wajar
                        'qty' => optional($pesanan)->jumlah ?? 1,
                        'harga' => optional($pesanan)->harga ?? 0,
                        'subtotal' => optional($pesanan)->total_harga ?? $tx->jumlah, // total_harga idealnya ada
                        'jumlah' => $tx->jumlah, // nominal transaksi (mis. 2250000) — bila perlu
                        'status' => $tx->status,
                        'tipe_pembayaran' => $tx->tipe_pembayaran,
                        'waktu_transaksi' => $tx->waktu_transaksi ?? $tx->created_at,
                    ];
                })->values(),
            ];
        })->values();

        // siapkan data untuk blade view PDF
        $data = [
            'order_id_midtrans' => $order_id_midtrans,
            'total_amount' => $totalAmount,
            'pesanan_ids' => $pesananIds,
            'layanan_names' => $layananNames,
            'waktu_transaksi' => $latestTime,
            'status' => $status,
            'transaksis' => $transaksis,
            'per_pesanan' => $perPesanan,
        ];

        // load blade view untuk PDF (contoh: resources/views/admin/pdf/receipt-group.blade.php)
        $pdf = Pdf::loadView('admin.transaksi-pdf', $data)
                ->setPaper('a4', 'landscape'); // atau landscape sesuai layout

        // pilih stream atau download - contoh kita download
        return $pdf->stream("struk-{$order_id_midtrans}.pdf");
    }

}
