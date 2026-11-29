<?php

use App\Http\Controllers\BarbershopCatalogController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('barbershops.index'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    })->name('login.attempt');
});

Route::middleware('auth')->group(function () {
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
