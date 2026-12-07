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
            <img class="h-16 w-auto object-contain" src="{{ $node['logo'] }}" alt="{{ __('Logo QARVEXA Arena Hub') }}">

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
                @php
                    $isActive = $item['route'] !== null && request()->routeIs($item['route']);
                    $href = $item['route'] !== null ? route($item['route']) : '#';
                @endphp

                <a class="nav-link {{ $isActive ? 'nav-link--active' : '' }}"
                    href="{{ $href }}"
                    @if ($isActive) aria-current="page" @endif
                    @if ($item['route'] === null) aria-disabled="true" @endif>
                    <span class="material-symbols-outlined text-xl">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Kartu status node --}}
    <div class="sidebar__node">
        <div class="mb-space-xs flex items-center justify-between text-[11px] tracking-wide">
            <span class="flex items-center gap-1.5 text-secondary">
                <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                {{ __('Gateway online') }}
            </span>

            <span class="tabular-nums text-outline">{{ $node['latency'] }}</span>
        </div>

        <div class="truncate text-label-md text-label-md text-on-surface">{{ $node['branch'] }}</div>
        <div class="sidebar__node-id truncate text-body-sm text-body-sm text-outline">{{ __('Node ID') }}: {{ $node['nodeId'] }}</div>
    </div>

    {{-- Logout --}}
    <form method="POST" action="{{ route('admin.logout') }}" class="mt-space-sm px-space-md pb-space-md">
        @csrf
        <button type="submit" class="btn btn--lg btn--block btn--ghost">
            <span class="material-symbols-outlined text-lg">logout</span>
            <span>{{ __('Keluar') }}</span>
        </button>
    </form>
</aside>

<div class="sidebar__scrim" data-sidebar-scrim></div>
