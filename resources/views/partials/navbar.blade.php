{{--
    Navbar bersama untuk halaman publik.

    Dipakai home dan reservasi supaya tampilannya selalu sama. Warna ditulis
    sebagai hex literal (bukan token semantic) karena home memakai CSS hasil
    kompilasi Vite, sedangkan reservasi memakai Tailwind CDN.

    Variabel opsional:
      $current   'home' | 'reservasi' — menandai link aktif
      $ctaHref   tujuan tombol aksi utama
      $ctaLabel  teks tombol aksi utama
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

    $linkBase = 'font-sans text-sm px-3.5 py-2 rounded-lg transition-all';
    $linkIdle = $isLight
        ? $linkBase.' font-medium text-[#3f5c63] hover:text-[#0b1230] hover:bg-[#e3f5f7]'
        : $linkBase.' font-medium text-[#a2adcf] hover:text-white hover:bg-[#18205c]';
    $linkActive = $isLight
        ? $linkBase.' bg-[#e3f5f7] text-[#0b1230] font-semibold border border-[#06b6d4]/50 shadow-sm'
        : $linkBase.' bg-[#1f2973] text-white font-semibold border border-[#ff6525]/60 shadow-sm';

    $headerClass = $isLight
        ? 'fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-[#c7e6ea] shadow-[0_10px_30px_-24px_rgba(1,9,48,0.35)]'
        : 'fixed top-0 left-0 right-0 z-50 bg-[#121745]/90 backdrop-blur-md border-b border-[#2a3780]';

    $wordmarkClass = $isLight
        ? 'font-sans text-xl tracking-tight text-[#0b1230] font-extrabold uppercase'
        : 'font-sans text-xl tracking-tight text-white font-extrabold uppercase';

    $statusClass = $isLight
        ? ($isOpenNow
            ? 'border-[#06b6d4]/40 bg-[#e3f5f7] text-[#006b7d]'
            : 'border-[#c7e6ea] bg-[#e3f5f7] text-[#54717a]')
        : ($isOpenNow
            ? 'border-emerald-800/60 bg-[#18205c] text-emerald-400'
            : 'border-[#2a3780] bg-[#18205c] text-[#a2adcf]');

    $statusDotClass = $isLight
        ? ($isOpenNow
            ? 'animate-pulse bg-[#06b6d4] shadow-[0_0_6px_#06b6d4]'
            : 'bg-[#94a3b8]')
        : ($isOpenNow
            ? 'animate-pulse bg-emerald-400 shadow-[0_0_6px_#34d399]'
            : 'bg-zinc-500');

    $ctaVisual = $isLight
        ? 'font-sans text-sm font-semibold bg-[#06b6d4] hover:bg-[#007a8f] text-[#002b33] hover:text-white transition-all px-5 py-2.5 rounded-lg shadow-lg shadow-cyan-500/25 active:scale-95'
        : 'font-sans text-sm font-semibold bg-gradient-to-r from-[#ff6525] to-[#ff7a36] hover:from-[#ff7a36] hover:to-[#ff8d52] text-white transition-all px-5 py-2.5 rounded-lg shadow-lg shadow-orange-600/30 active:scale-95';

    $toggleClass = $isLight
        ? 'xl:hidden inline-flex items-center justify-center h-10 w-10 rounded-lg bg-[#e3f5f7] border border-[#c7e6ea] text-[#3f5c63] hover:text-[#0b1230] hover:border-[#06b6d4]/50 transition-colors'
        : 'xl:hidden inline-flex items-center justify-center h-10 w-10 rounded-lg bg-[#18205c] border border-[#2a3780] text-[#a2adcf] hover:text-white hover:border-[#3b4ca6] transition-colors';

    $panelClass = $isLight
        ? 'hidden xl:hidden border-t border-[#c7e6ea] bg-white'
        : 'hidden xl:hidden border-t border-[#2a3780] bg-[#121745]';
@endphp

<header class="{{ $headerClass }}">
    <div class="h-20 w-full px-4 sm:px-8 lg:px-12 flex items-center justify-between gap-4">

        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/QARVEXA-logo.png') }}" alt="QARVEXA Logo"
                    class="h-16 w-auto object-contain rounded-md">
                <span class="{{ $wordmarkClass }}">QARVEXA</span>
            </a>

            <nav class="hidden xl:flex items-center gap-1.5">
                @foreach ($navItems as $key => $item)
                    <a href="{{ $item['href'] }}" @if ($current === $key) aria-current="page" @endif
                        class="{{ $current === $key ? $linkActive : $linkIdle }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-3">
            <span
                class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full border font-mono text-xs {{ $statusClass }}">
                <span
                    class="w-2 h-2 rounded-full {{ $statusDotClass }}"></span>
                {{ $isOpenNow ? 'Buka sekarang' : 'Tutup sekarang' }}
            </span>

            <a href="{{ $ctaHref }}"
                class="hidden sm:inline-flex items-center justify-center {{ $ctaVisual }}">
                {{ $ctaLabel }}
            </a>

            <button type="button" data-nav-toggle aria-expanded="false" aria-controls="menu-mobile"
                class="{{ $toggleClass }}">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
        </div>
    </div>

    {{-- Menu mobile, disembunyikan sampai tombol ditekan. --}}
    <div id="menu-mobile" data-nav-panel class="{{ $panelClass }}">
        <nav class="flex flex-col gap-1 px-4 sm:px-8 lg:px-12 py-4">
            @foreach ($navItems as $key => $item)
                <a href="{{ $item['href'] }}" @if ($current === $key) aria-current="page" @endif
                    class="{{ $current === $key ? $linkActive : $linkIdle }} text-left">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ $ctaHref }}"
                class="mt-2 inline-flex items-center justify-center {{ $ctaVisual }}">
                {{ $ctaLabel }}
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
