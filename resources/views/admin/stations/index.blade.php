{{--
    ============================================================================
    KELOLA STASIUN & UNIT PS
    ----------------------------------------------------------------------------
    Satu-satunya tempat admin menambahkan unit konsol. Unit yang ditambah di
    sini otomatis muncul sebagai kartu di dashboard.
    ============================================================================
--}}

<!DOCTYPE html>
<html lang="{{ $adminLocale ?? 'id' }}" class="{{ $themeClass ?? 'theme-light theme-sky' }}">
<head>
    @include('admin.partials.head', ['pageTitle' => __('Kelola Stasiun & Unit PS')])

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap">
</head>

<body class="selection:bg-primary-container selection:text-on-primary-container">

@include('admin.partials.sidebar')

<div class="main-shell">
    @include('admin.partials.topbar', ['pageTitle' => __('Kelola Stasiun & Unit PS')])

    <main class="page">
        {{-- ============ HEADER ============ --}}
        <section class="page-header">
            <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-space-xs text-[11px] tracking-wide text-outline">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    <span>{{ __('Master data unit konsol') }}</span>
                    <span class="text-outline/50">&bull;</span>
                    <span class="text-on-surface-variant">{{ $node['branch'] }}</span>
                </div>

                <div class="flex flex-wrap items-baseline gap-x-space-md gap-y-1">
                    <h1 class="page-header__title">{{ __('Kelola Stasiun & Unit PS') }}</h1>
                    <span class="text-body-sm text-body-sm text-outline">
                        {{ __(':count unit terdaftar', ['count' => $summary['total']]) }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm">
                <a class="btn btn--lg btn--ghost" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined text-lg">dashboard</span>
                    <span>{{ __('Kembali ke Dashboard') }}</span>
                </a>

                <button class="btn btn--lg btn--primary" type="button" data-unit-form-open>
                    <span class="material-symbols-outlined text-lg">add_circle</span>
                    <span>{{ __('Tambah Unit PS') }}</span>
                </button>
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
                    <span class="text-label-md text-label-md font-medium">{{ __('Periksa kembali isian form unit.') }}</span>
                    <span class="text-body-sm text-body-sm">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        {{-- ============ RINGKASAN ============ --}}
        <section class="grid grid-cols-2 gap-space-md lg:grid-cols-4">
            @foreach ([
                ['label' => __('Total Unit'), 'value' => $summary['total'], 'icon' => 'inventory_2'],
                ['label' => __('Siap Dipakai'), 'value' => $summary['ready'], 'icon' => 'check_circle'],
                ['label' => __('Maintenance'), 'value' => $summary['maintenance'], 'icon' => 'build'],
                ['label' => __('Belum Ada Monitor'), 'value' => $summary['without_display'], 'icon' => 'tv_off'],
            ] as $card)
                <article class="stat-card">
                    <div class="flex items-start justify-between gap-space-sm">
                        <div class="flex flex-col">
                            <span class="stat-card__label">{{ $card['label'] }}</span>
                            <span class="stat-card__value">{{ $card['value'] }}</span>
                        </div>

                        <div class="stat-card__icon">
                            <span class="material-symbols-outlined text-xl">{{ $card['icon'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="grid grid-cols-1 gap-space-md xl:grid-cols-12">
            {{-- ============ DAFTAR UNIT ============ --}}
            <section class="panel xl:col-span-7">
                <div class="flex flex-col gap-space-md">
                    <div class="panel__head !mb-0">
                        <div class="panel__headline">
                            <div class="panel__icon">
                                <span class="material-symbols-outlined text-xl">grid_view</span>
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="panel__title">{{ __('Daftar Unit Konsol') }}</h2>
                                <span class="panel__subtitle">{{ __('Unit yang tampil di kartu dashboard') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Filter & pencarian --}}
                    <form method="GET" action="{{ route('admin.stations.index') }}" class="grid grid-cols-1 gap-space-sm sm:grid-cols-3">
                        <div class="field">
                            <label class="field__label" for="filter-search">{{ __('Cari unit') }}</label>
                            <input class="input" type="search" id="filter-search" name="search"
                                value="{{ $filters['search'] }}" placeholder="{{ __('PS5-01, Reguler A1, rak...') }}">
                        </div>

                        <div class="field">
                            <label class="field__label" for="filter-console">{{ __('Tipe konsol') }}</label>
                            <select class="input" id="filter-console" name="console_type">
                                <option value="">{{ __('Semua tipe') }}</option>
                                @foreach ($consoleTypes as $type)
                                    <option value="{{ $type->id }}" @selected($filters['console_type'] === $type->id)>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="field__label" for="filter-status">{{ __('Status') }}</label>
                            <select class="input" id="filter-status" name="status">
                                <option value="">{{ __('Semua status') }}</option>
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-space-xs sm:col-span-3">
                            <button class="btn btn--lg btn--ghost" type="submit">
                                <span class="material-symbols-outlined text-base">search</span>
                                <span>{{ __('Terapkan') }}</span>
                            </button>

                            @if ($filters['search'] !== '' || $filters['console_type'] || $filters['status'] !== '')
                                <a class="btn btn--lg btn--ghost" href="{{ route('admin.stations.index') }}">{{ __('Reset') }}</a>
                            @endif
                        </div>
                    </form>

                    {{-- Tabel unit --}}
                    @if ($units->isEmpty())
                        <div class="empty">
                            <div class="empty__icon">
                                <span class="material-symbols-outlined text-2xl">
                                    {{ $filters['search'] !== '' || $filters['console_type'] || $filters['status'] !== '' ? 'search_off' : 'sports_esports' }}
                                </span>
                            </div>

                            <span class="empty__title">
                                {{ $filters['search'] !== '' || $filters['console_type'] || $filters['status'] !== ''
                                    ? __('Tidak ada unit yang cocok')
                                    : __('Belum ada unit PS') }}
                            </span>

                            <p class="empty__text">
                                @if ($filters['search'] !== '' || $filters['console_type'] || $filters['status'] !== '')
                                    {{ __('Ubah kata kunci atau reset filter untuk melihat seluruh unit.') }}
                                @else
                                    {{ __('Tambahkan unit konsol pertama Anda. Unit yang ditambahkan di sini langsung muncul sebagai kartu di dashboard operasional.') }}
                                @endif
                            </p>

                            @if ($filters['search'] === '' && ! $filters['console_type'] && $filters['status'] === '')
                                <button class="btn btn--lg btn--primary mt-space-xs" type="button" data-unit-form-open>
                                    <span class="material-symbols-outlined text-lg">add_circle</span>
                                    <span>{{ __('Tambah Unit PS') }}</span>
                                </button>
                            @else
                                <a class="btn btn--lg btn--ghost mt-space-xs" href="{{ route('admin.stations.index') }}">
                                    {{ __('Reset Filter') }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('Kode Unit') }}</th>
                                        <th scope="col">{{ __('Tipe & Monitor') }}</th>
                                        <th scope="col">{{ __('Status') }}</th>
                                        <th scope="col">{{ __('Riwayat') }}</th>
                                        <th scope="col" class="text-right">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-transparent font-body-sm text-body-sm">
                                    @foreach ($units as $unit)
                                        @php
                                            /* JSON di-escape supaya aman ditaruh di atribut HTML
                                               (tanda kutip ganda & < > di-encode). */
                                            $unitJson = e(json_encode([
                                                'id' => $unit->id,
                                                'station_code' => $unit->station_code,
                                                'seat_label' => $unit->seat_label,
                                                'console_type_id' => $unit->console_type_id,
                                                'display_id' => $unit->display_id,
                                                'status' => $unit->status,
                                                'is_private' => $unit->is_private,
                                                'notes' => $unit->notes,
                                            ], JSON_THROW_ON_ERROR));
                                        @endphp

                                        <tr>
                                            <td>
                                                <div class="table__code">{{ $unit->station_code }}</div>
                                                <div class="table__meta">
                                                    {{ $unit->seat_label ?: __('Tanpa label kursi') }}
                                                    @unless ($unit->is_private)
                                                        &bull; {{ __('bisa walk-in') }}
                                                    @endunless
                                                </div>
                                            </td>

                                            <td>
                                                <div class="table__primary">{{ $unit->consoleType?->name ?? __('Tipe tidak dikenal') }}</div>
                                                <div class="table__secondary">
                                                    {{ $unit->display?->summary() ?: __('Monitor belum ditentukan') }}
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge {{ $unit->status === 'ready' ? 'badge--paid' : 'badge--neutral' }}">
                                                    {{ $statuses[$unit->status] ?? $unit->status }}
                                                </span>
                                            </td>

                                            <td>
                                                <div class="table__secondary tabular-nums">
                                                    {{ __(':count reservasi', ['count' => $unit->reservations_count]) }} &bull;
                                                    {{ __(':count sesi', ['count' => $unit->play_sessions_count]) }}
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                <div class="flex items-center justify-end gap-space-xs">
                                                    <button class="btn btn--icon" type="button"
                                                        data-unit-edit
                                                        data-unit="{{ $unitJson }}"
                                                        title="{{ __('Edit :code', ['code' => $unit->station_code]) }}"
                                                        aria-label="{{ __('Edit :code', ['code' => $unit->station_code]) }}">
                                                        <span class="material-symbols-outlined text-base">edit</span>
                                                    </button>

                                                    <form method="POST" action="{{ route('admin.stations.destroy', $unit) }}"
                                                        onsubmit="return confirm(@js(__('Hapus unit :code? Reservasi pada unit ini tidak ikut terhapus.', ['code' => $unit->station_code])))">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn--icon" type="submit"
                                                            title="{{ __('Hapus :code', ['code' => $unit->station_code]) }}"
                                                            aria-label="{{ __('Hapus :code', ['code' => $unit->station_code]) }}">
                                                            <span class="material-symbols-outlined text-base">delete</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($units->hasPages())
                            <div class="flex items-center justify-between text-body-sm text-body-sm text-outline">
                                <span>
                                    {{ __('Menampilkan :first - :last dari :total unit', ['first' => $units->firstItem(), 'last' => $units->lastItem(), 'total' => $units->total()]) }}
                                </span>

                                <div class="flex items-center gap-space-xs">
                                    @if ($units->onFirstPage())
                                        <span class="btn btn--quiet opacity-50">{{ __('Sebelumnya') }}</span>
                                    @else
                                        <a class="btn btn--quiet" href="{{ $units->previousPageUrl() }}">{{ __('Sebelumnya') }}</a>
                                    @endif

                                    @if ($units->hasMorePages())
                                        <a class="btn btn--quiet" href="{{ $units->nextPageUrl() }}">{{ __('Berikutnya') }}</a>
                                    @else
                                        <span class="btn btn--quiet opacity-50">{{ __('Berikutnya') }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </section>

            {{-- ============ FORM TAMBAH / EDIT UNIT ============ --}}
            <section class="panel xl:col-span-5">
                <form method="POST" class="flex flex-col gap-space-md"
                    action="{{ route('admin.stations.store') }}" data-unit-form>
                    @csrf
                    <input type="hidden" name="_method" value="" data-unit-method>

                    <div class="panel__headline">
                        <div class="panel__icon">
                            <span class="material-symbols-outlined text-xl">add_box</span>
                        </div>

                        <div class="text-center sm:text-left">
                            <h2 class="panel__title" data-unit-form-title>{{ __('Tambah Unit PS') }}</h2>
                            <span class="panel__subtitle" data-unit-form-subtitle>
                                {{ __('Unit baru langsung aktif di dashboard operasional') }}
                            </span>
                        </div>
                    </div>

                    @if ($consoleTypes->isEmpty())
                        <div class="flash border-primary/40 bg-primary/5 text-primary">
                            <span class="material-symbols-outlined text-lg">warning</span>
                            <span class="text-body-sm text-body-sm">
                                {{ __('Belum ada tipe konsol. Jalankan') }}
                                <code class="font-mono">php artisan db:seed</code> {{ __('untuk memuat master data.') }}
                            </span>
                        </div>
                    @endif

                    <div class="field">
                        <label class="field__label" for="station_code">{{ __('Kode unit') }}</label>
                        <input class="input font-mono" type="text" id="station_code" name="station_code"
                            value="{{ old('station_code') }}" placeholder="PS5-01" maxlength="20" required
                            @error('station_code') aria-invalid="true" @enderror>
                        <span class="field__hint">{{ __('Huruf kapital & angka, dipisah tanda hubung. Contoh: PS5-01.') }}</span>
                        @error('station_code')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                        <div class="field">
                            <label class="field__label" for="console_type_id">{{ __('Tipe konsol') }}</label>
                            <select class="input" id="console_type_id" name="console_type_id" required
                                @error('console_type_id') aria-invalid="true" @enderror>
                                <option value="">{{ __('Pilih tipe') }}</option>
                                @foreach ($consoleTypes as $type)
                                    <option value="{{ $type->id }}" @selected(old('console_type_id') == $type->id)>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('console_type_id')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="display_id">{{ __('Monitor') }}</label>
                            <select class="input" id="display_id" name="display_id" @error('display_id') aria-invalid="true" @enderror>
                                <option value="">{{ __('Belum ditentukan') }}</option>
                                @foreach ($displays as $display)
                                    <option value="{{ $display->id }}" @selected(old('display_id') == $display->id)>
                                        {{ $display->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('display_id')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                        <div class="field">
                            <label class="field__label" for="seat_label">{{ __('Label kursi / booth') }}</label>
                            <input class="input" type="text" id="seat_label" name="seat_label"
                                value="{{ old('seat_label') }}" placeholder="Reguler A1" maxlength="60">
                            <span class="field__hint">{{ __('Opsional. Dipakai sebagai keterangan kecil di kartu unit.') }}</span>
                            @error('seat_label')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="status">{{ __('Status awal') }}</label>
                            <select class="input" id="status" name="status" required>
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', 'ready') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <span class="field__hint">{{ __('Status "terpesan" & "bermain" muncul otomatis dari reservasi.') }}</span>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field__label" for="notes">{{ __('Catatan internal') }}</label>
                        <input class="input" type="text" id="notes" name="notes"
                            value="{{ old('notes') }}" placeholder="Rak B2,-port HDMI 3" maxlength="255">
                        <span class="field__hint">{{ __('Hanya dilihat admin, tidak tampil di dashboard.') }}</span>
                    </div>

                    <label class="switch">
                        <input type="hidden" name="is_private" value="0">
                        <input class="sr-only" type="checkbox" name="is_private" value="1"
                            @checked(old('is_private', '1') === '1')>
                        <span class="switch__control"></span>
                        <span class="flex flex-col">
                            <span class="text-label-md text-label-md text-on-surface">{{ __('Khusus reservasi') }}</span>
                            <span class="field__hint">{{ __('Nonaktifkan kalau unit boleh dipakai walk-in.') }}</span>
                        </span>
                    </label>

                    <div class="flex items-center gap-space-xs pt-space-xs">
                        <button class="btn btn--lg btn--primary btn--grow" type="submit" data-unit-submit>
                            <span class="material-symbols-outlined text-lg">save</span>
                            <span data-unit-submit-label>{{ __('Simpan Unit') }}</span>
                        </button>

                        <button class="btn btn--lg btn--ghost hidden" type="button" data-unit-form-cancel>{{ __('Batal') }}</button>
                    </div>
                </form>
            </section>
        </div>

        {{-- ============ JAM OPERASIONAL ============ --}}
        <section class="panel">
            <form method="POST" action="{{ route('admin.stations.hours.update') }}"
                class="flex flex-col gap-space-md" data-hours-form>
                @csrf
                @method('PUT')

                <div class="panel__headline">
                    <div class="panel__icon">
                        <span class="material-symbols-outlined text-xl">schedule</span>
                    </div>

                    <div class="text-center sm:text-left">
                        <h2 class="panel__title">{{ __('Jam Operasional') }}</h2>
                        <span class="panel__subtitle">
                            {{ __('Jam buka & tutup :branch per hari, dipakai untuk banner dashboard & validasi reservasi nanti', ['branch' => $node['branch']]) }}
                        </span>
                    </div>

                    @if ($todayHours)
                        <div class="health-chip ml-auto hidden sm:flex">
                            <span class="material-symbols-outlined text-base text-secondary">today</span>

                            <div class="flex flex-col">
                                <span class="health-chip__label">{{ __('Hari ini') }} &middot; {{ $todayHours['label'] }}</span>
                                <span class="health-chip__value">{{ $todayHours['value'] }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                @error('days')
                    <span class="field__error">{{ $message }}</span>
                @enderror

                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Hari') }}</th>
                                <th scope="col" class="w-32">{{ __('Status') }}</th>
                                <th scope="col" class="w-40">{{ __('Jam buka') }}</th>
                                <th scope="col" class="w-40">{{ __('Jam tutup') }}</th>
                                <th scope="col">{{ __('Catatan') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($operatingHours as $day => $hours)
                                @php
                                    $isClosed = (bool) old("days.$day.is_closed", $hours->is_closed);
                                    $openTime = old("days.$day.open_time", substr((string) $hours->open_time, 0, 5));
                                    $closeTime = old("days.$day.close_time", substr((string) $hours->close_time, 0, 5));
                                    $note = old("days.$day.note", $hours->note);
                                    $isToday = $day === now()->dayOfWeek;
                                @endphp

                                <tr data-hours-row data-day="{{ $day }}">
                                    <td>
                                        <input type="hidden" name="days[{{ $day }}][day_of_week]" value="{{ $day }}">
                                        <span class="table__primary">{{ $hours->dayName() }}</span>
                                        @if ($isToday)
                                            <span class="badge badge--accent ml-2">{{ __('Hari ini') }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{-- Knob di kanan = BUKA, knob di kiri = TUTUP.
                                             Jadi nilai is_closed dibalik: checkbox centang
                                             mengirim 0 (buka). --}}
                                        <label class="switch">
                                            <input type="hidden" name="days[{{ $day }}][is_closed]" value="1"
                                                data-hours-closed>
                                            <input class="sr-only" type="checkbox"
                                                name="days[{{ $day }}][is_closed]" value="0"
                                                data-hours-toggle @checked(! $isClosed)>
                                            <span class="switch__control"></span>
                                            <span class="flex flex-col leading-tight">
                                                <span class="text-label-lg text-on-surface"
                                                    data-hours-toggle-label
                                                    data-open-label="{{ __('Buka') }}"
                                                    data-closed-label="{{ __('Tutup') }}"
                                                    data-open-hint="{{ __('Menerima reservasi') }}"
                                                    data-closed-hint="{{ __('Tidak menerima reservasi') }}">
                                                    {{ $isClosed ? __('Tutup') : __('Buka') }}
                                                </span>
                                                <span class="field__hint" data-hours-toggle-hint>
                                                    {{ $isClosed ? __('Tidak menerima reservasi') : __('Menerima reservasi') }}
                                                </span>
                                            </span>
                                        </label>
                                    </td>

                                    <td>
                                        <input class="input" type="time" name="days[{{ $day }}][open_time]"
                                            value="{{ $openTime }}" required data-hours-time
                                            @error("days.$day.open_time") aria-invalid="true" @enderror>
                                        @error("days.$day.open_time")
                                            <span class="field__error">{{ $message }}</span>
                                        @enderror
                                    </td>

                                    <td>
                                        <input class="input" type="time" name="days[{{ $day }}][close_time]"
                                            value="{{ $closeTime }}" required data-hours-time
                                            @error("days.$day.close_time") aria-invalid="true" @enderror>
                                        @error("days.$day.close_time")
                                            <span class="field__error">{{ $message }}</span>
                                        @enderror
                                    </td>

                                    <td>
                                        <input class="input" type="text" name="days[{{ $day }}][note]"
                                            value="{{ $note }}" maxlength="255"
                                            placeholder="{{ __('mis. Sesi maraton akhir pekan') }}"
                                            @error("days.$day.note") aria-invalid="true" @enderror>
                                        @error("days.$day.note")
                                            <span class="field__error">{{ $message }}</span>
                                        @enderror
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-space-xs sm:flex-row sm:items-center">
                    <button class="btn btn--lg btn--primary btn--grow" type="submit">
                        <span class="material-symbols-outlined text-lg">save</span>
                        <span>{{ __('Simpan Jam Operasional') }}</span>
                    </button>

                    <p class="field__hint sm:text-right">
                        {{ __('Knop') }} <strong>{{ __('kanan') }}</strong> = {{ __('buka') }}, <strong>{{ __('kiri') }}</strong> = {{ __('tutup') }}.
                        {{ __('Shift melewati tengah malam tetap bisa, mis. 12:00 → 02:00.') }}
                    </p>
                </div>
            </form>
        </section>
    </main>
</div>

@push('adminScripts')
    <script>
        window.QARVEXA_FORM_DATA = {
            storeUrl: @json(route('admin.stations.store')),
            updateUrl: @json(route('admin.stations.update', ['unit' => 0])),
            labels: {
                createTitle: @json(__('Tambah Unit PS')),
                createSubtitle: @json(__('Unit baru langsung aktif di dashboard operasional')),
                createSubmit: @json(__('Simpan Unit')),
                editPrefix: @json(__('Edit Unit')),
                editSubtitle: @json(__('Perubahan langsung berlaku di dashboard')),
                editSubmit: @json(__('Simpan Perubahan')),
            },
        };
    </script>

    <script>
        (function () {
            const form = document.querySelector('[data-hours-form]');

            if (!form) {
                return;
            }

            const syncRow = (row) => {
                const toggle = row.querySelector('[data-hours-toggle]');
                const closed = row.querySelector('[data-hours-closed]');
                const label = row.querySelector('[data-hours-toggle-label]');
                const hint = row.querySelector('[data-hours-toggle-hint]');
                const isOpen = toggle.checked;

                /* Checkbox centang = buka, jadi is_closed dibalik di sini
                   supaya nilai yang terkirim tidak bergantung urutan input. */
                closed.value = isOpen ? '0' : '1';

                label.textContent = isOpen
                    ? label.dataset.openLabel
                    : label.dataset.closedLabel;

                hint.textContent = isOpen
                    ? label.dataset.openHint
                    : label.dataset.closedHint;

                row.classList.toggle('opacity-60', ! isOpen);

                row.querySelectorAll('[data-hours-time]').forEach((input) => {
                    input.classList.toggle('opacity-40', ! isOpen);
                });            };

            form.querySelectorAll('[data-hours-row]').forEach((row) => {
                syncRow(row);

                row.querySelector('[data-hours-toggle]').addEventListener('change', () => syncRow(row));
            });
        })();
    </script>

    @vite(['resources/js/admin-units.js'])
@endpush

</body>
</html>
