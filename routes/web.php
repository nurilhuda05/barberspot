<?php

use App\Http\Controllers\BarbershopCatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BarbershopCatalogController::class, 'index'])->name('barbershops.index');
Route::get('/barbershops/{barbershop}', [BarbershopCatalogController::class, 'show'])->name('barbershops.show');