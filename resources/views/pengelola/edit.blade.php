<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barbershop - {{ $barbershop->nama ?? $barbershop->name }} - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <x-header :back-url="route('pengelola.dashboard')" back-label="Kembali ke Dashboard" />

    <x-modal-notifikasi />

    <main class="max-w-3xl mx-auto px-4 py-8">
        {{-- Hero Title --}}
        <div class="mb-8 text-center sm:text-left">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Edit Data Barbershop</h1>
            <p class="text-sm text-slate-600 mt-1">
                Perbarui informasi tempat usaha, foto, layanan & tarif, serta jam operasional barbershop Anda.
            </p>
        </div>

        {{-- Error Summary --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                <div class="font-semibold mb-1">Terdapat kesalahan pada isian formulir:</div>
                <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Container --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
            <form action="{{ route('pengelola.perbarui', $barbershop) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Informasi Utama --}}
                <div>
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">1</span>
                        Informasi Utama Barbershop
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nama Barbershop <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama', $barbershop->nama ?? $barbershop->name) }}"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="kecamatan_id" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Kecamatan (Kab. Malang) <span class="text-rose-500">*</span>
                                </label>
                                <select
                                    id="kecamatan_id"
                                    name="kecamatan_id"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none bg-white"
                                >
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @php $currentKec = old('kecamatan_id', $barbershop->kecamatan_id); @endphp
                                    @foreach ($daftarKecamatan ?? $districts as $district)
                                        <option value="{{ $district->id }}" {{ (string) $currentKec === (string) $district->id ? 'selected' : '' }}>
                                            {{ $district->nama ?? $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Kategori Pelanggan <span class="text-rose-500">*</span>
                                </label>
                                @php $currentKat = old('kategori', $barbershop->kategori ?? $barbershop->category); @endphp
                                <select
                                    id="kategori"
                                    name="kategori"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none bg-white"
                                >
                                    <option value="wanita" {{ $currentKat === 'wanita' || $currentKat === 'women' ? 'selected' : '' }}>
                                        Wanita
                                    </option>
                                    <option value="pria" {{ $currentKat === 'pria' || $currentKat === 'man' ? 'selected' : '' }}>
                                        Pria
                                    </option>
                                    <option value="pria_dan_wanita" {{ $currentKat === 'pria_dan_wanita' || $currentKat === 'man and women' ? 'selected' : '' }}>
                                        Wanita dan Pria
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Lokasi & Kontak --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">2</span>
                        Lokasi & Kontak
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="telepon" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nomor Telepon / WhatsApp Barbershop
                            </label>
                            <input
                                type="text"
                                id="telepon"
                                name="telepon"
                                value="{{ old('telepon', $barbershop->telepon ?? $barbershop->phone) }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                                Alamat Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="3"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >{{ old('alamat', $barbershop->alamat ?? $barbershop->address) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Titik Latitude (Opsional)
                                </label>
                                <input
                                    type="text"
                                    id="latitude"
                                    name="latitude"
                                    value="{{ old('latitude', $barbershop->latitude) }}"
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="longitude" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Titik Longitude (Opsional)
                                </label>
                                <input
                                    type="text"
                                    id="longitude"
                                    name="longitude"
                                    value="{{ old('longitude', $barbershop->longitude) }}"
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Profil, Fasilitas & Foto --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">3</span>
                        Profil, Fasilitas & Multi-Foto
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">
                                Deskripsi Barbershop (Opsional)
                            </label>
                            <textarea
                                id="deskripsi"
                                name="deskripsi"
                                rows="3"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >{{ old('deskripsi', $barbershop->deskripsi ?? $barbershop->description) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">
                                Fasilitas yang Tersedia
                            </label>
                            @php
                                $selectedFacilities = old('fasilitas', $barbershop->fasilitas->pluck('id')->toArray());
                            @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                @foreach ($daftarFasilitas ?? $facilities as $facility)
                                    <label class="flex items-center gap-2 text-xs text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-2.5 cursor-pointer hover:bg-slate-100 transition">
                                        <input
                                            type="checkbox"
                                            name="fasilitas[]"
                                            value="{{ $facility->id }}"
                                            {{ in_array($facility->id, $selectedFacilities) ? 'checked' : '' }}
                                            class="rounded text-amber-600 focus:ring-amber-500 h-4 w-4"
                                        >
                                        <span>{{ $facility->nama ?? $facility->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Foto-foto Saat Ini --}}
                        @php $daftarFoto = $barbershop->foto; @endphp
                        @if ($daftarFoto && $daftarFoto->isNotEmpty())
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">
                                    Foto Barbershop Saat Ini ({{ $daftarFoto->count() }})
                                </label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach ($daftarFoto as $photo)
                                        <div class="relative group rounded-lg overflow-hidden border border-slate-200 bg-slate-100 aspect-video">
                                            <img
                                                src="{{ asset('storage/' . ($photo->path_foto ?? $photo->image_path)) }}"
                                                alt="Foto Barbershop"
                                                class="w-full h-full object-cover"
                                            >
                                            <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center p-2">
                                                <button
                                                    type="button"
                                                    onclick="deletePhoto('{{ route('pengelola.foto.hapus', $photo) }}')"
                                                    class="text-xs bg-rose-600 hover:bg-rose-700 text-white font-semibold px-2.5 py-1.5 rounded-md transition shadow cursor-pointer"
                                                >
                                                    Hapus Foto
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div>
                            <label for="foto" class="block text-xs font-semibold text-slate-700 mb-1">
                                Tambah Foto Baru (Dapat memilih lebih dari 1 foto)
                            </label>
                            <input
                                type="file"
                                id="foto"
                                name="foto[]"
                                multiple
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer"
                            >
                            <p class="text-[11px] text-slate-500 mt-1">
                                Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB per foto). Foto baru akan ditambahkan ke galeri foto barbershop.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Daftar Layanan & Harga (Services) --}}
                <div class="pt-4">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">4</span>
                            Daftar Layanan & Harga
                        </h2>
                        <button
                            type="button"
                            onclick="addServiceRow()"
                            class="text-xs font-semibold text-amber-700 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3 py-1.5 rounded-lg transition flex items-center gap-1 cursor-pointer"
                        >
                            + Tambah Layanan
                        </button>
                    </div>

                    <div id="servicesContainer" class="mt-4 space-y-3">
                        @php
                            $servicesList = old('layanan', $barbershop->layanan->isNotEmpty() ? $barbershop->layanan->toArray() : [['nama' => '', 'harga' => '', 'deskripsi' => '']]);
                        @endphp
                        @foreach ($servicesList as $idx => $serv)
                            <div class="service-row p-3.5 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                                    <div class="sm:col-span-6">
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                            Nama Layanan <span class="text-rose-500">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            name="layanan[{{ $idx }}][nama]"
                                            value="{{ $serv['nama'] ?? $serv['name'] ?? '' }}"
                                            placeholder="Contoh: Potong Rambut Reguler"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none bg-white"
                                            required
                                        >
                                    </div>
                                    <div class="sm:col-span-5">
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                            Harga (Rp) <span class="text-rose-500">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            name="layanan[{{ $idx }}][harga]"
                                            value="{{ isset($serv['harga']) ? (int)$serv['harga'] : (isset($serv['price']) ? (int)$serv['price'] : '') }}"
                                            placeholder="Contoh: 35000"
                                            min="0"
                                            step="1000"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none bg-white"
                                            required
                                        >
                                    </div>
                                    <div class="sm:col-span-1 flex sm:justify-center pt-5 sm:pt-6">
                                        <button
                                            type="button"
                                            onclick="removeServiceRow(this)"
                                            class="text-xs text-rose-500 hover:text-rose-700 font-medium p-1 remove-btn cursor-pointer {{ count($servicesList) === 1 ? 'hidden' : '' }}"
                                            title="Hapus baris"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                        Deskripsi / Catatan Layanan (Opsional)
                                    </label>
                                    <input
                                        type="text"
                                        name="layanan[{{ $idx }}][deskripsi]"
                                        value="{{ $serv['deskripsi'] ?? $serv['description'] ?? '' }}"
                                        placeholder="Contoh: Termasuk keramas dan pijat"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-amber-500 focus:outline-none bg-white"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Jadwal & Jam Operasional (Operating Hours) --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">5</span>
                        Jadwal & Jam Operasional
                    </h2>

                    @php
                        $daysOfWeek = [
                            1 => 'Senin',
                            2 => 'Selasa',
                            3 => 'Rabu',
                            4 => 'Kamis',
                            5 => 'Jumat',
                            6 => 'Sabtu',
                            0 => 'Minggu',
                        ];
                        $activeHours = $barbershop->jamOperasional->isNotEmpty() ? $barbershop->jamOperasional : $barbershop->operatingHours;
                        $existingHours = $activeHours->keyBy(fn($h) => $h->hari ?? $h->day);
                    @endphp

                    <div class="mt-4 border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100 bg-white">
                        @foreach ($daysOfWeek as $dayKey => $dayName)
                            @php
                                $dayData = $existingHours->get($dayKey);
                                $isLiburDb = $dayData ? (!empty($dayData->libur) || !empty($dayData->is_closed)) : false;
                                $isClosed = old("jam_operasional.{$dayKey}.libur", old("operating_hours.{$dayKey}.is_closed", $isLiburDb));
                                $rawOpen = $dayData ? ($dayData->jam_buka ?? $dayData->open_time) : null;
                                $rawClose = $dayData ? ($dayData->jam_tutup ?? $dayData->close_time) : null;
                                $openTime = old("jam_operasional.{$dayKey}.jam_buka", old("operating_hours.{$dayKey}.open_time", $rawOpen ? \Illuminate\Support\Str::substr($rawOpen, 0, 5) : '09:00'));
                                $closeTime = old("jam_operasional.{$dayKey}.jam_tutup", old("operating_hours.{$dayKey}.close_time", $rawClose ? \Illuminate\Support\Str::substr($rawClose, 0, 5) : '21:00'));
                            @endphp
                            <div class="p-3 sm:px-4 sm:py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/40" id="day_row_{{ $dayKey }}">
                                <div class="w-24 flex-shrink-0">
                                    <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $dayName }}</span>
                                </div>

                                <div class="flex-1 flex flex-wrap items-center gap-2 text-xs" id="time_inputs_{{ $dayKey }}">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-500">Buka:</span>
                                        <input
                                            type="time"
                                            name="jam_operasional[{{ $dayKey }}][jam_buka]"
                                            value="{{ $openTime }}"
                                            {{ $isClosed ? 'disabled' : '' }}
                                            class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs focus:border-amber-500 focus:outline-none bg-white font-mono {{ $isClosed ? 'opacity-40 bg-slate-100' : '' }}"
                                        >
                                    </div>

                                    <span class="text-slate-400 font-bold sm:mx-1">–</span>

                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-500">Tutup:</span>
                                        <input
                                            type="time"
                                            name="jam_operasional[{{ $dayKey }}][jam_tutup]"
                                            value="{{ $closeTime }}"
                                            {{ $isClosed ? 'disabled' : '' }}
                                            class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs focus:border-amber-500 focus:outline-none bg-white font-mono {{ $isClosed ? 'opacity-40 bg-slate-100' : '' }}"
                                        >
                                    </div>
                                </div>

                                <div class="flex-shrink-0 pt-1 sm:pt-0">
                                    <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 cursor-pointer select-none">
                                        <input
                                            type="checkbox"
                                            name="jam_operasional[{{ $dayKey }}][libur]"
                                            value="1"
                                            onchange="toggleDayStatus({{ $dayKey }}, this.checked)"
                                            {{ $isClosed ? 'checked' : '' }}
                                            class="rounded text-rose-600 focus:ring-rose-500 h-4 w-4"
                                        >
                                        <span class="font-medium text-rose-700">Tutup / Libur</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-2 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                    <a
                        href="{{ route('pengelola.dashboard') }}"
                        class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>

    {{-- Form Tersembunyi untuk Hapus Foto Satuan --}}
    <form id="deletePhotoForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        let serviceIndex = {{ count($servicesList ?? [0]) }};

        function addServiceRow() {
            const container = document.getElementById('servicesContainer');
            const newRow = document.createElement('div');
            newRow.className = 'service-row p-3.5 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3';
            newRow.innerHTML = `
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                    <div class="sm:col-span-6">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                            Nama Layanan <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="layanan[${serviceIndex}][nama]"
                            placeholder="Contoh: Potong Rambut Reguler"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none bg-white"
                            required
                        >
                    </div>
                    <div class="sm:col-span-5">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                            Harga (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            name="layanan[${serviceIndex}][harga]"
                            placeholder="Contoh: 35000"
                            min="0"
                            step="1000"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none bg-white"
                            required
                        >
                    </div>
                    <div class="sm:col-span-1 flex sm:justify-center pt-5 sm:pt-6">
                        <button
                            type="button"
                            onclick="removeServiceRow(this)"
                            class="text-xs text-rose-500 hover:text-rose-700 font-medium p-1 remove-btn cursor-pointer"
                            title="Hapus baris"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                        Deskripsi / Catatan Layanan (Opsional)
                    </label>
                    <input
                        type="text"
                        name="layanan[${serviceIndex}][deskripsi]"
                        placeholder="Contoh: Termasuk keramas dan pijat"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-amber-500 focus:outline-none bg-white"
                    >
                </div>
            `;
            container.appendChild(newRow);
            serviceIndex++;
            updateRemoveButtons();
        }

        function removeServiceRow(btn) {
            const rows = document.querySelectorAll('.service-row');
            if (rows.length > 1) {
                btn.closest('.service-row').remove();
                updateRemoveButtons();
            }
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.service-row');
            rows.forEach((row) => {
                const removeBtn = row.querySelector('.remove-btn');
                if (removeBtn) {
                    if (rows.length === 1) {
                        removeBtn.classList.add('hidden');
                    } else {
                        removeBtn.classList.remove('hidden');
                    }
                }
            });
        }

        function toggleDayStatus(dayKey, isClosed) {
            const container = document.getElementById(`time_inputs_${dayKey}`);
            if (!container) return;
            const inputs = container.querySelectorAll('input[type="time"]');
            inputs.forEach(input => {
                input.disabled = isClosed;
                if (isClosed) {
                    input.classList.add('opacity-40', 'bg-slate-100');
                } else {
                    input.classList.remove('opacity-40', 'bg-slate-100');
                }
            });
        }

        function deletePhoto(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus foto barbershop ini?')) {
                const form = document.getElementById('deletePhotoForm');
                form.action = deleteUrl;
                form.submit();
            }
        }
    </script>
</body>
</html>
