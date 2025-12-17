<?php

namespace App\Http\Controllers;

use App\Models\HistoryHarga;
use Illuminate\Http\Request;

class HistoryHargaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $histories = HistoryHarga::with(['layanan', 'detail'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('layanan', function ($q) use ($search) {
                    $q->where('nama_layanan', 'like', "%{$search}%");
                })
                ->orWhereHas('detail', function ($q) use ($search) {
                    $q->where('nama_detail', 'like', "%{$search}%");
                });
            })
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

        return view('admin.history-harga-layanan', compact('histories', 'search'));
    }
}
