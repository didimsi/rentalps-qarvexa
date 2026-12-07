<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QARVEXA</title>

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

    <main class="w-full pt-24">

        {{-- ========================= HERO ========================= --}}
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-grid opacity-70" aria-hidden="true"></div>
            <div class="absolute -top-24 left-1/4 h-96 w-96 rounded-full bg-accent-cyan/10 blur-3xl" aria-hidden="true">
            </div>
            <div class="absolute top-16 right-1/4 h-96 w-96 rounded-full bg-accent-cyan/15 blur-3xl" aria-hidden="true">
            </div>

            <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-14">

                    {{-- Kolom teks --}}
                    <div class="flex flex-col items-start lg:col-span-7">
                        <div
                            class="mb-6 inline-flex items-center gap-2 rounded-full border border-accent-cyan/40 bg-surface-card/90 px-3 py-1 font-mono text-[11px] text-accent-cyan shadow-glow-cyan-sm">
                            <span class="h-1.5 w-1.5 animate-ping rounded-full bg-accent-cyan-bright"></span>
                            Esports Lounge &bull; {{ $readyUnits }} Station Siap Dibooking
                        </div>

                        <h1
                            class="mb-5 font-headline text-3xl font-extrabold leading-[1.15] tracking-tight text-on-surface sm:text-4xl lg:text-[46px]">
                            Main Lebih Mudah,<br>
                            <span
                                class="bg-linear-to-r from-accent-cyan to-tertiary bg-clip-text text-transparent">
                                Reservasi Lebih Cepat.
                            </span>
                        </h1>

                        <p class="mb-9 max-w-xl text-sm leading-relaxed text-on-surface-muted sm:text-base">
                            Nikmati setup konsol PlayStation 5 &amp; PS4 Pro terlengkap dengan layar 4K 120Hz OLED,
                            controller steril siap pakai, sofa ergonomis, dan suasana RGB premium ber-AC.
                        </p>

                        @unless ($isOpenNow)
                            <div
                                class="mb-6 flex items-start gap-2.5 rounded-2xl border border-brand-orange/40 bg-brand-orange/10 px-4 py-3 text-xs text-on-surface-muted">
                                <span class="material-symbols-outlined shrink-0 text-[18px] text-brand-orange">
                                    schedule
                                </span>
                                <span>
                                    @if ($nextOpening)
                                        Hari ini arena tutup.
                                        <span class="text-on-surface">Buka lagi {{ $nextOpening['day'] }}, {{ $nextOpening['range'] }} WIB.</span>
                                    @else
                                        Jam operasional untuk minggu ini belum diatur. Hubungi kasir untuk info ketersediaan.
                                    @endif
                                </span>
                            </div>
                        @endunless

                        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                            <a href="#unit" class="btn-primary w-full sm:w-auto">
                                Pilih Unit &amp; Booking
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                            <a href="{{ route('reservasi') }}" class="btn-secondary w-full sm:w-auto">
                                Lihat Reservasi
                            </a>
                        </div>

                        <div
                            class="mt-11 flex w-full flex-wrap items-center gap-x-7 gap-y-3 border-t border-surface-border/80 pt-6 text-xs text-on-surface-subtle">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-accent-cyan">verified</span>
                                <span class="text-on-surface">100% Game Original</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-accent-cyan">clean_hands</span>
                                <span class="text-on-surface">Sanitasi UV DualSense</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-accent-cyan">schedule</span>
                                <span class="text-on-surface">Jadwal Pasti Terkunci</span>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom visual --}}
                    <div class="lg:col-span-5">
                        <div
                            class="rounded-3xl border border-surface-border bg-surface-card/80 p-2.5 shadow-panel shadow-glow-cyan-sm transition-colors duration-300 hover:border-accent-cyan/50">
                            <div class="relative h-[340px] w-full overflow-hidden rounded-2xl bg-surface-dim">
                                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrIuZgmxmiH5E7oXFidCWy1JPrN9WXEe9_oUZaqXY_eUniMWEARe1GjXUiBPScH5UI-dmSRYBcVrjkf7TFUTd5PtuZjd4t7_8FXJhagah5LRwM9cX4RI6TwtHBYcbKRc83BK8GyFUhTC5ORE1_a8juK2cbt-8KPBb6anvYLl0SGPbljcaNC0Ov3VPQYf7A0gBtizwuGMX0uTA6MneWCq3QNkLnjHn4jPqavuk6n6XJHNXwrOmnPn0"
                                    alt="Setup Gaming Arena QARVEXA PlayStation"
                                    class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.04]">

                                <div
                                    class="absolute inset-0 bg-linear-to-t from-surface-dim via-surface/25 to-transparent"></div>

                                <div
                                    class="absolute inset-x-3 bottom-3 flex items-center justify-between gap-3 rounded-2xl border border-accent-cyan/30 bg-surface-raised/90 p-3.5 backdrop-blur-md">
                                    <div>
                                        <div class="flex items-center gap-1.5 text-xs font-semibold text-on-surface">
                                            <span
                                                class="h-2 w-2 rounded-full bg-accent-cyan-bright shadow-[0_0_8px_#06b6d4]"></span>
                                            {{ $spotlightUnit?->station_code ?? 'Station PS5 Private' }}
                                        </div>
                                        <div class="mt-0.5 text-[11px] text-on-surface-subtle">
                                            {{ $spotlightUnit?->display?->summary() ?: '55" 4K OLED & DualSense Haptic RGB' }}
                                        </div>
                                    </div>
                                    <span
                                        class="shrink-0 rounded-full border border-accent-cyan/30 bg-surface-card-subtle/80 px-2.5 py-1 font-mono text-[11px] text-accent-cyan">
                                        @if (! $spotlightUnit)
                                            Segera
                                        @elseif ($spotlightUnit->isBookable())
                                            Ready
                                        @else
                                            Maintenance
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================= KEY FACTS ========================= --}}
        <section class="border-y border-surface-border/80 bg-surface-raised">
            <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
                <dl
                    class="grid grid-cols-2 gap-y-7 gap-x-6 divide-y divide-surface-border/80 md:grid-cols-4 md:divide-y-0 md:divide-x">
                    @foreach ($facts as $fact)
                        <div
                            class="flex flex-col md:px-4 {{ $loop->first ? 'md:first:pl-0' : '' }} {{ $loop->last ? 'md:last:pr-0' : '' }}">
                            <dt class="font-headline text-xl font-bold tracking-tight text-on-surface">{{ $fact['value'] }}</dt>
                            <dd class="mt-0.5 text-xs text-on-surface-subtle">{{ $fact['label'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- ========================= CARA BERMAIN ========================= --}}
        <section id="cara-kerja" class="mx-auto max-w-6xl scroll-mt-24 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="mx-auto mb-11 max-w-xl text-center">
                <span class="section-eyebrow">Alur Reservasi</span>
                <h2 class="section-title">3 Langkah Bermain di QARVEXA</h2>
                <p class="section-lead">Semua proses dilakukan mandiri secara online dalam hitungan menit.</p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                {{-- Langkah 1 --}}
                <article class="step-card group">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="font-mono text-xs font-semibold text-accent-cyan">01</span>
                        <span
                            class="material-symbols-outlined text-[20px] text-accent-cyan/60 transition-colors duration-300 group-hover:text-accent-cyan">
                            videogame_asset
                        </span>
                    </div>
                    <h3 class="mb-2 font-headline text-base font-semibold text-on-surface">Pilih Konsol &amp; Meja</h3>
                    <p class="text-xs leading-relaxed text-on-surface-subtle">
                        Tentukan PlayStation 5 atau PS4 Pro, lalu pilih nomor station dan posisi duduk
                        yang Anda sukai secara bebas.
                    </p>
                </article>

                {{-- Langkah 2 --}}
                <article class="step-card group">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="font-mono text-xs font-semibold text-accent-cyan">02</span>
                        <span
                            class="material-symbols-outlined text-[20px] text-accent-cyan/60 transition-colors duration-300 group-hover:text-accent-cyan">
                            event_available
                        </span>
                    </div>
                    <h3 class="mb-2 font-headline text-base font-semibold text-on-surface">Tentukan Jadwal &amp; Sesi</h3>
                    <p class="text-xs leading-relaxed text-on-surface-subtle">
                        Pilih jam mulai dan durasi sewa bermain. Lakukan konfirmasi cepat tanpa perlu
                        bayar tunai di tempat.
                    </p>
                </article>

                {{-- Langkah 3 --}}
                <article class="step-card group">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="font-mono text-xs font-semibold text-accent-cyan">03</span>
                        <span
                            class="material-symbols-outlined text-[20px] text-accent-cyan/60 transition-colors duration-300 group-hover:text-accent-cyan">
                            play_circle
                        </span>
                    </div>
                    <h3 class="mb-2 font-headline text-base font-semibold text-on-surface">Datang &amp; Langsung Main</h3>
                    <p class="text-xs leading-relaxed text-on-surface-subtle">
                        Meja Anda sudah disiapkan dan didesinfeksi. Tunjukkan kode reservasi digital
                        ke staf kami saat tiba.
                    </p>
                </article>
            </div>
        </section>

        {{-- ========================= FASILITAS ========================= --}}
        <section id="fasilitas" class="scroll-mt-24 border-t border-surface-border/80 bg-surface-raised">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">

                <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-14">

                    {{-- Standar unknowingly -&gt; prosa --}}
                    <div class="lg:col-span-5">
                        <span class="section-eyebrow">Fasilitas Standar</span>
                        <h2 class="section-title">Standar Kenyamanan Arena</h2>
                        <p class="section-lead max-w-md">
                            Didesain khusus untuk sesi bermain kasual maupun kompetitif yang tenang dan nyaman.
                        </p>

                        <div class="mt-8 space-y-3.5 text-xs">
                            <div class="panel panel-hover p-4">
                                <div class="meta-label">
                                    <span class="material-symbols-outlined text-[13px]">pin_drop</span>
                                    Alamat Lengkap
                                </div>
                                <div class="meta-value">Jl. Boulevard Gaming District No. 88, Senopati</div>
                                <div class="meta-hint">Kebayoran Baru, Jakarta Selatan 12190</div>
                            </div>

                            <div class="panel panel-hover p-4">
                                <div class="meta-label">
                                    <span class="material-symbols-outlined text-[13px]">schedule</span>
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
                    <div class="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2 lg:col-span-7">
                        <div class="panel panel-hover flex items-start gap-3 p-4">
                            <span class="material-symbols-outlined shrink-0 text-[20px] text-accent-cyan">ac_unit</span>
                            <div>
                                <span class="block font-medium text-on-surface">Ruangan Ber-AC Penuh</span>
                                <span class="text-[11px] text-on-surface-subtle">Bebas asap rokok &amp; sirkulasi udara bersih</span>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-3 p-4">
                            <span class="material-symbols-outlined shrink-0 text-[20px] text-accent-cyan">wifi</span>
                            <div>
                                <span class="block font-medium text-on-surface">Fiber Optic Low Latency</span>
                                <span class="text-[11px] text-on-surface-subtle">Koneksi stabil untuk online matchmaking</span>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-3 p-4">
                            <span class="material-symbols-outlined shrink-0 text-[20px] text-accent-cyan">chair</span>
                            <div>
                                <span class="block font-medium text-on-surface">Sofa Ergonomis Privat</span>
                                <span class="text-[11px] text-on-surface-subtle">Kenyamanan duduk untuk sesi panjang</span>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-3 p-4">
                            <span class="material-symbols-outlined shrink-0 text-[20px] text-accent-cyan">local_cafe</span>
                            <div>
                                <span class="block font-medium text-on-surface">Snack &amp; Beverages</span>
                                <span class="text-[11px] text-on-surface-subtle">Kopi dan minuman dingin siap saji</span>
                            </div>
                        </div>

                        <div class="panel panel-hover flex items-start gap-3 p-4 sm:col-span-2">
                            <span class="material-symbols-outlined shrink-0 text-[20px] text-accent-cyan">clean_hands</span>
                            <div>
                                <span class="block font-medium text-on-surface">Hidienik Standar Arena</span>
                                <span class="text-[11px] text-on-surface-subtle">
                                    Sanitasi UV pada controller, alas mouse, dan permukaan meja sebelum setiap sesi.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================= UNIT TERSEDIA ========================= --}}
        <section id="unit" class="scroll-mt-24 border-t border-surface-border/80 bg-surface-raised">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">

                <div class="mb-11 max-w-xl">
                    <span class="section-eyebrow">Katalog Unit</span>
                    <h2 class="section-title">Unit Siap Dibooking</h2>
                    <p class="section-lead">
                        Daftar unit yang diinput admin di halaman operasional. Unit berstatus maintenance
                        masih tampil, tapi belum bisa dipilih.
                    </p>
                </div>

                @if ($units->isEmpty())
                    <div class="panel p-10 text-center">
                        <span class="material-symbols-outlined text-4xl text-on-surface-subtle">videogame_asset</span>
                        <p class="mt-4 text-sm font-semibold text-on-surface">Belum ada unit yang terdaftar</p>
                        <p class="mt-1 text-xs text-on-surface-subtle">
                            Admin belum menginput unit di halaman "Kelola Stasiun &amp; Unit PS".
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                        @foreach ($units as $unit)
                            @php
                                $type = $unit->consoleType;
                                $rate = $type?->hourlyRate();
                                $isBookable = $unit->isBookable();
                            @endphp

                            <article
                                class="panel panel-hover flex flex-col gap-4 p-5 {{ $isBookable ? '' : 'opacity-70' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="font-headline text-lg font-bold tracking-tight text-on-surface">
                                            {{ $unit->station_code }}
                                        </div>
                                        <div class="mt-0.5 text-[11px] text-on-surface-subtle">
                                            {{ $type?->name ?? 'Tipe konsol belum ditentukan' }}
                                        </div>
                                    </div>

                                    <span
                                        class="flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 font-mono text-[11px] {{ $isBookable ? 'border-accent-cyan/40 text-accent-cyan' : 'border-surface-border text-on-surface-subtle' }}">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full {{ $isBookable ? 'bg-accent-cyan-bright' : 'bg-on-surface-subtle' }}"></span>
                                        {{ $isBookable ? 'Tersedia' : 'Maintenance' }}
                                    </span>
                                </div>

                                <div class="space-y-1.5 text-[11px] text-on-surface-subtle">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[14px]">tv</span>
                                        {{ $unit->display?->summary() ?: 'Monitor belum ditentukan' }}
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[14px]">event_seat</span>
                                        {{ $unit->seat_label ?: 'Booth reguler' }}
                                        @unless ($unit->is_private)
                                            &bull; bisa walk-in
                                        @endunless
                                    </div>
                                </div>

                                <div class="mt-auto flex items-end justify-between gap-3 border-t border-surface-border/80 pt-4">
                                    <div>
                                        <div class="font-mono text-[11px] text-on-surface-subtle">Mulai dari</div>
                                        <div class="font-headline text-base font-bold text-on-surface">
                                            {{ $rate ? $rupiah($rate->price).'/jam' : 'Hubungi kasir' }}
                                        </div>
                                    </div>

                                    @if ($isBookable)
                                        <a href="{{ route('reservasi') }}"
                                            class="btn-secondary !px-4 !py-2 text-[11px]">
                                            Booking
                                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                        </a>
                                    @else
                                        <span class="text-[11px] text-on-surface-subtle">Segera kembali</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($unitTotal > $units->count())
                        <p class="mt-6 text-center text-[11px] text-on-surface-subtle">
                            Menampilkan {{ $units->count() }} dari {{ $unitTotal }} unit.
                            <a href="{{ route('reservasi') }}" class="text-accent-cyan hover:underline">Lihat semua slot tersedia</a>
                        </p>
                    @endif
                @endif
            </div>
        </section>

        {{-- ========================= LOKASI & JAM ========================= --}}
        <section id="lokasi" class="mx-auto max-w-6xl scroll-mt-24 px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-14">

                {{-- Alamat --}}
                <div class="lg:col-span-6">
                    <span class="section-eyebrow">Arena &amp; Kunjungan</span>
                    <h2 class="section-title">Lokasi &amp; Jam Operasional</h2>
                    <p class="section-lead max-w-md">
                        Berada di pusat area Senopati, mudah diakses dengan area parkir khusus pelanggan.
                    </p>

                    <div class="mt-8 overflow-hidden rounded-2xl border border-surface-border bg-surface-card/60">
                        <div class="relative h-44 bg-surface-dim sm:h-52">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrIuZgmxmiH5E7oXFidCWy1JPrN9WXEe9_oUZaqXY_eUniMWEARe1GjXUiBPScH5UI-dmSRYBcVrjkf7TFUTd5PtuZjd4t7_8FXJhagah5LRwM9cX4RI6TwtHBYcbKRc83BK8GyFUhTC5ORE1_a8juK2cbt-8KPBb6anvYLl0SGPbljcaNC0Ov3VPQYf7A0gBtizwuGMX0uTA6MneWCq3QNkLnjHn4jPqavuk6n6XJHNXwrOmnPn0"
                                alt="Denah lokasi arena QARVEXA Senopati"
                                class="h-full w-full object-cover opacity-70">
                            <div class="absolute inset-0 bg-linear-to-t from-surface-dim/95 to-transparent"></div>
                            <div class="absolute inset-x-4 bottom-4 flex items-center justify-between gap-3">
                                <div class="text-[11px] font-mono uppercase tracking-wider text-accent-cyan">
                                    Senopati, Jakarta Selatan
                                </div>
                                <span
                                    class="rounded-full border border-surface-border bg-surface-raised/90 px-3 py-1 font-mono text-[11px] text-on-surface-subtle backdrop-blur-md">
                                    {{ $todayHours->is_closed ? 'Tutup hari ini' : $todayHours->timeRange().' WIB' }}
                                </span>
                            </div>
                        </div>

                        <div class="space-y-3.5 p-5 text-xs">
                            <div>
                                <div class="text-[11px] text-on-surface-subtle">Alamat</div>
                                <div class="mt-1 font-semibold text-on-surface">
                                    Jl. Boulevard Gaming District No. 88, Senopati
                                </div>
                                <div class="mt-0.5 text-on-surface-subtle">Kebayoran Baru, Jakarta Selatan 12190</div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="flex items-center gap-1.5 rounded-full border border-surface-border bg-surface px-3 py-1 text-on-surface-subtle">
                                    <span class="material-symbols-outlined text-[13px] text-accent-cyan">local_parking</span>
                                    Parkir khusus pelanggan
                                </span>
                                <span class="flex items-center gap-1.5 rounded-full border border-surface-border bg-surface px-3 py-1 text-on-surface-subtle">
                                    <span class="material-symbols-outlined text-[13px] text-accent-cyan">directions_subway</span>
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

                    <div class="panel mt-8 divide-y divide-surface-border/80 overflow-hidden">
                        @foreach ($operatingHours as $hours)
                            @php $isToday = $hours->day_of_week === now()->dayOfWeek; @endphp

                            <div
                                class="flex items-center justify-between gap-4 p-4 {{ $isToday ? 'bg-surface-card-subtle/60' : '' }}">
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="font-headline text-sm font-semibold {{ $isToday ? 'text-accent-cyan' : 'text-on-surface' }}">
                                        {{ $hours->dayName() }}
                                    </span>

                                    @if ($isToday)
                                        <span
                                            class="rounded-full border border-accent-cyan/40 px-2 py-0.5 font-mono text-[10px] text-accent-cyan">
                                            Hari ini
                                        </span>
                                    @endif

                                    @if ($hours->note)
                                        <span class="hidden text-[11px] text-on-surface-subtle sm:inline">
                                            {{ $hours->note }}
                                        </span>
                                    @endif
                                </div>

                                <span
                                    class="shrink-0 font-mono text-sm {{ $hours->is_closed ? 'text-on-surface-subtle' : ($isToday ? 'text-accent-cyan' : 'text-on-surface-muted') }}">
                                    {{ $hours->is_closed ? 'Tutup' : $hours->timeRange().' WIB' }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <a href="#unit" class="btn-secondary mt-6 w-full sm:w-auto">
                        Lihat Semua Slot Tersedia
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ========================= CTA ========================= --}}
        <section
            id="reservasi"
            class="scroll-mt-24 border-t border-surface-border/80 bg-linear-to-b from-surface-raised to-surface py-16">
            <div class="mx-auto max-w-2xl space-y-4 px-4 text-center sm:py-20">
                <span class="section-eyebrow">Reservasi Online</span>
                <h2 class="section-title mt-3!">Siap Bermain Hari Ini?</h2>
                <p class="text-xs leading-relaxed text-on-surface-muted sm:text-sm">
                    Kunci unit PlayStation favoritmu sekarang. Datang tepat waktu tanpa khawatir
                    kehabisan station.
                </p>
                <p class="font-mono text-[11px] text-on-surface-subtle">
                    @if ($todayHours->is_closed)
                        Hari ini arena tutup &bull; buka lagi {{ $nextOpening['day'] ?? 'jadwal berikutnya' }}
                    @else
                        Jam hari ini {{ $todayHours->timeRange() }} WIB &bull; {{ $readyUnits }} unit tersedia
                    @endif
                </p>
                <div class="pt-3">
                    <a href="#unit" class="btn-primary">
                        Mulai Reservasi Sekarang
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- ========================= FOOTER ========================= --}}
    <footer class="border-t border-surface-border/80 bg-surface-dim text-xs text-on-surface-muted">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">

            <div
                class="flex flex-col items-start justify-between gap-6 border-b border-surface-border/80 pb-8 md:flex-row md:items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/QARVEXA-logo.png') }}"
                        alt="QARVEXA Logo"
                        class="h-16 w-auto rounded-md object-contain">
                    <span class="font-headline text-sm font-semibold uppercase tracking-[0.18em] text-on-surface">
                        QARVEXA
                    </span>
                    <span class="ml-2 hidden text-[11px] sm:inline">Sistem Rental PlayStation Modern</span>
                </div>

                <nav class="flex flex-wrap items-center gap-6">
                    <a href="{{ route('home') }}" class="transition-colors hover:text-accent-cyan">Beranda</a>
                    <a href="#fasilitas" class="transition-colors hover:text-accent-cyan">Fasilitas</a>
                    <a href="#unit" class="transition-colors hover:text-accent-cyan">Unit</a>
                    <a href="#cara-kerja" class="transition-colors hover:text-accent-cyan">Cara Bermain</a>
                    <a href="#lokasi" class="transition-colors hover:text-accent-cyan">Lokasi</a>
                    <a href="{{ route('reservasi') }}" class="transition-colors hover:text-accent-cyan">Reservasi</a>
                </nav>
            </div>

            <div
                class="flex flex-col items-center justify-between gap-4 pt-6 text-[11px] sm:flex-row">
                <p>&copy; {{ date('Y') }} QARVEXA. Seluruh hak cipta dilindungi.</p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <span>Senopati, Jakarta Selatan</span>
                    <span aria-hidden="true">&bull;</span>
                    <span>{{ $todayHours->is_closed ? 'Tutup hari ini' : $todayHours->timeRange().' WIB' }}</span>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>