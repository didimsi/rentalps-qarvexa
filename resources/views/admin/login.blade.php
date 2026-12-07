{{--
    ============================================================================
    HALAMAN LOGIN ADMIN / OPERATOR — QARVEXA ARENA HUB
    ----------------------------------------------------------------------------
    - Formulir benar-benar bekerja: POST ke route "admin.login" (AuthController).
    - Seluruh gaya berada di resources/css/admin-login.css
    - Seluruh interaksi berada di resources/js/admin-login.js
    ============================================================================
--}}

@php
    /* Gambar mascot 3D pada kartu kiri. */
    $mascot = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCOJipFhcyZIXJ9sIGB4CG1zeaV9us3AqqDubFUhlKhiL6YWBkSdTpwtdNtCBS0lVrFM322ZlGLcvmzEdFtEk9bbcVdDll7LvKqQVeW0u7X2BhIwaZM4U5Hw8Q3lRCHGEnUpu-AeOM1H7GfszLu-XXts9RfezMJ7_w24A-XR1RIjzE-Iffye2Zg7dcYehAPZcLyAyHNW-pMyKByGb756REe2ZSY2P-QQM-vkXCFihqi6DLn2ir8of4';

    /* Level clearance akun yang boleh masuk ke halaman ini. */
    $clearance = [
        'label' => __('Super Admin • Root Terminal'),
        'note' => __('Akun tunggal Berlisensi • 1 Operator'),
        'level' => __('Lv. 05'),
    ];

    /* Penugasan arena / lokasi terminal. */
    $branches = [
        'senopati-main' => __('Cabang Senopati • Main Arena Lounge (Floor 1-2)'),
        'kemang-esports' => __('Cabang Kemang • VIP Esports & Racing Rigs'),
        'gading-serpong' => __('Cabang Gading Serpong • Mega Arena Dome'),
        'bandung-dago' => __('Cabang Bandung Dago • Co-Play Studios'),
    ];

    /* Ringkasan telemetry di kolom kiri. */
    $telemetry = [
        ['value' => '99.98%', 'label' => __('Uptime Grid'), 'tone' => 'text-primary'],
        ['value' => '12 ms', 'label' => __('Arena Latency'), 'tone' => 'text-secondary'],
        ['value' => 'PS5 Pro', 'label' => __('Firmware Sync'), 'tone' => 'text-on-surface'],
    ];

    /* Strip perangkat keras aktif di bawah kartu. */
    $peripherals = [
        ['icon' => 'power', 'tone' => 'text-secondary', 'label' => __('Smart PDU'), 'value' => __('Normal')],
        ['icon' => 'print', 'tone' => 'text-secondary', 'label' => __('Thermal Receipt'), 'value' => __('Ready')],
        ['icon' => 'router', 'tone' => 'text-primary', 'label' => __('VLAN Segment'), 'value' => '192.168.10.x'],
    ];

    /* Akun hasil DatabaseSeeder untuk pengujian cepat di lingkungan lokal. */
    $demoAccount = [
        'label' => __('Akun Seed Demo'),
        'email' => 'test@example.com',
        'password' => 'password',
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ $adminLocale ?? 'id' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Login Admin') }} • QARVEXA Arena Hub</title>

    <link rel="icon" href="/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap">

    @vite(['resources/css/admin-login.css', 'resources/js/admin-login.js'])
</head>

<body>
<main class="relative flex min-h-screen flex-col gap-space-md px-gutter-sm py-space-lg md:px-margin-desktop md:py-space-2xl">

    {{-- Lapisan latar: cincin orbit konstelasi --}}
    <div class="orbital-rings">
        <svg class="h-full w-full text-secondary/30" fill="none" viewBox="0 0 720 720" aria-hidden="true">
            <circle cx="360" cy="360" r="320" stroke="currentColor" stroke-width="1" stroke-dasharray="6 8" opacity="0.6"></circle>
            <circle cx="360" cy="360" r="230" stroke="currentColor" stroke-width="1.5" opacity="0.4"></circle>
            <circle cx="360" cy="360" r="140" stroke="currentColor" stroke-width="1" stroke-dasharray="4 6" opacity="0.8"></circle>
            <path d="M360 80 L363 95 L378 98 L363 101 L360 116 L357 101 L342 98 L357 95 Z" fill="#ffb59a" opacity="0.8"></path>
            <path d="M600 240 L602 250 L612 252 L602 254 L600 264 L598 254 L588 252 L598 250 Z" fill="#7bd0ff" opacity="0.9"></path>
            <path d="M120 460 L122 470 L132 472 L122 474 L120 484 L118 474 L108 472 L118 470 Z" fill="#7bd0ff" opacity="0.7"></path>
            <path d="M520 540 L522 552 L534 554 L522 556 L520 568 L518 556 L506 554 L518 552 Z" fill="#ff6b2c" opacity="0.75"></path>
        </svg>
    </div>

    {{-- Kartu utama --}}
    <div class="auth-card">
        <div class="grid grid-cols-1 items-stretch lg:grid-cols-12">

            {{-- ===================== KOLOM KIRI: IDENTITAS ARENA ===================== --}}
            <div class="auth-card__brand">
                <div class="glow-blob -left-16 -top-16 h-64 w-64 bg-primary-container/20"></div>
                <div class="glow-blob bottom-0 right-0 h-72 w-72 bg-secondary-container/15"></div>

                <div class="relative z-10 space-y-space-md">
                    <div class="status-pill">
                        <span class="h-2 w-2 animate-ping rounded-full bg-secondary"></span>
                        <span>{{ __('Gateway Online • Node #09') }}</span>
                    </div>

                    <div>
                        <h2 class="font-headline-md text-headline-md font-extrabold tracking-tight text-on-surface">
                            QARVEXA Arena Hub
                        </h2>
                        <p class="mt-space-xs font-body-md text-body-md text-on-surface-variant">
                            {{ __('Portal otentikasi sentral staff & administrator operasional PlayStation 5 & Simulator Rig rental network.') }}
                        </p>
                    </div>
                </div>

                {{-- Panggung mascot --}}
                <div class="relative my-space-lg flex flex-col items-center justify-center">
                    <div class="relative flex h-56 w-56 items-center justify-center md:h-64 md:w-64">
                        <div class="absolute inset-0 rounded-full bg-gradient-to-tr from-surface-container-highest/60 via-secondary-container/20 to-primary-container/30 blur-md"></div>
                        <div class="absolute inset-2 rounded-full bg-surface-container-low/80 backdrop-blur-md"></div>
                        <div class="animate-orbit absolute inset-4 rounded-full border-2 border-dashed border-secondary/20"></div>

                        <div class="relative z-10 h-44 w-44 overflow-hidden rounded-full shadow-[0_12px_32px_rgba(0,0,0,0.45)] md:h-52 md:w-52">
                            <img class="h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                                src="{{ $mascot }}"
                                alt="{{ __('Mascot robot kucing futuristik bergaya vinil 3D dengan headset VR neon') }}"
                                width="208"
                                height="208">
                        </div>
                    </div>

                    <div class="absolute -bottom-2 z-20 flex items-center gap-space-xs rounded-full bg-surface-container-highest/90 px-space-md py-1.5 shadow-lg backdrop-blur-md">
                        <span class="material-symbols-outlined text-primary-container text-[18px]"
                            style="font-variation-settings: 'FILL' 1;">sports_esports</span>
                        <span class="font-label-md text-label-md font-bold text-on-surface">{{ __('42/48 Unit Aktif') }}</span>
                        <span class="rounded-full bg-surface-container px-1.5 py-0.5 font-label-tag text-label-tag uppercase text-secondary">
                            {{ __('Senopati') }}
                        </span>
                    </div>
                </div>

                {{-- Ringkasan telemetry --}}
                <div class="relative z-10 grid grid-cols-3 gap-space-sm pt-space-md">
                    @foreach ($telemetry as $stat)
                        <div class="telemetry-tile">
                            <div class="font-headline-sm text-headline-sm font-bold {{ $stat['tone'] }}">
                                {{ $stat['value'] }}
                            </div>
                            <div class="mt-0.5 font-label-tag text-label-tag uppercase text-on-surface-variant">
                                {{ $stat['label'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ===================== KOLOM KANAN: FORM LOGIN ===================== --}}
            <div class="auth-card__form">
                <div>
                    {{-- Kepala terminal --}}
                    <div class="flex flex-col justify-between gap-space-md pb-space-lg sm:flex-row sm:items-center">
                        <div>
                            <span class="font-label-tag text-label-tag font-extrabold uppercase tracking-wider text-secondary">
                                {{ __('Access Authorization') }}
                            </span>
                            <h1 class="mt-0.5 font-headline-md text-headline-md font-extrabold text-on-surface">
                                {{ __('Masuk Terminal Ops') }}
                            </h1>
                        </div>

                        <div class="flex items-center gap-space-xs self-start rounded-full bg-surface-container-high px-space-md py-1.5 font-label-md text-label-md text-on-surface-variant sm:self-auto">
                            <span class="material-symbols-outlined text-primary text-[16px]">schedule</span>
                            <span>{{ __('Shift Aktif:') }} <strong class="text-on-surface">{{ __('Malam (18:00 - 02:00)') }}</strong></span>
                        </div>
                    </div>

                    {{-- Level clearance: hanya ada satu akun super admin --}}
                    <div class="mb-space-lg space-y-space-xs">
                        <span class="block font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">
                            {{ __('Level Clearance') }}
                        </span>

                        <div class="clearance-card">
                            <span class="material-symbols-outlined text-secondary text-[20px]">shield_lock</span>

                            <div class="min-w-0 flex-1">
                                <div class="truncate font-label-lg text-label-lg text-on-surface">
                                    {{ $clearance['label'] }}
                                </div>
                                <div class="font-label-tag text-label-tag uppercase tracking-wider text-on-surface-variant">
                                    {{ $clearance['note'] }}
                                </div>
                            </div>

                            <span class="clearance-level">{{ $clearance['level'] }}</span>
                        </div>

                        <p class="font-label-tag text-label-tag uppercase tracking-wider text-on-surface-variant">
                            {{ __('Formulir ini hanya untuk super admin QARVEXA') }}
                        </p>
                    </div>

                    {{-- Formulir --}}
                    <form class="space-y-space-md" id="adminLoginForm" action="{{ route('admin.login') }}" method="POST"
                        data-verifying-label="{{ __('Memverifikasi akses ke Node Arena...') }}">
                        @csrf

                        {{-- Role & lokasi ikut terkirim sebagai konteks tampilan. --}}
                        <input type="hidden" name="role" value="super-admin">

                        @if ($errors->any())
                            <div class="alert-error" role="alert">
                                <span class="material-symbols-outlined text-[18px]">error</span>
                                <p class="font-body-sm text-body-sm">{{ $errors->first() }}</p>
                            </div>
                        @endif

                        {{-- Email operator --}}
                        <div class="field">
                            <div class="flex items-center justify-between">
                                <label class="field__label" for="operatorId">
                                    <span class="material-symbols-outlined text-secondary text-[16px]">badge</span>
                                    {{ __('Email Operator') }}
                                </label>
                                <span class="field__hint">{{ __('Wajib') }}</span>
                            </div>

                            <div class="relative">
                                <input class="field__input"
                                    id="operatorId"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    placeholder="nama.operator@QARVEXA.id"
                                    autocomplete="username"
                                    autofocus
                                    required
                                    @error('email') aria-invalid="true" @enderror>
                                <div class="field__icon">
                                    <span class="material-symbols-outlined text-[20px]">alternate_email</span>
                                </div>
                            </div>

                            @error('email')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="field">
                            <div class="flex items-center justify-between">
                                <label class="field__label" for="accessKey">
                                    <span class="material-symbols-outlined text-secondary text-[16px]">vpn_key</span>
                                    {{ __('Kunci Akses (Password)') }}
                                </label>
                                <a class="font-label-md text-label-md text-primary-container transition-colors hover:text-primary" href="#">
                                    {{ __('Lupa sandi?') }}
                                </a>
                            </div>

                            <div class="relative">
                                <input class="field__input"
                                    id="accessKey"
                                    name="password"
                                    type="password"
                                    placeholder="••••••••••••"
                                    autocomplete="current-password"
                                    required
                                    @error('password') aria-invalid="true" @enderror>
                                <button class="absolute right-4 top-1/2 flex -translate-y-1/2 items-center p-1 text-on-surface-variant transition-colors hover:text-on-surface"
                                    id="togglePasswordBtn"
                                    type="button"
                                    aria-label="{{ __('Tampilkan atau sembunyikan password') }}">
                                    <span class="material-symbols-outlined text-[20px]" id="eyeIcon">visibility</span>
                                </button>
                            </div>

                            @error('password')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Lokasi terminal --}}
                        <div class="field">
                            <label class="field__label" for="branchSelect">
                                <span class="material-symbols-outlined text-secondary text-[16px]">hub</span>
                                {{ __('Penugasan Arena & Lokasi Terminal') }}
                            </label>

                            <div class="relative">
                                <select class="field__input cursor-pointer appearance-none" id="branchSelect" name="branch">
                                    @foreach ($branches as $value => $label)
                                        <option class="bg-surface-container" value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field__icon">
                                    <span class="material-symbols-outlined text-[20px]">expand_more</span>
                                </div>
                            </div>
                        </div>

                        {{-- Opsi tambahan --}}
                        <div class="flex flex-col items-start justify-between gap-space-sm pt-space-xs sm:flex-row sm:items-center">
                            <label class="group flex cursor-pointer select-none items-center gap-space-xs">
                                <input class="h-4 w-4 cursor-pointer rounded border-0 bg-surface-container-highest accent-primary-container"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))>
                                <span class="font-body-sm text-body-sm text-on-surface-variant transition-colors group-hover:text-on-surface">
                                    {{ __('Ingat stasiun kerja ini di LAN Arena') }}
                                </span>
                            </label>

                            <div class="flex items-center gap-1.5 font-label-tag text-label-tag uppercase text-secondary">
                                <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                                {{ __('NFC Reader Siap') }}
                            </div>
                        </div>

                        {{-- Tombol masuk --}}
                        <div class="pt-space-sm">
                            <button class="btn-primary" id="submitAuthBtn" type="submit">
                                <span class="material-symbols-outlined text-[20px]">login</span>
                                <span id="submitAuthLabel">{{ __('Masuk ke Super Admin Terminal') }}</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Akses cepat untuk akun seed demo --}}
                <div class="mt-space-lg space-y-space-xs rounded-card bg-surface-container-highest/40 p-space-md pt-space-md">
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1 font-label-tag text-label-tag uppercase text-on-surface-variant">
                            <span class="material-symbols-outlined text-primary text-[14px]">bolt</span>
                            {{ __('Akses cepat akun seed lokal') }}
                        </span>
                        <span class="font-label-tag text-label-tag uppercase text-secondary">{{ __('1-Klik Isi Form') }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-space-xs pt-1">
                        <button class="preset-chip" type="button"
                            data-preset
                            data-preset-email="{{ $demoAccount['email'] }}"
                            data-preset-password="{{ $demoAccount['password'] }}"
                            data-preset-role="super-admin">
                            <span class="h-2 w-2 rounded-full bg-tertiary"></span>
                            <span>{{ $demoAccount['label'] }} — {{ $demoAccount['email'] }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Strip perangkat keras aktif --}}
    <div class="relative z-10 flex w-full flex-wrap items-center justify-between gap-space-md rounded-full bg-surface-container-low/70 px-space-lg py-space-sm shadow-md backdrop-blur-md">
        <div class="flex flex-wrap items-center gap-space-lg">
            @foreach ($peripherals as $device)
                <div class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
                    <span class="material-symbols-outlined {{ $device['tone'] }} text-[16px]">{{ $device['icon'] }}</span>
                    <span>{{ $device['label'] }}: <strong class="text-on-surface">{{ $device['value'] }}</strong></span>
                </div>
            @endforeach
        </div>

        <div class="flex items-center gap-space-xs font-label-tag text-label-tag uppercase text-secondary">
            <span class="material-symbols-outlined text-[16px]">verified</span>
            <span>{{ __('Verified QARVEXA Node #SEN-01') }}</span>
        </div>
    </div>
</main>

<footer class="relative z-10 flex w-full flex-col items-center justify-between gap-space-md px-gutter-sm py-space-lg font-label-md text-label-md text-on-surface-variant md:px-margin-desktop">
    <div class="flex items-center gap-space-sm">
        <span class="flex items-center gap-space-xs">
            <span class="h-2 w-2 animate-pulse rounded-full bg-secondary"></span>
            QARVEXA Core v2.4.0
        </span>
        <span class="opacity-40">&bull;</span>
        <span>{{ __('Arena & Hardware Ops') }}</span>
    </div>

    <div class="flex items-center gap-space-lg">
        <a class="transition-colors hover:text-on-surface" href="#">{{ __('Security Policy') }}</a>
        <a class="transition-colors hover:text-on-surface" href="#">{{ __('Support Desk') }}</a>
        <a class="transition-colors hover:text-on-surface" href="#">{{ __('System Status') }}</a>
    </div>
</footer>
</body>
</html>
