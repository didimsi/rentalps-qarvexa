{{--
    ============================================================================
    BILLING & PAKET RENTAL
    ----------------------------------------------------------------------------
    Tempat tunggal admin mengatur harga sewa. Harga diikat ke TIPE KONSOL,
    bukan ke unit fisik, jadi mengubah harga PS5 cukup satu baris dan langsung
    berlaku ke semua unit PS5 tanpa perlu menyisir tiap unit.

    Satu tipe konsol boleh punya satu tarif per jam (60 menit) dan beberapa
    paket durasi. Unique constraint (console_type_id, duration_minutes) yang
    menjamin tarif per jamnya tidak pernah terduplikasi.
    ============================================================================
--}}

@php
    $grouped = $entries->groupBy(fn ($entry) => $entry['type']->id);

    $hasFilters = $filters['search'] !== '' || $filters['console_type'] || $filters['mode'] !== '';
@endphp

<!DOCTYPE html>
<html lang="{{ $adminLocale ?? 'id' }}" class="{{ $themeClass ?? 'theme-light theme-sky' }}">
<head>
    @include('admin.partials.head', ['pageTitle' => __('Billing & Paket Rental')])

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap">
</head>

<body class="selection:bg-primary-container selection:text-on-primary-container">

@include('admin.partials.sidebar')

<div class="main-shell">
    @include('admin.partials.topbar', ['pageTitle' => __('Billing & Paket Rental')])

    <main class="page">
        {{-- ============ HEADER ============ --}}
        <section class="page-header">
            <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-space-xs text-[11px] tracking-wide text-outline">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    <span>{{ __('Master harga sewa per tipe konsol') }}</span>
                    <span class="text-outline/50">&bull;</span>
                    <span class="text-on-surface-variant">{{ $node['branch'] }}</span>
                </div>

                <div class="flex flex-wrap items-baseline gap-x-space-md gap-y-1">
                    <h1 class="page-header__title">{{ __('Billing & Paket Rental') }}</h1>
                    <span class="text-body-sm text-body-sm text-outline">
                        {{ __(':count paket harga ditampilkan', ['count' => $entries->count()]) }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm">
                <a class="btn btn--lg btn--ghost" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined text-lg">dashboard</span>
                    <span>{{ __('Kembali ke Dashboard') }}</span>
                </a>

                <button class="btn btn--lg btn--primary" type="button" data-plan-form-open>
                    <span class="material-symbols-outlined text-lg">add_circle</span>
                    <span>{{ __('Tambah Paket Harga') }}</span>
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
                    <span class="text-label-md text-label-md font-medium">{{ __('Periksa kembali isian form harga.') }}</span>
                    <span class="text-body-sm text-body-sm">{{ $errors->first() }}</span>
                </div>
            </div>
        @endif

        {{-- ============ RINGKASAN ============ --}}
        <section class="grid grid-cols-2 gap-space-md lg:grid-cols-4">
            @foreach ($summary as $card)
                <article class="stat-card">
                    <div class="flex items-start justify-between gap-space-sm">
                        <div class="flex flex-col">
                            <span class="stat-card__label">{{ $card['label'] }}</span>
                            <span class="stat-card__value">{{ $card['value'] }}</span>

                            @if ($card['note'])
                                <span class="stat-card__suffix">{{ $card['note'] }}</span>
                            @endif
                        </div>

                        <div class="stat-card__icon">
                            <span class="material-symbols-outlined text-xl">{{ $card['icon'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="grid grid-cols-1 gap-space-md xl:grid-cols-12">
            {{-- ============ DAFTAR PAKET HARGA ============ --}}
            <section class="panel xl:col-span-7">
                <div class="flex flex-col gap-space-md">
                    <div class="panel__head !mb-0">
                        <div class="panel__headline">
                            <div class="panel__icon">
                                <span class="material-symbols-outlined text-xl">sell</span>
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="panel__title">{{ __('Daftar Harga Sewa') }}</h2>
                                <span class="panel__subtitle">{{ __('Dikelompokkan per tipe konsol') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Filter & pencarian --}}
                    <form method="GET" action="{{ route('admin.billing.index') }}" class="grid grid-cols-1 gap-space-sm sm:grid-cols-3">
                        <div class="field">
                            <label class="field__label" for="filter-search">{{ __('Cari paket') }}</label>
                            <input class="input" type="search" id="filter-search" name="search"
                                value="{{ $filters['search'] }}" placeholder="{{ __('Paket Mabar, Tarif per Jam...') }}">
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
                            <label class="field__label" for="filter-mode">{{ __('Jenis tarif') }}</label>
                            <select class="input" id="filter-mode" name="mode">
                                <option value="">{{ __('Semua jenis') }}</option>
                                @foreach ($modes as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['mode'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-space-xs sm:col-span-3">
                            <button class="btn btn--lg btn--ghost" type="submit">
                                <span class="material-symbols-outlined text-base">search</span>
                                <span>{{ __('Terapkan') }}</span>
                            </button>

                            @if ($hasFilters)
                                <a class="btn btn--lg btn--ghost" href="{{ route('admin.billing.index') }}">{{ __('Reset') }}</a>
                            @endif
                        </div>
                    </form>

                    {{-- Tabel paket --}}
                    @if ($entries->isEmpty())
                        <div class="empty">
                            <div class="empty__icon">
                                <span class="material-symbols-outlined text-2xl">
                                    {{ $hasFilters ? 'search_off' : 'sell' }}
                                </span>
                            </div>

                            <span class="empty__title">
                                {{ $hasFilters ? __('Tidak ada paket yang cocok') : __('Belum ada harga sewa') }}
                            </span>

                            <p class="empty__text">
                                @if ($hasFilters)
                                    {{ __('Ubah kata kunci atau reset filter untuk melihat seluruh paket harga.') }}
                                @else
                                    {{ __('Tambahkan tarif per jam dulu untuk setiap tipe konsol. Setelah itu admin bisa menambah paket durasi yang lebih murah.') }}
                                @endif
                            </p>

                            @if (! $hasFilters)
                                <button class="btn btn--lg btn--primary mt-space-xs" type="button" data-plan-form-open>
                                    <span class="material-symbols-outlined text-lg">add_circle</span>
                                    <span>{{ __('Tambah Paket Harga') }}</span>
                                </button>
                            @else
                                <a class="btn btn--lg btn--ghost mt-space-xs" href="{{ route('admin.billing.index') }}">
                                    {{ __('Reset Filter') }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('Paket') }}</th>
                                        <th scope="col">{{ __('Durasi') }}</th>
                                        <th scope="col" class="text-right">{{ __('Harga') }}</th>
                                        <th scope="col">{{ __('Hemat') }}</th>
                                        <th scope="col" class="text-right">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>

                                @foreach ($grouped as $group)
                                    @php
                                        $groupType = $group->first()['type'];
                                        $hourly = $groupType->ratePlans->firstWhere('billing_mode', \App\Models\RatePlan::MODE_HOURLY);
                                    @endphp

                                    <tbody class="divide-y divide-transparent font-body-sm text-body-sm">
                                        <tr class="!bg-surface-container-highest/30">
                                            <td colspan="5">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <span class="material-symbols-outlined text-base text-secondary">sports_esports</span>
                                                        <span class="table__primary">{{ $groupType->name }}</span>
                                                        <span class="badge badge--neutral">{{ __(':count paket', ['count' => $group->count()]) }}</span>
                                                    </div>

                                                    <span class="table__secondary tabular-nums">
                                                        @if ($hourly)
                                                            {{ __('Tarif dasar :price / jam', ['price' => $rupiah($hourly->price)]) }}
                                                        @else
                                                            <span class="text-error">{{ __('Belum ada tarif per jam') }}</span>
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>

                                        @foreach ($group as $entry)
                                            @php
                                                $plan = $entry['plan'];
                                                $savings = $plan->savingsAgainst($hourly?->price);

                                                /* JSON di-escape supaya aman ditaruh di atribut HTML. */
                                                $planJson = e(json_encode([
                                                    'id' => $plan->id,
                                                    'console_type_id' => $plan->console_type_id,
                                                    'name' => $plan->name,
                                                    'billing_mode' => $plan->billing_mode,
                                                    'duration_minutes' => $plan->duration_minutes,
                                                    'price' => $plan->price,
                                                    'description' => $plan->description,
                                                    'is_active' => $plan->is_active,
                                                ], JSON_THROW_ON_ERROR));
                                            @endphp

                                            <tr>
                                                <td>
                                                    <div class="table__code">{{ $plan->name }}</div>
                                                    <div class="table__meta">
                                                        {{ $plan->description ?: ($modes[$plan->billing_mode] ?? $plan->billing_mode) }}
                                                    </div>
                                                </td>

                                                <td>
                                                    <span class="badge {{ $plan->isPackage() ? 'badge--accent' : 'badge--neutral' }}">
                                                        {{ $plan->durationLabel() }}
                                                    </span>
                                                </td>

                                                <td class="text-right">
                                                    <div class="table__primary tabular-nums">{{ $rupiah($plan->price) }}</div>
                                                    @if ($plan->isPackage() && $hourly)
                                                        <div class="table__secondary tabular-nums">
                                                            {{ __('penuh :price', ['price' => $rupiah($hourly->price * intdiv($plan->duration_minutes, 60))]) }}
                                                        </div>
                                                    @elseif ($plan->isPackage())
                                                        <div class="table__secondary tabular-nums">{{ __('per jam × durasi') }}</div>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if ($plan->is_active)
                                                        <span class="badge badge--paid">{{ __('Aktif') }}</span>
                                                    @else
                                                        <span class="badge badge--neutral">{{ __('Nonaktif') }}</span>
                                                    @endif

                                                    @if ($savings)
                                                        <div class="table__meta tabular-nums">
                                                            {{ __('hemat :amount (:percent%)', ['amount' => $rupiah($savings), 'percent' => $plan->savingsPercent($hourly?->price)]) }}
                                                        </div>
                                                    @endif
                                                </td>

                                                <td class="text-right">
                                                    <div class="flex items-center justify-end gap-space-xs">
                                                        <button class="btn btn--icon" type="button"
                                                            data-plan-edit
                                                            data-plan="{{ $planJson }}"
                                                            title="{{ __('Edit :name', ['name' => $plan->name]) }}"
                                                            aria-label="{{ __('Edit :name', ['name' => $plan->name]) }}">
                                                            <span class="material-symbols-outlined text-base">edit</span>
                                                        </button>

                                                        <form method="POST" action="{{ route('admin.billing.destroy', $plan) }}"
                                                            onsubmit="return confirm(@js(__('Hapus paket harga :name? Unit yang sudah memakai paket ini tidak ikut berubah.', ['name' => $plan->name])))">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn--icon" type="submit"
                                                                title="{{ __('Hapus :name', ['name' => $plan->name]) }}"
                                                                aria-label="{{ __('Hapus :name', ['name' => $plan->name]) }}">
                                                                <span class="material-symbols-outlined text-base">delete</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                @endforeach
                            </table>
                        </div>

                        <p class="text-body-sm text-body-sm text-outline">
                            {{ __('Harga diikat ke tipe konsol, bukan ke unit fisik. Semua unit :types memakai tarif yang sama.', ['types' => $consoleTypes->pluck('name')->implode(' '.__('dan').' ')]) }}
                        </p>
                    @endif
                </div>
            </section>

            {{-- ============ FORM TAMBAH / EDIT PAKET HARGA ============ --}}
            <section class="panel xl:col-span-5">
                <form method="POST" class="flex flex-col gap-space-md"
                    action="{{ route('admin.billing.store') }}" data-plan-form>
                    @csrf
                    <input type="hidden" name="_method" value="" data-plan-method>

                    <div class="panel__headline">
                        <div class="panel__icon">
                            <span class="material-symbols-outlined text-xl">add_box</span>
                        </div>

                        <div class="text-center sm:text-left">
                            <h2 class="panel__title" data-plan-form-title>{{ __('Tambah Paket Harga') }}</h2>
                            <span class="panel__subtitle" data-plan-form-subtitle>
                                {{ __('Berlaku untuk semua unit bertipe konsol yang dipilih') }}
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
                        <label class="field__label" for="console_type_id">{{ __('Tipe konsol') }}</label>
                        <select class="input" id="console_type_id" name="console_type_id" required
                            data-plan-console @error('console_type_id') aria-invalid="true" @enderror>
                            <option value="">{{ __('Pilih tipe') }}</option>
                            @foreach ($consoleTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('console_type_id') == $type->id)>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="field__hint">{{ __('Semua unit tipe ini ikut memakai harga yang Anda atur di sini.') }}</span>
                        @error('console_type_id')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                        <div class="field">
                            <label class="field__label" for="billing_mode">{{ __('Jenis tarif') }}</label>
                            <select class="input" id="billing_mode" name="billing_mode" required
                                data-plan-mode @error('billing_mode') aria-invalid="true" @enderror>
                                @foreach ($modes as $value => $label)
                                    <option value="{{ $value }}" @selected(old('billing_mode', 'hourly') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('billing_mode')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="duration_minutes">{{ __('Durasi (menit)') }}</label>
                            <input class="input tabular-nums" type="number" id="duration_minutes" name="duration_minutes"
                                value="{{ old('duration_minutes', 60) }}" min="30" max="600" step="15" required
                                data-plan-duration @error('duration_minutes') aria-invalid="true" @enderror>
                            <span class="field__hint">{{ __('Tarif per jam = 60. Paket 3 jam = 180.') }}</span>
                            @error('duration_minutes')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="field">
                        <label class="field__label" for="price">{{ __('Harga (Rp)') }}</label>
                        <input class="input tabular-nums" type="text" inputmode="numeric" id="price" name="price"
                            value="{{ old('price') }}" placeholder="28.000" required
                            data-plan-price @error('price') aria-invalid="true" @enderror>
                        <span class="field__hint">{{ __('Boleh pakai titik atau spasi. Contoh: 28.000') }}</span>
                        @error('price')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Pratinjau hemat paket, dihitung di browser dari tarif per jam
                         tipe konsol yang sedang dipilih. --}}
                    <div class="health-chip" data-plan-savings-wrap hidden>
                        <span class="material-symbols-outlined text-base text-secondary">savings</span>

                        <div class="flex flex-col">
                            <span class="health-chip__label" data-plan-savings-label>{{ __('Lebih hemat dari tarif per jam') }}</span>
                            <span class="health-chip__value tabular-nums" data-plan-savings-value></span>
                        </div>
                    </div>

                    <div class="field">
                        <label class="field__label" for="name">{{ __('Nama paket') }}</label>
                        <input class="input" type="text" id="name" name="name"
                            value="{{ old('name') }}" placeholder="{{ __('Paket Mabar 3 Jam') }}" maxlength="60" required
                            data-plan-name @error('name') aria-invalid="true" @enderror>
                        <span class="field__hint">{{ __('Ditampilkan ke pelanggan. Dibuat otomatis kalau dikosongkan.') }}</span>
                        @error('name')
                            <span class="field__error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="description">{{ __('Deskripsi singkat') }}</label>
                        <input class="input" type="text" id="description" name="description"
                            value="{{ old('description') }}" placeholder="{{ __('Termasuk 2 energy drink gratis') }}" maxlength="255">
                        <span class="field__hint">{{ __('Catatan kecil di bawah nama paket. Opsional.') }}</span>
                    </div>

                    <label class="switch">
                        <input type="hidden" name="is_active" value="0">
                        <input class="sr-only" type="checkbox" name="is_active" value="1"
                            @checked(old('is_active', '1') === '1') data-plan-active>
                        <span class="switch__control"></span>
                        <span class="flex flex-col">
                            <span class="text-label-md text-label-md text-on-surface">{{ __('Pakai tarif ini') }}</span>
                            <span class="field__hint">{{ __('Nonaktifkan untuk menyembunyikan dari pilihan pelanggan.') }}</span>
                        </span>
                    </label>

                    <div class="flex items-center gap-space-xs pt-space-xs">
                        <button class="btn btn--lg btn--primary btn--grow" type="submit" data-plan-submit>
                            <span class="material-symbols-outlined text-lg">save</span>
                            <span data-plan-submit-label>{{ __('Simpan Paket') }}</span>
                        </button>

                        <button class="btn btn--lg btn--ghost hidden" type="button" data-plan-form-cancel>{{ __('Batal') }}</button>
                    </div>
                </form>
            </section>
        </div>

        {{-- ============ CATATAN ============ --}}
        <section class="flex flex-col justify-between gap-space-md rounded-card border border-surface-container-highest/60 bg-surface-container-low p-space-md md:flex-row md:items-center">
            <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined mt-0.5 text-lg text-outline">info</span>

                <div>
                    <div class="text-label-lg text-label-lg text-on-surface">{{ __('Cara Kerja Harga di QARVEXA') }}</div>
                    <div class="text-body-sm text-body-sm text-outline">
                        {{ __('Satu tipe konsol hanya boleh punya satu tarif per jam. Paket durasi boleh ditambah sebanyak apa pun selama durasinya belum dipakai tipe konsol tersebut.') }}
                    </div>
                </div>
            </div>

            <div class="health-chip shrink-0">
                <span class="material-symbols-outlined text-base text-secondary">sell</span>

                <div class="flex flex-col">
                    <span class="health-chip__label">{{ __('Total paket harga') }}</span>
                    <span class="health-chip__value tabular-nums">{{ $entries->count() }}</span>
                </div>
            </div>
        </section>
    </main>
</div>

@push('adminScripts')
    <script>
        window.QARVEXA_BILLING_DATA = {
            storeUrl: @json(route('admin.billing.store')),
            /*
             * Template URL update. __ID__ diganti id paket di admin-billing.js.
             * Sengaja pakai placeholder, bukan route(... , ['ratePlan' => 0])
             * yang nanti digabung "/id" — itu menghasilkan /admin/billing/0/5
             * dan tidak akan cocok dengan route /admin/billing/{ratePlan}.
             */
            updateUrlTemplate: @json(route('admin.billing.update', ['ratePlan' => '__ID__'])),
            /*
             * Tarif per jam tiap tipe konsol, dipakai untuk menghitung pratinjau
             * hemat paket langsung di browser tanpa request ke server.
             */
            hourlyRates: {
                @foreach ($consoleTypes as $type)
                    @if ($type->ratePlans->firstWhere('billing_mode', \App\Models\RatePlan::MODE_HOURLY))
                        "{{ $type->id }}": {{ $type->ratePlans->firstWhere('billing_mode', \App\Models\RatePlan::MODE_HOURLY)->price }},
                    @endif
                @endforeach
            },
            labels: {
                createTitle: @json(__('Tambah Paket Harga')),
                createSubtitle: @json(__('Berlaku untuk semua unit bertipe konsol yang dipilih')),
                createSubmit: @json(__('Simpan Paket')),
                editTitle: @json(__('Edit :name')),
                editSubtitle: @json(__('Perubahan langsung berlaku untuk semua unit tipe ini')),
                editSubmit: @json(__('Simpan Perubahan')),
                hourUnit: @json(__('Jam')),
                minuteUnit: @json(__('Menit')),
                packagePrefix: @json(__('Paket')),
                hourlyPrefix: @json(__('Tarif per')),
                savingsLabel: @json(__('Lebih hemat Rp :amount dari tarif per jam')),
                savingsPercent: @json(__('Hemat :percent%')),
            },
        };
    </script>

    @vite(['resources/js/admin-billing.js'])
@endpush

</body>
</html>