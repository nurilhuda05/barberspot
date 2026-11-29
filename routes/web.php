<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\KatalogBarbershopController;
use App\Http\Controllers\PengajuanPengelolaController;
use App\Http\Controllers\PengelolaBarbershopController;
use App\Http\Controllers\UlasanController;
use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

// Katalog Publik
Route::get('/', [KatalogBarbershopController::class, 'index'])->name('katalog.index');
Route::get('/barbershop/{barbershop}', [KatalogBarbershopController::class, 'detail'])->name('katalog.detail');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::validate($credentials)) {
            $user = User::where('email', strtolower(trim($credentials['email'])))->first();

            if ($user && $user->email_verified_at === null) {
                $code = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

                $user->forceFill([
                    'verification_code' => $code,
                    'verification_code_expires_at' => now()->addMinutes(10),
                ])->save();

                try {
                    Mail::to($user->email)->send(new EmailVerificationCodeMail($code, 10));
                } catch (Throwable $e) {
                    Log::error('Gagal mengirim email verifikasi saat login: '.$e->getMessage());
                }

                $request->session()->put('verification_email', $user->email);

                return redirect()->route('verification.notice')->with('status', 'Akun Anda belum diverifikasi. Kode verifikasi OTP telah dikirimkan ke email Anda.');
            }

            Auth::attempt($credentials, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('katalog.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    })->name('login.attempt')->middleware('throttle:5,1');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store')->middleware('throttle:6,1');

    Route::get('/verify-email', [RegisteredUserController::class, 'showVerifyForm'])->name('verification.notice');
    Route::post('/verify-email', [RegisteredUserController::class, 'verifyCode'])->name('verification.verify')->middleware('throttle:6,1');
    Route::post('/verify-email/resend', [RegisteredUserController::class, 'resendCode'])->name('verification.resend')->middleware('throttle:3,1');
});

Route::middleware('auth')->group(function () {
    // Pengajuan Menjadi Pengelola Barbershop
    Route::get('/pengajuan-pengelola', [PengajuanPengelolaController::class, 'create'])->name('pengajuan.formulir');
    Route::post('/pengajuan-pengelola', [PengajuanPengelolaController::class, 'store'])->name('pengajuan.simpan');
    Route::get('/pengajuan-pengelola/status', [PengajuanPengelolaController::class, 'status'])->name('pengajuan.status');

    // Manajemen Barbershop oleh Pengelola
    Route::get('/pengelola/daftar', [PengelolaBarbershopController::class, 'create'])->name('pengelola.daftar');
    Route::post('/pengelola/daftar', [PengelolaBarbershopController::class, 'store'])->name('pengelola.simpan');
    Route::get('/pengelola/dashboard', [PengelolaBarbershopController::class, 'dashboard'])->name('pengelola.dashboard');
    Route::get('/pengelola/barbershop/{barbershop}/edit', [PengelolaBarbershopController::class, 'edit'])->name('pengelola.edit');
    Route::put('/pengelola/barbershop/{barbershop}', [PengelolaBarbershopController::class, 'update'])->name('pengelola.perbarui');
    Route::delete('/pengelola/foto/{foto}', [PengelolaBarbershopController::class, 'destroyPhoto'])->name('pengelola.foto.hapus');

    // Favorit & Ulasan
    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit.index');
    Route::post('/barbershop/{barbershop}/ulasan', [UlasanController::class, 'store'])->name('katalog.ulasan.simpan');
    Route::post('/barbershop/{barbershop}/favorit', [FavoritController::class, 'toggle'])->name('katalog.favorit.toggle');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalog.index');
    })->name('logout');
});
