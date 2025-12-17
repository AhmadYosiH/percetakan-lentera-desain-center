<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\VerifikasiEmail;
use App\Notifications\NotifikasiOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        $user = User::where('email', $request->email)->first();

        // Jika user tidak ditemukan
        if (!$user) {
            return back()->withErrors([
                'email' => 'Email atau password salah',
            ])->onlyInput('email');
        }

        // Cek apakah akun diblokir
        if ($user->status == 1) {
            return back()->withErrors([
                'email' => 'Akun Anda telah diblokir. Silakan hubungi administrator.',
            ])->onlyInput('email');
        }

        // Cek email belum diverifikasi
        if (!$user->email_verified_at) {
            return redirect()->route('otp.form')
                ->withInput(['email' => $request->email])
                ->with('info', 'Akun Anda belum diverifikasi. Silakan masukkan kode OTP.');
        }

        // Proses login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')
                ->with('success', 'Login berhasil');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 🔹 1. Validasi input
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'kontak'    => 'required|regex:/^08[0-9]{8,11}$/',
            'alamat'    => 'required|string|max:255',
            'password'  => 'required|min:6|confirmed',
        ]);

        // 🔹 2. Buat user baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'kontak'   => $request->kontak,
            'alamat'   => $request->alamat,
            'password' => Hash::make($request->password),
            'role_id'  => 1,
        ]);

        $otp = mt_rand(100000, 999999);

        VerifikasiEmail::create([
            'user_id'    => $user->id_user,
            'kode_otp'   => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
            'created_at' => Carbon::now(),
        ]);

        $user->notify(new NotifikasiOtp($otp));

        return redirect()->route('otp.form')
            ->with('success', 'Kode verifikasi telah dikirim ke email Anda.')
            ->withInput(['email' => $request->email]);
    }

    public function dashboard()
    {
        if (Auth::check() && Auth::user()->role_id == 2) {
            return view('admin.dashboard');
        }

        return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . Auth::user()->id_user . ',id_user',
            'kontak' => 'required|regex:/^08[0-9]{8,11}$/',
            'alamat' => 'nullable|string',
        ]);

        $user = Auth::user();
        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->kontak = $request->kontak;
        $user->alamat = $request->alamat;

        if ($request->filled('old_password') || $request->filled('new_password')) {
            $request->validate([
                'old_password' => 'required',
                'new_password' => 'required|min:6|confirmed',
            ]);

            if (!Hash::check($request->old_password, $user->password)) {
                return back()->withErrors(['old_password' => 'Password lama tidak sesuai.']);
            }

            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
