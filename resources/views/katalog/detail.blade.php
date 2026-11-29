<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $barbershop->nama ?? $barbershop->name }} - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <x-header :back-url="route('katalog.index')" />

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-8">
        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header & Galeri Foto --}}
        <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                            {{ $barbershop->label_kategori }}
                        </span>
                        <span class="text-sm text-slate-500">
                            Kecamatan {{ $barbershop->kecamatan?->nama ?? '-' }}, Kabupaten Malang
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900">{{ $barbershop->nama }}</h1>
                    <p class="text-slate-600 mt-2">{{ $barbershop->alamat }}</p>
                    @if ($barbershop->telepon)
                        <p class="text-sm text-slate-700 mt-1">
                            <span class="font-semibold">Telepon / WhatsApp:</span> {{ $barbershop->telepon }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    {{-- Tombol Simpan / Hapus Favorit --}}
                    @php $isFav = $sudahFavorit ?? $isFavorited ?? false; @endphp
                    @auth
                        <form action="{{ route('katalog.favorit.toggle', $barbershop) }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold border transition {{ $isFav ? 'bg-amber-100 border-amber-300 text-amber-900 hover:bg-amber-200' : 'bg-white border-slate-300 text-slate-800 hover:bg-slate-100' }}"
                            >
                                {{ $isFav ? 'Tersimpan di Favorit' : 'Tambahkan ke Favorit' }}
                            </button>
                        </form>
                    @else
                        <button
                            type="button"
                            onclick="openLoginRequiredModal('Perlu login untuk bisa menyimpan ke favorit')"
                            class="inline-flex items-center justify-center rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-4 py-2.5 text-sm transition"
                        >
                            Tambahkan ke Favorit
                        </button>
                    @endauth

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
            </div>

            @if ($barbershop->deskripsi)
                <p class="text-sm text-slate-600 mt-4 pt-4 border-t border-slate-100 leading-relaxed">
                    {{ $barbershop->deskripsi }}
                </p>
            @endif

            @if ($barbershop->foto && $barbershop->foto->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                    @foreach ($barbershop->foto as $itemFoto)
                        <div class="h-40 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                            <img
                                src="{{ asset('storage/' . $itemFoto->path_foto) }}"
                                alt="Foto {{ $barbershop->nama }}"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Layanan, Fasilitas & Ulasan --}}
            <section class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 mb-3">Fasilitas</h2>
                    @if ($barbershop->fasilitas->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada data fasilitas yang dicantumkan.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($barbershop->fasilitas as $fasilitas)
                                <span class="text-xs font-medium bg-slate-100 text-slate-800 px-3 py-1 rounded-full">
                                    {{ $fasilitas->nama }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-6 border-t border-slate-100">
                    <h2 class="text-lg font-bold text-slate-900 mb-3">Daftar Layanan & Harga</h2>
                    @if ($barbershop->layanan->isEmpty())
                        <p class="text-sm text-slate-500">Daftar layanan belum tersedia.</p>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach ($barbershop->layanan as $layanan)
                                <div class="py-3 flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $layanan->nama }}</p>
                                        @if ($layanan->deskripsi)
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $layanan->deskripsi }}</p>
                                        @endif
                                    </div>
                                    <span class="font-semibold text-amber-700 whitespace-nowrap">
                                        Rp {{ number_format((float) $layanan->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Ulasan Pengunjung & Form Kirim Ulasan --}}
                <div class="pt-6 border-t border-slate-100 space-y-6">
                    <h2 class="text-lg font-bold text-slate-900">Ulasan Pengunjung ({{ $barbershop->ulasan->count() }})</h2>

                    @auth
                        <form action="{{ route('katalog.ulasan.simpan', $barbershop) }}" method="POST" class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
                            @csrf
                            <h3 class="text-sm font-bold text-slate-900">Tulis Ulasan Anda</h3>

                            <div>
                                <label for="rating" class="block text-xs font-semibold text-slate-700 mb-1">Rating (1 - 5)</label>
                                <select
                                    id="rating"
                                    name="rating"
                                    required
                                    class="w-full sm:w-48 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                                >
                                    <option value="">Pilih rating...</option>
                                    <option value="5" @selected(old('rating') == '5')>5 - Sangat Bagus</option>
                                    <option value="4" @selected(old('rating') == '4')>4 - Bagus</option>
                                    <option value="3" @selected(old('rating') == '3')>3 - Cukup</option>
                                    <option value="2" @selected(old('rating') == '2')>2 - Kurang</option>
                                    <option value="1" @selected(old('rating') == '1')>1 - Sangat Kurang</option>
                                </select>
                            </div>

                            <div>
                                <label for="komentar" class="block text-xs font-semibold text-slate-700 mb-1">Komentar (Opsional)</label>
                                <textarea
                                    id="komentar"
                                    name="komentar"
                                    rows="3"
                                    placeholder="Bagikan pengalaman cukur, pelayanan, atau suasana barbershop..."
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                                >{{ old('komentar', old('comment')) }}</textarea>
                            </div>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 text-sm transition"
                            >
                                Kirim Ulasan
                            </button>
                        </form>
                    @else
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <p class="text-sm text-slate-600">
                                Silakan masuk terlebih dahulu untuk memberikan rating dan ulasan.
                            </p>
                            <button
                                type="button"
                                onclick="openLoginRequiredModal('Perlu login untuk mengirim ulasan')"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 text-xs transition whitespace-nowrap"
                            >
                                Masuk
                            </button>
                        </div>
                    @endauth

                    @if (!$daftarUlasan || $daftarUlasan->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada ulasan untuk barbershop ini.</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($daftarUlasan as $review)
                                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-sm text-slate-900">
                                            {{ $review->user?->name ?? 'Pengguna' }}
                                        </span>
                                        <span class="text-xs font-semibold text-amber-700">
                                            Rating: {{ $review->rating }} / 5
                                        </span>
                                    </div>
                                    @if ($review->komentar ?? $review->comment)
                                        <p class="text-sm text-slate-600 mt-2">{{ $review->komentar ?? $review->comment }}</p>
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
                @php $daftarJam = $barbershop->jamOperasional->isNotEmpty() ? $barbershop->jamOperasional : $barbershop->operatingHours; @endphp
                @if (!$daftarJam || $daftarJam->isEmpty())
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
                        @foreach ($daftarJam->sortBy(fn($h) => $h->hari ?? $h->day) as $hour)
                            @php
                                $hariIndex = $hour->hari ?? $hour->day;
                                $isTutup = !empty($hour->libur) || !empty($hour->is_closed);
                                $jamBuka = $hour->jam_buka ?? $hour->open_time;
                                $jamTutup = $hour->jam_tutup ?? $hour->close_time;
                            @endphp
                            <li class="py-2.5 flex items-center justify-between gap-2">
                                <span class="font-medium text-slate-800">
                                    {{ $dayNames[$hariIndex] ?? 'Hari ' . $hariIndex }}
                                </span>
                                @if ($isTutup)
                                    <span class="text-xs font-semibold text-rose-600">Libur</span>
                                @else
                                    <span class="text-slate-600">
                                        {{ $jamBuka ? \Illuminate\Support\Str::substr($jamBuka, 0, 5) : '-' }}
                                        –
                                        {{ $jamTutup ? \Illuminate\Support\Str::substr($jamTutup, 0, 5) : '-' }}
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </aside>
        </div>
    </main>

    {{-- Modal Notifikasi Flash --}}
    <x-modal-notifikasi />

    <x-modal-wajib-login message="Perlu login untuk bisa menyimpan ke favorit" />
</body>
</html>
