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
    /* Penugasan arena / lokasi terminal. */
    $branches = [
        'senopati-main' => __('Cabang Senopati (Main Arena Lounge)'),
        'kemang-esports' => __('Cabang Kemang (VIP Esports & Racing)'),
        'gading-serpong' => __('Cabang Gading Serpong'),
        'bandung-dago' => __('Cabang Bandung Dago'),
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
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap">

    @vite(['resources/css/admin-login.css', 'resources/js/admin-login.js'])
</head>

<body>
<div class="auth-shell">

    {{-- Header ringkas selaras navbar publik --}}
    <header class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl border border-surface-border bg-surface-raised p-1">
                <img src="{{ asset('images/QARVEXA-logo.png') }}"
                    alt="{{ __('Logo QARVEXA') }}"
                    width="40"
                    height="40"
                    class="h-full w-full rounded-lg object-contain">
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-base font-extrabold tracking-tight text-on-surface uppercase leading-none">
                    QARVEXA
                </span>
                <span class="mt-1 font-mono text-[10px] tracking-[0.14em] text-accent-cyan uppercase">
                    Arena Hub
                </span>
            </div>
        </a>

        <nav class="flex items-center gap-2" aria-label="{{ __('Tautan halaman publik') }}">
            <a href="{{ route('home') }}"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border border-surface-border bg-surface-raised px-4 py-2 text-xs font-semibold text-on-surface transition-colors hover:border-accent-cyan hover:bg-surface-card-subtle/60">
                <span class="material-symbols-outlined text-[16px] text-accent-cyan" aria-hidden="true">arrow_back</span>
                <span>{{ __('Beranda Publik') }}</span>
            </a>
            <a href="{{ route('reservasi') }}"
                class="hidden min-h-[44px] items-center gap-1.5 rounded-full border border-surface-border bg-surface-raised px-4 py-2 text-xs font-semibold text-on-surface-muted transition-colors hover:border-accent-cyan hover:text-on-surface sm:inline-flex">
                <span>{{ __('Reservasi') }}</span>
            </a>
        </nav>
    </header>

    {{-- Kartu utama otentikasi --}}
    <main class="flex flex-1 items-center py-2">
        <div class="auth-card">
            <div class="grid grid-cols-1 items-stretch lg:grid-cols-12">

                {{-- ===================== KOLOM KIRI: KONTEKS PORTAL ===================== --}}
                <section class="auth-card__brand" aria-label="{{ __('Informasi Portal Operator') }}">
                    <div class="space-y-4">
                        <span class="font-mono text-[11px] font-semibold tracking-[0.14em] text-accent-cyan uppercase">
                            {{ __('Portal Operator') }}
                        </span>

                        <h2 class="font-headline text-2xl font-extrabold tracking-tight text-on-surface sm:text-[28px] sm:leading-tight">
                            {{ __('QARVEXA Arena Hub') }}
                        </h2>

                        <p class="text-sm leading-relaxed text-on-surface-muted">
                            {{ __('Masuk untuk mengelola ketersediaan unit PlayStation, jadwal operasional cabang, tarif sewa, serta rekap transaksi harian.') }}
                        </p>
                    </div>

                    <div class="my-8 space-y-3 border-y border-surface-border py-6">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-surface-raised text-accent-cyan">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">sports_esports</span>
                            </span>
                            <div>
                                <div class="text-xs font-semibold text-on-surface">{{ __('Kelola Stasiun & Jam Buka') }}</div>
                                <div class="text-xs text-on-surface-subtle">{{ __('Atur status ready, maintenance, dan jadwal mingguan') }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-surface-raised text-accent-cyan">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">timer</span>
                            </span>
                            <div>
                                <div class="text-xs font-semibold text-on-surface">{{ __('Billing & Paket Rental') }}</div>
                                <div class="text-xs text-on-surface-subtle">{{ __('Kelola tarif per jam dan paket durasi tiap konsol') }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-surface-raised text-accent-cyan">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">query_stats</span>
                            </span>
                            <div>
                                <div class="text-xs font-semibold text-on-surface">{{ __('Laporan & Rekap Kas') }}</div>
                                <div class="text-xs text-on-surface-subtle">{{ __('Pantau pendapatan harian dan performa unit') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 text-xs text-on-surface-subtle">
                        <span>{{ __('Akses khusus administrator arena') }}</span>
                        <span class="font-mono font-medium text-on-surface">{{ __('Shift Aktif: Harian') }}</span>
                    </div>
                </section>

                {{-- ===================== KOLOM KANAN: FORM LOGIN ===================== --}}
                <section class="auth-card__form" aria-label="{{ __('Formulir Masuk Admin') }}">
                    <div>
                        <div class="mb-6">
                            <h1 class="font-headline text-2xl font-extrabold tracking-tight text-on-surface sm:text-[28px]">
                                {{ __('Masuk ke Dashboard Admin') }}
                            </h1>
                            <p class="mt-1.5 text-sm text-on-surface-muted">
                                {{ __('Gunakan email dan kata sandi operator terdaftar untuk membuka konsol.') }}
                            </p>
                        </div>

                        <form class="space-y-5" id="adminLoginForm" action="{{ route('admin.login') }}" method="POST"
                            data-verifying-label="{{ __('Memverifikasi akses...') }}">
                            @csrf

                            <input type="hidden" name="role" value="super-admin">

                            @if ($errors->any())
                                <div class="alert-error" role="alert">
                                    <span class="material-symbols-outlined shrink-0 text-[18px]" aria-hidden="true">error</span>
                                    <p class="font-medium">{{ $errors->first() }}</p>
                                </div>
                            @endif

                            {{-- Email operator --}}
                            <div class="field">
                                <label class="field__label" for="operatorId">
                                    <span>{{ __('Email Operator') }}</span>
                                </label>

                                <div class="relative">
                                    <input class="field__input"
                                        id="operatorId"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        placeholder="email@example.com"
                                        autocomplete="username"
                                        autofocus
                                        required
                                        @error('email') aria-invalid="true" @enderror>
                                    <div class="field__icon" aria-hidden="true">
                                        <span class="material-symbols-outlined text-[19px]">alternate_email</span>
                                    </div>
                                </div>

                                @error('email')
                                    <p class="field__error">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div class="field">
                                <label class="field__label" for="accessKey">
                                    <span>{{ __('Kata Sandi') }}</span>
                                </label>

                                <div class="relative">
                                    <input class="field__input"
                                        id="accessKey"
                                        name="password"
                                        type="password"
                                        placeholder="Masukkan kata sandi"
                                        autocomplete="current-password"
                                        required
                                        @error('password') aria-invalid="true" @enderror>
                                    <button class="absolute inset-y-0 right-1 flex min-w-[44px] items-center justify-center rounded-lg text-on-surface-subtle transition-colors hover:text-on-surface"
                                        id="togglePasswordBtn"
                                        type="button"
                                        aria-label="{{ __('Tampilkan atau sembunyikan password') }}">
                                        <span class="material-symbols-outlined text-[19px]" id="eyeIcon" aria-hidden="true">visibility</span>
                                    </button>
                                </div>

                                @error('password')
                                    <p class="field__error">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Lokasi terminal --}}
                            <div class="field">
                                <label class="field__label" for="branchSelect">
                                    <span>{{ __('Lokasi Cabang Arena') }}</span>
                                </label>

                                <div class="relative">
                                    <select class="field__input appearance-none" id="branchSelect" name="branch">
                                        @foreach ($branches as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <div class="field__icon" aria-hidden="true">
                                        <span class="material-symbols-outlined text-[20px]">expand_more</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Ingat sesi --}}
                            <div class="pt-1">
                                <label class="inline-flex min-h-[44px] items-center gap-2.5 text-xs text-on-surface-muted select-none">
                                    <input class="h-4 w-4 rounded border-control-border accent-accent-cyan"
                                        type="checkbox"
                                        name="remember"
                                        value="1"
                                        @checked(old('remember'))>
                                    <span>{{ __('Ingat sesi login di perangkat ini') }}</span>
                                </label>
                            </div>

                            {{-- Tombol masuk --}}
                            <div class="pt-1">
                                <button class="btn-primary" id="submitAuthBtn" type="submit">
                                    <span class="material-symbols-outlined text-[19px]" aria-hidden="true">login</span>
                                    <span id="submitAuthLabel">{{ __('Masuk ke Dashboard') }}</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Akses cepat untuk akun seed demo --}}
                    <div class="mt-6 rounded-2xl border border-surface-border bg-surface p-4">
                        <div class="mb-2.5 flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-on-surface">
                                {{ __('Pengujian Lokal (Seed Account)') }}
                            </span>
                            <span class="font-mono text-[11px] text-on-surface-subtle">
                                {{ __('1-klik isi form') }}
                            </span>
                        </div>

                        <button class="preset-chip" type="button"
                            data-preset
                            data-preset-email="{{ $demoAccount['email'] }}"
                            data-preset-password="{{ $demoAccount['password'] }}"
                            data-preset-role="super-admin">
                            <span class="font-mono text-xs text-accent-cyan">{{ $demoAccount['email'] }}</span>
                            <span class="text-xs text-on-surface-subtle">{{ $demoAccount['label'] }}</span>
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="flex flex-col items-center justify-between gap-2 pt-6 text-xs text-on-surface-subtle sm:flex-row">
        <span>&copy; {{ date('Y') }} QARVEXA Arena Hub</span>
        <a href="{{ route('home') }}" class="font-medium text-accent-cyan transition-colors hover:text-on-surface">
            {{ __('Lihat Halaman Pelanggan') }}
        </a>
    </footer>
</div>
</body>
</html>
