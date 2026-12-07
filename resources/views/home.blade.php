<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QARVEXA — Esports Lounge &amp; Reservasi PlayStation</title>

    <meta name="description"
        content="QARVEXA adalah esports lounge dengan 16 station PlayStation 5 & PS4 Pro, layar 4K 120Hz OLED, controller steril siap pakai, dan reservasi online dalam hitungan menit.">

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap">

    @vite(['resources/css/home.css'])
</head>

<body class="bg-surface font-sans text-on-surface-muted antialiased">

    {{-- ========================= NAVBAR ========================= --}}
    @include('partials.navbar', [
        'current' => 'home',
        'theme' => 'light',
        'ctaHref' => route('reservasi'),
        'ctaLabel' => 'Reservasi Sekarang',
    ])

    <main class="w-full pt-20">

        {{-- ========================= HERO ========================= --}}
        <section class="relative overflow-hidden bg-linear-to-b from-surface via-surface to-surface-raised">
            <div class="absolute inset-0 bg-grid opacity-80" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-28 left-1/4 h-[420px] w-[420px] rounded-full bg-accent-cyan-bright/12 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute top-12 right-1/6 h-[380px] w-[380px] rounded-full bg-tertiary/10 blur-3xl"
                aria-hidden="true"></div>

            <div class="relative mx-auto max-w-6xl px-4 pt-12 pb-14 sm:px-6 sm:pt-16 sm:pb-20 lg:px-8">
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">

                    {{-- Kolom teks --}}
                    <div class="flex flex-col items-start lg:col-span-7">
                        <div
                            class="mb-6 inline-flex items-center gap-2.5 rounded-full border border-accent-cyan-bright/30 bg-surface-raised/90 px-3.5 py-1.5 font-mono text-[11px] font-medium text-accent-cyan shadow-glow-cyan-sm backdrop-blur-sm">
                            <span class="relative flex h-2 w-2">
                                <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent-cyan-bright opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-accent-cyan-bright"></span>
                            </span>
                            Esports Lounge &bull; {{ $readyUnits }} Station Siap Dibooking
                        </div>

                        <h1
                            class="mb-5 font-headline text-3xl font-extrabold leading-[1.12] tracking-tight text-on-surface sm:text-5xl lg:text-[52px]">
                            Main Lebih Mudah,<br>
                            <span
                                class="bg-linear-to-r from-accent-cyan-bright via-accent-cyan to-tertiary bg-clip-text text-transparent">
                                Reservasi Lebih Cepat.
                            </span>
                        </h1>

                        <p class="mb-8 max-w-xl text-sm leading-relaxed text-on-surface-muted sm:text-base">
                            Nikmati setup konsol PlayStation 5 &amp; PS4 Pro terlengkap dengan layar 4K 120Hz OLED,
                            controller steril siap pakai, sofa ergonomis, dan suasana arena modern ber-AC.
                        </p>

                        @unless ($isOpenNow)
                            <div
                                class="mb-7 flex w-full max-w-xl items-start gap-3 rounded-2xl border border-brand-orange/35 bg-white/90 px-4 py-3.5 text-xs text-on-surface-muted shadow-sm backdrop-blur-sm">
                                <div
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-brand-orange/15 text-brand-orange">
                                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                                </div>
                                <div class="leading-relaxed">
                                    @if ($nextOpening)
                                        <span class="font-semibold text-on-surface">Hari ini arena tutup.</span>
                                        <span class="font-semibold text-accent-cyan">Buka lagi {{ $nextOpening['day'] }}, {{ $nextOpening['range'] }} WIB.</span>
                                    @else
                                        Jam operasional untuk minggu ini belum diatur. Hubungi kasir untuk info ketersediaan.
                                    @endif
                                </div>
                            </div>
                        @endunless

                        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                            <a href="#unit" class="btn-primary w-full sm:w-auto">
                                Pilih Unit &amp; Booking
                                <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                            </a>
                            <a href="{{ route('reservasi') }}" class="btn-secondary w-full sm:w-auto">
                                <span class="material-symbols-outlined text-[17px] text-accent-cyan">calendar_month</span>
                                Lihat Reservasi
                            </a>
                        </div>

                        {{-- Trust badges --}}
                        <div
                            class="mt-10 grid w-full grid-cols-1 gap-3 border-t border-surface-border/80 pt-7 sm:grid-cols-3">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-surface-raised text-accent-cyan shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">verified</span>
                                </span>
                                <div>
                                    <div class="text-xs font-semibold text-on-surface">100% Game Original</div>
                                    <div class="text-[11px] text-on-surface-subtle">Koleksi rilisan terbaru</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-surface-raised text-accent-cyan shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">clean_hands</span>
                                </span>
                                <div>
                                    <div class="text-xs font-semibold text-on-surface">Sanitasi UV DualSense</div>
                                    <div class="text-[11px] text-on-surface-subtle">Steril sebelum sesi</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-surface-raised text-accent-cyan shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">lock_clock</span>
                                </span>
                                <div>
                                    <div class="text-xs font-semibold text-on-surface">Jadwal Pasti Terkunci</div>
                                    <div class="text-[11px] text-on-surface-subtle">Tanpa antre di tempat</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom visual --}}
                    <div class="lg:col-span-5">
                        <div class="relative">
                            <div
                                class="rounded-[28px] border border-surface-border bg-surface-raised p-3 shadow-panel transition-all duration-300 hover:border-accent-cyan-bright/50">
                                {{-- Top showcase bar --}}
                                <div class="mb-2.5 flex items-center justify-between px-2 pt-1">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full bg-accent-cyan-bright"></span>
                                        <span class="font-mono text-[11px] font-semibold tracking-wider text-on-surface-subtle uppercase">
                                            Spotlight Station
                                        </span>
                                    </div>
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 font-mono text-[11px] font-medium {{ $spotlightUnit && $spotlightUnit->isBookable() ? 'border-accent-cyan-bright/35 bg-surface-card-subtle text-accent-cyan' : 'border-surface-border bg-surface text-on-surface-subtle' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $spotlightUnit && $spotlightUnit->isBookable() ? 'bg-accent-cyan-bright' : 'bg-on-surface-subtle' }}"></span>
                                        @if (! $spotlightUnit)
                                            Segera
                                        @elseif ($spotlightUnit->isBookable())
                                            Ready
                                        @else
                                            Maintenance
                                        @endif
                                    </span>
                                </div>

                                <div class="relative h-[320px] w-full overflow-hidden rounded-2xl bg-surface-dim sm:h-[360px]">
                                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrIuZgmxmiH5E7oXFidCWy1JPrN9WXEe9_oUZaqXY_eUniMWEARe1GjXUiBPScH5UI-dmSRYBcVrjkf7TFUTd5PtuZjd4t7_8FXJhagah5LRwM9cX4RI6TwtHBYcbKRc83BK8GyFUhTC5ORE1_a8juK2cbt-8KPBb6anvYLl0SGPbljcaNC0Ov3VPQYf7A0gBtizwuGMX0uTA6MneWCq3QNkLnjHn4jPqavuk6n6XJHNXwrOmnPn0"
                                        alt="Setup Gaming Arena QARVEXA PlayStation"
                                        class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.04]">

                                    <div
                                        class="absolute inset-0 bg-linear-to-t from-[#0b1230]/80 via-[#0b1230]/15 to-transparent"></div>

                                    {{-- Floating glass station spec --}}
                                    <div
                                        class="absolute inset-x-3 bottom-3 flex items-center justify-between gap-3 rounded-2xl border border-white/40 bg-white/90 p-3.5 shadow-lg backdrop-blur-md">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                                                <span
                                                    class="h-2 w-2 shrink-0 rounded-full bg-accent-cyan-bright shadow-[0_0_8px_#06b6d4]"></span>
                                                <span class="truncate">{{ $spotlightUnit?->station_code ?? 'Station PS5 Private' }}</span>
                                            </div>
                                            <div class="mt-0.5 truncate text-[11px] text-on-surface-muted">
                                                {{ $spotlightUnit?->display?->summary() ?: '55" 4K OLED & DualSense Haptic RGB' }}
                                            </div>
                                        </div>

                                        <a href="{{ route('reservasi') }}"
                                            class="inline-flex shrink-0 items-center gap-1 rounded-full bg-on-surface px-3 py-1.5 text-[11px] font-semibold text-white transition-colors hover:bg-accent-cyan">
                                            Book
                                            <span class="material-symbols-outlined text-[13px]">arrow_outward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Mini telemetry strip --}}
                            <div
                                class="mt-3 flex items-center justify-between gap-3 rounded-2xl border border-surface-border bg-surface-raised/90 px-4 py-2.5 text-xs shadow-sm backdrop-blur-sm">
                                <span class="flex items-center gap-2 text-on-surface-muted">
                                    <span class="material-symbols-outlined text-[16px] text-accent-cyan">schedule</span>
                                    Operasional Hari Ini
                                </span>
                                <span class="font-mono font-semibold text-on-surface">
                                    {{ $todayHours->is_closed ? 'Tutup hari ini' : $todayHours->timeRange().' WIB' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ========================= KEY FACTS ========================= --}}
                <div class="mt-12 sm:mt-16">
                    <dl class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                        @foreach ($facts as $fact)
                            <div class="panel panel-hover flex flex-col justify-between p-5 sm:p-6">
                                <div class="mb-3 flex items-center justify-between">
                                    <span class="h-1.5 w-8 rounded-full bg-linear-to-r from-accent-cyan-bright to-tertiary"></span>
                                    <span class="font-mono text-[10px] font-semibold tracking-widest text-accent-cyan/70 uppercase">
                                        0{{ $loop->iteration }}
                                    </span>
                                </div>
                                <dt class="font-headline text-xl font-extrabold tracking-tight text-on-surface sm:text-2xl">
                                    {{ $fact['value'] }}
                                </dt>
                                <dd class="mt-1 text-xs leading-snug text-on-surface-subtle">
                                    {{ $fact['label'] }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>

        {{-- ========================= CARA BERMAIN ========================= --}}
        <section id="cara-kerja" class="scroll-mt-24 border-t border-surface-border/70 bg-surface-raised">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                <div class="mx-auto mb-12 max-w-2xl text-center">
                    <span class="section-eyebrow">Alur Reservasi</span>
                    <h2 class="section-title">3 Langkah Bermain di QARVEXA</h2>
                    <p class="section-lead">
                        Semua proses dilakukan mandiri secara online dalam hitungan menit — tanpa ribet, langsung main saat tiba.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                    {{-- Langkah 1 --}}
                    <article class="step-card group">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="icon-box group-hover:bg-accent-cyan-bright group-hover:text-white">
                                <span class="material-symbols-outlined text-[22px]">videogame_asset</span>
                            </span>
                            <span
                                class="rounded-full border border-surface-border bg-surface px-3 py-1 font-mono text-xs font-semibold text-accent-cyan">
                                01
                            </span>
                        </div>
                        <h3 class="mb-2 font-headline text-lg font-bold text-on-surface">Pilih Konsol &amp; Meja</h3>
                        <p class="text-xs leading-relaxed text-on-surface-muted sm:text-sm">
                            Tentukan PlayStation 5 atau PS4 Pro, lalu pilih nomor station dan posisi duduk
                            yang Anda sukai secara bebas.
                        </p>
                    </article>

                    {{-- Langkah 2 --}}
                    <article class="step-card group">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="icon-box group-hover:bg-accent-cyan-bright group-hover:text-white">
                                <span class="material-symbols-outlined text-[22px]">event_available</span>
                            </span>
                            <span
                                class="rounded-full border border-surface-border bg-surface px-3 py-1 font-mono text-xs font-semibold text-accent-cyan">
                                02
                            </span>
                        </div>
                        <h3 class="mb-2 font-headline text-lg font-bold text-on-surface">Tentukan Jadwal &amp; Sesi</h3>
                        <p class="text-xs leading-relaxed text-on-surface-muted sm:text-sm">
                            Pilih jam mulai dan durasi sewa bermain. Lakukan konfirmasi cepat tanpa perlu
                            bayar tunai di tempat.
                        </p>
                    </article>

                    {{-- Langkah 3 --}}
                    <article class="step-card group">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="icon-box group-hover:bg-accent-cyan-bright group-hover:text-white">
                                <span class="material-symbols-outlined text-[22px]">play_circle</span>
                            </span>
                            <span
                                class="rounded-full border border-surface-border bg-surface px-3 py-1 font-mono text-xs font-semibold text-accent-cyan">
                                03
                            </span>
                        </div>
                        <h3 class="mb-2 font-headline text-lg font-bold text-on-surface">Datang &amp; Langsung Main</h3>
                        <p class="text-xs leading-relaxed text-on-surface-muted sm:text-sm">
                            Meja Anda sudah disiapkan dan didesinfeksi. Tunjukkan kode reservasi digital
                            ke staf kami saat tiba.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- ========================= UNIT TERSEDIA ========================= --}}
        <section id="unit" class="scroll-mt-24 border-t border-surface-border/70 bg-surface">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">

                <div class="mb-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-xl">
                        <span class="section-eyebrow">Katalog Unit</span>
                        <h2 class="section-title">Unit Siap Dibooking</h2>
                        <p class="section-lead">
                            Daftar unit yang diinput admin di halaman operasional. Unit berstatus maintenance
                            masih tampil, tapi belum bisa dipilih.
                        </p>
                    </div>

                    @if ($consoleTypes->isNotEmpty() && ! $units->isEmpty())
                        <div class="flex flex-wrap items-center gap-2" data-unit-filters>
                            <button type="button" data-console-filter="all" class="filter-pill filter-pill--active">
                                Semua ({{ $units->count() }})
                            </button>
                            @foreach ($consoleTypes as $consoleType)
                                <button type="button" data-console-filter="{{ $consoleType->id }}" class="filter-pill">
                                    {{ $consoleType->name }}
                                    <span class="font-mono text-[11px] opacity-75">({{ $consoleType->units_count }})</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($units->isEmpty())
                    <div class="panel p-12 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-card-subtle text-accent-cyan">
                            <span class="material-symbols-outlined text-3xl">videogame_asset</span>
                        </div>
                        <p class="mt-4 font-headline text-base font-bold text-on-surface">Belum ada unit yang terdaftar</p>
                        <p class="mt-1 text-xs text-on-surface-subtle">
                            Admin belum menginput unit di halaman "Kelola Stasiun &amp; Unit PS".
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3" data-unit-grid>

                        @foreach ($units as $unit)
                            @php
                                $type = $unit->consoleType;
                                $rate = $type?->hourlyRate();
                                $isBookable = $unit->isBookable();
                            @endphp

                            <article
                                data-unit-card
                                data-console-id="{{ $unit->console_type_id }}"
                                class="panel panel-hover flex flex-col gap-4 p-5 sm:p-6 {{ $isBookable ? '' : 'opacity-75 bg-surface-card/80' }}">

                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border {{ $isBookable ? 'border-accent-cyan-bright/25 bg-surface-card-subtle text-accent-cyan' : 'border-surface-border bg-surface text-on-surface-subtle' }}">
                                            <span class="material-symbols-outlined text-[21px]">sports_esports</span>
                                        </div>
                                        <div>
                                            <div class="font-headline text-lg font-extrabold tracking-tight text-on-surface">
                                                {{ $unit->station_code }}
                                            </div>
                                            <div class="text-xs font-medium text-on-surface-subtle">
                                                {{ $type?->name ?? 'Tipe konsol belum ditentukan' }}
                                            </div>
                                        </div>
                                    </div>

                                    <span
                                        class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 font-mono text-[11px] font-medium {{ $isBookable ? 'border-accent-cyan-bright/35 bg-surface-card-subtle text-accent-cyan' : 'border-surface-border bg-surface text-on-surface-subtle' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $isBookable ? 'bg-accent-cyan-bright' : 'bg-on-surface-subtle' }}"></span>
                                        {{ $isBookable ? 'Tersedia' : 'Maintenance' }}
                                    </span>
                                </div>

                                <div class="space-y-2 rounded-2xl border border-surface-border-subtle bg-surface/65 p-3.5 text-xs text-on-surface-muted">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-accent-cyan">tv</span>
                                        <span class="truncate">{{ $unit->display?->summary() ?: 'Monitor belum ditentukan' }}</span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-accent-cyan">event_seat</span>
                                        <span class="truncate">
                                            {{ $unit->seat_label ?: 'Booth reguler' }}
                                            @unless ($unit->is_private)
                                                &bull; bisa walk-in
                                            @endunless
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-auto flex items-center justify-between gap-3 pt-1">
                                    <div>
                                        <div class="font-mono text-[10px] tracking-wider text-on-surface-subtle uppercase">Mulai dari</div>
                                        <div class="font-headline text-base font-extrabold text-on-surface">
                                            {{ $rate ? $rupiah($rate->price).'/jam' : 'Hubungi kasir' }}
                                        </div>
                                    </div>

                                    @if ($isBookable)
                                        <a href="{{ route('reservasi') }}"
                                            class="btn-primary !px-4 !py-2 !text-xs">
                                            Booking
                                            <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                                        </a>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full border border-surface-border bg-surface px-3.5 py-2 text-xs font-medium text-on-surface-subtle">
                                            Segera kembali
                                        </span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div data-unit-empty class="panel hidden p-10 text-center">
                        <span class="material-symbols-outlined text-3xl text-accent-cyan">filter_alt_off</span>
                        <p class="mt-3 font-headline text-sm font-bold text-on-surface">
                            Tidak ada station pada kategori ini di etalase utama
                        </p>
                        <p class="mt-1 text-xs text-on-surface-subtle">
                            Pilih kategori lain atau buka halaman reservasi untuk melihat seluruh jadwal.
                        </p>
                    </div>

                    @if ($unitTotal > $units->count())
                        <div class="mt-8 flex justify-center">
                            <a href="{{ route('reservasi') }}"
                                class="inline-flex items-center gap-2 rounded-full border border-surface-border bg-surface-raised px-5 py-2.5 text-xs font-medium text-on-surface-muted shadow-sm transition-colors hover:border-accent-cyan-bright/50 hover:text-accent-cyan">
                                Menampilkan {{ $units->count() }} dari {{ $unitTotal }} unit &bull;
                                <span class="font-semibold text-accent-cyan">Lihat semua slot tersedia</span>
                                <span class="material-symbols-outlined text-[15px] text-accent-cyan">arrow_forward</span>
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </section>

        {{-- ========================= FASILITAS ========================= --}}
        <section id="fasilitas" class="scroll-mt-24 border-t border-surface-border/70 bg-surface-raised">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">

                <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-12">

                    {{-- Ringkasan arena --}}
                    <div class="lg:col-span-5">
                        <span class="section-eyebrow">Fasilitas Standar</span>
                        <h2 class="section-title">Standar Kenyamanan Arena</h2>
                        <p class="section-lead max-w-md">
                            Didesain khusus untuk sesi bermain kasual maupun kompetitif yang tenang, bersih, dan nyaman.
                        </p>

                        <div class="mt-7 space-y-3.5">
                            <div class="panel panel-hover p-5">
                                <div class="meta-label">
                                    <span class="material-symbols-outlined text-[14px]">pin_drop</span>
                                    Alamat Lengkap
                                </div>
                                <div class="meta-value">Jl. Boulevard Gaming District No. 88, Senopati</div>
                                <div class="meta-hint">Kebayoran Baru, Jakarta Selatan 12190</div>
                            </div>

                            <div class="panel panel-hover p-5">
                                <div class="meta-label">
                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                    Jam Operasional Hari Ini
                                </div>
                                <div class="meta-value">
                                    {{ $todayHours->is_closed ? 'Tutup hari ini' : $todayHours->timeRange().' WIB' }}
                                </div>
                                <div class="meta-hint">
                                    @if ($todayHours->is_closed)
                                        {{ $todayHours->note ?: 'Libur operasional hari ini.' }}
                                    @elseif ($isOpenNow)
                                        Sedang buka &bull; tutup pukul {{ $todayHours->closeAt() }} WIB
                                    @elseif ($nextOpening)
                                        Di luar jam operasional &bull; buka lagi {{ $nextOpening['day'] }},
                                        {{ $nextOpening['range'] }} WIB
                                    @else
                                        Di luar jam operasional hari ini
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Daftar fasilitas --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-7">
                        <div class="panel panel-hover flex items-start gap-4 p-5">
                            <span class="icon-box">
                                <span class="material-symbols-outlined text-[22px]">ac_unit</span>
                            </span>
                            <div>
                                <h3 class="font-headline text-sm font-bold text-on-surface">Ruangan Ber-AC Penuh</h3>
                                <p class="mt-1 text-xs leading-relaxed text-on-surface-subtle">
                                    Bebas asap rokok dengan sirkulasi udara bersih sepanjang sesi.
                                </p>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-4 p-5">
                            <span class="icon-box">
                                <span class="material-symbols-outlined text-[22px]">wifi</span>
                            </span>
                            <div>
                                <h3 class="font-headline text-sm font-bold text-on-surface">Fiber Optic Low Latency</h3>
                                <p class="mt-1 text-xs leading-relaxed text-on-surface-subtle">
                                    Koneksi simetris stabil untuk online matchmaking tanpa lag.
                                </p>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-4 p-5">
                            <span class="icon-box">
                                <span class="material-symbols-outlined text-[22px]">chair</span>
                            </span>
                            <div>
                                <h3 class="font-headline text-sm font-bold text-on-surface">Sofa Ergonomis Privat</h3>
                                <p class="mt-1 text-xs leading-relaxed text-on-surface-subtle">
                                    Kenyamanan duduk ekstra empuk untuk maraton sesi panjang.
                                </p>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-4 p-5">
                            <span class="icon-box">
                                <span class="material-symbols-outlined text-[22px]">local_cafe</span>
                            </span>
                            <div>
                                <h3 class="font-headline text-sm font-bold text-on-surface">Snack &amp; Beverages</h3>
                                <p class="mt-1 text-xs leading-relaxed text-on-surface-subtle">
                                    Kopi dan minuman dingin siap saji langsung ke station Anda.
                                </p>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-4 p-5 sm:col-span-2">
                            <span class="icon-box">
                                <span class="material-symbols-outlined text-[22px]">clean_hands</span>
                            </span>
                            <div>
                                <h3 class="font-headline text-sm font-bold text-on-surface">Higienis Standar Arena</h3>
                                <p class="mt-1 text-xs leading-relaxed text-on-surface-subtle">
                                    Sanitasi UV menyeluruh pada setiap controller DualSense, headset, alas mouse, dan permukaan meja sebelum sesi dimulai.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================= LOKASI & JAM ========================= --}}
        <section id="lokasi" class="scroll-mt-24 border-t border-surface-border/70 bg-surface">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-12">

                    {{-- Alamat --}}
                    <div class="lg:col-span-6">
                        <span class="section-eyebrow">Arena &amp; Kunjungan</span>
                        <h2 class="section-title">Lokasi &amp; Jam Operasional</h2>
                        <p class="section-lead max-w-md">
                            Berada di pusat area Senopati, mudah diakses dengan area parkir khusus pelanggan.
                        </p>

                        <div class="panel mt-7 overflow-hidden">
                            <div class="relative h-52 bg-surface-dim sm:h-56">
                                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrIuZgmxmiH5E7oXFidCWy1JPrN9WXEe9_oUZaqXY_eUniMWEARe1GjXUiBPScH5UI-dmSRYBcVrjkf7TFUTd5PtuZjd4t7_8FXJhagah5LRwM9cX4RI6TwtHBYcbKRc83BK8GyFUhTC5ORE1_a8juK2cbt-8KPBb6anvYLl0SGPbljcaNC0Ov3VPQYf7A0gBtizwuGMX0uTA6MneWCq3QNkLnjHn4jPqavuk6n6XJHNXwrOmnPn0"
                                    alt="Denah lokasi arena QARVEXA Senopati"
                                    class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-[#0b1230]/85 via-[#0b1230]/20 to-transparent"></div>
                                <div class="absolute inset-x-4 bottom-4 flex flex-wrap items-center justify-between gap-2">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 font-mono text-[11px] font-semibold text-accent-cyan shadow-sm">
                                        <span class="material-symbols-outlined text-[14px]">location_on</span>
                                        Senopati, Jakarta Selatan
                                    </span>
                                    <span
                                        class="rounded-full border border-white/30 bg-[#0b1230]/75 px-3 py-1 font-mono text-[11px] text-white backdrop-blur-md">
                                        {{ $todayHours->is_closed ? 'Tutup hari ini' : $todayHours->timeRange().' WIB' }}
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-4 p-6">
                                <div>
                                    <div class="font-mono text-[11px] tracking-wider text-accent-cyan uppercase">Alamat</div>
                                    <div class="mt-1 font-headline text-base font-bold text-on-surface">
                                        Jl. Boulevard Gaming District No. 88, Senopati
                                    </div>
                                    <div class="mt-0.5 text-xs text-on-surface-subtle">
                                        Kebayoran Baru, Jakarta Selatan 12190
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border border-surface-border bg-surface px-3.5 py-1.5 text-xs font-medium text-on-surface-muted">
                                        <span class="material-symbols-outlined text-[15px] text-accent-cyan">local_parking</span>
                                        Parkir khusus pelanggan
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border border-surface-border bg-surface px-3.5 py-1.5 text-xs font-medium text-on-surface-muted">
                                        <span class="material-symbols-outlined text-[15px] text-accent-cyan">directions_subway</span>
                                        Dekat MRT Senopati
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Jam operasional --}}
                    <div class="lg:col-span-6">
                        <span class="section-eyebrow">Jam Operasional</span>
                        <h2 class="section-title">Jadwal Opening Mingguan</h2>
                        <p class="section-lead max-w-md">
                            Jadwal ini disetel admin di halaman operasional, jadi selalu sama dengan yang
                            berlaku di arena. Shift yang melewati tengah malam tetap dihitung sebagai hari yang sama.
                        </p>

                        <div class="panel mt-7 divide-y divide-surface-border/70 overflow-hidden">
                            @foreach ($operatingHours as $hours)
                                @php $isToday = $hours->day_of_week === now()->dayOfWeek; @endphp

                                <div
                                    class="flex items-center justify-between gap-4 px-5 py-4 transition-colors {{ $isToday ? 'border-l-4 border-l-accent-cyan-bright bg-surface-card-subtle/75' : 'hover:bg-surface/60' }}">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span
                                            class="font-headline text-sm font-bold {{ $isToday ? 'text-accent-cyan' : 'text-on-surface' }}">
                                            {{ $hours->dayName() }}
                                        </span>

                                        @if ($isToday)
                                            <span
                                                class="rounded-full bg-accent-cyan-bright px-2.5 py-0.5 font-mono text-[10px] font-semibold text-white">
                                                Hari ini
                                            </span>
                                        @endif

                                        @if ($hours->note)
                                            <span class="hidden text-xs text-on-surface-subtle sm:inline">
                                                {{ $hours->note }}
                                            </span>
                                        @endif
                                    </div>

                                    <span
                                        class="shrink-0 font-mono text-xs font-semibold sm:text-sm {{ $hours->is_closed ? 'text-on-surface-subtle' : ($isToday ? 'text-accent-cyan' : 'text-on-surface') }}">
                                        {{ $hours->is_closed ? 'Tutup' : $hours->timeRange().' WIB' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('reservasi') }}" class="btn-primary w-full sm:w-auto">
                                Booking Jadwal Sekarang
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                            <a href="#unit" class="btn-secondary w-full sm:w-auto">
                                Lihat Semua Slot Tersedia
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================= CTA ========================= --}}
        <section id="reservasi" class="scroll-mt-24 border-t border-surface-border/70 bg-surface-raised py-16 sm:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div
                    class="relative overflow-hidden rounded-[32px] border border-surface-border bg-linear-to-br from-surface-card-subtle via-white to-surface-card-subtle/70 px-6 py-12 text-center shadow-panel sm:px-12 sm:py-16">
                    <div class="pointer-events-none absolute inset-0 bg-dots opacity-60" aria-hidden="true"></div>
                    <div class="relative mx-auto max-w-2xl space-y-4">
                        <span class="section-eyebrow">Reservasi Online</span>
                        <h2 class="section-title mt-3!">Siap Bermain Hari Ini?</h2>
                        <p class="text-sm leading-relaxed text-on-surface-muted sm:text-base">
                            Kunci unit PlayStation favoritmu sekarang. Datang tepat waktu tanpa khawatir
                            kehabisan station.
                        </p>
                        <div class="pt-1">
                            <span
                                class="inline-flex items-center gap-2 rounded-full border border-surface-border bg-white/90 px-4 py-1.5 font-mono text-xs text-on-surface-muted shadow-sm">
                                <span class="h-2 w-2 rounded-full {{ $todayHours->is_closed ? 'bg-brand-orange' : 'bg-accent-cyan-bright' }}"></span>
                                @if ($todayHours->is_closed)
                                    Hari ini arena tutup &bull; buka lagi {{ $nextOpening['day'] ?? 'jadwal berikutnya' }}
                                @else
                                    Jam hari ini {{ $todayHours->timeRange() }} WIB &bull; {{ $readyUnits }} unit tersedia
                                @endif
                            </span>
                        </div>
                        <div class="flex flex-col items-center justify-center gap-3 pt-4 sm:flex-row">
                            <a href="{{ route('reservasi') }}" class="btn-primary w-full sm:w-auto">
                                Mulai Reservasi Sekarang
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                            <a href="#unit" class="btn-secondary w-full sm:w-auto">
                                Cek Daftar Station
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- ========================= FOOTER ========================= --}}
    <footer class="border-t border-surface-border bg-surface text-xs text-on-surface-muted">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">

            <div
                class="flex flex-col items-start justify-between gap-6 border-b border-surface-border pb-8 md:flex-row md:items-center">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-xl border border-surface-border bg-white p-1 shadow-sm">
                        <img src="{{ asset('images/QARVEXA-logo.png') }}"
                            alt="QARVEXA Logo"
                            class="h-full w-full rounded-lg object-contain">
                    </div>
                    <div>
                        <span class="block font-headline text-base font-extrabold uppercase tracking-[0.14em] text-on-surface">
                            QARVEXA
                        </span>
                        <span class="text-xs text-on-surface-subtle">Sistem Rental PlayStation Modern</span>
                    </div>
                </div>

                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 font-medium" aria-label="Navigasi footer">
                    <a href="{{ route('home') }}" class="transition-colors hover:text-accent-cyan">Beranda</a>
                    <a href="#cara-kerja" class="transition-colors hover:text-accent-cyan">Cara Bermain</a>
                    <a href="#unit" class="transition-colors hover:text-accent-cyan">Unit</a>
                    <a href="#fasilitas" class="transition-colors hover:text-accent-cyan">Fasilitas</a>
                    <a href="#lokasi" class="transition-colors hover:text-accent-cyan">Lokasi</a>
                    <a href="{{ route('reservasi') }}" class="font-semibold text-accent-cyan transition-colors hover:text-on-surface">Reservasi</a>
                </nav>
            </div>

            <div
                class="flex flex-col items-center justify-between gap-4 pt-6 text-xs text-on-surface-subtle sm:flex-row">
                <p>&copy; {{ date('Y') }} QARVEXA. Seluruh hak cipta dilindungi.</p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <span>Senopati, Jakarta Selatan</span>
                    <span aria-hidden="true">&bull;</span>
                    <span class="font-mono">{{ $todayHours->is_closed ? 'Tutup hari ini' : $todayHours->timeRange().' WIB' }}</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        /* Filter katalog unit per tipe konsol (client-side, tanpa mengubah data backend). */
        (() => {
            const filterContainer = document.querySelector('[data-unit-filters]');
            const grid = document.querySelector('[data-unit-grid]');
            const emptyState = document.querySelector('[data-unit-empty]');

            if (! filterContainer || ! grid) return;

            const buttons = filterContainer.querySelectorAll('[data-console-filter]');
            const cards = grid.querySelectorAll('[data-unit-card]');

            buttons.forEach((button) => {
                button.addEventListener('click', () => {
                    const target = button.getAttribute('data-console-filter');

                    buttons.forEach((btn) => btn.classList.remove('filter-pill--active'));
                    button.classList.add('filter-pill--active');

                    let visibleCount = 0;

                    cards.forEach((card) => {
                        const match = target === 'all' || card.getAttribute('data-console-id') === target;
                        card.classList.toggle('hidden', ! match);
                        if (match) visibleCount += 1;
                    });

                    if (emptyState) {
                        emptyState.classList.toggle('hidden', visibleCount > 0);
                    }
                    grid.classList.toggle('hidden', visibleCount === 0);
                });
            });
        })();
    </script>

</body>

</html>
