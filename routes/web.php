<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BarbershopCatalogController;
use App\Http\Controllers\BarbershopOwnerController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ManagerApplicationController;
use App\Http\Controllers\ReviewController;
use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', [BarbershopCatalogController::class, 'index'])->name('barbershops.index');
Route::get('/barbershops/{barbershop}', [BarbershopCatalogController::class, 'show'])->name('barbershops.show');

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

            return redirect()->intended(route('barbershops.index'));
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
    // Alur Tahap 1: Pengajuan Menjadi Pengelola Barbershop
    Route::get('/manager/apply', [ManagerApplicationController::class, 'create'])->name('manager.apply');
    Route::post('/manager/apply', [ManagerApplicationController::class, 'store'])->name('manager.store');
    Route::get('/manager/status', [ManagerApplicationController::class, 'status'])->name('manager.status');

    // Alur Tahap 2: Posting Tempat Barbershop & Dashboard (Setelah Disetujui Admin)
    Route::get('/barbershop/register', [BarbershopOwnerController::class, 'create'])->name('barbershop.register');
    Route::post('/barbershop/register', [BarbershopOwnerController::class, 'store'])->name('barbershop.store');
    Route::get('/barbershop/dashboard', [BarbershopOwnerController::class, 'dashboard'])->name('barbershop.dashboard');
    Route::get('/barbershop/{barbershop}/edit', [BarbershopOwnerController::class, 'edit'])->name('barbershop.edit');
    Route::put('/barbershop/{barbershop}', [BarbershopOwnerController::class, 'update'])->name('barbershop.update');
    Route::delete('/barbershop-photos/{photo}', [BarbershopOwnerController::class, 'destroyPhoto'])->name('barbershop.photo.destroy');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/barbershops/{barbershop}/reviews', [ReviewController::class, 'store'])->name('barbershops.reviews.store');
    Route::post('/barbershops/{barbershop}/favorite', [FavoriteController::class, 'toggle'])->name('barbershops.favorite.toggle');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('barbershops.index');
    })->name('logout');
});
