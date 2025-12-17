<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VerifikasiEmail;
use App\Notifications\NotifikasiOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OtpController extends Controller
{
    // Tampilkan form verifikasi
    public function showForm()
    {
        return view('auth.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'kode_otp' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        $otp = VerifikasiEmail::where('user_id', $user->id_user)
            ->where('kode_otp', $request->kode_otp)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if (!$otp) {
            return back()->withErrors(['kode_otp' => 'Kode OTP tidak valid atau sudah kadaluarsa.']);
        }

        $user->email_verified_at = Carbon::now();
        $user->save();

        VerifikasiEmail::where('user_id', $user->id_user)->delete();

        return redirect()->route('login')->with('success', 'Email berhasil diverifikasi. Silakan login.');
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        $lastOtp = VerifikasiEmail::where('user_id', $user->id_user)
            ->latest()
            ->first();

        if ($lastOtp) {
            $now = Carbon::now();

            if ($now->diffInSeconds($lastOtp->created_at) < 60) {
                return back()->with('info', 'Tunggu 1 menit sebelum mengirim ulang kode.');
            }

            $recentCount = VerifikasiEmail::where('user_id', $user->id_user)
                ->where('created_at', '>=', $now->subMinutes(10))
                ->count();

            if ($recentCount >= 3) {
                return back()->withErrors(['email' => 'Terlalu banyak permintaan. Coba lagi nanti.']);
            }
        }

        VerifikasiEmail::where('user_id', $user->id_user)->delete();

        $otp = mt_rand(100000, 999999);

        VerifikasiEmail::create([
            'user_id' => $user->id_user,
            'kode_otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(5),
            'created_at' => Carbon::now(),
        ]);

        $user->notify(new NotifikasiOtp($otp));

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
    }
}
