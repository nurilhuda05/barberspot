<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - BarberSpot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <div class="mb-6">
            <a href="{{ route('barbershops.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">
                ← Kembali ke Katalog
            </a>
            <h1 class="text-2xl font-bold text-slate-900 mt-2">Verifikasi Email</h1>
            <p class="text-sm text-slate-500 mt-1">
                Masukkan 6 digit kode OTP yang telah kami kirimkan ke alamat email Anda.
            </p>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('verification.verify') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Anda</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    required
                    {{ !empty($email) ? 'readonly' : '' }}
                    class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700 focus:border-amber-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="code" class="block text-xs font-semibold text-slate-700 mb-1">Kode Verifikasi (OTP)</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    required
                    autofocus
                    maxlength="6"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    placeholder="123456"
                    class="w-full rounded-lg border border-slate-300 px-3 py-3 text-center font-mono text-2xl font-bold tracking-[0.4em] text-slate-900 focus:border-amber-500 focus:outline-none"
                >
                <p class="text-center text-[11px] text-slate-500 mt-1">Kode berlaku selama 10 menit.</p>
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 text-sm transition mt-2"
            >
                Verifikasi Kode
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col items-center gap-2 text-center text-xs text-slate-600">
            <span>Tidak menerima kode atau kode kedaluwarsa?</span>
            <form action="{{ route('verification.resend') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ old('email', $email) }}">
                <button
                    type="submit"
                    class="font-semibold text-amber-600 hover:text-amber-700 hover:underline"
                >
                    Kirim Ulang Kode
                </button>
            </form>
        </div>
    </div>

    {{-- Modal Popup Pendaftaran Berhasil --}}
    @if (!empty($verifiedSuccess))
        <div
            id="successModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4"
            role="dialog"
            aria-modal="true"
        >
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-2xl border border-slate-100 animate-in fade-in duration-200">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 mb-4 text-2xl font-bold">
                    ✓
                </div>
                <h3 class="text-xl font-bold text-slate-900">Pendaftaran Berhasil!</h3>
                <p class="mt-2 text-sm text-slate-600">
                    Alamat email Anda telah berhasil diverifikasi. Silakan masuk untuk mulai menggunakan akun BarberSpot Anda.
                </p>
                <div class="mt-6">
                    <a
                        href="{{ route('login') }}"
                        class="w-full inline-flex items-center justify-center rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 text-sm transition"
                    >
                        OK / Ke Halaman Login
                    </a>
                </div>
            </div>
        </div>
    @endif
</body>
</html>
