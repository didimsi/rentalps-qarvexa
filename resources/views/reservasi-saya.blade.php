<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya - QARVEXA</title>
    <meta name="description" content="Riwayat reservasi dan transaksi booking unit PlayStation kamu di QARVEXA.">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "surface-dim": "#dff2f4",
                        "surface": "#eefafb",
                        "surface-raised": "#ffffff",
                        "surface-card": "#ffffff",
                        "surface-card-subtle": "#e3f5f7",
                        "surface-card-high": "#d6eef1",
                        "surface-border": "#c7e6ea",
                        "surface-border-subtle": "#d6eef1",
                        "brand-orange": "#ff6b2c",
                        "accent-cyan": "#006b7d",
                        "accent-cyan-bright": "#06b6d4",
                        "on-surface": "#0b1230",
                        "on-surface-muted": "#3f5c63",
                        "on-surface-subtle": "#54717a"
                    },
                    fontFamily: {
                        "sans": ["Inter", "sans-serif"],
                        "headline": ["Manrope", "sans-serif"],
                        "mono": ["JetBrains Mono", "monospace"]
                    },
                    boxShadow: {
                        "panel": "0 24px 48px -32px rgba(1, 9, 48, 0.4)"
                    }
                }
            }
        };
    </script>
    <style>
        html, body { margin: 0; padding: 0; }
        ::-webkit-scrollbar { display: none; }
        .font-headline { font-family: "Manrope", sans-serif; }
        .font-mono { font-family: "JetBrains Mono", monospace; }
        .glass-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(227, 245, 247, 0.92) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
    </style>
</head>

@php
    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
        'checked_in' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
        'no_show' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
    $paymentStyles = [
        'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'dp' => 'bg-amber-50 text-amber-700 border-amber-200',
        'unpaid' => 'bg-rose-50 text-rose-700 border-rose-200',
    ];
@endphp

<body class="bg-surface text-on-surface font-sans antialiased min-h-screen flex flex-col">
    @include('partials.navbar', [
        'current' => 'reservasi-saya',
        'theme' => 'light',
        'ctaHref' => route('reservasi'),
        'ctaLabel' => 'Booking Lagi',
    ])

    <main class="flex-1 pt-20 w-full">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">

            <section class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-card-subtle border border-surface-border w-fit mb-4">
                        <span class="w-2 h-2 rounded-full {{ $isOpenNow ? 'bg-emerald-500 animate-pulse' : 'bg-brand-orange' }}"></span>
                        <span class="font-mono text-[10px] text-accent-cyan font-semibold tracking-widest uppercase">
                            {{ $isOpenNow ? 'Arena Buka Sekarang' : 'Arena Tutup Sekarang' }}
                        </span>
                    </div>
                    <p class="font-mono text-accent-cyan text-xs tracking-[0.2em] mb-3 uppercase">Riwayat Transaksi</p>
                    <h1 class="font-headline text-3xl md:text-4xl font-extrabold tracking-tight mb-3 text-on-surface">
                        Reservasi Saya
                    </h1>
                    <p class="text-on-surface-muted max-w-2xl text-sm md:text-base">
                        Semua riwayat booking dan transaksi kamu di QARVEXA tampil di sini.
                    </p>
                </div>
                <a href="{{ route('reservasi') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-orange px-5 py-3 font-headline text-sm font-bold text-white shadow-[0_10px_22px_-10px_rgba(255,107,44,0.65)] hover:-translate-y-0.5 transition-all">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>Buat Reservasi Baru</span>
                </a>
            </section>

            <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <div class="glass-card border border-surface-border rounded-2xl p-5 shadow-panel">
                    <p class="font-mono text-[11px] uppercase tracking-widest text-on-surface-subtle mb-2">Total Reservasi</p>
                    <p class="font-headline text-3xl font-extrabold text-on-surface">{{ $reservations->count() }}</p>
                </div>
                <div class="glass-card border border-surface-border rounded-2xl p-5 shadow-panel">
                    <p class="font-mono text-[11px] uppercase tracking-widest text-on-surface-subtle mb-2">Total Transaksi</p>
                    <p class="font-headline text-3xl font-extrabold text-on-surface">Rp {{ number_format($reservations->sum('total_amount'), 0, ',', '.') }}</p>
                </div>
                <div class="glass-card border border-surface-border rounded-2xl p-5 shadow-panel">
                    <p class="font-mono text-[11px] uppercase tracking-widest text-on-surface-subtle mb-2">Sudah Dibayar</p>
                    <p class="font-headline text-3xl font-extrabold text-accent-cyan">Rp {{ number_format($reservations->sum('paid_amount'), 0, ',', '.') }}</p>
                </div>
            </section>

            <section class="glass-card border border-surface-border rounded-2xl shadow-panel overflow-hidden">
                <div class="px-5 py-4 border-b border-surface-border bg-white/60 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-accent-cyan">receipt_long</span>
                        <h2 class="font-headline text-lg font-bold text-on-surface">Daftar Riwayat</h2>
                    </div>
                    <span class="font-mono text-xs text-on-surface-subtle">{{ $reservations->count() }} data</span>
                </div>

                @if ($reservations->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-card-subtle border border-surface-border text-accent-cyan">
                            <span class="material-symbols-outlined text-[28px]">event_busy</span>
                        </div>
                        <p class="font-headline text-lg font-bold text-on-surface mb-1">Belum ada reservasi</p>
                        <p class="text-sm text-on-surface-muted mb-5">Riwayat booking yang kamu buat saat login akan muncul di sini.</p>
                        <a href="{{ route('reservasi') }}" class="inline-flex items-center gap-2 rounded-full bg-accent-cyan px-5 py-2.5 font-sans text-sm font-semibold text-white hover:bg-[#005463] transition-colors">
                            Booking Sekarang
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[860px] text-left">
                            <thead>
                                <tr class="border-b border-surface-border bg-surface-card-subtle/60">
                                    <th class="px-5 py-3 font-mono text-[11px] font-semibold uppercase tracking-widest text-on-surface-subtle">Kode</th>
                                    <th class="px-5 py-3 font-mono text-[11px] font-semibold uppercase tracking-widest text-on-surface-subtle">Unit</th>
                                    <th class="px-5 py-3 font-mono text-[11px] font-semibold uppercase tracking-widest text-on-surface-subtle">Jadwal</th>
                                    <th class="px-5 py-3 font-mono text-[11px] font-semibold uppercase tracking-widest text-on-surface-subtle">Durasi</th>
                                    <th class="px-5 py-3 font-mono text-[11px] font-semibold uppercase tracking-widest text-on-surface-subtle">Total</th>
                                    <th class="px-5 py-3 font-mono text-[11px] font-semibold uppercase tracking-widest text-on-surface-subtle">Pembayaran</th>
                                    <th class="px-5 py-3 font-mono text-[11px] font-semibold uppercase tracking-widest text-on-surface-subtle">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-border-subtle bg-white/50">
                                @foreach ($reservations as $reservation)
                                    <tr class="hover:bg-surface-card-subtle/40 transition-colors">
                                        <td class="px-5 py-4">
                                            <p class="font-mono text-sm font-semibold text-on-surface">{{ $reservation->booking_code }}</p>
                                            <p class="text-[11px] text-on-surface-subtle mt-0.5">{{ $reservation->created_at?->format('d M Y, H:i') }}</p>
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="text-sm font-semibold text-on-surface">{{ $reservation->unit?->station_code ?? 'Unit dihapus' }}</p>
                                            <p class="text-[11px] text-on-surface-subtle mt-0.5">{{ $reservation->unit?->consoleType?->name ?? '-' }}</p>
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="text-sm text-on-surface">{{ $reservation->scheduled_start?->translatedFormat('l, d M Y') }}</p>
                                            <p class="font-mono text-[11px] text-on-surface-subtle mt-0.5">{{ $reservation->timeRange() }}</p>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="font-mono text-sm text-on-surface">{{ $reservation->duration_minutes }} mnt</span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="text-sm font-semibold text-on-surface">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</p>
                                            <p class="text-[11px] text-on-surface-subtle mt-0.5">{{ $reservation->payment_method ?: '-' }}</p>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-mono text-[10px] font-semibold uppercase tracking-wide {{ $paymentStyles[$reservation->payment_status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                                {{ $reservation->paymentStatusLabel() }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-mono text-[10px] font-semibold uppercase tracking-wide {{ $statusStyles[$reservation->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                                {{ $reservation->statusLabel() }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </main>
</body>
</html>
