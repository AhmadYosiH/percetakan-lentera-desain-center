<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function getData()
    {
    $notifikasi = Notifikasi::where('user_id', Auth::id())
        ->orderBy('waktu_kirim', 'desc')
        ->take(10)
        ->get(['isi_notifikasi', 'waktu_kirim']);

    return response()->json($notifikasi);
    }

    public function countUnread()
    {
        $count = Notifikasi::where('user_id', Auth::id())
            ->where('status_baca', 0)
            ->count();

        return response()->json(['unread' => $count]);
    }

    public function markAsRead()
    {
        Notifikasi::where('user_id', Auth::id())
            ->where('status_baca', 0)
            ->update([
                'status_baca' => 1,
                'waktu_baca' => now(),
            ]);

        return response()->json(['success' => true]);
    }
}
