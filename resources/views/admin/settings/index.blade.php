{{--
    ============================================================================
    PENGATURAN SISTEM
    ----------------------------------------------------------------------------
    Preferensi global area admin: bahasa, tema, zona waktu, identitas arena,
    batas idle, dan penggantian password operator.
    ============================================================================
--}}

<!DOCTYPE html>
<html lang="{{ $adminLocale ?? 'id' }}" class="{{ $themeClass ?? 'theme-light theme-sky' }}">
<head>
    @include('admin.partials.head', ['pageTitle' => __('Pengaturan Sistem')])

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap">
</head>

<body class="selection:bg-primary-container selection:text-on-primary-container">

@include('admin.partials.sidebar')

<div class="main-shell">
    @include('admin.partials.topbar', ['pageTitle' => __('Pengaturan Sistem')])

    <main class="page">
        {{-- ============ HEADER ============ --}}
        <section class="page-header">
            <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-space-xs text-[11px] tracking-wide text-outline">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    <span>{{ __('Preferensi global area admin') }}</span>
                    <span class="text-outline/50">&bull;</span>
                    <span class="text-on-surface-variant">{{ $node['branch'] }}</span>
                </div>

                <div class="flex flex-wrap items-baseline gap-x-space-md gap-y-1">
                    <h1 class="page-header__title">{{ __('Pengaturan Sistem') }}</h1>
                    <span class="text-body-sm text-body-sm text-outline">
                        {{ __('Berlaku untuk semua operator') }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm">
                <a class="btn btn--lg btn--ghost" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined text-lg">dashboard</span>
                    <span>{{ __('Kembali ke Dashboard') }}</span>
                </a>
            </div>
        </section>

        {{-- Flash --}}
        @if (session('status'))
            <div class="flash flash--success" role="status">
                <span class="material-symbols-outlined text-lg">check_circle</span>
                <span class="text-body-sm text-body-sm">{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="flash border-error/40 bg-error/5 text-error" role="alert">
                <span class="material-symbols-outlined text-lg">error</span>
                <div class="flex flex-col gap-0.5">
                    <span class="text-label-md text-label-md font-medium">{{ __('Periksa kembali isian pengaturan.') }}</span>
                    <span class="text-body-sm text-body-sm">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-space-md xl:grid-cols-12">
            {{-- ============ PREFERENSI TAMPILAN & IDENTITAS ============ --}}
            <section class="panel xl:col-span-8">
                <form method="POST" action="{{ route('admin.settings.update') }}" class="flex flex-col gap-space-lg">
                    @csrf
                    @method('PUT')

                    <div class="panel__head !mb-0">
                        <div class="panel__headline">
                            <div class="panel__icon">
                                <span class="material-symbols-outlined text-xl">tune</span>
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="panel__title">{{ __('Preferensi Tampilan') }}</h2>
                                <span class="panel__subtitle">{{ __('Bahasa, tema, dan format waktu') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                        <div class="field">
                            <label class="field__label" for="locale">{{ __('Bahasa') }}</label>
                            <select class="input" id="locale" name="locale" required>
                                @foreach ($locales as $value => $label)
                                    <option value="{{ $value }}" @selected(old('locale', $settings['locale'] ?? 'id') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('locale')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="theme">{{ __('Tema Tampilan') }}</label>
                            <select class="input" id="theme" name="theme" required data-theme-select>
                                @foreach ($themes as $value => $label)
                                    <option value="{{ $value }}" @selected(old('theme', $settings['theme'] ?? 'sky') === $value)>
                                        {{ __($label) }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="field__hint">{{ __('Pratinjau langsung. Simpan untuk menerapkan permanen.') }}</span>
                            @error('theme')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="timezone">{{ __('Zona Waktu') }}</label>
                            <select class="input" id="timezone" name="timezone" required>
                                @foreach ($timezones as $value => $label)
                                    <option value="{{ $value }}" @selected(old('timezone', $settings['timezone'] ?? 'Asia/Jakarta') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('timezone')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="time_format">{{ __('Format Jam') }}</label>
                            <select class="input" id="time_format" name="time_format" required>
                                @foreach ($timeFormats as $value => $label)
                                    <option value="{{ $value }}" @selected(old('time_format', $settings['time_format'] ?? '24') === $value)>
                                        {{ __($label) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('time_format')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="panel__head !mb-0">
                        <div class="panel__headline">
                            <div class="panel__icon">
                                <span class="material-symbols-outlined text-xl">apartment</span>
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="panel__title">{{ __('Identitas Arena') }}</h2>
                                <span class="panel__subtitle">{{ __('Tampil di sidebar, topbar, dan laporan') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                        <div class="field">
                            <label class="field__label" for="branch_name">{{ __('Nama Cabang') }}</label>
                            <input class="input" type="text" id="branch_name" name="branch_name"
                                value="{{ old('branch_name', $settings['branch_name'] ?? '') }}"
                                maxlength="100" required @error('branch_name') aria-invalid="true" @enderror>
                            @error('branch_name')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="node_id">{{ __('Node ID') }}</label>
                            <input class="input font-mono" type="text" id="node_id" name="node_id"
                                value="{{ old('node_id', $settings['node_id'] ?? '') }}"
                                maxlength="50" required @error('node_id') aria-invalid="true" @enderror>
                            @error('node_id')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="cluster">{{ __('Cluster') }}</label>
                            <input class="input" type="text" id="cluster" name="cluster"
                                value="{{ old('cluster', $settings['cluster'] ?? '') }}"
                                maxlength="100" @error('cluster') aria-invalid="true" @enderror>
                            @error('cluster')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="address">{{ __('Alamat') }}</label>
                            <input class="input" type="text" id="address" name="address"
                                value="{{ old('address', $settings['address'] ?? '') }}"
                                maxlength="200" @error('address') aria-invalid="true" @enderror>
                            @error('address')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field sm:col-span-2">
                            <label class="field__label" for="idle_timeout">{{ __('Batas Idle (menit)') }}</label>
                            <input class="input tabular-nums" type="number" id="idle_timeout" name="idle_timeout"
                                value="{{ old('idle_timeout', $settings['idle_timeout'] ?? '30') }}"
                                min="{{ $idleMin }}" max="{{ $idleMax }}" required
                                @error('idle_timeout') aria-invalid="true" @enderror>
                            <span class="field__hint">
                                {{ __('Operator otomatis keluar setelah :min–:max menit tanpa aktivitas.', ['min' => $idleMin, 'max' => $idleMax]) }}
                            </span>
                            @error('idle_timeout')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button class="btn btn--lg btn--primary" type="submit">
                            <span class="material-symbols-outlined text-lg">save</span>
                            <span>{{ __('Simpan Pengaturan') }}</span>
                        </button>
                    </div>
                </form>
            </section>

            {{-- ============ KEAMANAN / GANTI PASSWORD ============ --}}
            <section class="panel xl:col-span-4">
                <form method="POST" action="{{ route('admin.settings.password') }}" class="flex flex-col gap-space-md">
                    @csrf
                    @method('PUT')

                    <div class="panel__head !mb-0">
                        <div class="panel__headline">
                            <div class="panel__icon">
                                <span class="material-symbols-outlined text-xl">lock_reset</span>
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="panel__title">{{ __('Ganti Password') }}</h2>
                                <span class="panel__subtitle">{{ __('Keamanan akun operator') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field__label" for="current_password">{{ __('Password Saat Ini') }}</label>
                        <input class="input" type="password" id="current_password" name="current_password"
                            autocomplete="current-password" required
                            @error('current_password') aria-invalid="true" @enderror>
                        @error('current_password')
                            <p class="field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="password">{{ __('Password Baru') }}</label>
                        <input class="input" type="password" id="password" name="password"
                            autocomplete="new-password" required
                            @error('password') aria-invalid="true" @enderror>
                        <span class="field__hint">{{ __('Minimal 8 karakter.') }}</span>
                        @error('password')
                            <p class="field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="password_confirmation">{{ __('Konfirmasi Password Baru') }}</label>
                        <input class="input" type="password" id="password_confirmation" name="password_confirmation"
                            autocomplete="new-password" required>
                    </div>

                    <button class="btn btn--lg btn--primary btn--block" type="submit">
                        <span class="material-symbols-outlined text-lg">key</span>
                        <span>{{ __('Perbarui Password') }}</span>
                    </button>

                    <p class="text-body-sm text-body-sm text-outline">
                        {{ __('Setelah password diubah, sesi lain tetap aktif sampai keluar atau idle timeout.') }}
                    </p>
                </form>
            </section>
        </div>
    </main>
</div>

</body>
</html>
