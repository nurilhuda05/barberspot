<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengelola Barbershop - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <x-header :back-url="route('katalog.index')" />

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-6">
        <x-modal-notifikasi />

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Tempat Barbershop Anda</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola informasi dan pantau status verifikasi tempat usaha Anda.</p>
            </div>
            <div>
                <a
                    href="{{ route('pengelola.daftar') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold px-4 py-2.5 text-sm transition shadow-sm"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Daftarkan Barbershop Lain
                </a>
            </div>
        </div>

        @php $shops = $daftarBarbershop ?? $barbershops; @endphp
        {{-- Barbershop List --}}
        @if ($shops->isEmpty())
            <div class="text-center py-16 bg-white rounded-xl border border-slate-200 p-8">
                <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25A2.25 2.25 0 010 18.75V10.5m18 10.5h2.25A2.25 2.25 0 0022.5 18.75V10.5M12 1.5l10.5 9h-21l10.5-9z"/>
                </svg>
                <h3 class="text-base font-semibold text-slate-900">Belum ada barbershop terdaftar</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                    Anda belum mendaftarkan tempat potong rambut. Mulai promosikan usaha Anda sekarang!
                </p>
                <a
                    href="{{ route('pengelola.daftar') }}"
                    class="mt-4 inline-flex items-center rounded-lg bg-slate-900 hover:bg-slate-800 text-white px-5 py-2 text-sm font-semibold transition"
                >
                    Daftar Sekarang
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($shops as $shop)
                    @php
                        $statusVerif = $shop->status_verifikasi;
                        $isPending = $statusVerif === 'menunggu';
                        $isVerified = $statusVerif === 'terverifikasi';
                        $isRejected = $statusVerif === 'ditolak';
                        $firstPhoto = $shop->foto->first()?->path_foto;
                        $namaShop = $shop->nama;
                        $kecamatanShop = $shop->kecamatan?->nama ?? '-';
                        $alamatShop = $shop->alamat;
                        $teleponShop = $shop->telepon;
                        $deskripsiShop = $shop->deskripsi;
                        $facilitiesList = $shop->fasilitas;
                        $photosCount = $shop->foto->count();
                        $servicesCount = $shop->layanan->count();
                        $hoursCount = $shop->jamOperasional->count();
                    @endphp
                    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                        {{-- Status Verification Alert Banner --}}
                        @if ($isPending)
                            <div class="bg-amber-50 border-b border-amber-200 px-5 py-3.5 flex items-start gap-3">
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-amber-200 text-amber-800 inline-flex items-center justify-center mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-amber-900">
                                        Status: Menunggu Verifikasi Admin
                                    </div>
                                    <p class="text-xs text-amber-800 mt-0.5">
                                        Data barbershop Anda sedang ditinjau oleh Admin BarberSpot. Setelah disetujui, barbershop akan otomatis tampil di pencarian katalog publik.
                                    </p>
                                </div>
                            </div>
                        @elseif ($isVerified)
                            <div class="bg-emerald-50 border-b border-emerald-200 px-5 py-3.5 flex items-start gap-3">
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-emerald-200 text-emerald-800 inline-flex items-center justify-center mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div class="flex-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <div>
                                        <div class="text-xs sm:text-sm font-bold text-emerald-900">
                                            Status: Terverifikasi & Aktif
                                        </div>
                                        <p class="text-xs text-emerald-800 mt-0.5">
                                            Barbershop Anda aktif dan dapat ditemukan oleh pengguna di katalog BarberSpot.
                                        </p>
                                    </div>
                                    <a
                                        href="{{ route('katalog.detail', $shop) }}"
                                        class="inline-flex items-center self-start sm:self-auto rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 transition"
                                    >
                                        Buka di Katalog Publik →
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="bg-rose-50 border-b border-rose-200 px-5 py-3.5 flex items-start gap-3">
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-rose-200 text-rose-800 inline-flex items-center justify-center mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-rose-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs sm:text-sm font-bold text-rose-900">
                                        Status: Pendaftaran Ditolak
                                    </div>
                                    <p class="text-xs text-rose-800 mt-0.5">
                                        Pengajuan tempat barbershop ini belum memenuhi kriteria atau ditolak oleh admin.
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- Card Content --}}
                        <div class="p-6">
                            <div class="flex flex-col md:flex-row gap-6">
                                {{-- Thumbnail Foto --}}
                                <div class="w-full md:w-56 h-44 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0">
                                    @if ($firstPhoto)
                                        <img
                                            src="{{ asset('storage/' . $firstPhoto) }}"
                                            alt="{{ $namaShop }}"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 text-xs">
                                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                            </svg>
                                            Belum ada foto
                                        </div>
                                    @endif
                                </div>

                                {{-- Details --}}
                                <div class="flex-1 space-y-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-xl font-bold text-slate-900">{{ $namaShop }}</h2>
                                        
                                        {{-- Badge Kategori --}}
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            {{ $shop->label_kategori ?? $shop->category_label }}
                                        </span>

                                        {{-- Badge Kecamatan --}}
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                            Kec. {{ $kecamatanShop }}
                                        </span>
                                    </div>

                                    {{-- Alamat --}}
                                    <div class="text-sm text-slate-600 flex items-start gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                        </svg>
                                        <span>{{ $alamatShop }}</span>
                                    </div>

                                    {{-- Telepon --}}
                                    @if ($teleponShop)
                                        <div class="text-sm text-slate-600 flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                                            </svg>
                                            <span>{{ $teleponShop }}</span>
                                        </div>
                                    @endif

                                    {{-- Deskripsi --}}
                                    @if ($deskripsiShop)
                                        <p class="text-xs sm:text-sm text-slate-500 line-clamp-2">
                                            {{ $deskripsiShop }}
                                        </p>
                                    @endif

                                    {{-- Fasilitas --}}
                                    @if ($facilitiesList && $facilitiesList->isNotEmpty())
                                        <div class="pt-2">
                                            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Fasilitas:</div>
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach ($facilitiesList as $fac)
                                                    <span class="inline-flex items-center text-xs bg-slate-50 border border-slate-200 text-slate-700 rounded-md px-2 py-0.5">
                                                        {{ $fac->nama ?? $fac->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Koordinat GPS --}}
                                    @if ($shop->latitude && $shop->longitude)
                                        <div class="text-xs text-slate-400 pt-1">
                                            Titik Koordinat: {{ $shop->latitude }}, {{ $shop->longitude }}
                                        </div>
                                    @endif

                                    {{-- Ringkasan Layanan, Jadwal, Multi-Foto & Tombol Edit --}}
                                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                            <span class="inline-flex items-center gap-1 font-medium">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                {{ $photosCount }} Foto
                                            </span>
                                            <span>•</span>
                                            <span class="inline-flex items-center gap-1 font-medium">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
                                                {{ $servicesCount }} Layanan
                                            </span>
                                            <span>•</span>
                                            <span class="inline-flex items-center gap-1 font-medium">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                {{ $hoursCount }} Hari Jadwal
                                            </span>
                                        </div>

                                        <div>
                                            <a
                                                href="{{ route('pengelola.edit', $shop) }}"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold px-3.5 py-1.5 transition shadow-xs"
                                            >
                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Edit Barbershop
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
