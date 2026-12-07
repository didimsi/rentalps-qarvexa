{{--
    ============================================================================
    DASHBOARD ADMIN / COMMAND CENTER — QARVEXA ARENA HUB
    ----------------------------------------------------------------------------
    - Halaman operasional admin: monitor stasiun, antrean reservasi, dan billing.
    - Seluruh unit berasal dari tabel `units`. Unit PS baru tampil di sini setelah
      admin menambahkannya lewat "Kelola Stasiun & Unit PS".
    - Nama customer hanya muncul di tabel antrean reservasi, tidak di kartu unit.
    - Gaya: resources/css/admin-dashboard.css
    - Interaksi: resources/js/admin-dashboard.js
    ============================================================================
--}}

<!DOCTYPE html>
<html lang="{{ $adminLocale ?? 'id' }}" class="{{ $themeClass ?? 'theme-light theme-sky' }}">
<head>
    @include('admin.partials.head', ['pageTitle' => 'Dashboard'])

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap">
</head>

<body class="selection:bg-primary-container selection:text-on-primary-container">

@include('admin.partials.sidebar')

<div class="main-shell">
    @include('admin.partials.topbar', ['pageTitle' => 'Dashboard'])

    <main class="page">
        {{-- ============ HEADER OPERASIONAL ============ --}}
        <section class="page-header">
            <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-space-xs text-[11px] tracking-wide text-outline">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    <span>{{ __('Real-time operational node') }}</span>
                    <span class="text-outline/50">&bull;</span>
                    <span class="text-on-surface-variant">{{ $node['branch'] }}</span>
                    @if ($todayHours)
                        <span class="text-outline/50">&bull;</span>
                        <span class="text-on-surface-variant">{{ $todayHours['value'] }}</span>
                    @endif
                </div>

                <div class="flex flex-wrap items-baseline gap-x-space-md gap-y-1">
                    <h1 class="page-header__title">{{ __('Arena Console Command Center') }}</h1>
                    <span class="text-body-sm text-body-sm text-outline">{{ $shifts[1]['label'] }}</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm">
                <a class="btn btn--lg btn--primary" href="{{ route('admin.stations.index') }}">
                    <span class="material-symbols-outlined text-lg">add_circle</span>
                    <span>{{ __('Tambah Unit PS') }}</span>
                </a>

                <div class="ml-1 flex items-center rounded-full border border-surface-container-highest/60 p-0.5">
                    @foreach ($shifts as $shift)
                        <button class="shift-chip {{ $shift['code'] === 'night' ? 'shift-chip--active' : '' }}"
                            type="button"
                            data-shift="{{ $shift['code'] }}"
                            data-shift-label="{{ $shift['label'] }}">
                            {{ $shift['short'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ KARTU STATISTIK ============ --}}
        <section class="grid grid-cols-1 gap-space-md sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($stats as $stat)
                <article class="stat-card">
                    <div class="flex items-start justify-between gap-space-sm">
                        <div class="flex flex-col">
                            <span class="stat-card__label">{{ $stat['label'] }}</span>

                            <div class="flex items-baseline gap-space-xs">
                                <span class="stat-card__value">{{ $stat['value'] }}</span>

                                @if (! empty($stat['suffix']))
                                    <span class="stat-card__suffix">{{ $stat['suffix'] }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="stat-card__icon">
                            <span class="material-symbols-outlined text-xl">{{ $stat['icon'] }}</span>
                        </div>
                    </div>

                    {{-- Kaki kartu menyesuaikan data yang tersedia --}}
                    @if (! empty($stat['empty']))
                        <div class="mt-space-md text-body-sm text-body-sm text-outline">
                            {{ $stat['emptyNote'] }}
                        </div>
                    @elseif (! empty($stat['progress']))
                        <div class="mt-space-md flex flex-col gap-1.5">
                            <div class="flex items-center justify-between text-body-sm text-body-sm text-outline">
                                <span>{{ $stat['progress']['caption'] }}</span>
                                <span class="tabular-nums">{{ $stat['progress']['value'] }}%</span>
                            </div>

                            <div class="progress">
                                <div class="progress__bar" style="width: {{ $stat['progress']['value'] }}%"></div>
                            </div>
                        </div>
                    @elseif (! empty($stat['live']))
                        <div class="mt-space-md flex items-center justify-between gap-space-sm text-body-sm text-body-sm">
                            <span class="flex items-center gap-1.5 text-primary">
                                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                {{ $stat['live'] }}
                            </span>

                            <span class="text-outline">{{ $stat['liveNote'] }}</span>
                        </div>
                    @elseif (! empty($stat['chips']))
                        <div class="mt-space-md flex flex-wrap items-center gap-space-md text-body-sm text-body-sm">
                            @foreach ($stat['chips'] as $chip)
                                <span class="{{ $chip['class'] }}">{{ $chip['label'] }}</span>
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </section>

        {{-- ============ MONITOR STASIUN KONSOL ============ --}}
        <section class="flex flex-col gap-space-md">
            <div class="flex flex-col justify-between gap-space-sm sm:flex-row sm:items-center">
                <div class="flex items-start gap-space-sm">
                    <div class="panel__icon">
                        <span class="material-symbols-outlined text-xl">grid_view</span>
                    </div>

                    <div class="text-center sm:text-left">
                        <h2 class="panel__title">{{ __('Live Console Station Monitor') }}</h2>
                        <p class="panel__subtitle">{{ __('Status unit konsol, timer countdown billing, dan sesi berjalan') }}</p>
                    </div>
                </div>

                @if (count($stationFilters) > 1)
                    <div class="filter-bar">
                        @foreach ($stationFilters as $filter)
                            <button class="filter-chip {{ ($filter['active'] ?? false) ? 'filter-chip--active' : '' }}"
                                type="button"
                                data-station-filter="{{ $filter['value'] }}">
                                {{ $filter['label'] }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Empty state: kondisi normal sebelum admin menginput unit PS --}}
            @if (empty($stations))
                <div class="empty">
                    <div class="empty__icon">
                        <span class="material-symbols-outlined text-2xl">sports_esports</span>
                    </div>

                    <span class="empty__title">{{ __('Belum ada unit PS di dashboard') }}</span>

                    <p class="empty__text">
                        {{ __('Kartu stasiun muncul otomatis setelah admin menambahkan unit konsol melalui halaman Kelola Stasiun & Unit PS. Buka dashboard lagi setelah unit pertama tersimpan.') }}
                    </p>

                    <a class="btn btn--lg btn--primary mt-space-xs" href="{{ route('admin.stations.index') }}">
                        <span class="material-symbols-outlined text-lg">add_circle</span>
                        <span>{{ __('Tambah Unit PS Pertama') }}</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-space-md md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($stations as $station)
                        <article class="station" data-station data-group="{{ $station['group'] }}">
                            <div class="station__bar station__bar--{{ $station['status'] }}"></div>

                            <div>
                                <div class="flex items-start justify-between gap-space-sm">
                                    <div class="flex items-center gap-space-xs">
                                        <span class="station__code">{{ $station['code'] }}</span>
                                        <span class="station__booth">{{ $station['booth'] }}</span>
                                    </div>

                                    <span class="station__state {{ $station['stateClass'] }}">
                                        @if ($station['stateIcon'])
                                            <span class="material-symbols-outlined text-sm">{{ $station['stateIcon'] }}</span>
                                        @else
                                            <span class="station__dot"></span>
                                        @endif

                                        {{ $station['stateLabel'] }}
                                    </span>
                                </div>

                                @if ($station['kind'] === 'session')
                                    <div class="station__media">
                                        <div class="flex min-w-0 flex-1 flex-col">
                                            <span class="station__title">{{ $station['title'] }}</span>
                                            <span class="station__owner">{{ $station['typeName'] }}</span>

                                            <div class="station__gear">
                                                <span class="material-symbols-outlined text-xs">videogame_asset</span>
                                                {{ $station['gear'] }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="station__timer {{ $station['alert'] ? 'station__timer--alert' : '' }}">
                                        <div class="mb-1 flex items-center justify-between gap-space-sm text-on-surface">
                                            <span class="station__timer-label">
                                                {{ $station['alert'] ? __('Sisa waktu menipis!') : __('Sisa Durasi Bermain') }}
                                            </span>
                                            <span class="station__timer-value"
                                                data-countdown="{{ $station['id'] }}"
                                                data-seconds="{{ $station['seconds'] }}"
                                                data-total="{{ $station['totalSeconds'] }}">{{ $station['timer'] }}</span>
                                        </div>

                                        <div class="progress">
                                            <div class="progress__bar {{ $station['alert'] ? 'progress__bar--alert' : '' }}"
                                                data-progress-for="{{ $station['id'] }}"
                                                style="width: {{ $station['progress'] }}%"></div>
                                        </div>
                                    </div>
                                @elseif ($station['kind'] === 'booking')
                                    <div class="station__booking">
                                        <span class="text-[11px] text-outline">{{ $station['bookingTitle'] }}</span>
                                        <span class="table__secondary">{{ $station['bookingNote'] }}</span>
                                        <span class="text-body-sm text-body-sm text-outline">{{ $station['bookingRef'] }}</span>

                                        <div class="mt-1 flex items-center gap-1 text-body-sm text-body-sm text-secondary">
                                            <span class="material-symbols-outlined text-sm">sanitizer</span>
                                            {{ __('Steril UV sebelum check-in') }}
                                        </div>
                                    </div>

                                    <div class="station__footnote">
                                        <span>{{ $station['footnote'] }}</span>
                                        <span class="text-[11px] text-tertiary">{{ $station['footnoteAccent'] }}</span>
                                    </div>
                                @else
                                    <div class="station__ready">
                                        <div class="station__ready-icon">
                                            <span class="material-symbols-outlined text-2xl">{{ $station['stateIconBadge'] }}</span>
                                        </div>

                                        <span class="text-label-md text-label-md text-on-surface">{{ $station['stateTitle'] }}</span>
                                        <span class="text-body-sm text-body-sm text-outline">{{ $station['stateNote'] }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="station__actions">
                                @if ($station['kind'] === 'session')
                                    <button class="btn btn--ghost btn--grow" type="button">{{ __('Perpanjang') }}</button>
                                    <button class="btn btn--ghost-blue btn--grow" type="button">{{ __('Rincian Biaya') }}</button>
                                @elseif ($station['kind'] === 'booking')
                                    <button class="btn border-secondary/40 text-secondary btn--grow" type="button">{{ __('Siapkan Konsol') }}</button>
                                    <button class="btn btn--ghost btn--grow" type="button">{{ __('Detail Booking') }}</button>
                                @elseif ($station['status'] === 'maintenance')
                                    <button class="btn btn--ghost btn--block" type="button">{{ __('Tandai Sterilisasi Selesai') }}</button>
                                @else
                                    <button class="btn btn--ghost btn--block" type="button">{{ __('Assign Walk-In Sekarang') }}</button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- ============ BAWAH: ANTREAN RESERVASI + LIVE FEED ============ --}}
        <section class="grid grid-cols-1 gap-space-md lg:grid-cols-12">
            {{-- Antrean reservasi: satu-satunya tempat nama customer tampil --}}
            <div class="panel lg:col-span-7">
                <div>
                    <div class="panel__head">
                        <div class="panel__headline">
                            <div class="panel__icon">
                                <span class="material-symbols-outlined text-xl">event_available</span>
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="panel__title">{{ __('Antrean Reservasi & Check-In Masuk') }}</h2>
                                <span class="panel__subtitle">{{ __('Konfirmasi kehadiran pengunjung via E-Ticket QARVEXA App') }}</span>
                            </div>
                        </div>

                        @if ($reservations->isNotEmpty())
                            <span class="badge badge--accent shrink-0">{{ __(':count booking', ['count' => $reservations->count()]) }}</span>
                        @endif
                    </div>

                    @if (empty($queue))
                        <div class="empty empty--inline">
                            <div class="empty__icon">
                                <span class="material-symbols-outlined text-2xl">event_busy</span>
                            </div>

                            <span class="empty__title">{{ __('Belum ada reservasi masuk') }}</span>

                            <p class="empty__text">
                                {{ __('Booking dari customer akan muncul di sini lengkap dengan nama pemesan, unit yang dipesan, dan status pembayaran.') }}
                            </p>
                        </div>
                    @else
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('Kode Tiket') }}</th>
                                        <th scope="col">{{ __('Nama Pemesan') }}</th>
                                        <th scope="col">{{ __('Stasiun & Sesi') }}</th>
                                        <th scope="col">{{ __('Status Bayar') }}</th>
                                        <th scope="col" class="text-right">{{ __('Aksi Cepat') }}</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-transparent font-body-sm text-body-sm">
                                    @foreach ($queue as $reservation)
                                        <tr>
                                            <td>
                                                <div class="table__code">{{ $reservation['code'] }}</div>
                                                <div class="table__meta">{{ $reservation['channel'] }}</div>
                                            </td>

                                            <td>
                                                <div class="table__primary">{{ $reservation['name'] }}</div>
                                                <div class="table__secondary">{{ $reservation['party'] }}</div>
                                            </td>

                                            <td>
                                                <div class="table__primary">{{ $reservation['station'] }}</div>
                                                <div class="table__time">{{ $reservation['time'] }}</div>
                                            </td>

                                            <td>
                                                <span class="badge {{ $reservation['badgeClass'] }}">{{ $reservation['badge'] }}</span>
                                            </td>

                                            <td class="text-right">
                                                <button class="btn {{ $reservation['actionVariant'] === 'primary' ? 'btn--primary' : 'btn--ghost' }}"
                                                    type="button">
                                                    {{ $reservation['action'] }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                @if ($nextArrival)
                    <div class="next-banner">
                        <div class="flex flex-wrap items-center justify-center gap-1.5 text-center text-body-sm text-body-sm text-on-surface-variant sm:justify-start sm:text-left">
                            <span class="material-symbols-outlined text-base text-outline">notifications_active</span>
                            <span>
                                {{ __('Reservasi berikutnya tiba dalam') }}
                                <strong class="font-semibold text-on-surface">
                                    {{ __(':minutes menit', ['minutes' => max((int) $nextArrival->scheduled_start->diffInMinutes(now()), 0)]) }}
                                </strong>
                                ({{ $nextArrival->unit?->station_code ?? __('unit belum ditentukan') }})
                            </span>
                        </div>

                        <button class="btn btn--quiet" type="button">{{ __('Panggil Customer') }}</button>
                    </div>
                @endif
            </div>

            {{-- Live feed billing --}}
            <div class="panel lg:col-span-5">
                <div>
                    <div class="panel__head">
                        <div class="panel__headline">
                            <div class="panel__icon">
                                <span class="material-symbols-outlined text-xl">receipt_long</span>
                            </div>

                            <div class="text-center sm:text-left">
                                <h2 class="panel__title">{{ __('Billing & Kasir Live Feed') }}</h2>
                                <span class="panel__subtitle">
                                    {{ __('Penerimaan kas 6 jam terakhir') }} &bull; {{ __(':amount hari ini', ['amount' => $rupiah($revenueToday)]) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if ($payments->isEmpty())
                        <div class="empty empty--inline">
                            <div class="empty__icon">
                                <span class="material-symbols-outlined text-2xl">receipt_long</span>
                            </div>

                            <span class="empty__title">{{ __('Belum ada transaksi kas') }}</span>

                            <p class="empty__text">
                                {{ __('Pelunasan reservasi, sesi walk-in, dan perpanjangan waktu akan tercatat di sini beserta nominalnya.') }}
                            </p>
                        </div>
                    @else
                        <div class="flex flex-col">
                            @foreach ($payments as $payment)
                                <div class="feed-item">
                                    <div class="feed-item__icon text-secondary">
                                        <span class="material-symbols-outlined text-base">payments</span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-space-sm">
                                            <span class="truncate text-label-md text-label-md text-on-surface">
                                                {{ $payment->unit?->station_code ?? __('Umum') }}
                                            </span>
                                            <span class="shrink-0 text-[11px] tabular-nums text-outline">
                                                {{ $adminClock($payment->paid_at) }}
                                            </span>
                                        </div>

                                        <p class="text-body-sm text-body-sm text-outline">
                                            {{ $payment->description ?? __('Pembayaran rental') }}
                                        </p>

                                        <div class="mt-1 flex items-center justify-between gap-space-sm">
                                            <span class="feed-item__amount text-secondary">
                                                {{ $rupiah($payment->amount) }}
                                            </span>
                                            <span class="text-[11px] text-outline">
                                                {{ $payment->method ?? __('Tanpa metode') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <button class="btn btn--lg btn--block btn--ghost mt-space-lg" type="button">
                    {{ __('Buka Laci Kasir & Cetak Rekap Shift') }}
                </button>
            </div>
        </section>

        {{-- ============ TELEMETRI PERANGKAT KERAS ============ --}}
        <section class="flex flex-col justify-between gap-space-md rounded-card border border-surface-container-highest/60 bg-surface-container-low p-space-md md:flex-row md:items-center">
            <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined mt-0.5 text-lg text-outline">tune</span>

                <div>
                    <div class="text-label-lg text-label-lg text-on-surface">{{ __('Hardware & IoT Telemetry') }}</div>
                    <div class="text-body-sm text-body-sm text-outline">
                        {{ __('Pemantauan otomatis periferal arena dan daya konsol') }}
                    </div>
                </div>
            </div>

            <div class="grid w-full grid-cols-2 gap-space-sm md:w-auto md:grid-cols-4">
                @foreach ([
                    ['icon' => 'sanitizer', 'label' => __('UV Sanitizer'), 'value' => __('100% Siap')],
                    ['icon' => 'wifi', 'label' => __('Local Server Ping'), 'value' => __('12ms (Ultra Low)')],
                    ['icon' => 'electric_meter', 'label' => __('Smart PDU Power'), 'value' => __('Normal 220V')],
                    ['icon' => 'print', 'label' => __('Printer Kasir'), 'value' => __('Online & Kertas OK')],
                ] as $device)
                    <div class="health-chip">
                        <span class="material-symbols-outlined text-base text-secondary">{{ $device['icon'] }}</span>

                        <div class="flex flex-col">
                            <span class="health-chip__label">{{ $device['label'] }}</span>
                            <span class="health-chip__value">{{ $device['value'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</div>
</body>
</html>
