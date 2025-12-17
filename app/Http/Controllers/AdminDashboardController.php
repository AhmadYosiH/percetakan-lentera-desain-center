<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Layanan;
use Carbon\Carbon;
use DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
            $start30 = $now->copy()->subDays(30);
            $start7 = $now->copy()->subDays(7);
            $startMonth = $now->copy()->startOfMonth();

            $total_pesanan = Pesanan::where('created_at', '>=', $start30)->count();

            $pendapatan_bulan_ini = Pesanan::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->where('status_pembayaran', 'sudah dibayar')
                ->sum(DB::raw('harga'));

            $pesanan_pending = Pesanan::where('created_at', '>=', $start30)
                ->where('status_pesanan', 'pending')
                ->count();

            $pesanan_selesai = Pesanan::where('created_at', '>=', $start30)
                ->where('status_pesanan', 'selesai')
                ->count();

            $pesanan_terbaru = Pesanan::with('user')
                ->where('created_at', '>=', $start7)
                ->latest()
                ->take(5)
                ->get();

            $layanan_terpopuler = Layanan::select('layanan.*')
                ->join('pesanan', 'pesanan.layanan_id', '=', 'layanan.id_layanan')
                ->where('pesanan.created_at', '>=', $startMonth)
                ->groupBy('layanan.id_layanan', 'layanan.nama_layanan', 'layanan.tersedia')
                ->orderByRaw('COUNT(pesanan.id_pesanan) DESC')
                ->take(5)
                ->get();

            return view('admin.dashboard', compact(
                'total_pesanan',
                'pendapatan_bulan_ini',
                'pesanan_pending',
                'pesanan_selesai',
                'pesanan_terbaru',
                'layanan_terpopuler'
            ));
    }
}
