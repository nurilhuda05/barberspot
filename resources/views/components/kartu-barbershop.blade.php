@props([
    'barbershop',
    'showRemoveFavorite' => false,
])

@php
    $fotoUtama = $barbershop->foto->first()?->path_foto;
    $namaBarbershop = $barbershop->nama;
    $namaKecamatan = $barbershop->kecamatan?->nama ?? '-';
    $labelKategori = $barbershop->label_kategori;
    $alamatBarbershop = $barbershop->alamat ?? '-';
    $teleponBarbershop = $barbershop->telepon;
    $daftarFasilitas = $barbershop->fasilitas;
@endphp

<article {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col']) }}>
    <div class="h-44 bg-slate-200 overflow-hidden">
        @if ($fotoUtama)
            <img
                src="{{ asset('storage/' . $fotoUtama) }}"
                alt="{{ $namaBarbershop }}"
                class="w-full h-full object-cover"
            >
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                Belum ada foto
            </div>
        @endif
    </div>

    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-2 mb-2">
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                    {{ $labelKategori }}
                </span>
                <span class="text-xs text-slate-500">
                    Kec. {{ $namaKecamatan }}
                </span>
            </div>

            <h3 class="text-lg font-bold text-slate-900">
                <a href="{{ route('katalog.detail', $barbershop) }}" class="hover:text-amber-600 transition">
                    {{ $namaBarbershop }}
                </a>
            </h3>

            <p class="text-sm text-slate-600 mt-1 line-clamp-2">
                {{ $alamatBarbershop }}
            </p>

            @if ($daftarFasilitas && $daftarFasilitas->isNotEmpty())
                <div class="flex flex-wrap gap-1.5 mt-3">
                    @foreach ($daftarFasilitas->take(4) as $facility)
                        <span class="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                            {{ $facility->nama }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
            @if ($showRemoveFavorite)
                <form action="{{ route('katalog.favorit.toggle', $barbershop) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 hover:text-rose-700 border border-rose-200 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg transition"
                        title="Hapus dari Favorit"
                    >
                        Hapus Favorit
                    </button>
                </form>
            @else
                <span class="text-xs text-slate-500">
                    {{ $teleponBarbershop ?: 'Kontak belum tersedia' }}
                </span>
            @endif

            <a href="{{ route('katalog.detail', $barbershop) }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700 inline-flex items-center gap-1">
                Lihat Detail
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</article>
