<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Fasilitas;
use App\Models\Kecamatan;
use Illuminate\Http\Request;

class KatalogBarbershopController extends Controller
{
    public function index(Request $request)
    {
        $daftarKecamatan = Kecamatan::orderBy('nama')->get();
        $daftarFasilitas = Fasilitas::orderBy('nama')->get();

        $daftarBarbershop = Barbershop::query()
            ->where('status_verifikasi', 'terverifikasi')
            ->with(['kecamatan', 'fasilitas', 'foto'])
            ->when($request->filled('cari'), function ($query) use ($request) {
                $kataKunci = $request->string('cari')->toString();
                $query->where(function ($subQuery) use ($kataKunci) {
                    $subQuery->where('nama', 'like', "%{$kataKunci}%")
                        ->orWhere('alamat', 'like', "%{$kataKunci}%");
                });
            })
            ->when($request->filled('kecamatan_id'), function ($query) use ($request) {
                $query->where('kecamatan_id', $request->integer('kecamatan_id'));
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $kategori = $request->string('kategori')->toString();
                if (in_array($kategori, ['pria', 'wanita', 'man', 'women'], true)) {
                    $kategoriNorm = match ($kategori) {
                        'man' => 'pria',
                        'women' => 'wanita',
                        default => $kategori,
                    };
                    $query->whereIn('kategori', [$kategoriNorm, 'pria_dan_wanita']);
                } else {
                    $kategoriNorm = ($kategori === 'man and women') ? 'pria_dan_wanita' : $kategori;
                    $query->where('kategori', $kategoriNorm);
                }
            })
            ->when($request->filled('fasilitas_id'), function ($query) use ($request) {
                $query->whereHas('fasilitas', function ($subQuery) use ($request) {
                    $subQuery->where('fasilitas.id', $request->integer('fasilitas_id'));
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('katalog.index', [
            'daftarBarbershop' => $daftarBarbershop,
            'daftarKecamatan' => $daftarKecamatan,
            'daftarFasilitas' => $daftarFasilitas,
        ]);
    }

    public function detail(Request $request, Barbershop $barbershop)
    {
        abort_unless($barbershop->status_verifikasi === 'terverifikasi', 404);

        $barbershop->load([
            'kecamatan',
            'pengelola',
            'fasilitas',
            'layanan',
            'jamOperasional',
            'foto',
            'ulasan' => function ($query) {
                $query->with('user')->latest();
            },
        ]);

        $sudahFavorit = false;
        if ($request->user()) {
            $sudahFavorit = $barbershop->favorit()
                ->where('user_id', $request->user()->id)
                ->exists();
        }

        return view('katalog.detail', [
            'barbershop' => $barbershop,
            'sudahFavorit' => $sudahFavorit,
        ]);
    }
}
