<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menjadi Barbershop - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <x-header :back-url="route('barbershop.dashboard')" back-label="Kembali ke Dashboard" />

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
            <form action="{{ route('barbershop.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Informasi Utama --}}
                <div>
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">1</span>
                        Informasi Utama Barbershop
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nama Barbershop <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Contoh: Barber King Malang"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="district_id" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Kecamatan (Kab. Malang) <span class="text-rose-500">*</span>
                                </label>
                                <select
                                    id="district_id"
                                    name="district_id"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none bg-white"
                                >
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="category" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Kategori Pelanggan <span class="text-rose-500">*</span>
                                </label>
                                <select
                                    id="category"
                                    name="category"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none bg-white"
                                >
                                    <option value="women" {{ old('category') === 'women' ? 'selected' : '' }}>
                                        Wanita
                                    </option>
                                    <option value="man" {{ old('category') === 'man' ? 'selected' : '' }}>
                                        Pria
                                    </option>
                                    <option value="man and women" {{ old('category', 'man and women') === 'man and women' ? 'selected' : '' }}>
                                        Wanita dan Pria
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nomor Telepon / WhatsApp
                            </label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >
                        </div>
                    </div>
                </div>

                {{-- Alamat & Lokasi --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">2</span>
                        Alamat & Lokasi
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="address" class="block text-xs font-semibold text-slate-700 mb-1">
                                Alamat Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                required
                                placeholder="Tuliskan jalan, nomor, RT/RW, dan patokan alamat barbershop..."
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >{{ old('address') }}</textarea>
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
                                    value="{{ old('latitude') }}"
                                    placeholder="Contoh: -8.12345678"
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
                                    value="{{ old('longitude') }}"
                                    placeholder="Contoh: 112.12345678"
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi, Fasilitas & Foto --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">3</span>
                        Profil, Fasilitas & Foto
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">
                                Deskripsi Barbershop (Opsional)
                            </label>
                            <textarea
                                id="description"
                                name="description"
                                rows="3"
                                placeholder="Jelaskan keunggulan, konsep tempat, atau informasi menarik lainnya tentang tempat Anda..."
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                            >{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">
                                Fasilitas yang Tersedia
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                @foreach ($facilities as $facility)
                                    <label class="flex items-center gap-2 text-xs text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-2.5 cursor-pointer hover:bg-slate-100 transition">
                                        <input
                                            type="checkbox"
                                            name="facilities[]"
                                            value="{{ $facility->id }}"
                                            {{ in_array($facility->id, old('facilities', [])) ? 'checked' : '' }}
                                            class="rounded text-amber-600 focus:ring-amber-500 h-4 w-4"
                                        >
                                        <span>{{ $facility->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label for="photos" class="block text-xs font-semibold text-slate-700 mb-1">
                                Foto Tempat Barbershop (Dapat memilih lebih dari 1 foto)
                            </label>
                            <input
                                type="file"
                                id="photos"
                                name="photos[]"
                                multiple
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                onchange="handlePhotosSelected(event)"
                                class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer"
                            >
                            <p class="text-[11px] text-slate-500 mt-1">
                                Anda dapat memilih beberapa foto sekaligus (misal: tampak depan, interior, kursi pangkas). Format: JPG, JPEG, PNG, WEBP (Maksimal 2MB per foto).
                            </p>
                            <div id="photosPreviewList" class="mt-2 p-2.5 rounded-lg bg-amber-50/70 border border-amber-200 text-xs text-amber-900 hidden leading-relaxed"></div>
                        </div>
                    </div>
                </div>

                {{-- Section 4: Daftar Layanan & Harga (Services) --}}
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
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Layanan
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Cantumkan layanan yang ditawarkan beserta tarif harga untuk mempermudah calon pelanggan.
                    </p>

                    <div id="servicesContainer" class="mt-4 space-y-3">
                        {{-- Row Layanan Default --}}
                        <div class="service-row p-3.5 rounded-xl border border-slate-200 bg-slate-50/60 space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                                <div class="sm:col-span-6">
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                        Nama Layanan <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="services[0][name]"
                                        value="{{ old('services.0.name', 'Potong Rambut Dewasa') }}"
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
                                        name="services[0][price]"
                                        value="{{ old('services.0.price', '35000') }}"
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
                                        class="text-xs text-rose-500 hover:text-rose-700 font-medium p-1 hidden remove-btn cursor-pointer"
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
                                    name="services[0][description]"
                                    value="{{ old('services.0.description', 'Termasuk cuci rambut dan styling pomade') }}"
                                    placeholder="Contoh: Sudah termasuk keramas dan pijat kepala"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-amber-500 focus:outline-none bg-white"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 5: Jadwal & Jam Operasional (Operating Hours) --}}
                <div class="pt-4">
                    <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-slate-950 inline-flex items-center justify-center text-xs font-black">5</span>
                        Jadwal & Jam Operasional
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Tentukan jam operasional buka dan tutup tempat Anda untuk setiap hari dalam seminggu.
                    </p>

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
                    @endphp

                    <div class="mt-4 border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100 bg-white">
                        @foreach ($daysOfWeek as $dayKey => $dayName)
                            <div class="p-3 sm:px-4 sm:py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/40" id="day_row_{{ $dayKey }}">
                                <div class="w-24 flex-shrink-0">
                                    <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $dayName }}</span>
                                </div>

                                <div class="flex-1 flex flex-wrap items-center gap-2 text-xs" id="time_inputs_{{ $dayKey }}">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-500">Buka:</span>
                                        <input
                                            type="time"
                                            name="operating_hours[{{ $dayKey }}][open_time]"
                                            value="{{ old("operating_hours.{$dayKey}.open_time", '09:00') }}"
                                            class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs focus:border-amber-500 focus:outline-none bg-white font-mono"
                                        >
                                    </div>

                                    <span class="text-slate-400 font-bold sm:mx-1">–</span>

                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-500">Tutup:</span>
                                        <input
                                            type="time"
                                            name="operating_hours[{{ $dayKey }}][close_time]"
                                            value="{{ old("operating_hours.{$dayKey}.close_time", '21:00') }}"
                                            class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs focus:border-amber-500 focus:outline-none bg-white font-mono"
                                        >
                                    </div>
                                </div>

                                <div class="flex-shrink-0 pt-1 sm:pt-0">
                                    <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 cursor-pointer select-none">
                                        <input
                                            type="checkbox"
                                            name="operating_hours[{{ $dayKey }}][is_closed]"
                                            value="1"
                                            onchange="toggleDayStatus({{ $dayKey }}, this.checked)"
                                            {{ old("operating_hours.{$dayKey}.is_closed") ? 'checked' : '' }}
                                            class="rounded text-rose-600 focus:ring-rose-500 h-4 w-4"
                                        >
                                        <span class="font-medium text-rose-700">Tutup / Libur</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Ketentuan & Catatan Verifikasi --}}
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 space-y-1.5">
                    <div class="font-semibold text-slate-800 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        Informasi Verifikasi Tempat Barbershop (Tahap 2):
                    </div>
                    <p>
                        Setelah formulir dikirimkan, tempat barbershop Anda akan masuk ke status <strong>Menunggu Verifikasi (Pending)</strong> oleh Admin BarberSpot.
                    </p>
                    <p>
                        Setelah diverifikasi oleh Admin, barbershop Anda akan otomatis muncul di direktori publik dan dapat ditemukan oleh seluruh calon pelanggan.
                    </p>
                </div>

                {{-- Tombol Submit --}}
                <div class="pt-2 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                    <a
                        href="{{ route('barbershop.dashboard') }}"
                        class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition"
                    >
                        Posting Tempat Barbershop
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        let serviceIndex = 1;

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
                            name="services[${serviceIndex}][name]"
                            placeholder="Contoh: Cukur Jenggot & Kumis"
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
                            name="services[${serviceIndex}][price]"
                            placeholder="Contoh: 20000"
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
                            class="text-xs text-rose-500 hover:text-rose-700 font-medium p-1 cursor-pointer"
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
                        name="services[${serviceIndex}][description]"
                        placeholder="Contoh: Menggunakan handuk hangat dan aftershave"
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
                const btn = row.querySelector('.remove-btn');
                if (btn) {
                    if (rows.length === 1) {
                        btn.classList.add('hidden');
                    } else {
                        btn.classList.remove('hidden');
                    }
                }
            });
        }

        function toggleDayStatus(dayKey, isClosed) {
            const container = document.getElementById('time_inputs_' + dayKey);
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

        function handlePhotosSelected(event) {
            const input = event.target;
            const listContainer = document.getElementById('photosPreviewList');
            if (!listContainer) return;

            if (input.files && input.files.length > 0) {
                let names = [];
                for (let i = 0; i < input.files.length; i++) {
                    names.push(input.files[i].name);
                }
                listContainer.classList.remove('hidden');
                listContainer.innerHTML = '<strong>' + input.files.length + ' foto dipilih:</strong> ' + names.join(', ');
            } else {
                listContainer.classList.add('hidden');
                listContainer.innerHTML = '';
            }
        }
    </script>
</body>
</html>
