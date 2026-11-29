<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberSpot - Direktori Barbershop Kabupaten Malang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <x-header>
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
                        <option value="women" @selected(request('category') === 'women')>Wanita</option>
                        <option value="man" @selected(request('category') === 'man')>Pria</option>
                        <option value="man and women" @selected(request('category') === 'man and women')>Wanita dan Pria</option>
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
    </x-header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-slate-900">
                Daftar Barbershop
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
                    <x-barbershop-card :barbershop="$barbershop" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $barbershops->links() }}
            </div>
        @endif
    </main>
</body>
</html>