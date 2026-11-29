<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pengajuan Pengelola - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <x-header :back-url="route('katalog.index')" />

    <main class="max-w-3xl mx-auto px-4 py-8 space-y-6">
        <x-modal-notifikasi />

        @php
            $item = $pengajuan;
            $statusVal = $item->status;
            $isMenunggu = $statusVal === 'menunggu';
            $isDisetujui = $statusVal === 'disetujui';
            $isDitolak = $statusVal === 'ditolak';
        @endphp

        {{-- Status Card Container --}}
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            @if ($isMenunggu)
                {{-- Banner Menunggu --}}
                <div class="bg-amber-50 border-b border-amber-200 p-6 flex flex-col sm:flex-row items-start gap-4">
                    <span class="w-10 h-10 rounded-full bg-amber-200 text-amber-800 inline-flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <div class="flex-1">
                        <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-200 text-amber-900 mb-2">
                            STATUS: MENUNGGU VERIFIKASI ADMIN
                        </div>
                        <h2 class="text-lg font-bold text-amber-950">Pengajuan Anda Sedang Ditinjau</h2>
                        <p class="text-xs sm:text-sm text-amber-800 mt-1 leading-relaxed">
                            Formulir pengajuan Anda untuk menjadi pengelola barbershop telah berhasil masuk ke sistem. Saat ini status akun Anda masih sebagai <strong>Pengguna biasa</strong>. Setelah disetujui oleh Admin, peran akun Anda otomatis beralih menjadi <strong>Pengelola Barbershop</strong> dan Anda dapat langsung memposting tempat barbershop Anda.
                        </p>
                    </div>
                </div>
            @elseif ($isDisetujui)
                {{-- Banner Disetujui --}}
                <div class="bg-emerald-50 border-b border-emerald-200 p-6 flex flex-col sm:flex-row items-start gap-4">
                    <span class="w-10 h-10 rounded-full bg-emerald-200 text-emerald-800 inline-flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <div class="flex-1">
                        <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-200 text-emerald-900 mb-2">
                            STATUS: DISETUJUI ADMIN
                        </div>
                        <h2 class="text-lg font-bold text-emerald-950">Selamat! Pengajuan Anda Telah Disetujui</h2>
                        <p class="text-xs sm:text-sm text-emerald-800 mt-1 leading-relaxed">
                            Akun Anda sekarang telah resmi memiliki hak akses sebagai <strong>Pengelola Barbershop</strong>. Anda dapat segera masuk ke dashboard pengelola untuk menambahkan tempat barbershop Anda (Tahap 2).
                        </p>
                        <div class="mt-4">
                            <a
                                href="{{ route('pengelola.dashboard') }}"
                                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 text-sm transition shadow-sm"
                            >
                                Buka Dashboard & Tambah Barbershop →
                            </a>
                        </div>
                    </div>
                </div>
            @else
                {{-- Banner Ditolak --}}
                <div class="bg-rose-50 border-b border-rose-200 p-6 flex flex-col sm:flex-row items-start gap-4">
                    <span class="w-10 h-10 rounded-full bg-rose-200 text-rose-800 inline-flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-rose-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </span>
                    <div class="flex-1">
                        <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-200 text-rose-900 mb-2">
                            STATUS: DITOLAK
                        </div>
                        <h2 class="text-lg font-bold text-rose-950">Pengajuan Belum Disetujui</h2>
                        @php $alasanTolak = $item->alasan_penolakan ?? $item->rejection_reason ?? null; @endphp
                        @if ($alasanTolak)
                            <div class="mt-2 p-3 bg-white/80 rounded-lg border border-rose-200 text-xs text-rose-900">
                                <strong>Catatan dari Admin:</strong> {{ $alasanTolak }}
                            </div>
                        @endif
                        <div class="mt-4">
                            <a
                                href="{{ route('pengajuan.formulir') }}"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 text-xs sm:text-sm transition shadow-sm"
                            >
                                Isi & Ajukan Ulang Formulir
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Detail Pengajuan --}}
            <div class="p-6 space-y-4">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">
                    Rincian Pengajuan yang Dikirimkan
                </h3>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-3 text-xs sm:text-sm">
                    <div>
                        <dt class="text-slate-500 font-medium">Nama Pemohon</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $item->nama ?? $item->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-slate-500 font-medium">Nomor WhatsApp / Telepon</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $item->telepon ?? $item->phone }}</dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-slate-500 font-medium">Alasan Mendaftar Menjadi Pengelola</dt>
                        <dd class="text-slate-800 mt-0.5 bg-slate-50 p-3 rounded-lg border border-slate-100 whitespace-pre-line">
                            {{ $item->alasan ?? $item->reason }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-slate-500 font-medium">Tanggal Diajukan</dt>
                        <dd class="text-slate-700 mt-0.5">{{ $item->created_at->translatedFormat('d F Y, H:i') }}</dd>
                    </div>

                    @php $waktuTinjau = $item->ditinjau_pada ?? $item->reviewed_at ?? null; @endphp
                    @if ($waktuTinjau)
                        <div>
                            <dt class="text-slate-500 font-medium">Waktu Diperiksa Admin</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $waktuTinjau->translatedFormat('d F Y, H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </main>
</body>
</html>
