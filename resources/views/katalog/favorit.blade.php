<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop Favorit Saya - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <x-header :back-url="route('katalog.index')" />

    <main class="max-w-6xl mx-auto px-4 py-8 flex-1 w-full">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-slate-900">
                Barbershop Tersimpan
            </h2>
        </div>

        @php $items = $daftarBarbershop; @endphp
        @if ($items->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-12 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-600 mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Belum Ada Barbershop Favorit</h3>
                <p class="text-slate-600 font-medium mt-1 max-w-md mx-auto text-sm">
                    Anda belum menyimpan barbershop ke daftar favorit. Jelajahi katalog dan klik tombol simpan ke favorit pada barbershop pilihan Anda.
                </p>
                <a href="{{ route('katalog.index') }}" class="inline-flex items-center justify-center mt-6 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-5 py-2.5 text-sm transition">
                    Jelajahi Katalog Barbershop
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($items as $barbershop)
                    <x-kartu-barbershop :barbershop="$barbershop" :show-remove-favorite="true" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $items->links() }}
            </div>
        @endif
    </main>

    <x-modal-notifikasi />
</body>
</html>
