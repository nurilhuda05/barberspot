<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request, Barbershop $barbershop)
    {
        abort_unless($barbershop->status_verifikasi === 'terverifikasi', 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ]);

        Ulasan::create([
            'user_id' => $request->user()->id,
            'barbershop_id' => $barbershop->id,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
        ]);

        return back()->with('status', 'Ulasan berhasil dikirim dan langsung tampil.');
    }
}
