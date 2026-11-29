<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pengelola Barbershop - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
    <x-header :back-url="route('katalog.index')" />

    <main class="max-w-2xl mx-auto px-4 py-8">
        {{-- Hero Title --}}
        <div class="mb-6 text-center sm:text-left">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Daftar Menjadi Pengelola Barbershop</h1>
            <p class="text-sm text-slate-600 mt-1">
                Isi formulir singkat di bawah ini untuk mengajukan akun Anda menjadi Pengelola Barbershop resmi.
            </p>
        </div>

        {{-- Session Flash Alert --}}
        @if (session('status'))
            <div class="mb-6 rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                {{ session('status') }}
            </div>
        @endif

        {{-- Note jika pengajuan sebelumnya ditolak --}}
        @php $pengajuanLama = $pengajuanSebelumnya ?? $previousApplication ?? null; @endphp
        @if ($pengajuanLama && in_array($pengajuanLama->status, ['ditolak', 'rejected'], true))
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                <div class="font-bold">Pengajuan Sebelumnya Ditolak</div>
                <p class="text-xs mt-1">
                    Catatan dari Admin: {{ $pengajuanLama->alasan_penolakan ?? $pengajuanLama->rejection_reason ?? 'Tidak ada catatan khusus.' }}
                </p>
                <p class="text-xs mt-1">Silakan perbaiki data dan ajukan kembali formulir di bawah ini.</p>
            </div>
        @endif

        {{-- Error Summary --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                <div class="font-semibold mb-1">Periksa kembali data formulir:</div>
                <ul class="list-disc list-inside space-y-1 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Container --}}
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
            <form action="{{ route('pengajuan.simpan') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Data Akun (Nama & Email - Tidak bisa diedit) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ $user->name }}"
                            readonly
                            class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600 cursor-not-allowed select-none focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            value="{{ $user->email }}"
                            readonly
                            class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600 cursor-not-allowed select-none focus:outline-none"
                        >
                    </div>
                </div>

                {{-- Nomor Telepon / WhatsApp --}}
                <div>
                    <label for="telepon" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nomor Telepon / WhatsApp <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="telepon"
                        name="telepon"
                        value="{{ old('telepon', old('phone')) }}"
                        required
                        placeholder="Contoh: 081234567890"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                    >
                    <p class="text-[11px] text-slate-500 mt-1">Nomor kontak yang dapat dihubungi oleh Admin saat proses verifikasi.</p>
                </div>

                {{-- Alasan Menjadi Pengelola --}}
                <div>
                    <label for="alasan" class="block text-xs font-semibold text-slate-700 mb-1">
                        Alasan Mendaftar Menjadi Pengelola <span class="text-rose-500">*</span>
                    </label>
                    <textarea
                        id="alasan"
                        name="alasan"
                        rows="4"
                        required
                        placeholder="Tuliskan alasan Anda ingin mendaftar menjadi pengelola (misal: memiliki tempat potong rambut di wilayah Malang, ingin mempromosikan usaha, pengalaman usaha, dll)..."
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:outline-none"
                    >{{ old('alasan', old('reason')) }}</textarea>
                </div>

                {{-- Catatan Alur --}}
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600 space-y-1">
                    <div class="font-semibold text-slate-800">Catatan Verifikasi:</div>
                    <p>
                        Setelah formulir dikirim, status pengajuan Anda menjadi <strong>Menunggu Verifikasi Admin (Tahap 1)</strong>.
                    </p>
                    <p>
                        Setelah Admin menyetujui pengajuan Anda, role akun otomatis beralih menjadi <strong>Pengelola Barbershop</strong> dan Anda dapat langsung menambahkan tempat barbershop Anda.
                    </p>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-2 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                    <a
                        href="{{ route('katalog.index') }}"
                        class="w-full sm:w-auto text-center px-5 py-2.5 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition"
                    >
                        Kirim Pengajuan Pengelola
                    </button>
                </div>
            </form>
        </div>
    </main>

    <x-modal-notifikasi />
</body>
</html>
