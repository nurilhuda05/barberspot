@php
    $modalMessage = $message ?? 'Perlu login untuk melanjutkan aksi ini.';
@endphp

@guest
    <div
        id="loginRequiredModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 px-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="loginRequiredModalTitle"
    >
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl border border-slate-200">
            <h3 id="loginRequiredModalTitle" class="text-lg font-bold text-slate-900">
                Konfirmasi Masuk
            </h3>
            <p id="loginRequiredModalMessage" class="mt-2 text-sm text-slate-600">
                {{ $modalMessage }}
            </p>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button
                    type="button"
                    onclick="closeLoginRequiredModal()"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition"
                >
                    Batal
                </button>
                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition"
                >
                    Masuk
                </a>
            </div>
        </div>
    </div>

    @once
        <script>
            function openLoginRequiredModal(customMessage = null) {
                const modal = document.getElementById('loginRequiredModal');
                const messageEl = document.getElementById('loginRequiredModalMessage');
                if (!modal) return;

                if (customMessage && messageEl) {
                    messageEl.textContent = customMessage;
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeLoginRequiredModal() {
                const modal = document.getElementById('loginRequiredModal');
                if (!modal) return;

                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.addEventListener('click', function (event) {
                const modal = document.getElementById('loginRequiredModal');
                if (modal && event.target === modal) {
                    closeLoginRequiredModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeLoginRequiredModal();
                }
            });
        </script>
    @endonce
@endguest
