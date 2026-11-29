<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Barbershop $barbershop)
    {
        abort_unless($barbershop->verification_status === 'verified', 404);

        $userId = $request->user()->id;

        $existing = Favorite::where('user_id', $userId)
            ->where('barbershop_id', $barbershop->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Barbershop dihapus dari daftar favorit.';
        } else {
            Favorite::create([
                'user_id' => $userId,
                'barbershop_id' => $barbershop->id,
            ]);
            $message = 'Barbershop disimpan ke daftar favorit.';
        }

        return back()->with('status', $message);
    }
}