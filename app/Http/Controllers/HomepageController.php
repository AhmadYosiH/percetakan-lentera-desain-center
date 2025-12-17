<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Pesanan;
use App\Models\Layanan;

class HomepageController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $bulanIni = $now->month;
        $tahunIni = $now->year;

        $layananTerpopuler = Pesanan::select('layanan_id')
            ->where('status_pesanan', 'selesai')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->groupBy('layanan_id')
            ->selectRaw('layanan_id, COUNT(*) as total')
            ->orderByDesc('total')
            ->get();

        if ($layananTerpopuler->count() < 3) {
            $bulanSebelumnya = $now->subMonth();
            $layananTerpopuler = Pesanan::select('layanan_id')
                ->where('status_pesanan', 'selesai')
                ->whereMonth('created_at', $bulanSebelumnya->month)
                ->whereYear('created_at', $bulanSebelumnya->year)
                ->groupBy('layanan_id')
                ->selectRaw('layanan_id, COUNT(*) as total')
                ->orderByDesc('total')
                ->get();
        }

        $layananAndalan = Layanan::whereIn('id_layanan', $layananTerpopuler->pluck('layanan_id')->take(3))->get();

        return view('home', compact('layananAndalan'));
    }
}
