{{--
    Navbar bersama untuk halaman publik.

    Dipakai home dan reservasi supaya tampilannya selalu sama. Warna ditulis
    sebagai hex literal (bukan token semantic) karena home memakai CSS hasil
    kompilasi Vite, sedangkan reservasi memakai Tailwind CDN.

    Variabel opsional:
      $current   'home' | 'reservasi' — menandai link aktif
      $ctaHref   tujuan tombol aksi utama
      $ctaLabel  teks tombol aksi utama
      $theme     'light' | 'dark'
--}}
@php
    $current = $current ?? null;
    $ctaHref = $ctaHref ?? route('reservasi');
    $ctaLabel = $ctaLabel ?? 'Reservasi Sekarang';
    $theme = $theme ?? 'dark';
    $isLight = $theme === 'light';

    $navItems = [
        'home' => ['label' => 'Home', 'href' => route('home')],
        'unit' => ['label' => 'Unit', 'href' => route('home').'#unit'],
        'lokasi' => ['label' => 'Lokasi & Jam', 'href' => route('home').'#lokasi'],
        'reservasi' => ['label' => 'Reservasi', 'href' => route('reservasi')],
    ];

    if (auth()->check()) {
        $navItems['reservasi-saya'] = ['label' => 'Reservasi Saya', 'href' => route('reservasi.saya')];
    }

    $linkBase = 'inline-flex items-center justify-center font-sans text-[13px] px-3.5 py-2 rounded-full whitespace-nowrap transition-all duration-200';
    $linkIdle = $isLight
        ? $linkBase.' font-medium text-[#3f5c63] hover:text-[#0b1230] hover:bg-white/75'
        : $linkBase.' font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c]';
    $linkActive = $isLight
        ? $linkBase.' bg-white text-[#0b1230] font-semibold border border-[#06b6d4]/35 shadow-sm'
        : $linkBase.' bg-[#1f2973] text-white font-semibold border border-[#ff6525]/60 shadow-sm';

    $navGroupClass = $isLight
        ? 'hidden lg:flex items-center gap-0.5 rounded-full bg-[#eefafb]/90 border border-[#c7e6ea] p-1'
        : 'hidden lg:flex items-center gap-0.5 rounded-full bg-[#18205c]/80 border border-[#2a3780] p-1';

    $headerClass = $isLight
        ? 'fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-b border-[#c7e6ea]/80 shadow-[0_12px_32px_-22px_rgba(11,18,48,0.22)]'
        : 'fixed top-0 left-0 right-0 z-50 bg-[#121745]/95 backdrop-blur-md border-b border-[#2a3780]';

    $wordmarkClass = $isLight
        ? 'font-sans text-lg sm:text-xl tracking-tight text-[#0b1230] font-extrabold uppercase leading-none'
        : 'font-sans text-lg sm:text-xl tracking-tight text-white font-extrabold uppercase leading-none';

    $taglineClass = $isLight
        ? 'font-mono text-[10px] tracking-[0.16em] uppercase text-[#006b7d] mt-1'
        : 'font-mono text-[10px] tracking-[0.16em] uppercase text-[#7bd0ff] mt-1';

    $statusClass = $isLight
        ? ($isOpenNow
            ? 'border-[#06b6d4]/35 bg-[#eefafb] text-[#006b7d]'
            : 'border-[#ff6b2c]/35 bg-[#fff5f0] text-[#b44314]')
        : ($isOpenNow
            ? 'border-emerald-800/60 bg-[#18205c] text-emerald-400'
            : 'border-[#2a3780] bg-[#18205c] text-[#a2adcf]');

    $statusDotClass = $isLight
        ? ($isOpenNow
            ? 'animate-pulse bg-[#06b6d4] shadow-[0_0_8px_#06b6d4]'
            : 'bg-[#ff6b2c]')
        : ($isOpenNow
            ? 'animate-pulse bg-emerald-400 shadow-[0_0_6px_#34d399]'
            : 'bg-zinc-500');

    $ctaVisual = $isLight
        ? 'font-sans text-sm font-semibold bg-gradient-to-r from-[#06b6d4] to-[#0891b2] hover:from-[#007a8f] hover:to-[#006b7d] text-white transition-all duration-200 px-5 py-2.5 rounded-full shadow-[0_10px_22px_-10px_rgba(6,182,212,0.65)] hover:-translate-y-0.5 active:scale-95'
        : 'font-sans text-sm font-semibold bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ff8d52] text-white transition-all px-5 py-2.5 rounded-full shadow-lg shadow-orange-600/30 active:scale-95';

    $toggleClass = $isLight
        ? 'lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-full bg-[#eefafb] border border-[#c7e6ea] text-[#3f5c63] hover:text-[#0b1230] hover:border-[#06b6d4]/50 transition-colors'
        : 'lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-full bg-[#18205c] border border-[#2a3780] text-[#a2adcf] hover:text-white hover:border-[#3b4ca6] transition-colors';

    $panelClass = $isLight
        ? 'hidden lg:hidden border-t border-[#c7e6ea] bg-white/95 backdrop-blur-xl shadow-[0_24px_48px_-24px_rgba(11,18,48,0.25)]'
        : 'hidden lg:hidden border-t border-[#2a3780] bg-[#121745]';

    $mobileLinkIdle = $isLight
        ? 'font-sans text-sm px-4 py-2.5 rounded-xl font-medium text-[#3f5c63] hover:text-[#0b1230] hover:bg-[#eefafb] transition-colors'
        : 'font-sans text-sm px-4 py-2.5 rounded-xl font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c] transition-colors';

    $mobileLinkActive = $isLight
        ? 'font-sans text-sm px-4 py-2.5 rounded-xl bg-[#eefafb] text-[#0b1230] font-semibold border border-[#06b6d4]/35'
        : 'font-sans text-sm px-4 py-2.5 rounded-xl bg-[#1f2973] text-white font-semibold border border-[#ff6525]/60';
@endphp

<header class="{{ $headerClass }}">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        <div class="flex min-w-0 items-center gap-4 lg:gap-5">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 group">
                <div class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl border {{ $isLight ? 'border-[#c7e6ea] bg-[#eefafb]' : 'border-[#2a3780] bg-[#18205c]' }} p-1 transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('images/QARVEXA-logo.png') }}" alt="QARVEXA Logo"
                        class="h-full w-full object-contain rounded-lg">
                </div>
                <div class="flex flex-col">
                    <span class="{{ $wordmarkClass }}">QARVEXA</span>
                    <span class="hidden sm:block {{ $taglineClass }}">Esports Lounge</span>
                </div>
            </a>

            <nav class="{{ $navGroupClass }}" aria-label="Navigasi utama">
                @foreach ($navItems as $key => $item)
                    <a href="{{ $item['href'] }}" @if ($current === $key) aria-current="page" @endif
                        class="{{ $current === $key ? $linkActive : $linkIdle }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <span
                class="hidden xl:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border font-mono text-[11px] font-medium {{ $statusClass }}">
                <span class="w-2 h-2 rounded-full {{ $statusDotClass }}"></span>
                {{ $isOpenNow ? 'Buka sekarang' : 'Tutup sekarang' }}
            </span>

            @guest
                <a href="{{ route('login') }}" class="hidden lg:inline-flex items-center {{ $isLight ? 'font-sans text-sm font-semibold text-[#3f5c63] hover:text-[#0b1230] px-2.5 py-2 transition-colors' : 'font-sans text-sm font-semibold text-[#a2adcf] hover:text-white px-2.5 py-2 transition-colors' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="hidden lg:inline-flex items-center {{ $isLight ? 'font-sans text-sm font-semibold text-[#006b7d] hover:text-[#0b1230] px-2.5 py-2 transition-colors' : 'font-sans text-sm font-semibold text-[#7bd0ff] hover:text-white px-2.5 py-2 transition-colors' }}">
                    Daftar
                </a>
            @endguest

            <a href="{{ $ctaHref }}"
                class="hidden xl:inline-flex items-center justify-center gap-1.5 whitespace-nowrap {{ $ctaVisual }}">
                <span>{{ $ctaLabel }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>

            @auth
                <div class="relative" data-profile-menu>
                    <button type="button" data-profile-toggle aria-expanded="false" aria-haspopup="true"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $isLight ? 'border border-[#06b6d4]/35 bg-[#e8f8fa] text-[#006b7d] hover:bg-[#d9f2f5]' : 'border border-[#ff6525]/50 bg-[#ff6525]/15 text-[#ffb08a] hover:bg-[#ff6525]/25' }} font-headline text-sm font-bold uppercase transition-colors"
                        title="{{ auth()->user()->name }}"
                        aria-label="Menu profil {{ auth()->user()->name }}">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </button>

                    <div data-profile-panel class="hidden absolute right-0 top-full mt-3 w-60 rounded-2xl {{ $isLight ? 'border border-[#c7e6ea] bg-white shadow-[0_18px_40px_-20px_rgba(11,18,48,0.28)]' : 'border border-[#2a3780] bg-[#121745] shadow-[0_18px_40px_-20px_rgba(0,0,0,0.6)]' }} p-2 z-50">
                        <div class="px-3 py-3 mb-1 {{ $isLight ? 'border-b border-[#d6eef1]' : 'border-b border-[#2a3780]' }}">
                            <p class="truncate font-sans text-sm font-semibold {{ $isLight ? 'text-[#0b1230]' : 'text-white' }}">{{ auth()->user()->name }}</p>
                            <p class="truncate font-mono text-[11px] mt-0.5 {{ $isLight ? 'text-[#54717a]' : 'text-[#a2adcf]' }}">{{ auth()->user()->email }}</p>
                        </div>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 font-sans text-sm {{ $isLight ? 'text-[#3f5c63] hover:bg-[#eefafb] hover:text-[#0b1230]' : 'text-[#a2adcf] hover:bg-[#18205c] hover:text-white' }} transition-colors">
                                <span class="material-symbols-outlined text-[18px]">dashboard</span>
                                <span>Dashboard</span>
                            </a>
                            <div class="my-1 {{ $isLight ? 'border-t border-[#d6eef1]' : 'border-t border-[#2a3780]' }}"></div>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 font-sans text-sm {{ $isLight ? 'text-[#b44314] hover:bg-[#fff5f0]' : 'text-[#ffb08a] hover:bg-[#2a1a18]' }} transition-colors">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

            <button type="button" data-nav-toggle aria-expanded="false" aria-controls="menu-mobile"
                aria-label="Buka menu navigasi"
                class="{{ $toggleClass }}">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
        </div>
    </div>

    {{-- Menu mobile, disembunyikan sampai tombol ditekan. --}}
    <div id="menu-mobile" data-nav-panel class="{{ $panelClass }}">
        <nav class="mx-auto flex max-w-6xl flex-col gap-1.5 px-4 py-4 sm:px-6" aria-label="Navigasi mobile">
            <div class="mb-2 flex items-center justify-between px-1 sm:hidden">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full border font-mono text-[11px] font-medium {{ $statusClass }}">
                    <span class="w-2 h-2 rounded-full {{ $statusDotClass }}"></span>
                    {{ $isOpenNow ? 'Buka sekarang' : 'Tutup sekarang' }}
                </span>
            </div>

            @foreach ($navItems as $key => $item)
                <a href="{{ $item['href'] }}" @if ($current === $key) aria-current="page" @endif
                    class="{{ $current === $key ? $mobileLinkActive : $mobileLinkIdle }} text-left">{{ $item['label'] }}</a>
            @endforeach

            @guest
                <a href="{{ route('login') }}" class="{{ $mobileLinkIdle }} text-left">Masuk</a>
                <a href="{{ route('register') }}" class="{{ $mobileLinkIdle }} text-left">Daftar</a>
            @endguest

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ $mobileLinkIdle }} text-left">Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="{{ $mobileLinkIdle }} w-full text-left">Keluar ({{ auth()->user()->name }})</button>
                </form>
            @endauth

            <a href="{{ $ctaHref }}"
                class="mt-2 inline-flex items-center justify-center gap-1.5 {{ $ctaVisual }}">
                <span>{{ $ctaLabel }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </nav>
    </div>
</header>

<script>
    /* Menu mobile & dropdown profil tanpa Alpine supaya halaman publik tetap ringan. */
    (() => {
        const toggle = document.querySelector('[data-nav-toggle]');
        const panel = document.querySelector('[data-nav-panel]');

        if (toggle && panel) {
            const setOpen = (open) => {
                panel.classList.toggle('hidden', ! open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            toggle.addEventListener('click', () => {
                setOpen(panel.classList.contains('hidden'));
            });

            panel.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setOpen(false));
            });
        }

        const profileMenu = document.querySelector('[data-profile-menu]');
        const profileToggle = document.querySelector('[data-profile-toggle]');
        const profilePanel = document.querySelector('[data-profile-panel]');

        if (profileMenu && profileToggle && profilePanel) {
            const setProfileOpen = (open) => {
                profilePanel.classList.toggle('hidden', ! open);
                profileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            profileToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                setProfileOpen(profilePanel.classList.contains('hidden'));
            });

            document.addEventListener('click', (e) => {
                if (! profileMenu.contains(e.target)) setProfileOpen(false);
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setProfileOpen(false);
            });
        }
    })();
</script>
