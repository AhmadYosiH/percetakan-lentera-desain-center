<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::with('layananDetails')
            ->orderBy('nama_layanan', 'asc')
            ->get()
            ->map(function ($layanan) {
                $layanan->harga_terendah = $layanan->layananDetails->min('harga');
                return $layanan;
            });

        return view('layanan', compact('layanans'));
    }
    public function show($id)
    {
        $layanan = Layanan::with(['formLayanans', 'layananDetails'])->findOrFail($id);
        return view('layanan.form', compact('layanan'));
    }
}
