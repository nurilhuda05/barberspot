<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberSpot - Direktori Barbershop Kabupaten Malang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <header class="bg-slate-900 text-white">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight">BarberSpot</h1>
                    <p class="text-slate-300 mt-1 text-sm md:text-base">
                        Temukan barbershop di seluruh wilayah Kabupaten Malang
                    </p>
                </div>

                <div class="flex items-center gap-3 self-start md:self-auto">
                    @auth
                        <span class="text-xs sm:text-sm text-slate-200">
                            Halo, <strong class="font-semibold text-white">{{ auth()->user()->name }}</strong>
                        </span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-semibold px-4 py-2 text-sm transition"
                            >
                                Keluar
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-4 py-2 text-sm transition"
                        >
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Form Pencarian & Filter --}}
            <form action="{{ route('barbershops.index') }}" method="GET" class="mt-6 bg-white text-slate-800 p-4 rounded-xl shadow-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Kata Kunci</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama atau jalan..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="district_id" class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan</label>
                    <select id="district_id" name="district_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">Semua Kecamatan</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->id }}" @selected((string) request('district_id') === (string) $district->id)>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                    <select id="category" name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">Semua Kategori</option>
                        <option value="classic" @selected(request('category') === 'classic')>Classic</option>
                        <option value="modern" @selected(request('category') === 'modern')>Modern</option>
                        <option value="premium" @selected(request('category') === 'premium')>Premium</option>
                    </select>
                </div>

                <div>
                    <label for="facility_id" class="block text-xs font-semibold text-slate-600 mb-1">Fasilitas</label>
                    <select id="facility_id" name="facility_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                        <option value="">Semua Fasilitas</option>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}" @selected((string) request('facility_id') === (string) $facility->id)>
                                {{ $facility->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="w-full rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 text-sm transition">
                        Cari
                    </button>
                    <a href="{{ route('barbershops.index') }}" class="rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-medium px-3 py-2 text-sm transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-slate-900">
                Daftar Barbershop ({{ $barbershops->total() }})
            </h2>
        </div>

        @if ($barbershops->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-8 text-center">
                <p class="text-slate-600 font-medium">Belum ada barbershop terverifikasi yang sesuai dengan filter saat ini.</p>
                <a href="{{ route('barbershops.index') }}" class="inline-block mt-4 text-sm font-semibold text-amber-600 hover:underline">
                    Tampilkan semua barbershop
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($barbershops as $barbershop)
                    @php
                        $firstPhoto = $barbershop->photos->first()?->image_path;
                    @endphp
                    <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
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

                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs text-slate-500">
                                    {{ $barbershop->phone ?: 'Kontak belum tersedia' }}
                                </span>
                                <a href="{{ route('barbershops.show', $barbershop) }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700">
                                    Lihat Detail →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $barbershops->links() }}
            </div>
        @endif
    </main>
</body>
</html>