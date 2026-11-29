<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop Favorit Saya - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <x-header :back-url="route('barbershops.index')" />

    <main class="max-w-6xl mx-auto px-4 py-8 flex-1 w-full">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-slate-900">
                Barbershop Tersimpan
            </h2>
        </div>

        @if ($barbershops->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-12 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-600 mb-4 text-2xl">
                    ★
                </div>
                <h3 class="text-lg font-bold text-slate-900">Belum Ada Barbershop Favorit</h3>
                <p class="text-slate-600 font-medium mt-1 max-w-md mx-auto text-sm">
                    Anda belum menyimpan barbershop ke daftar favorit. Jelajahi katalog dan klik tombol simpan ke favorit pada barbershop pilihan Anda.
                </p>
                <a href="{{ route('barbershops.index') }}" class="inline-flex items-center justify-center mt-6 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-5 py-2.5 text-sm transition">
                    Jelajahi Katalog Barbershop
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($barbershops as $barbershop)
                    <x-barbershop-card :barbershop="$barbershop" :show-remove-favorite="true" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $barbershops->links() }}
            </div>
        @endif
    </main>

    {{-- Popup Notifikasi Status --}}
    @if (session('status'))
        @php
            $isRemoval = str_contains(strval(session('status')), 'dihapus') || str_contains(strval(session('status')), 'hapus');
        @endphp
        <div
            id="statusPopup"
            class="fixed top-5 right-5 left-5 sm:left-auto sm:right-6 sm:max-w-md z-50 flex items-center justify-between gap-3 rounded-xl px-4 py-3 text-sm font-medium shadow-xl transition-all duration-300 {{ $isRemoval ? 'bg-rose-50 border border-rose-300 text-rose-900' : 'bg-emerald-50 border border-emerald-300 text-emerald-900' }}"
            role="status"
        >
            <div class="flex items-center gap-2.5">
                @if ($isRemoval)
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-200 text-rose-800">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                @else
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-200 text-emerald-800">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                @endif
                <span>{{ session('status') }}</span>
            </div>
            <button
                type="button"
                onclick="document.getElementById('statusPopup')?.remove()"
                class="text-xl leading-none font-bold p-1 transition {{ $isRemoval ? 'text-rose-700 hover:text-rose-950' : 'text-emerald-700 hover:text-emerald-950' }}"
                aria-label="Tutup"
            >
                &times;
            </button>
        </div>
        <script>
            setTimeout(() => {
                const popup = document.getElementById('statusPopup');
                if (popup) {
                    popup.classList.add('opacity-0', '-translate-y-2');
                    setTimeout(() => popup.remove(), 300);
                }
            }, 3500);
        </script>
    @endif
</body>
</html>
