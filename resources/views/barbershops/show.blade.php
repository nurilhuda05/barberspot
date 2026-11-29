<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $barbershop->name }} - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('barbershops.index') }}" class="text-sm font-semibold text-slate-700 hover:text-amber-600">
                ← Kembali ke Katalog
            </a>
            <span class="text-xs font-semibold uppercase tracking-wide px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                Terverifikasi
            </span>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-8">
        {{-- Header & Galeri Foto --}}
        <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="text-xs font-semibold uppercase px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                            {{ $barbershop->category }}
                        </span>
                        <span class="text-sm text-slate-500">
                            Kecamatan {{ $barbershop->district?->name ?? '-' }}, Kabupaten Malang
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900">{{ $barbershop->name }}</h1>
                    <p class="text-slate-600 mt-2">{{ $barbershop->address }}</p>
                    @if ($barbershop->phone)
                        <p class="text-sm text-slate-700 mt-1">
                            <span class="font-semibold">Telepon / WhatsApp:</span> {{ $barbershop->phone }}
                        </p>
                    @endif
                </div>

                @if ($barbershop->latitude && $barbershop->longitude)
                    <a
                        href="https://www.google.com/maps?q={{ $barbershop->latitude }},{{ $barbershop->longitude }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2.5 transition"
                    >
                        Buka di Google Maps
                    </a>
                @endif
            </div>

            @if ($barbershop->description)
                <p class="text-sm text-slate-600 mt-4 pt-4 border-t border-slate-100 leading-relaxed">
                    {{ $barbershop->description }}
                </p>
            @endif

            @if ($barbershop->photos->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                    @foreach ($barbershop->photos as $photo)
                        <div class="h-40 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                            <img
                                src="{{ asset('storage/' . $photo->image_path) }}"
                                alt="Foto {{ $barbershop->name }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Layanan & Tarif --}}
            <section class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 mb-3">Fasilitas</h2>
                    @if ($barbershop->facilities->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada data fasilitas yang dicantumkan.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($barbershop->facilities as $facility)
                                <span class="text-xs font-medium bg-slate-100 text-slate-800 px-3 py-1 rounded-full">
                                    {{ $facility->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-6 border-t border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900 mb-3">Daftar Layanan & Harga</h2>
                    @if ($barbershop->services->isEmpty())
                        <p class="text-sm text-slate-500">Daftar layanan belum tersedia.</p>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach ($barbershop->services as $service)
                                <div class="py-3 flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $service->name }}</p>
                                        @if ($service->description)
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $service->description }}</p>
                                        @endif
                                    </div>
                                    <span class="font-semibold text-amber-700 whitespace-nowrap">
                                        Rp {{ number_format((float) $service->price, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-6 border-t border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900 mb-3">Ulasan Pengunjung</h2>
                    @if ($barbershop->reviews->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada ulasan yang disetujui untuk barbershop ini.</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($barbershop->reviews as $review)
                                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-sm text-slate-900">
                                            {{ $review->user?->name ?? 'Pengguna' }}
                                        </span>
                                        <span class="text-xs font-semibold text-amber-700">
                                            Rating: {{ $review->rating }} / 5
                                        </span>
                                    </div>
                                    @if ($review->comment)
                                        <p class="text-sm text-slate-600 mt-2">{{ $review->comment }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            {{-- Jam Operasional --}}
            <aside class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm h-fit">
                <h2 class="text-lg font-bold text-slate-900 mb-3">Jam Operasional</h2>
                @if ($barbershop->operatingHours->isEmpty())
                    <p class="text-sm text-slate-500">Jadwal operasional belum diatur.</p>
                @else
                    @php
                        $dayNames = [
                            0 => 'Minggu',
                            1 => 'Senin',
                            2 => 'Selasa',
                            3 => 'Rabu',
                            4 => 'Kamis',
                            5 => 'Jumat',
                            6 => 'Sabtu',
                        ];
                    @endphp
                    <ul class="divide-y divide-slate-100 text-sm">
                        @foreach ($barbershop->operatingHours->sortBy('day') as $hour)
                            <li class="py-2.5 flex items-center justify-between gap-2">
                                <span class="font-medium text-slate-800">
                                    {{ $dayNames[$hour->day] ?? 'Hari ' . $hour->day }}
                                </span>
                                @if ($hour->is_closed)
                                    <span class="text-xs font-semibold text-rose-600">Libur</span>
                                @else
                                    <span class="text-slate-600">
                                        {{ $hour->open_time ? \Illuminate\Support\Str::substr($hour->open_time, 0, 5) : '-' }}
                                        –
                                        {{ $hour->close_time ? \Illuminate\Support\Str::substr($hour->close_time, 0, 5) : '-' }}
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </aside>
        </div>
    </main>
</body>
</html>