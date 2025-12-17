<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan', [
            'pesanan' => [],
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

        $pesanan = Pesanan::where('status_pesanan', 'selesai')
            ->whereBetween('created_at', [
                Carbon::parse($request->from)->startOfDay(),
                Carbon::parse($request->to)->endOfDay(),
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $pesanan->count();

        $pendapatan = $pesanan->sum('harga');

        return view('admin.laporan', [
            'pesanan' => $pesanan,
            'total' => $total,
            'pendapatan' => $pendapatan,
            'from' => $request->from,
            'to' => $request->to,
        ]);
    }

    public function cetak(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $pesanan = Pesanan::where('status_pesanan', 'selesai')
            ->whereBetween('created_at', [
                Carbon::parse($request->from)->startOfDay(),
                Carbon::parse($request->to)->endOfDay(),
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $pesanan->count();
        $pendapatan = $pesanan->sum('harga');

        $pdf = Pdf::loadView('admin.laporan-pdf', [
            'pesanan' => $pesanan,
            'total' => $total,
            'pendapatan' => $pendapatan,
            'from' => $request->from,
            'to' => $request->to,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Pesanan_' . $request->from . '_sd_' . $request->to . '.pdf');
    }
}
