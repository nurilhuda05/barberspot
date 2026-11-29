@props([
    'barbershop',
    'showRemoveFavorite' => false,
])

@php
    $firstPhoto = $barbershop->photos->first()?->image_path;
@endphp

<article {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col']) }}>
    <div class="h-44 bg-slate-200 overflow-hidden">
        @if ($firstPhoto)
            <img
                src="{{ asset('storage/' . $firstPhoto) }}"
                alt="{{ $barbershop->name }}"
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
                <span class="text-xs font-semibold uppercase tracking-wide px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                    {{ $barbershop->category }}
                </span>
                <span class="text-xs text-slate-500">
                    Kec. {{ $barbershop->district?->name ?? '-' }}
                </span>
            </div>

            <h3 class="text-lg font-bold text-slate-900">
                <a href="{{ route('barbershops.show', $barbershop) }}" class="hover:text-amber-600 transition">
                    {{ $barbershop->name }}
                </a>
            </h3>

            <p class="text-sm text-slate-600 mt-1 line-clamp-2">
                {{ $barbershop->address }}
            </p>

            @if ($barbershop->facilities->isNotEmpty())
                <div class="flex flex-wrap gap-1.5 mt-3">
                    @foreach ($barbershop->facilities->take(4) as $facility)
                        <span class="text-xs bg-slate-100 text-slate-700 px-2 py-0.5 rounded">
                            {{ $facility->name }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
            @if ($showRemoveFavorite)
                <form action="{{ route('barbershops.favorite.toggle', $barbershop) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 hover:text-rose-700 border border-rose-200 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg transition"
                        title="Hapus dari Favorit"
                    >
                        ★ Hapus Favorit
                    </button>
                </form>
            @else
                <span class="text-xs text-slate-500">
                    {{ $barbershop->phone ?: 'Kontak belum tersedia' }}
                </span>
            @endif

            <a href="{{ route('barbershops.show', $barbershop) }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700">
                Lihat Detail →
            </a>
        </div>
    </div>
</article>
