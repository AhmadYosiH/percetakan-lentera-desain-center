<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pesanan;
use App\Models\Transaksi;

class LaporanTransaksiController extends Controller
{
    public function index()
    {
        return view('admin.laporan-transaksi', [
            'transaksis' => [],
            'total' => 0,
            'pendapatan' => 0,
            'from' => null,
            'to' => null,
        ]);
    }

    public function cari(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $from = $request->from;
        $to = $request->to;

        // Gunakan model Transaksi (tabel 'transaksi') dan select raw agar dapat GROUP_CONCAT / agregasi
        $orders = Transaksi::selectRaw(
                'order_id_midtrans,
                 MIN(waktu_transaksi) as waktu_transaksi,
                 SUM(CAST(REPLACE(REPLACE(jumlah, \'.\', \'\'), \',\', \'\') AS UNSIGNED)) as total_amount,
                 GROUP_CONCAT(DISTINCT pesanan_id) as pesanan_ids,
                 GROUP_CONCAT(DISTINCT nama SEPARATOR " | ") as nama_list,
                 GROUP_CONCAT(DISTINCT tipe_pembayaran SEPARATOR " | ") as tipe_pembayaran_list,
                 GROUP_CONCAT(DISTINCT status SEPARATOR " | ") as status_list'
            )
            ->whereBetween('waktu_transaksi', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ])
            // ->where('status','settlement') // aktifkan jika perlu hanya settlement
            ->groupBy('order_id_midtrans')
            ->orderByRaw('MIN(waktu_transaksi) desc')
            ->get();

        // Perkaya data (ambil data pesanan sesuai pesanan_ids jika ada)
        $orders = $orders->map(function ($o) {
            $pesananIds = $o->pesanan_ids ? explode(',', $o->pesanan_ids) : [];

            $pesanans = Pesanan::whereIn('id_pesanan', $pesananIds) // sesuai PK di model Pesanan
                ->with(['user', 'layanan'])
                ->get();

            $namaListFromPesanan = $pesanans->map(fn($p) => $p->user->name ?? null)->filter()->unique()->values()->all();
            $o->nama_display = count($namaListFromPesanan) ? implode(' | ', $namaListFromPesanan) : ($o->nama_list ?? '-');

            $layananNames = $pesanans->map(fn($p) => $p->layanan->nama_layanan ?? null)->filter()->unique()->values()->all();
            $o->layanan_display = count($layananNames) ? implode(', ', $layananNames) : '-';

            $o->waktu_transaksi = Carbon::parse($o->waktu_transaksi);
            $o->total_amount = (float) $o->total_amount;

            return $o;
        });

        $totalOrders = $orders->count();
        $pendapatan = $orders->sum('total_amount');

        return view('admin.laporan-transaksi', [
            'transaksis' => $orders,
            'total' => $totalOrders,
            'pendapatan' => $pendapatan,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function cetak(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $from = $request->from;
        $to = $request->to;

        $orders = Transaksi::selectRaw(
                'order_id_midtrans,
                MIN(waktu_transaksi) as waktu_transaksi,
                SUM(CAST(REPLACE(REPLACE(jumlah, \'.\', \'\'), \',\', \'\') AS UNSIGNED)) as total_amount,
                GROUP_CONCAT(DISTINCT pesanan_id) as pesanan_ids,
                GROUP_CONCAT(DISTINCT nama SEPARATOR " | ") as nama_list,
                GROUP_CONCAT(DISTINCT tipe_pembayaran SEPARATOR " | ") as tipe_pembayaran_list,
                GROUP_CONCAT(DISTINCT status SEPARATOR " | ") as status_list'
            )
            ->whereBetween('waktu_transaksi', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ])
            ->groupBy('order_id_midtrans')
            ->orderByRaw('MIN(waktu_transaksi) desc')
            ->get();

        $orders = $orders->map(function ($o) {
            $pesananIds = $o->pesanan_ids ? explode(',', $o->pesanan_ids) : [];

            $pesanans = Pesanan::whereIn('id_pesanan', $pesananIds)
                ->with(['user', 'layanan'])
                ->get();

            $namaListFromPesanan = $pesanans->map(fn($p) => $p->user->name ?? null)->filter()->unique()->values()->all();
            $o->nama_display = count($namaListFromPesanan) ? implode(' | ', $namaListFromPesanan) : ($o->nama_list ?? '-');

            $layananNames = $pesanans->map(fn($p) => $p->layanan->nama_layanan ?? null)->filter()->unique()->values()->all();
            $o->layanan_display = count($layananNames) ? implode(', ', $layananNames) : '-';

            $o->waktu_transaksi = Carbon::parse($o->waktu_transaksi);
            $o->total_amount = (float) $o->total_amount;

            return $o;
        });

        $totalOrders = $orders->count();
        $pendapatan = $orders->sum('total_amount');

        $pdf = Pdf::loadView('admin.laporan-transaksi-pdf', [
            'transaksis' => $orders,
            'total' => $totalOrders,
            'pendapatan' => $pendapatan,
            'from' => $from,
            'to' => $to,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Transaksi_' . $from . '_sd_' . $to . '.pdf');
    }
}
