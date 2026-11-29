@auth
    @php
        $initials = strtoupper(substr(trim(auth()->user()->name), 0, 2));
        $roleLabel = match(auth()->user()->role) {
            'barbershop' => 'Pengelola Barbershop',
            'admin' => 'Admin',
            default => 'Pengguna'
        };
    @endphp

    <div class="relative inline-block text-left" data-user-dropdown-container>
        {{-- Avatar Lingkaran (Tombol Pemicu Dropdown) --}}
        <button
            type="button"
            data-user-dropdown-button
            class="w-10 h-10 rounded-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold flex items-center justify-center text-sm shadow-md ring-2 ring-transparent hover:ring-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-400 transition cursor-pointer select-none active:scale-95"
            aria-expanded="false"
            aria-haspopup="true"
            title="{{ auth()->user()->name }}"
        >
            {{ $initials }}
        </button>

        {{-- Dropdown Popover Card --}}
        <div
            data-user-dropdown-menu
            class="hidden absolute right-0 mt-2 w-72 rounded-2xl bg-slate-900 border border-slate-700/80 shadow-2xl z-50 p-3 text-white transition-all transform origin-top-right focus:outline-none"
            role="menu"
            aria-orientation="vertical"
            tabindex="-1"
        >
            {{-- Bagian Atas: Card Profil Pengguna --}}
            <div class="bg-slate-800/90 rounded-xl p-4 text-center border border-slate-700/60 shadow-inner">
                {{-- Lingkaran Avatar / Icon Pengguna --}}
                <div class="w-14 h-14 mx-auto rounded-full bg-slate-700 border-2 border-slate-600 flex items-center justify-center text-slate-300 shadow-sm">
                    <svg class="w-8 h-8 text-slate-300" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M12 2a5 5 0 100 10 5 5 0 000-10zm0 12c-5.33 0-8 2.67-8 5v1a1 1 0 001 1h14a1 1 0 001-1v-1c0-2.33-2.67-5-8-5z" clip-rule="evenodd"/>
                    </svg>
                </div>

                <div class="mt-2.5 font-bold text-white text-base leading-tight truncate">
                    {{ auth()->user()->name }}
                </div>
                <div class="text-xs text-slate-400 mt-0.5 truncate">
                    {{ auth()->user()->email }}
                </div>
                <div class="mt-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                        {{ $roleLabel }}
                    </span>
                </div>
            </div>

            {{-- Menu-menu Aksi --}}
            <div class="mt-2.5 space-y-1">
                @if (auth()->user()->role === 'barbershop')
                    <a
                        href="{{ route('pengelola.dashboard') }}"
                        class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white transition"
                        role="menuitem"
                    >
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Kelola Barbershop</span>
                    </a>
                @else
                    <a
                        href="{{ route('pengajuan.formulir') }}"
                        class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white transition"
                        role="menuitem"
                    >
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>
                        </svg>
                        <span>Daftar Jadi Pengelola</span>
                    </a>
                @endif

                <a
                    href="{{ route('favorit.index') }}"
                    class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white transition"
                    role="menuitem"
                >
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span>Favorit Saya</span>
                </a>
            </div>

            {{-- Garis Pemisah & Logout --}}
            <div class="mt-2 pt-2 border-t border-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="group w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium text-slate-300 hover:text-rose-400 hover:bg-rose-950/20 transition text-left"
                        role="menuitem"
                    >
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    @once
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-user-dropdown-container]').forEach(function (container) {
                    const btn = container.querySelector('[data-user-dropdown-button]');
                    const menu = container.querySelector('[data-user-dropdown-menu]');

                    if (!btn || !menu) return;

                    function toggleMenu(show) {
                        const isHidden = menu.classList.contains('hidden');
                        const shouldOpen = show !== undefined ? show : isHidden;

                        if (shouldOpen) {
                            menu.classList.remove('hidden');
                            btn.setAttribute('aria-expanded', 'true');
                        } else {
                            menu.classList.add('hidden');
                            btn.setAttribute('aria-expanded', 'false');
                        }
                    }

                    btn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        toggleMenu();
                    });

                    document.addEventListener('click', function (e) {
                        if (!container.contains(e.target)) {
                            toggleMenu(false);
                        }
                    });

                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape') {
                            toggleMenu(false);
                        }
                    });
                });
            });
        </script>
    @endonce
@endauth
