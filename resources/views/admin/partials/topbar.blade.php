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
        <button class="icon-button hidden max-lg:flex" type="button" data-sidebar-toggle aria-label="{{ __('Buka menu') }}">
            <span class="material-symbols-outlined">menu</span>
        </button>

        <div class="topbar__breadcrumb">
            <span class="material-symbols-outlined text-lg text-outline">lan</span>
            <span>{{ $node['branch'] }}</span>
            <span class="text-outline/50">/</span>
            <span class="text-on-surface">{{ $pageTitle }}</span>
        </div>

        <div class="topbar__shift">
            <span class="h-1.5 w-1.5 rounded-full bg-primary-container"></span>
            <span data-shift-label>{{ $activeShift['label'] }}</span>
        </div>
    </div>

    <div class="topbar__actions">
        <span class="hidden text-body-sm text-body-sm tabular-nums text-outline sm:block" data-clock>--:--:--</span>

        <button class="icon-button" type="button" aria-label="{{ __('Notifikasi') }}">
            <span class="material-symbols-outlined">notifications</span>
            <span class="icon-button__dot"></span>
        </button>

        <div class="user-chip">
            <div class="hidden text-right leading-tight sm:block">
                <div class="text-label-md text-label-md text-on-surface">{{ $operator['name'] }}</div>
                <div class="text-[11px] tracking-wide text-outline">{{ $operator['role'] }}</div>
            </div>

            <img class="h-8 w-8 rounded-full object-cover" src="{{ $operator['avatar'] }}" alt="{{ __('Foto operator :name', ['name' => $operator['name']]) }}">
        </div>
    </div>
</header>
