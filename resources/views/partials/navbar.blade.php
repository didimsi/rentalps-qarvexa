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

    $linkBase = 'font-sans text-sm px-4 py-2 rounded-full transition-all duration-200';
    $linkIdle = $isLight
        ? $linkBase.' font-medium text-[#3f5c63] hover:text-[#0b1230] hover:bg-white/75'
        : $linkBase.' font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c]';
    $linkActive = $isLight
        ? $linkBase.' bg-white text-[#0b1230] font-semibold border border-[#06b6d4]/35 shadow-sm'
        : $linkBase.' bg-[#1f2973] text-white font-semibold border border-[#ff6525]/60 shadow-sm';

    $navGroupClass = $isLight
        ? 'hidden lg:flex items-center gap-1 rounded-full bg-[#eefafb]/90 border border-[#c7e6ea] p-1'
        : 'hidden lg:flex items-center gap-1 rounded-full bg-[#18205c]/80 border border-[#2a3780] p-1';

    $headerClass = $isLight
        ? 'fixed top-0 left-0 right-0 z-50 bg-white/85 backdrop-blur-xl border-b border-[#c7e6ea]/80 shadow-[0_12px_32px_-22px_rgba(11,18,48,0.22)]'
        : 'fixed top-0 left-0 right-0 z-50 bg-[#121745]/90 backdrop-blur-md border-b border-[#2a3780]';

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
    <div class="mx-auto flex h-20 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl border {{ $isLight ? 'border-[#c7e6ea] bg-[#eefafb]' : 'border-[#2a3780] bg-[#18205c]' }} p-1 transition-transform duration-200 group-hover:scale-105">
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

        <div class="flex items-center gap-2.5 sm:gap-3">
            <span
                class="hidden sm:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border font-mono text-xs font-medium {{ $statusClass }}">
                <span class="w-2 h-2 rounded-full {{ $statusDotClass }}"></span>
                {{ $isOpenNow ? 'Buka sekarang' : 'Tutup sekarang' }}
            </span>

            <a href="{{ $ctaHref }}"
                class="hidden sm:inline-flex items-center justify-center gap-1.5 {{ $ctaVisual }}">
                <span>{{ $ctaLabel }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>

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

            <a href="{{ $ctaHref }}"
                class="mt-2 inline-flex items-center justify-center gap-1.5 {{ $ctaVisual }}">
                <span>{{ $ctaLabel }}</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </nav>
    </div>
</header>

<script>
    /* Menu mobile sengaja tanpa Alpine supaya home yang belum memakai Alpine
       tetap bisa membuka navigasi. */
    (() => {
        const toggle = document.querySelector('[data-nav-toggle]');
        const panel = document.querySelector('[data-nav-panel]');

        if (! toggle || ! panel) return;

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
    })();
</script>
