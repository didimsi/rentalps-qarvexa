{{--
    ============================================================================
    SIDEBAR SHARED — navigasi yang sama persis di semua halaman admin.
    ----------------------------------------------------------------------------
    $activeNav menentukan menu mana yang ditandai aktif (route name).
    $node      berisi info cabang arena.
    ============================================================================
--}}
@php
    $navigation = [
        ['label' => __('Dashboard'), 'icon' => 'dashboard', 'route' => 'admin.dashboard'],
        ['label' => __('Kelola Stasiun & Unit PS'), 'icon' => 'sports_esports', 'route' => 'admin.stations.index'],
        ['label' => __('Antrean & Reservasi Masuk'), 'icon' => 'confirmation_number', 'route' => null],
        ['label' => __('Kasir & Transaksi POS'), 'icon' => 'point_of_sale', 'route' => null],
        ['label' => __('Billing & Paket Rental'), 'icon' => 'timer', 'route' => 'admin.billing.index'],
        ['label' => __('Laporan & Keuangan'), 'icon' => 'query_stats', 'route' => 'admin.reports.index'],
        ['label' => __('Pengaturan Sistem'), 'icon' => 'settings', 'route' => 'admin.settings.index'],
    ];
@endphp

<aside class="sidebar" data-sidebar>
    <div class="flex flex-col">
        {{-- Logo & wordmark --}}
        <div class="sidebar__brand">
            <img class="h-11 w-11 rounded-lg object-contain"
                src="{{ $node['logo'] }}"
                alt="{{ __('Logo QARVEXA Arena Hub') }}"
                width="44"
                height="44">

            <div class="flex flex-col">
                <span class="sidebar__wordmark">QARVEXA</span>
                <span class="sidebar__tagline">{{ __('Arena Hub OPS') }}</span>
            </div>
        </div>

        <div class="px-space-md py-space-sm">
            <div class="sidebar__section-label">{{ __('Inti Operasional') }}</div>
        </div>

        <nav class="sidebar__nav" aria-label="{{ __('Navigasi utama') }}">
            @foreach ($navigation as $item)
                @if ($item['route'] !== null)
                    @php
                        $isActive = request()->routeIs($item['route']);
                    @endphp

                    <a class="nav-link {{ $isActive ? 'nav-link--active' : '' }}"
                        href="{{ route($item['route']) }}"
                        @if ($isActive) aria-current="page" @endif>
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    {{-- TODO: ganti menjadi <a href> saat route modul POS & antrean tersedia --}}
                    <span class="nav-link--disabled" aria-disabled="true" title="{{ __('Modul segera hadir') }}">
                        <span class="flex min-w-0 items-center gap-space-sm">
                            <span class="material-symbols-outlined text-xl" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </span>
                        <span class="shrink-0 font-mono text-[10px] uppercase tracking-wider">{{ __('Segera') }}</span>
                    </span>
                @endif
            @endforeach
        </nav>
    </div>

    {{-- Kartu status node --}}
    <div class="flex flex-col">
        <div class="sidebar__node">
            <div class="mb-space-xs flex items-center justify-between text-[11px] tracking-wide">
                <span class="font-medium text-secondary">
                    {{ __('Node Aktif') }}
                </span>

                <span class="tabular-nums text-outline">{{ $node['latency'] }}</span>
            </div>

            <div class="truncate text-label-md font-semibold text-on-surface">{{ $node['branch'] }}</div>
            <div class="sidebar__node-id truncate text-body-sm text-outline">{{ __('Node ID') }}: {{ $node['nodeId'] }}</div>
        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('admin.logout') }}" class="px-space-md pb-space-md">
            @csrf
            <button type="submit" class="btn btn--lg btn--block">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">logout</span>
                <span>{{ __('Keluar') }}</span>
            </button>
        </form>
    </div>
</aside>

<div class="sidebar__scrim" data-sidebar-scrim></div>
