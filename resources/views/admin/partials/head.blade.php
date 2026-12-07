{{--
    ============================================================================
    HEAD SHARED — dipakai oleh semua halaman dalam area admin.
    ----------------------------------------------------------------------------
    Pemakaian: @include('admin.partials.head', ['pageTitle' => 'Judul'])
    ============================================================================
--}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $pageTitle }} • QARVEXA Arena Hub</title>

<link rel="icon" href="/favicon.ico">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

{{-- Selaras dengan halaman publik: Manrope (judul), Inter (UI), JetBrains Mono (kode/timer) --}}
<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap">

@vite(['resources/css/admin-dashboard.css', 'resources/js/admin-dashboard.js'])

@stack('adminScripts')
