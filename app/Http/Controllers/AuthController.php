<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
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

            // data tambahan di session, terpisah dari status login
            session(['last_login' => now()->format('d M Y H:i')]);

            $user = Auth::user();

            // sementara: admin ke dashboard, role lain ke home (diubah di langkah 5)
$tujuan = $user->role === 'admin' ? 'dashboard' : 'pelanggan.dashboard';
            return redirect()->route($tujuan)
                ->with('success', 'Login berhasil. Anda masuk sebagai ' . ucfirst($user->role) . '.');
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }

    // ---- Register: versi lama, diperbarui di langkah 6 ----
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
        ], ['required' => ':attribute wajib diisi.']);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }
}
