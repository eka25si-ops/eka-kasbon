<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use App\Notifications\WelcomeUser;

class AuthController extends Controller
{
    // ---------- LOGIN ----------
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role === 'admin' ? 'dashboard' : 'pelanggan.dashboard');
        }

        return view('guest.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format :attribute tidak valid.',
        ], [
            'email'    => 'Email',
            'password' => 'Password',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            session(['last_login' => now()->format('d M Y H:i')]);

            $user   = Auth::user();
            $tujuan = $user->role === 'admin' ? 'dashboard' : 'pelanggan.dashboard';

            return redirect()->route($tujuan)
                ->with('success', 'Login berhasil. Anda masuk sebagai ' . ucfirst($user->role) . '.');
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }

    // ---------- REGISTER ----------
    public function showRegister()
    {
        return view('guest.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'required'  => ':attribute wajib diisi.',
            'email'     => 'Format :attribute tidak valid.',
            'unique'    => ':attribute sudah terdaftar.',
            'min'       => ':attribute minimal :min karakter.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
        ], [
            'name'     => 'Nama',
            'email'    => 'Email',
            'password' => 'Password',
        ]);

        // role pelanggan diberikan otomatis, tidak dipilih user
        $user = User::forceCreate([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'pelanggan',
        ]);

        // Kirim notifikasi email ke user baru
        $user->notify(new WelcomeUser());

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Anda terdaftar sebagai Pelanggan, silakan login.');
    }

    // ---------- LUPA PASSWORD ----------
    public function showForgot()
    {
        return view('guest.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'required'  => ':attribute wajib diisi.',
            'email'     => 'Format :attribute tidak valid.',
            'exists'    => ':attribute tidak terdaftar.',
            'min'       => ':attribute minimal :min karakter.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
        ], [
            'email'    => 'Email',
            'password' => 'Password baru',
        ]);

        $user = User::where('email', $data['email'])->first();
        $user->forceFill(['password' => Hash::make($data['password'])])->save();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    // ---------- LOGOUT ----------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }

    // ---------- LOGIN WITH GOOGLE ----------
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')->user();
        $email_user = $googleUser->email;

        // Cari user di database berdasarkan email Google
        $user = User::where('email', $email_user)->first();

        if ($user) {
            Auth::login($user);
            $request->session()->regenerate();

            session(['last_login' => now()->format('d M Y H:i')]);

            $tujuan = $user->role === 'admin' ? 'dashboard' : 'pelanggan.dashboard';

            return redirect()->route($tujuan)
                ->with('success', 'Login Google berhasil. Anda masuk sebagai ' . ucfirst($user->role) . '.');
        }

        return redirect()->route('login')
            ->with('error', 'Email Google (' . $email_user . ') belum terdaftar di sistem. Silakan daftar terlebih dahulu.');
    }
}
