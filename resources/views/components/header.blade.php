@props([
    'title' => 'BarberSpot',
    'subtitle' => 'Temukan barbershop di seluruh wilayah Kabupaten Malang',
    'backUrl' => null,
    'backLabel' => 'Kembali ke Katalog',
])

@php
    $currentRoute = request()->route() ? request()->route()->getName() : null;
    $resolvedBackUrl = $backUrl ?? ($currentRoute && !in_array($currentRoute, ['katalog.index', 'barbershops.index'], true) ? route('katalog.index') : null);
@endphp

<header class="bg-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-4 py-6 sm:py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('katalog.index') }}" class="inline-block group">
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-white group-hover:text-amber-400 transition">
                        {{ $title }}
                    </h1>
                </a>
                <p class="text-slate-300 mt-1 text-sm md:text-base">
                    {{ $subtitle }}
                </p>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 self-start sm:self-auto">
                @if ($resolvedBackUrl)
                    <a
                        href="{{ $resolvedBackUrl }}"
                        class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-300 hover:text-amber-400 transition px-3 py-2 rounded-lg bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80"
                    >
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span>{{ $backLabel }}</span>
                    </a>
                @endif

                @auth
                    <x-dropdown-pengguna />
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-4 py-2 text-xs sm:text-sm transition shadow-sm"
                    >
                        Masuk
                    </a>
                @endauth
            </div>
        </div>

        @if (isset($slot) && $slot->isNotEmpty())
            {{ $slot }}
        @endif
    </div>
</header>
