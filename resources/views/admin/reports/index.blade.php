{{--
    ============================================================================
    LAPORAN & KEUANGAN
    ----------------------------------------------------------------------------
    Rekap pendapatan, tren harian, proporsi metode bayar, performa unit, dan
    mutasi kas. Seluruh angka dihitung dari data nyata pada rentang tanggal
    yang dipilih (hari ini / 7 hari / bulan ini).
    ============================================================================
--}}

@php
    $channelPalette = [
        ['bar' => 'bg-secondary', 'dot' => 'bg-secondary', 'text' => 'text-secondary'],
        ['bar' => 'bg-secondary-container', 'dot' => 'bg-secondary-container', 'text' => 'text-secondary'],
        ['bar' => 'bg-primary-container', 'dot' => 'bg-primary-container', 'text' => 'text-primary'],
        ['bar' => 'bg-tertiary', 'dot' => 'bg-tertiary', 'text' => 'text-tertiary'],
        ['bar' => 'bg-error', 'dot' => 'bg-error', 'text' => 'text-error'],
    ];

    $kindMeta = [
        \App\Models\Payment::KIND_RESERVATION => ['label' => __('Reservasi'), 'icon' => 'event_available'],
        \App\Models\Payment::KIND_SESSION => ['label' => __('Sesi Bermain'), 'icon' => 'sports_esports'],
        \App\Models\Payment::KIND_EXTENSION => ['label' => __('Perpanjangan'), 'icon' => 'more_time'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ $adminLocale ?? 'id' }}" class="{{ $themeClass ?? 'theme-light theme-sky' }}">
<head>
    @include('admin.partials.head', ['pageTitle' => __('Laporan & Keuangan')])
</head>

<body class="selection:bg-primary-container selection:text-on-primary-container">

@include('admin.partials.sidebar')

<div class="main-shell">
    @include('admin.partials.topbar', ['pageTitle' => __('Laporan & Keuangan')])

    <main class="page">
        {{-- ============ HEADER ============ --}}
        <section class="page-header">
            <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-space-xs text-[11px] tracking-wide text-outline">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    <span>{{ __('Financial node & audit kas') }}</span>
                    <span class="text-outline/50">&bull;</span>
                    <span class="text-on-surface-variant">{{ $node['branch'] }}</span>
                    <span class="text-outline/50">&bull;</span>
                    <span class="text-on-surface-variant">{{ $node['nodeId'] }}</span>
                </div>

                <div class="flex flex-wrap items-baseline gap-x-space-md gap-y-1">
                    <h1 class="page-header__title">{{ __('Laporan & Rekapitulasi Keuangan') }}</h1>
                    <span class="text-body-sm text-body-sm text-outline">{{ $periodLabel }}</span>
                </div>

                <p class="max-w-3xl text-body-sm text-body-sm text-on-surface-variant">
                    {{ __('Audit perputaran kas, pendapatan sewa, performa unit konsol, dan rekonsiliasi metode pembayaran pada periode yang dipilih.') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm">
                <div class="flex items-center gap-1 rounded-full border border-surface-container-highest/60 p-0.5">
                    @foreach ($periods as $value => $label)
                        <a class="shift-chip {{ $period === $value ? 'shift-chip--active' : '' }}"
                            href="{{ route('admin.reports.index', ['period' => $value, 'kind' => $kind]) }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <button class="btn btn--lg btn--ghost" type="button" onclick="window.print()">
                    <span class="material-symbols-outlined text-lg text-primary">picture_as_pdf</span>
                    <span>{{ __('Cetak / PDF') }}</span>
                </button>

                <a class="btn btn--lg btn--primary" href="{{ route('admin.billing.index') }}">
                    <span class="material-symbols-outlined text-lg">sell</span>
                    <span>{{ __('Kelola Harga') }}</span>
                </a>
            </div>
        </section>

        {{-- ============ KARTU RINGKASAN ============ --}}
        <section class="grid grid-cols-1 gap-space-md sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($summary as $stat)
                <article class="stat-card">
                    <div class="flex items-start justify-between gap-space-sm">
                        <div class="flex min-w-0 flex-col">
                            <span class="stat-card__label">{{ $stat['label'] }}</span>

                            <div class="flex flex-wrap items-baseline gap-space-xs">
                                <span class="stat-card__value">{{ $stat['value'] }}</span>

                                @if (! empty($stat['suffix']))
                                    <span class="stat-card__suffix">{{ $stat['suffix'] }}</span>
                                @endif
                            </div>

                            @if (! empty($stat['delta']))
                                <span class="stat-card__delta {{ $stat['deltaClass'] }}">
                                    <span class="material-symbols-outlined text-sm">{{ $stat['deltaIcon'] }}</span>
                                    {{ $stat['delta'] }}
                                </span>
                            @endif
                        </div>

                        <div class="stat-card__icon {{ $stat['iconClass'] }}">
                            <span class="material-symbols-outlined text-xl">{{ $stat['icon'] }}</span>
                        </div>
                    </div>

                    <div class="mt-space-md border-t border-surface-container-highest/50 pt-space-sm">
                        <span class="text-body-sm text-body-sm text-outline">{{ $stat['note'] }}</span>
                    </div>
                </article>
            @endforeach
        </section>

        {{-- ============ ANALITIK: TREN + METODE BAYAR ============ --}}
        <section class="grid grid-cols-1 gap-space-md xl:grid-cols-12">
            {{-- Tren pendapatan harian --}}
            <div class="panel xl:col-span-8">
                <div class="panel__head">
                    <div class="panel__headline">
                        <div class="panel__icon">
                            <span class="material-symbols-outlined text-xl">query_stats</span>
                        </div>

                        <div class="text-center sm:text-left">
                            <h2 class="panel__title">{{ __('Tren Pendapatan Harian') }}</h2>
                            <span class="panel__subtitle">
                                {{ __('Akumulasi kas reservasi dan sesi bermain') }} &bull; {{ $periodLabel }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-space-md text-[11px] text-on-surface-variant">
                        <span class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-secondary"></span>
                            {{ __('Reservasi') }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-tertiary"></span>
                            {{ __('Sesi & Perpanjangan') }}
                        </span>
                    </div>
                </div>

                <div class="relative mt-space-sm h-56 w-full">
                    <div class="pointer-events-none absolute inset-0 flex flex-col justify-between opacity-15">
                        @for ($line = 0; $line < 5; $line++)
                            <div class="w-full border-b border-on-surface"></div>
                        @endfor
                    </div>

                    <div class="relative flex h-full items-end gap-1">
                        @foreach ($trend['days'] as $day)
                            <div class="group flex h-full flex-1 items-end"
                                title="{{ $day['label'] }} &bull; {{ $rupiah($day['total']) }}">
                                <div class="w-full" style="height: {{ $day['totalHeight'] }}%">
                                    @if ($day['total'] > 0)
                                        <div class="flex h-full w-full flex-col justify-end overflow-hidden rounded-t-sm">
                                            @if ($day['rental'] > 0)
                                                <div class="w-full bg-secondary"
                                                    style="height: {{ $day['rentalShare'] }}%"></div>
                                            @endif

                                            @if ($day['session'] > 0)
                                                <div class="w-full bg-tertiary"
                                                    style="height: {{ $day['sessionShare'] }}%"></div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="h-px w-full rounded bg-surface-container-highest"></div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-2 flex items-start gap-1 border-t border-surface-container-highest/50 pt-2">
                    @foreach ($trend['days'] as $day)
                        <div class="flex-1 text-center text-[9px] leading-tight text-outline">
                            {{ $day['showLabel'] ? $day['label'] : '' }}
                        </div>
                    @endforeach
                </div>

                <div class="mt-space-sm flex flex-col justify-between gap-2 text-body-sm text-body-sm text-outline sm:flex-row sm:items-center">
                    <span>
                        {{ __('Puncak pendapatan harian') }}
                        <strong class="font-semibold text-on-surface">{{ $rupiah($trend['max']) }}</strong>
                    </span>

                    <span class="tabular-nums">
                        {{ __('Rata-rata') }}
                        {{ $rupiah($trend['days'] === [] ? 0 : (int) round(collect($trend['days'])->avg('total'))) }}
                        {{ __('/ hari') }}
                    </span>
                </div>
            </div>

            {{-- Proporsi metode pembayaran --}}
            <div class="panel xl:col-span-4">
                <div class="panel__head">
                    <div class="panel__headline">
                        <div class="panel__icon">
                            <span class="material-symbols-outlined text-xl">credit_score</span>
                        </div>

                        <div class="text-center sm:text-left">
                            <h2 class="panel__title">{{ __('Proporsi Metode Bayar') }}</h2>
                            <span class="panel__subtitle">{{ __('Rekonsiliasi kanal pembayaran') }}</span>
                        </div>
                    </div>
                </div>

                @if ($channels === [])
                    <div class="empty empty--inline">
                        <div class="empty__icon">
                            <span class="material-symbols-outlined text-2xl">credit_card_off</span>
                        </div>

                        <span class="empty__title">{{ __('Belum ada transaksi') }}</span>
                        <p class="empty__text">
                            {{ __('Metode pembayaran akan terisi otomatis setelah kasir mencatat penerimaan pada periode ini.') }}
                        </p>
                    </div>
                @else
                    <div class="flex h-3 w-full overflow-hidden rounded-full bg-surface-container-highest">
                        @foreach ($channels as $index => $channel)
                            @php $palette = $channelPalette[$index % count($channelPalette)]; @endphp
                            <div class="h-full {{ $palette['bar'] }}"
                                style="width: {{ $channel['share'] }}%"
                                title="{{ $channel['label'] }}: {{ $channel['share'] }}%"></div>
                        @endforeach
                    </div>

                    <div class="mt-space-md flex flex-col gap-space-sm">
                        @foreach ($channels as $index => $channel)
                            @php $palette = $channelPalette[$index % count($channelPalette)]; @endphp
                            <div class="flex items-center justify-between gap-space-sm rounded-DEFAULT bg-surface-container px-space-md py-space-sm">
                                <div class="flex min-w-0 items-center gap-space-sm">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $palette['dot'] }}"></span>

                                    <div class="min-w-0">
                                        <div class="truncate text-label-md text-label-md text-on-surface">
                                            {{ $channel['label'] }}
                                        </div>
                                        <div class="text-[11px] text-outline">
                                            {{ __(':count transaksi', ['count' => $channel['count']]) }}
                                        </div>
                                    </div>
                                </div>

                                <div class="shrink-0 text-right">
                                    <div class="text-label-md text-label-md text-on-surface tabular-nums">
                                        {{ $channel['share'] }}%
                                    </div>
                                    <div class="text-[11px] {{ $palette['text'] }} tabular-nums">
                                        {{ $rupiah($channel['amount']) }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-space-md flex items-center justify-between border-t border-surface-container-highest/50 pt-space-sm">
                    <span class="flex items-center gap-1.5 text-[11px] text-on-surface">
                        <span class="material-symbols-outlined text-base text-secondary">verified</span>
                        {{ __(':count metode tercatat', ['count' => count($channels)]) }}
                    </span>

                    <span class="text-[11px] text-outline">{{ __('Auto-match') }}</span>
                </div>
            </div>
        </section>

        {{-- ============ PERFORMA UNIT ============ --}}
        <section class="panel">
            <div class="panel__head">
                <div class="panel__headline">
                    <div class="panel__icon">
                        <span class="material-symbols-outlined text-xl">leaderboard</span>
                    </div>

                    <div class="text-center sm:text-left">
                        <h2 class="panel__title">{{ __('Performa Unit Konsol') }}</h2>
                        <span class="panel__subtitle">
                            {{ __('Peringkat unit berdasarkan pendapatan') }} &bull; {{ $periodLabel }}
                        </span>
                    </div>
                </div>

                @if ($stations !== [])
                    <span class="badge badge--accent shrink-0">{{ __(':count unit produktif', ['count' => count($stations)]) }}</span>
                @endif
            </div>

            @if ($stations === [])
                <div class="empty empty--inline">
                    <div class="empty__icon">
                        <span class="material-symbols-outlined text-2xl">sports_esports</span>
                    </div>

                    <span class="empty__title">{{ __('Belum ada sesi bermain') }}</span>
                    <p class="empty__text">
                        {{ __('Performa unit muncul setelah ada sesi bermain atau pembayaran yang tercatat pada periode ini.') }}
                    </p>
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Stasiun & Spesifikasi') }}</th>
                                <th scope="col">{{ __('Tipe') }}</th>
                                <th scope="col">{{ __('Sesi') }}</th>
                                <th scope="col">{{ __('Total Jam') }}</th>
                                <th scope="col">{{ __('Rata-rata / Jam') }}</th>
                                <th scope="col">{{ __('Kontribusi') }}</th>
                                <th scope="col" class="text-right">{{ __('Pendapatan') }}</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-transparent font-body-sm text-body-sm">
                            @foreach ($stations as $station)
                                <tr>
                                    <td>
                                        <div class="table__code">{{ $station['code'] }}</div>
                                        <div class="table__meta">{{ $station['spec'] }}</div>
                                    </td>

                                    <td>
                                        <span class="badge {{ $station['private'] ? 'badge--accent' : 'badge--neutral' }}">
                                            {{ $station['type'] }}
                                        </span>
                                    </td>

                                    <td class="tabular-nums text-on-surface">
                                        {{ $station['sessions'] }}
                                    </td>

                                    <td class="tabular-nums text-on-surface">
                                        {{ __(':hours jam', ['hours' => number_format($station['hours'], 1, ',', '.')]) }}
                                    </td>

                                    <td class="tabular-nums text-on-surface-variant">
                                        {{ $rupiah($station['rate']) }}
                                    </td>

                                    <td>
                                        <div class="w-32">
                                            <div class="mb-1 flex items-center justify-between text-[10px]">
                                                <span class="text-secondary font-semibold tabular-nums">
                                                    {{ $station['share'] }}%
                                                </span>
                                                <span class="text-outline">{{ __('dari total') }}</span>
                                            </div>

                                            <div class="progress">
                                                <div class="progress__bar" style="width: {{ min($station['share'], 100) }}%"></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-right font-label-md text-label-md text-on-surface tabular-nums">
                                        {{ $rupiah($station['revenue']) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- ============ MUTASI TRANSAKSI ============ --}}
        <section class="panel">
            <div class="flex flex-col gap-space-md border-b border-surface-container-highest/50 pb-space-md lg:flex-row lg:items-center lg:justify-between">
                <div class="panel__headline">
                    <div class="panel__icon">
                        <span class="material-symbols-outlined text-xl">receipt_long</span>
                    </div>

                    <div class="text-center sm:text-left">
                        <h2 class="panel__title">{{ __('Mutasi Transaksi & Audit Kas') }}</h2>
                        <span class="panel__subtitle">
                            {{ __(':count transaksi pada periode ini', ['count' => $ledger->total()]) }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-col gap-space-sm sm:flex-row sm:items-center">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach ($ledgerKinds as $value => $label)
                            <a class="filter-chip {{ $kind === $value ? 'filter-chip--active' : '' }}"
                                href="{{ route('admin.reports.index', ['period' => $period, 'kind' => $value]) }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <form method="GET" action="{{ route('admin.reports.index') }}"
                        class="flex items-center gap-space-xs">
                        <input type="hidden" name="period" value="{{ $period }}">
                        <input type="hidden" name="kind" value="{{ $kind }}">

                        <input class="input w-full sm:w-64" type="search" name="search"
                            value="{{ $search }}" placeholder="{{ __('Cari stasiun / referensi / metode') }}">

                        <button class="btn btn--ghost" type="submit" aria-label="{{ __('Cari transaksi') }}">
                            <span class="material-symbols-outlined text-base">search</span>
                        </button>
                    </form>
                </div>
            </div>

            @if ($ledger->isEmpty())
                <div class="empty empty--inline">
                    <div class="empty__icon">
                        <span class="material-symbols-outlined text-2xl">
                            {{ $search !== '' ? 'search_off' : 'receipt_long' }}
                        </span>
                    </div>

                    <span class="empty__title">
                        {{ $search !== '' ? __('Tidak ada transaksi yang cocok') : __('Belum ada mutasi kas') }}
                    </span>

                    <p class="empty__text">
                        @if ($search !== '')
                            {{ __('Ubah kata kunci atau ganti tab kategori untuk melihat transaksi lain.') }}
                        @else
                            {{ __('Penerimaan dari reservasi, sesi walk-in, dan perpanjangan waktu akan tercatat di sini beserta nominalnya.') }}
                        @endif
                    </p>

                    @if ($search !== '')
                        <a class="btn btn--lg btn--ghost mt-space-xs"
                            href="{{ route('admin.reports.index', ['period' => $period, 'kind' => $kind]) }}">
                            {{ __('Reset Pencarian') }}
                        </a>
                    @endif
                </div>
            @else
                <div class="table-wrap mt-space-sm">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Waktu & Tanggal') }}</th>
                                <th scope="col">{{ __('Referensi') }}</th>
                                <th scope="col">{{ __('Rincian Transaksi') }}</th>
                                <th scope="col">{{ __('Metode Bayar') }}</th>
                                <th scope="col">{{ __('Stasiun') }}</th>
                                <th scope="col" class="text-right">{{ __('Jumlah') }}</th>
                                <th scope="col" class="text-center">{{ __('Status') }}</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-transparent font-body-sm text-body-sm">
                            @foreach ($ledger as $payment)
                                @php
                                    $meta = $kindMeta[$payment->kind] ?? ['label' => ucfirst($payment->kind), 'icon' => 'payments'];
                                @endphp

                                <tr>
                                    <td>
                                        <div class="table__code">{{ $adminClock($payment->paid_at) }} {{ $adminTimezoneLabel ?? 'WIB' }}</div>
                                        <div class="table__meta">{{ $payment->paid_at?->locale($adminLocale ?? 'id')->isoFormat('D MMM Y') }}</div>
                                    </td>

                                    <td>
                                        <div class="table__code font-mono">
                                            #PAY-{{ str_pad((string) $payment->id, 4, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div class="table__meta">{{ $meta['label'] }}</div>
                                    </td>

                                    <td>
                                        <div class="flex items-center gap-space-xs">
                                            <span class="material-symbols-outlined text-base text-secondary">
                                                {{ $meta['icon'] }}
                                            </span>
                                            <span class="table__primary">
                                                {{ $payment->description ?: $meta['label'].' '.__('unit').' '.($payment->unit?->station_code ?? __('umum')) }}
                                            </span>
                                        </div>

                                        @if ($payment->reservation)
                                            <div class="table__meta">
                                                {{ __('Booking') }} {{ $payment->reservation->booking_code }}
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge badge--neutral">
                                            {{ $payment->method ?: __('Tanpa metode') }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="table__primary">
                                            {{ $payment->unit?->station_code ?? __('Umum') }}
                                        </div>
                                        <div class="table__meta">
                                            {{ $payment->unit?->consoleType?->name ?? __('Layanan umum') }}
                                        </div>
                                    </td>

                                    <td class="text-right font-label-md text-label-md text-on-surface tabular-nums">
                                        {{ $rupiah($payment->amount) }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge badge--paid justify-center">{{ __('Diterima') }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-space-sm flex flex-col justify-between gap-space-sm border-t border-surface-container-highest/50 pt-space-md text-body-sm text-body-sm text-on-surface-variant sm:flex-row sm:items-center">
                    <span>
                        {{ __('Menampilkan') }}
                        <strong class="font-semibold text-on-surface">{{ $ledger->firstItem() }}</strong>
                        -
                        <strong class="font-semibold text-on-surface">{{ $ledger->lastItem() }}</strong>
                        {{ __('dari') }}
                        <strong class="font-semibold text-on-surface">{{ $ledger->total() }}</strong>
                        {{ __('transaksi') }}
                    </span>

                    @if ($ledger->hasPages())
                        <div class="flex items-center gap-space-xs">
                            @if ($ledger->onFirstPage())
                                <span class="btn btn--quiet opacity-50">{{ __('Sebelumnya') }}</span>
                            @else
                                <a class="btn btn--quiet" href="{{ $ledger->previousPageUrl() }}">{{ __('Sebelumnya') }}</a>
                            @endif

                            <span class="px-space-xs tabular-nums text-outline">
                                {{ $ledger->currentPage() }} / {{ $ledger->lastPage() }}
                            </span>

                            @if ($ledger->hasMorePages())
                                <a class="btn btn--quiet" href="{{ $ledger->nextPageUrl() }}">{{ __('Berikutnya') }}</a>
                            @else
                                <span class="btn btn--quiet opacity-50">{{ __('Berikutnya') }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </section>

        {{-- ============ CATATAN REKONSILIASI ============ --}}
        <section class="flex flex-col justify-between gap-space-md rounded-card border border-surface-container-highest/60 bg-surface-container-low p-space-md md:flex-row md:items-center">
            <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined mt-0.5 text-lg text-outline">info</span>

                <div>
                    <div class="text-label-lg text-label-lg text-on-surface">{{ __('Cara Baca Laporan') }}</div>
                    <div class="text-body-sm text-body-sm text-outline">
                        {{ __('Angka diambil langsung dari transaksi kas pada rentang tanggal aktif. Laporan mengikuti shift operasional yang sedang berjalan di :branch.', ['branch' => $node['branch']]) }}
                    </div>
                </div>
            </div>

            <div class="grid w-full grid-cols-2 gap-space-sm md:w-auto md:grid-cols-3">
                <div class="health-chip">
                    <span class="material-symbols-outlined text-base text-secondary">receipt_long</span>
                    <div class="flex flex-col">
                        <span class="health-chip__label">{{ __('Transaksi') }}</span>
                        <span class="health-chip__value">{{ $ledger->total() }}</span>
                    </div>
                </div>

                <div class="health-chip">
                    <span class="material-symbols-outlined text-base text-secondary">credit_score</span>
                    <div class="flex flex-col">
                        <span class="health-chip__label">{{ __('Metode') }}</span>
                        <span class="health-chip__value">{{ count($channels) }}</span>
                    </div>
                </div>

                <div class="health-chip">
                    <span class="material-symbols-outlined text-base text-secondary">calendar_month</span>
                    <div class="flex flex-col">
                        <span class="health-chip__label">{{ __('Periode') }}</span>
                        <span class="health-chip__value">{{ $periods[$period] }}</span>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

</body>
</html>
