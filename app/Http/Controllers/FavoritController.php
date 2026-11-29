<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Favorit;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    public function index(Request $request)
    {
        $daftarBarbershop = Barbershop::query()
            ->where('status_verifikasi', 'terverifikasi')
            ->whereHas('favorit', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->with(['kecamatan', 'fasilitas', 'foto'])
            ->latest()
            ->paginate(9);

        return view('katalog.favorit', [
            'daftarBarbershop' => $daftarBarbershop,
        ]);
    }

    public function toggle(Request $request, Barbershop $barbershop)
    {
        abort_unless($barbershop->status_verifikasi === 'terverifikasi', 404);

        $userId = $request->user()->id;

        $ada = Favorit::where('user_id', $userId)
            ->where('barbershop_id', $barbershop->id)
            ->first();

        if ($ada) {
            $ada->delete();
            $pesan = 'Barbershop dihapus dari daftar favorit.';
        } else {
            Favorit::create([
                'user_id' => $userId,
                'barbershop_id' => $barbershop->id,
            ]);
            $pesan = 'Barbershop disimpan ke daftar favorit.';
        }

        return back()->with('status', $pesan);
    }
}
