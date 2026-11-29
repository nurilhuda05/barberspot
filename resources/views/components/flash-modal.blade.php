@if (session('status') || session('success'))
    @php
        $message = session('status') ?? session('success');
    @endphp

    <div
        id="flashModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 transition-opacity duration-300"
        role="dialog"
        aria-modal="true"
        aria-labelledby="flashModalTitle"
    >
        <div class="w-full max-w-md rounded-2xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-100 text-center transform transition-all">
            {{-- Lingkaran Icon Centang Hijau --}}
            <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h3 id="flashModalTitle" class="mt-4 text-lg font-bold text-slate-900">
                Pemberitahuan
            </h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                {{ $message }}
            </p>

            <div class="mt-6">
                <button
                    type="button"
                    onclick="closeFlashModal()"
                    class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition shadow-sm"
                >
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        function closeFlashModal() {
            const modal = document.getElementById('flashModal');
            if (modal) {
                modal.classList.add('opacity-0');
                setTimeout(() => modal.remove(), 200);
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeFlashModal();
            }
        });
    </script>
@endif
