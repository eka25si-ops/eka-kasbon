
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UtangController;
use App\Http\Controllers\ProfileController;


// Guest
Route::get('/', function () {
    $barangs = \App\Models\Barang::with('images')->latest()->get();

    return view('guest.home', compact('barangs'));
})->name('home');

Route::get('/auth', [AuthController::class, 'showLogin'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::get('/lupa-password', [AuthController::class, 'showForgot'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'resetPassword'])->name('password.reset.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// Login with Google
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])
    ->name('redirect.google');

Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])
    ->name('google.callback');

// Khusus role pelanggan
Route::middleware(['auth', 'checkrole:pelanggan'])->group(function () {
    Route::view('/pelanggan', 'pelanggan.dashboard')->name('pelanggan.dashboard');
});

// Khusus role admin
Route::middleware(['auth', 'checkrole:admin'])->prefix('admin')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::resource('barang', BarangController::class)->except('show');
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('supplier', SupplierController::class)->except('show');
    Route::resource('user', UserController::class)->except('show');
    Route::resource('utang', UtangController::class)->except('show');
});
