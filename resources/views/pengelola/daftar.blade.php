<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barbershop - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <x-header :back-url="route('pengelola.dashboard')" back-label="Kembali ke Dashboard" />

    <main class="max-w-3xl mx-auto px-4 py-8">
        {{-- Hero Title --}}
        <div class="mb-8 text-center sm:text-left">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Posting Tempat Barbershop Baru</h1>
            <p class="text-sm text-slate-600 mt-1">
                Sebagai pengelola resmi, Anda dapat menambahkan data tempat barbershop untuk diverifikasi dan ditampilkan di katalog publik BarberSpot.
            </p>
        </div>

        {{-- Session Flash Alert --}}
        @if (session('status'))
            <div class="mb-6 rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                {{ session('status') }}
            </div>
        @endif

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
            <form action="{{ route('pengelola.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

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
                                value="{{ old('nama', old('name')) }}"
                                required
                                placeholder="Contoh: Barber King Malang"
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
                                    @foreach ($daftarKecamatan ?? $districts as $district)
                                        <option value="{{ $district->id }}" {{ old('kecamatan_id', old('district_id')) == $district->id ? 'selected' : '' }}>
                                            {{ $district->nama ?? $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Kategori Pelanggan <span class="text-rose-500">*</span>
                                </label>
                                @php $kat = old('kategori', old('category', 'pria_dan_wanita')); @endphp
                                <select
                                    id="kategori"
                                    name="kategori"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none bg-white"
                                >
                                    <option value="wanita" {{ $kat === 'wanita' || $kat === 'women' ? 'selected' : '' }}>
                                        Wanita
                                    </option>
                                    <option value="pria" {{ $kat === 'pria' || $kat === 'man' ? 'selected' : '' }}>
                                        Pria
                                    </option>
                                    <option value="pria_dan_wanita" {{ $kat === 'pria_dan_wanita' || $kat === 'man and women' ? 'selected' : '' }}>
                                        Wanita dan Pria
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="telepon" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nomor Telepon / WhatsApp
                            </label>
                            <input
                                type="text"
                                id="telepon"
                                name="telepon"
                                value="{{ old('telepon', old('phone')) }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >
                        </div>
                    </div>
                </div>

                {{-- Lokasi & Alamat --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">2</span>
                        Alamat & Titik Lokasi
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                                Alamat Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="3"
                                required
                                placeholder="Tuliskan nama jalan, RT/RW, nomor gedung, atau patokan tempat..."
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >{{ old('alamat', old('address')) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Latitude (Opsional)
                                </label>
                                <input
                                    type="text"
                                    id="latitude"
                                    name="latitude"
                                    value="{{ old('latitude') }}"
                                    placeholder="Contoh: -8.123456"
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="longitude" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Longitude (Opsional)
                                </label>
                                <input
                                    type="text"
                                    id="longitude"
                                    name="longitude"
                                    value="{{ old('longitude') }}"
                                    placeholder="Contoh: 112.654321"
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
                        Profil, Fasilitas & Foto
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
                                placeholder="Jelaskan keunggulan, konsep tempat, atau informasi menarik lainnya tentang tempat Anda..."
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >{{ old('deskripsi', old('description')) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">
                                Fasilitas yang Tersedia
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                                @php $selectedFac = old('fasilitas', old('facilities', [])); @endphp
                                @foreach ($daftarFasilitas ?? $facilities as $facility)
                                    <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition select-none text-xs font-medium text-slate-800">
                                        <input
                                            type="checkbox"
                                            name="fasilitas[]"
                                            value="{{ $facility->id }}"
                                            {{ in_array($facility->id, $selectedFac) ? 'checked' : '' }}
                                            class="w-4 h-4 rounded text-amber-500 focus:ring-amber-400 border-slate-300"
                                        >
                                        <span>{{ $facility->nama ?? $facility->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label for="foto" class="block text-xs font-semibold text-slate-700 mb-1">
                                Foto-foto Barbershop (Dapat memilih lebih dari satu foto)
                            </label>
                            <input
                                type="file"
                                id="foto"
                                name="foto[]"
                                multiple
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200 cursor-pointer"
                            >
                            <p class="text-[11px] text-slate-500 mt-1">Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB per foto).</p>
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
                            id="addServiceBtn"
                            class="inline-flex items-center gap-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 px-3 py-1.5 text-xs font-semibold transition"
                        >
                            + Tambah Layanan
                        </button>
                    </div>

                    <div id="serviceRowsContainer" class="mt-4 space-y-3">
                        <div class="service-row p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-700">Layanan #1</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Layanan</label>
                                    <input
                                        type="text"
                                        name="layanan[0][nama]"
                                        placeholder="Contoh: Potong Rambut Classic"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Harga (Rp)</label>
                                    <input
                                        type="number"
                                        name="layanan[0][harga]"
                                        placeholder="Contoh: 35000"
                                        min="0"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                                    >
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan Singkat (Opsional)</label>
                                <input
                                    type="text"
                                    name="layanan[0][deskripsi]"
                                    placeholder="Contoh: Termasuk cuci rambut dan pijat kepala"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Jadwal & Jam Operasional (Operating Hours) --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">5</span>
                        Jadwal & Jam Operasional
                    </h2>

                    @php
                        $daftarHari = [
                            1 => 'Senin',
                            2 => 'Selasa',
                            3 => 'Rabu',
                            4 => 'Kamis',
                            5 => 'Jumat',
                            6 => 'Sabtu',
                            0 => 'Minggu',
                        ];
                    @endphp

                    <div class="mt-4 divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden bg-white">
                        @foreach ($daftarHari as $dayKey => $dayName)
                            <div class="p-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white hover:bg-slate-50 transition" data-schedule-row="{{ $dayKey }}">
                                <div class="w-28 font-semibold text-xs sm:text-sm text-slate-800 flex items-center gap-2">
                                    {{ $dayName }}
                                </div>

                                <div class="flex items-center gap-2 flex-1 justify-start sm:justify-center">
                                    <input
                                        type="time"
                                        name="jam_operasional[{{ $dayKey }}][jam_buka]"
                                        value="{{ $dayKey === 0 ? '' : '10:00' }}"
                                        class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs sm:text-sm focus:border-amber-500 focus:outline-none time-input"
                                        {{ $dayKey === 0 ? 'disabled' : '' }}
                                    >
                                    <span class="text-slate-400 text-xs">-</span>
                                    <input
                                        type="time"
                                        name="jam_operasional[{{ $dayKey }}][jam_tutup]"
                                        value="{{ $dayKey === 0 ? '' : '21:00' }}"
                                        class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs sm:text-sm focus:border-amber-500 focus:outline-none time-input"
                                        {{ $dayKey === 0 ? 'disabled' : '' }}
                                    >
                                </div>

                                <div class="flex items-center gap-2 justify-end">
                                    <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-medium text-slate-600 select-none">
                                        <input
                                            type="checkbox"
                                            name="jam_operasional[{{ $dayKey }}][libur]"
                                            value="1"
                                            {{ $dayKey === 0 ? 'checked' : '' }}
                                            class="w-4 h-4 rounded text-rose-500 focus:ring-rose-400 border-slate-300 toggle-closed"
                                            onchange="toggleClosedDay(this)"
                                        >
                                        <span>Libur</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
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
                        Simpan & Ajukan Barbershop
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        let serviceCount = 1;
        document.getElementById('addServiceBtn')?.addEventListener('click', function () {
            const container = document.getElementById('serviceRowsContainer');
            const row = document.createElement('div');
            row.className = 'service-row p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-3 relative';
            row.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">Layanan #${serviceCount + 1}</span>
                    <button type="button" onclick="this.closest('.service-row').remove()" class="text-xs text-rose-600 hover:text-rose-800 font-semibold">
                        Hapus Baris
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Layanan</label>
                        <input type="text" name="layanan[${serviceCount}][nama]" placeholder="Contoh: Cukur Kumis / Jenggot" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Harga (Rp)</label>
                        <input type="number" name="layanan[${serviceCount}][harga]" placeholder="Contoh: 15000" min="0" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan Singkat (Opsional)</label>
                    <input type="text" name="layanan[${serviceCount}][deskripsi]" placeholder="Contoh: Termasuk handuk hangat" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                </div>
            `;
            container.appendChild(row);
            serviceCount++;
        });

        function toggleClosedDay(checkbox) {
            const row = checkbox.closest('[data-schedule-row]');
            if (!row) return;
            const timeInputs = row.querySelectorAll('.time-input');
            timeInputs.forEach(input => {
                input.disabled = checkbox.checked;
                if (checkbox.checked) {
                    input.classList.add('bg-slate-100', 'cursor-not-allowed');
                } else {
                    input.classList.remove('bg-slate-100', 'cursor-not-allowed');
                }
            });
        }
    </script>
</body>
</html>
