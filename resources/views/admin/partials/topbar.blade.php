{{--
    ============================================================================
    TOPBAR SHARED — breadcrumbs, jam, dan identitas operator.
    ----------------------------------------------------------------------------
    Variabel yang diharapkan:
      $pageTitle   : judul halaman aktif untuk breadcrumb
      $node        : info cabang arena
      $shifts      : daftar shift operasional
      $operator    : admin yang sedang login
    ============================================================================
--}}
@php
    $currentHour = (int) now()->format('G');
    $activeShift = ($currentHour >= 8 && $currentHour < 20) ? $shifts[0] : $shifts[1];
@endphp

<header class="topbar" data-admin-clock
    data-locale="{{ $adminLocale ?? 'id' }}"
    data-time-format="{{ $adminTimeFormat ?? '24' }}"
    data-timezone="{{ $adminTimezone ?? 'Asia/Jakarta' }}"
    data-timezone-label="{{ $adminTimezoneLabel ?? 'WIB' }}">
    <div class="flex items-center gap-space-md">
        <button class="icon-button hidden min-h-[44px] min-w-[44px] max-lg:flex" type="button" data-sidebar-toggle aria-label="{{ __('Buka menu navigasi') }}">
            <span class="material-symbols-outlined" aria-hidden="true">menu</span>
        </button>

        <div class="topbar__breadcrumb">
            <span class="material-symbols-outlined text-lg text-outline" aria-hidden="true">lan</span>
            <span>{{ $node['branch'] }}</span>
            <span class="text-outline/50">/</span>
            <span class="font-semibold text-on-surface">{{ $pageTitle }}</span>
        </div>

        <div class="topbar__shift">
            <span data-shift-label>{{ $activeShift['label'] }}</span>
        </div>
    </div>

    <div class="topbar__actions">
        <span class="hidden text-body-sm tabular-nums text-outline sm:block" data-clock>--:--:--</span>

        <div class="user-chip">
            <div class="hidden text-right leading-tight sm:block">
                <div class="text-label-md font-semibold text-on-surface">{{ $operator['name'] }}</div>
                <div class="text-[11px] tracking-wide text-outline">{{ $operator['role'] }}</div>
            </div>

            <img class="h-8 w-8 rounded-full object-cover"
                src="{{ $operator['avatar'] }}"
                alt="{{ __('Foto operator :name', ['name' => $operator['name']]) }}"
                width="32"
                height="32">
        </div>
    </div>
</header>
