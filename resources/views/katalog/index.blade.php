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
        <form action="{{ route('katalog.index') }}" method="GET" class="mt-6 bg-white text-slate-800 p-4 rounded-xl shadow-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label for="cari" class="block text-xs font-semibold text-slate-600 mb-1">Kata Kunci</label>
                <input
                    type="text"
                    id="cari"
                    name="cari"
                    value="{{ request('cari', request('search')) }}"
                    placeholder="Nama atau jalan..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="kecamatan_id" class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan</label>
                <select id="kecamatan_id" name="kecamatan_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($daftarKecamatan as $kecamatan)
                        <option value="{{ $kecamatan->id }}" @selected((string) request('kecamatan_id') === (string) $kecamatan->id)>
                            {{ $kecamatan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="kategori" class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select id="kategori" name="kategori" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @php $katReq = request('kategori'); @endphp
                    <option value="wanita" @selected($katReq === 'wanita')>Wanita</option>
                    <option value="pria" @selected($katReq === 'pria')>Pria</option>
                    <option value="pria_dan_wanita" @selected($katReq === 'pria_dan_wanita')>Wanita dan Pria</option>
                </select>
            </div>

            <div>
                <label for="fasilitas_id" class="block text-xs font-semibold text-slate-600 mb-1">Fasilitas</label>
                <select id="fasilitas_id" name="fasilitas_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none">
                    <option value="">Semua Fasilitas</option>
                    @foreach ($daftarFasilitas as $fasilitas)
                        <option value="{{ $fasilitas->id }}" @selected((string) request('fasilitas_id') === (string) $fasilitas->id)>
                            {{ $fasilitas->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 text-sm transition">
                    Cari
                </button>
                <a href="{{ route('katalog.index') }}" class="rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 font-medium px-3 py-2 text-sm transition">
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

        @php $items = $daftarBarbershop; @endphp
        @if ($items->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-8 text-center">
                <p class="text-slate-600 font-medium">Belum ada barbershop terverifikasi yang sesuai dengan filter saat ini.</p>
                <a href="{{ route('katalog.index') }}" class="inline-block mt-4 text-sm font-semibold text-amber-600 hover:underline">
                    Tampilkan semua barbershop
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($items as $barbershop)
                    <x-kartu-barbershop :barbershop="$barbershop" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $items->links() }}
            </div>
        @endif
    </main>
</body>
</html>
