<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Barbershop $barbershop)
    {
        abort_unless($barbershop->verification_status === 'verified', 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::create([
            'user_id' => $request->user()->id,
            'barbershop_id' => $barbershop->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('status', 'Ulasan berhasil dikirim dan langsung tampil.');
    }
}