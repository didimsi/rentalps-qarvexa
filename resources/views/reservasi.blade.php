<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="web_standard" name="shell-type">
    <title>Booking Station PlayStation - QARVEXA</title>
    <meta name="description"
        content="Booking online unit PlayStation di QARVEXA. Pilih unit, tanggal, jam mulai, dan paket sesuai harga yang diatur admin.">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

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
                        "brand-orange-hover": "#ff8a4c",
                        "accent-cyan": "#006b7d",
                        "accent-cyan-bright": "#06b6d4",
                        "tertiary": "#4f56c9",
                        "on-primary-container": "#002b33",
                        "on-surface": "#0b1230",
                        "on-surface-muted": "#3f5c63",
                        "on-surface-subtle": "#54717a"
                    },
                    fontFamily: {
                        "sans": ["Inter", "sans-serif"],
                        "headline": ["Manrope", "sans-serif"],
                        "body": ["Inter", "sans-serif"],
                        "mono": ["JetBrains Mono", "monospace"]
                    },
                    boxShadow: {
                        "glow-cyan-sm": "0 8px 20px -12px rgba(6, 182, 212, 0.35)",
                        "glow-cyan": "0 12px 28px -14px rgba(6, 182, 212, 0.45)",
                        "panel": "0 24px 48px -32px rgba(1, 9, 48, 0.4)"
                    }
                }
            }
        };
    </script>

    <style>
        @layer base {
            html, body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main > :first-child {
                margin-top: 0 !important;
            }

            main > :last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }

        [x-cloak] {
            display: none !important;
        }

        .font-headline {
            font-family: "Manrope", sans-serif;
        }

        .font-body {
            font-family: "Inter", sans-serif;
        }

        .font-mono {
            font-family: "JetBrains Mono", monospace;
        }

        .glow-cyan {
            box-shadow: 0 12px 28px -14px rgba(6, 182, 212, 0.45);
        }

        .glow-cyan-sm {
            box-shadow: 0 8px 20px -12px rgba(6, 182, 212, 0.35);
        }

        .glass-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(227, 245, 247, 0.92) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        /* Slot jam yang sudah lewat tidak offered ke customer. */
        .slot-disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }

        /* Saat "Unduh PDF" dipakai, hanya e-ticket yang ikut tercetak. */
        @media print {
            body {
                background: #ffffff !important;
            }

            body * {
                visibility: hidden !important;
            }

            #success-ticket,
            #success-ticket * {
                visibility: visible !important;
            }

            #success-ticket {
                position: absolute !important;
                inset: 0 auto auto 0 !important;
                width: 100% !important;
                margin: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .success-no-print {
                display: none !important;
            }
        }
    </style>

    <script>
        const calendar = {!! Js::from($calendar) !!};

        const units = {!! Js::from($units->mapWithKeys(fn ($unit) => [
            $unit->id => [
                'station_code' => $unit->station_code,
                'console_type_id' => $unit->console_type_id,
                'console_name' => $unit->consoleType?->name ?? 'Konsol',
            ],
        ])) !!};

        const plans = {!! Js::from($ratePlans->mapWithKeys(fn ($plan) => [
            $plan->id => [
                'name' => $plan->name,
                'console_type_id' => $plan->console_type_id,
                'duration_minutes' => $plan->duration_minutes,
                'duration_label' => $plan->durationLabel(),
                'price_text' => $rupiah($plan->price),
                'savings_text' => $plan->savingsAgainst()
                    ? '-'.$rupiah($plan->savingsAgainst())
                    : null,
            ],
        ])) !!};

        const bookedSchedules = {!! Js::from($bookedByUnit) !!};

        const defaults = {!! Js::from([
            'unit_id' => old('unit_id'),
            'rate_plan_id' => old('rate_plan_id'),
            'date' => old('reservation_date', now()->format('Y-m-d')),
            'start_time' => old('start_time'),
            'payment_method' => old('payment_method', \App\Models\Payment::METHOD_QRIS),
            'zero_price' => $rupiah(0),
            'today' => now()->format('Y-m-d'),
            'now_minutes' => now()->hour * 60 + now()->minute,
            'success' => (bool) $successReservation,
            'success_code' => $successReservation?->booking_code,
        ]) !!};

        document.addEventListener("alpine:init", () => {
            window.Alpine.data("reservationForm", () => ({
                consoleTypeId: null,
                unitId: defaults.unit_id,
                ratePlanId: defaults.rate_plan_id,
                date: defaults.date,
                startTime: defaults.start_time,
                customerName: {!! Js::from(old('customer_name')) !!},
                paymentMethod: defaults.payment_method,
                showConfirm: false,
                showSuccess: defaults.success,
                successCode: defaults.success_code,
                copied: false,
                showScreenshotTip: false,
                now: new Date(),
                nowTicker: null,
                calendar: calendar,
                units: units,
                plans: plans,
                bookedSchedules: bookedSchedules,

                init() {
                    /* Unit terpilih mengembalikan tab konsolnya, supaya paket
                       tetap tampil setelah validation error. */
                    this.consoleTypeId = this.selectedUnit
                        ? this.selectedUnit.console_type_id
                        : this.firstConsoleTypeId;

                    if (! this.date) {
                        this.date = this.firstOpenDate ?? defaults.today;
                    }

                    /* Jam berjalan membuat notifikasi "sedang dimainkan"
                       muncul tepat saat jadwal mulai, tanpa perlu refresh. */
                    this.nowTicker = setInterval(() => {
                        this.now = new Date();
                    }, 1000);
                },

                destroy() {
                    if (this.nowTicker) clearInterval(this.nowTicker);
                },

                get firstConsoleTypeId() {
                    const first = Object.values(this.units)[0];
                    return first ? first.console_type_id : null;
                },

                get firstOpenDate() {
                    const day = this.calendar.find((item) => ! item.is_closed);
                    return day ? day.date : null;
                },

                get selectedDay() {
                    return this.calendar.find((item) => item.date === this.date) ?? null;
                },

                get selectedUnit() {
                    return this.unitId ? this.units[this.unitId] ?? null : null;
                },

                get selectedUnitCode() {
                    return this.selectedUnit ? this.selectedUnit.station_code : null;
                },

                get selectedUnitType() {
                    return this.selectedUnit ? this.selectedUnit.console_name : null;
                },

                get selectedDayLabel() {
                    return this.selectedDay ? this.selectedDay.full : null;
                },

                get selectedPlan() {
                    return this.ratePlanId ? this.plans[this.ratePlanId] ?? null : null;
                },

                get consoleTypePlans() {
                    return Object.values(this.plans).filter(
                        (plan) => plan.console_type_id === this.consoleTypeId
                    );
                },

                toMinutes(time) {
                    const [hour, minute] = time.split(":").map(Number);
                    return hour * 60 + minute;
                },

                /* Slot yang jam mulainya sudah lewat langsung dikunci. Bandingkan
                   dalam menit penuh supaya slot pada menit yang sedang berjalan
                   tetap bisa dipilih, sama seperti now()->startOfMinute() di
                   ReservationController. */
                get nowMinutes() {
                    return this.now.getHours() * 60 + this.now.getMinutes();
                },

                isSlotLocked(time) {
                    if (this.date !== defaults.today) return false;
                    return this.toMinutes(time) < this.nowMinutes;
                },

                bookingsForSelectedUnit() {
                    if (! this.unitId) return [];
                    return this.bookedSchedules[this.unitId] ?? [];
                },

                get bookedToday() {
                    if (! this.unitId || ! this.date) return [];

                    const dayStart = new Date(`${this.date}T00:00:00`);
                    const dayEnd = new Date(dayStart.getTime() + 24 * 60 * 60 * 1000);

                    const now = this.now;

                    return this.bookingsForSelectedUnit().filter((booking) => {
                        return new Date(booking.start) < dayEnd
                            && new Date(booking.end) > dayStart
                            && new Date(booking.end) > now;
                    });
                },

                get liveBooking() {
                    /* Notifikasi "sedang dimainkan" hanya untuk jadwal hari ini.
                       Memilih tanggal lain tidak boleh memunculkannya. */
                    if (! this.unitId || this.date !== defaults.today) return null;

                    return this.bookingsForSelectedUnit().find((booking) => {
                        return this.bookingIsLive(booking);
                    }) ?? null;
                },

                unitLiveBooking(unitId) {
                    if (this.date !== defaults.today) return null;

                    const bookings = this.bookedSchedules[unitId] ?? [];

                    return bookings.find((booking) => {
                        return new Date(booking.start) <= this.now
                            && this.now < new Date(booking.end);
                    }) ?? null;
                },

                unitLiveRange(unitId) {
                    return this.unitLiveBooking(unitId)?.range ?? '';
                },

                get otherBookings() {
                    return this.bookedToday.filter((booking) => ! this.bookingIsLive(booking));
                },

                slotWindow(time, durationMinutes) {
                    const start = new Date(`${this.date}T${time}:00`);

                    return [start, new Date(start.getTime() + durationMinutes * 60 * 1000)];
                },

                /* Bentrok durasi paket: dipakai untuk menahan submit, bukan
                   untuk mewarnai slot. Slot "Penuh" hanya mengikuti jadwal
                   yang benar-benar sudah dibooking. */
                slotHasPlanConflict(time) {
                    if (! this.unitId || ! this.date || ! this.selectedPlan) return false;

                    const [start, end] = this.slotWindow(time, this.selectedPlan.duration_minutes);

                    return this.bookingsForSelectedUnit().some((booking) => {
                        return start < new Date(booking.end) && end > new Date(booking.start);
                    });
                },

                slotIsBooked(time) {
                    if (! this.unitId || ! this.date) return false;

                    const slot = new Date(`${this.date}T${time}:00`);

                    return this.bookingsForSelectedUnit().some((booking) => {
                        return new Date(booking.start) <= slot && slot < new Date(booking.end);
                    });
                },

                isSlotUnavailable(time) {
                    return this.isSlotLocked(time) || this.slotIsBooked(time);
                },

                bookingIsLive(booking) {
                    if (this.date !== defaults.today) return false;

                    return new Date(booking.start) <= this.now
                        && this.now < new Date(booking.end);
                },

                bookingLabel(booking) {
                    return `Tidak tersedia ${booking.range} WIB`;
                },

                copySuccessCode() {
                    if (! this.successCode) return;

                    navigator.clipboard.writeText(this.successCode).then(() => {
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2000);
                    }).catch(() => {
                        this.copied = false;
                    });
                },

                printSuccess() {
                    window.print();
                },

                unitIsSelected(id) {
                    return Number(this.unitId) === Number(id);
                },

                unitInActiveTab(consoleTypeId) {
                    return Number(this.consoleTypeId) === Number(consoleTypeId);
                },

                pickConsoleType(consoleTypeId) {
                    this.consoleTypeId = consoleTypeId;
                    this.unitId = null;
                    this.ratePlanId = null;
                },

                pickUnit(unit) {
                    if (! unit.bookable) return;
                    this.unitId = unit.id;
                    this.ratePlanId = null;
                },

                pickDate(date) {
                    if (! this.isDateLocked(date)) this.date = date;
                },

                isDateLocked(date) {
                    const day = this.calendar.find((item) => item.date === date);
                    return ! day || day.is_closed;
                },

                pickTime(time) {
                    if (this.isSlotUnavailable(time)) return;
                    this.startTime = this.startTime === time ? null : time;
                },

                get endTime() {
                    if (! this.startTime || ! this.selectedPlan) return "--:--";

                    const total = this.toMinutes(this.startTime)
                        + this.selectedPlan.duration_minutes;
                    const hour = Math.floor(total / 60) % 24;

                    return `${String(hour).padStart(2, "0")}:${String(total % 60).padStart(2, "0")}`;
                },

                get sessionLabel() {
                    if (! this.startTime || ! this.selectedPlan) return "Belum dipilih";

                    return `${this.startTime} - ${this.endTime} WIB (${this.selectedPlan.duration_label})`;
                },

                get totalText() {
                    return this.selectedPlan ? this.selectedPlan.price_text : defaults.zero_price;
                },

                get canSubmit() {
                    return Boolean(
                        this.unitId
                        && this.ratePlanId
                        && this.date
                        && this.startTime
                        && ! this.isSlotUnavailable(this.startTime)
                        && ! this.slotHasPlanConflict(this.startTime)
                        && this.customerName.trim().length > 0
                        && this.paymentMethod
                    );
                },

                submit() {
                    if (this.showConfirm && this.canSubmit) this.$el.submit();
                },
            }));
        });
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-surface font-body text-on-surface-muted antialiased selection:bg-accent-cyan-bright selection:text-on-primary-container">

    <!-- Header Navigation -->
    @include('partials.navbar', [
        'current' => 'reservasi',
        'theme' => 'light',
        'ctaHref' => '#form-reservasi',
        'ctaLabel' => 'Reservasi Sekarang',
    ])

    <!-- Main Content -->
    <main class="w-full pt-24 bg-surface min-h-screen">
        <div class="flex flex-col w-full">
            <section class="relative w-full px-4 sm:px-8 lg:px-12 pt-6 pb-20">

                <!-- Background ambient glow -->
                <div
                    class="absolute top-10 left-1/3 w-96 h-96 bg-accent-cyan-bright/10 rounded-full blur-3xl pointer-events-none -z-0">
                </div>

                <!-- Header Info Bar -->
                <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 relative z-10">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-accent-cyan/40 bg-surface-card text-accent-cyan font-mono text-xs uppercase tracking-wider mb-3">
                            <span class="w-2 h-2 rounded-full bg-accent-cyan-bright animate-pulse shadow-[0_0_6px_#06b6d4]"></span>
                            Direct Console Booking System
                        </div>
                        <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface tracking-tight">
                            Booking Station PlayStation
                        </h1>
                        <p class="font-body text-sm sm:text-base text-on-surface-muted mt-1.5">
                            Pilih station, tentukan slot waktu real-time, dan kunci jadwal bermain Anda tanpa antre.
                        </p>
                    </div>

                    <!-- Status Indicators -->
                    <div class="flex items-center gap-4 bg-surface-card px-4 py-2.5 rounded-xl border border-surface-border">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-accent-cyan-bright shadow-[0_0_8px_rgba(6,182,212,0.6)]"></span>
                            <span class="font-body text-xs text-on-surface-muted font-medium">Tersedia</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-on-surface-subtle/50"></span>
                            <span class="font-body text-xs text-on-surface-subtle">Maintenance</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-orange shadow-[0_0_10px_rgba(255,107,44,0.6)]"></span>
                            <span class="font-body text-xs text-brand-orange font-semibold">Pilihan Anda</span>
                        </div>
                    </div>
                </div>

                <!-- Flash & Error -->
                @if (session('success'))
                    <div
                        class="relative z-10 mb-6 flex items-start gap-3 rounded-2xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-800">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px]">check_circle</span>
                        <div>
                            <p class="font-headline font-semibold text-emerald-900">Reservasi Berhasil</p>
                            <p class="mt-0.5 text-sm leading-relaxed text-emerald-700">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="relative z-10 mb-6 flex items-start gap-3 rounded-2xl border border-rose-300 bg-rose-50 p-4 text-rose-800">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px]">error</span>
                        <div>
                            <p class="font-headline font-semibold text-rose-900">Reservasi Belum Berhasil</p>
                            <ul class="mt-1 list-inside list-disc space-y-0.5 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form id="form-reservasi" action="{{ route('reservasi.store') }}" method="POST"
                    class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start relative z-10"
                    x-data="reservationForm" @submit.prevent="submit">
                    @csrf

                    <noscript>
                        <div
                            class="mb-6 flex items-start gap-3 rounded-2xl border border-brand-orange/40 bg-brand-orange/10 p-4 text-on-surface-muted">
                            <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-brand-orange">javascript</span>
                            <p class="text-sm leading-relaxed">
                                Halaman ini memakai JavaScript untuk memfilter unit, tanggal, dan jam. Aktifkan
                                JavaScript di browser untuk bisa mengirim reservasi.
                            </p>
                        </div>
                    </noscript>

                    <!-- Left Column: Steps -->
                    <div class="lg:col-span-8 flex flex-col gap-6">

                        <!-- Step 01: Unit Selection -->
                        <div
                            class="bg-surface-card rounded-2xl p-5 sm:p-7 border border-surface-border flex flex-col gap-5 shadow-panel">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex items-center justify-center w-8 h-8 rounded-lg bg-accent-cyan-bright text-on-primary-container font-headline text-sm font-bold shadow-glow-cyan-sm">01</span>
                                    <div>
                                        <h2 class="font-headline text-lg sm:text-xl text-on-surface font-bold">
                                            Pilih Unit PlayStation</h2>
                                        <p class="font-body text-xs sm:text-sm text-on-surface-muted">
                                            Unit hanya bisa dipilih dari data yang sudah diinput admin.
                                        </p>
                                    </div>
                                </div>

                                <!-- Console Type Toggle -->
                                @if ($consoleTabs->isNotEmpty())
                                    <div
                                        class="inline-flex p-1 bg-surface-card-subtle rounded-xl border border-surface-border self-start sm:self-auto">
                                        @foreach ($consoleTabs as $tab)
                                            <button type="button"
                                                @click="pickConsoleType({{ $tab['id'] }})"
                                                :class="Number(consoleTypeId) === {{ $tab['id'] }}
                                                    ? 'px-4 py-1.5 font-headline text-xs sm:text-sm font-bold rounded-lg bg-accent-cyan-bright text-on-primary-container transition-all flex items-center gap-1.5 shadow-glow-cyan-sm'
                                                    : 'px-4 py-1.5 font-headline text-xs sm:text-sm font-medium rounded-lg text-on-surface-muted hover:text-on-surface hover:bg-surface-card-high transition-all flex items-center gap-1.5'">
                                                <span class="material-symbols-outlined text-[16px]">
                                                    {{ $tab['icon'] }}
                                                </span>
                                                {{ $tab['name'] }} ({{ $tab['count'] }} Unit)
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Unit Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-1">
                                @forelse ($units as $unit)
                                    @php
                                        $bookable = $unit->isBookable();
                                        $unitPlans = $unit->consoleType?->activeRatePlans ?? collect();
                                        $cheapest = $unitPlans->sortBy('price')->first();
                                        $displaySummary = $unit->display?->summary();
                                    @endphp
                                    <button type="button"
                                        x-show="unitInActiveTab({{ $unit->console_type_id }})"
                                        x-cloak
                                        @click="pickUnit(@js(['id' => $unit->id, 'bookable' => $bookable]))"
                                        @disabled(! $bookable)
                                        :class="unitIsSelected({{ $unit->id }})
                                            ? 'bg-surface-card-subtle border-2 border-accent-cyan glow-cyan'
                                            : 'bg-surface-card border border-surface-border'"
                                        class="p-4 rounded-xl transition-all flex flex-col justify-between min-h-52 text-left group {{ $bookable ? 'cursor-pointer hover:border-accent-cyan/50 hover:bg-surface-card-subtle' : 'cursor-not-allowed opacity-50' }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <span
                                                    class="font-headline text-2xl font-extrabold tracking-tight group-hover:text-accent-cyan transition-colors {{ $bookable ? 'text-on-surface' : 'text-on-surface-subtle' }}">{{ $unit->station_code }}</span>
                                                @if ($unit->seat_label)
                                                    <span
                                                        class="font-mono text-[11px] uppercase block mt-0.5 {{ $bookable ? 'text-on-surface-subtle' : 'text-on-surface-subtle' }}">{{ $unit->seat_label }}</span>
                                                @endif
                                            </div>

                                            <span x-show="unitLiveBooking({{ $unit->id }})" x-cloak
                                                class="inline-flex items-center gap-1.5 whitespace-nowrap px-2.5 py-1 rounded-full bg-rose-100 border border-rose-300 text-rose-700 font-mono text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                                Tidak tersedia
                                            </span>

                                            <span x-show="unitIsSelected({{ $unit->id }}) && ! unitLiveBooking({{ $unit->id }})" x-cloak
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-accent-cyan-bright text-on-primary-container font-mono text-[11px] font-bold shadow-glow-cyan-sm">
                                                <span class="material-symbols-outlined text-[13px]">check_circle</span>
                                                Dipilih
                                            </span>

                                            <span x-show="! unitIsSelected({{ $unit->id }}) && {{ $bookable ? 'true' : 'false' }} && ! unitLiveBooking({{ $unit->id }})" x-cloak
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-accent-cyan-bright/10 border border-accent-cyan/40 text-accent-cyan font-mono text-[11px]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-accent-cyan-bright shadow-[0_0_6px_#06b6d4]"></span>
                                                Tersedia
                                            </span>

                                            <span x-show="! {{ $bookable ? 'true' : 'false' }}" x-cloak
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-card-high border border-surface-border text-on-surface-subtle font-mono text-[11px]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-on-surface-subtle"></span>
                                                Maintenance
                                            </span>
                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <div x-show="unitLiveBooking({{ $unit->id }})" x-cloak
                                                class="flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2 py-1.5 font-body text-[11px] text-rose-700">
                                                <span class="material-symbols-outlined text-[14px] text-rose-500">schedule</span>
                                                <span>Dimainkan <span class="font-mono font-semibold"
                                                        x-text="unitLiveRange({{ $unit->id }})"></span> WIB</span>
                                            </div>
                                            <div class="flex items-center gap-1.5 font-body text-xs">
                                                <span
                                                    class="material-symbols-outlined text-[16px] {{ $bookable ? 'text-accent-cyan' : 'text-on-surface-subtle' }}">tv</span>
                                                <span class="{{ $bookable ? 'text-on-surface-muted' : 'text-on-surface-subtle' }}">
                                                    {{ $displaySummary ?: $unit->consoleType?->name ?? 'Monitor belum diisi' }}
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between pt-2 text-xs border-t"
                                                :class="unitIsSelected({{ $unit->id }}) ? 'border-accent-cyan/40' : 'border-surface-border'">
                                                <span class="{{ $bookable ? 'text-on-surface-muted' : 'text-on-surface-subtle' }}">
                                                    {{ $unit->is_private ? 'Private Booth' : ($unit->consoleType?->name ?? '-') }}
                                                </span>
                                                <span
                                                    class="font-mono font-semibold {{ $bookable ? 'text-on-surface' : 'text-on-surface-subtle' }}">{{ $cheapest ? $rupiah($cheapest->price) : '-' }}</span>
                                            </div>
                                        </div>
                                    </button>
                                @empty
                                    <div
                                        class="col-span-full flex flex-col items-center justify-center rounded-xl border border-dashed border-surface-border bg-surface-card-subtle p-8 text-center">
                                        <span class="material-symbols-outlined text-[40px] text-on-surface-subtle">grid_off</span>
                                        <p class="mt-3 font-headline text-base font-semibold text-on-surface">
                                            Belum ada unit PS yang diinput</p>
                                        <p class="mt-1 max-w-sm text-xs text-on-surface-subtle">
                                            Admin perlu menambahkan unit PS terlebih dahulu.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Step 02: Schedule & Slots -->
                        <div
                            class="bg-surface-card rounded-2xl p-5 sm:p-7 border border-surface-border flex flex-col gap-5 shadow-panel">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-accent-cyan-bright text-on-primary-container font-headline text-sm font-bold shadow-glow-cyan-sm">02</span>
                                <div>
                                    <h2 class="font-headline text-lg sm:text-xl text-on-surface font-bold">Tentukan Jadwal Main</h2>
                                    <p class="font-body text-xs sm:text-sm text-on-surface-muted">
                                        Pilih tanggal dan slot jam mulai sesuai jam operasional admin.
                                    </p>
                                </div>
                            </div>

                            <!-- Date Picker Chips -->
                            <div class="flex flex-col gap-2">
                                <label class="font-mono text-xs text-on-surface-subtle uppercase tracking-wider">Pilih Tanggal</label>
                                <input type="hidden" name="reservation_date" :value="date">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach ($calendar as $day)
                                        <button type="button"
                                            @click="pickDate('{{ $day['date'] }}')"
                                            :class="date === '{{ $day['date'] }}'
                                                ? 'bg-accent-cyan-bright border-2 border-accent-cyan-bright text-on-primary-container font-semibold glow-cyan-sm'
                                                : 'bg-surface-card-subtle border border-surface-border text-on-surface hover:border-accent-cyan/50 hover:bg-surface-card-high'"
                                            class="flex flex-col items-center py-3 px-3 rounded-xl transition-all text-center disabled:opacity-40 disabled:cursor-not-allowed"
                                            @disabled($day['is_closed'])>
                                            <span class="font-mono text-[10px] tracking-wider"
                                                :class="date === '{{ $day['date'] }}' ? 'text-on-primary-container/80' : 'text-on-surface-subtle'">{{ $day['is_closed'] ? 'Tutup' : $day['eyebrow'] }}</span>
                                            <span class="font-headline text-base sm:text-lg font-bold my-0.5"
                                                :class="date === '{{ $day['date'] }}' ? 'text-on-primary-container' : 'text-on-surface'">{{ $day['day'] }}</span>
                                            <span class="font-body text-xs"
                                                :class="date === '{{ $day['date'] }}' ? 'text-on-primary-container/80' : 'text-on-surface-subtle'">{{ $day['weekday'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Time Slots -->
                            <div class="flex flex-col gap-2 pt-2">
                                <div class="flex items-center justify-between">
                                    <label class="font-mono text-xs text-on-surface-subtle uppercase tracking-wider">Jam Mulai
                                        Bermain</label>
                                    <span class="font-mono text-xs text-accent-cyan flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-accent-cyan-bright shadow-[0_0_6px_#06b6d4]"></span>
                                        Sesi Berjalan Lancar
                                    </span>
                                </div>

                                <input type="hidden" name="start_time" :value="startTime">

                                <template x-if="selectedDay && selectedDay.slots.length">
                                    <div class="flex flex-col gap-3">
                                        <div class="grid grid-cols-4 sm:grid-cols-8 gap-2">
                                            <template x-for="slot in selectedDay.slots" :key="slot">
                                                <button type="button"
                                                    @click="pickTime(slot)"
                                                    :class="slotIsBooked(slot)
                                                        ? 'bg-rose-50 border border-rose-300 text-rose-600 font-bold'
                                                        : (startTime === slot
                                                            ? 'bg-accent-cyan-bright border border-accent-cyan-bright text-on-primary-container font-bold shadow-glow-cyan-sm'
                                                            : 'bg-surface-card-subtle border border-surface-border text-on-surface-muted hover:border-accent-cyan/50 hover:bg-surface-card-high')"
                                                    :class="{ 'slot-disabled': isSlotUnavailable(slot) }"
                                                    class="py-2 px-1 rounded-lg text-center font-mono text-xs sm:text-sm font-medium transition-all"
                                                    x-text="slotIsBooked(slot) ? 'Penuh' : slot"></button>
                                            </template>
                                        </div>

                                        <div x-show="! unitId" x-cloak
                                            class="rounded-xl border border-surface-border bg-surface-card-subtle p-3 text-xs text-on-surface-subtle">
                                            Pilih unit terlebih dahulu untuk melihat jam yang tidak tersedia.
                                        </div>

                                        <div x-show="liveBooking" x-cloak
                                            class="rounded-xl border border-amber-300 bg-amber-50 p-3">
                                            <div class="flex items-start gap-2">
                                                <span
                                                    class="material-symbols-outlined mt-0.5 text-[18px] text-amber-600">sports_esports</span>
                                                <div class="flex flex-col gap-1">
                                                    <p class="font-headline text-xs font-bold text-amber-800">
                                                        Sedang dimainkan sekarang
                                                    </p>
                                                    <p class="font-body text-xs leading-relaxed text-amber-700">
                                                        <span class="font-semibold" x-text="selectedUnitCode"></span>
                                                        sedang dimainkan dari
                                                        <span class="font-semibold"
                                                            x-text="liveBooking ? liveBooking.start_time : ''"></span>
                                                        sampai selesai
                                                        (<span class="font-semibold"
                                                            x-text="liveBooking ? liveBooking.end_time : ''"></span>
                                                        WIB). Silakan pilih jam setelah sesi selesai.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="unitId && otherBookings.length" x-cloak
                                            class="rounded-xl border border-rose-200 bg-rose-50 p-3">
                                            <div class="flex items-start gap-2">
                                                <span
                                                    class="material-symbols-outlined mt-0.5 text-[18px] text-rose-500">event_busy</span>
                                                <div class="flex flex-col gap-1">
                                                    <p class="font-headline text-xs font-bold text-rose-700">
                                                        Sebagian jam tidak tersedia
                                                    </p>
                                                    <template x-for="booking in otherBookings" :key="booking.start">
                                                        <p class="font-body text-xs text-rose-600"
                                                            x-text="bookingLabel(booking)"></p>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>

                                        <p x-show="startTime && slotHasPlanConflict(startTime)" x-cloak
                                            class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs font-semibold text-rose-700">
                                            Jam mulai yang dipilih bentrok dengan jadwal lain untuk durasi paket ini.
                                            Silakan pilih jam lain.
                                        </p>
                                    </div>
                                </template>

                                <p class="py-4 text-center text-xs text-on-surface-subtle"
                                    x-show="selectedDay && ! selectedDay.slots.length">
                                    Arena tutup pada tanggal ini. Pilih tanggal lain.
                                </p>

                                <input type="hidden" name="unit_id" :value="unitId">
                                <input type="hidden" name="rate_plan_id" :value="ratePlanId">
                            </div>
                        </div>

                        <!-- Step 03: Paket Harga -->
                        <div
                            class="bg-surface-card rounded-2xl p-5 sm:p-7 border border-surface-border flex flex-col gap-5 shadow-panel">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-accent-cyan-bright text-on-primary-container font-headline text-sm font-bold shadow-glow-cyan-sm">03</span>
                                <div>
                                    <h2 class="font-headline text-lg sm:text-xl text-on-surface font-bold">Pilih Paket Harga</h2>
                                    <p class="font-body text-xs sm:text-sm text-on-surface-muted">
                                        Harga dan durasi mengikuti paket yang diinput admin untuk tipe konsol unit ini.
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @forelse ($ratePlans->groupBy('console_type_id') as $typeId => $plans)
                                    <div class="contents" x-show="unitInActiveTab({{ $typeId }})">
                                        @foreach ($plans as $plan)
                                            @php
                                                $savings = $plan->savingsAgainst();
                                                $savingsPercent = $plan->savingsPercent();
                                            @endphp
                                            <button type="button" @click="ratePlanId = {{ $plan->id }}"
                                                :class="ratePlanId === {{ $plan->id }}
                                                    ? 'bg-surface-card-subtle border-2 border-accent-cyan glow-cyan-sm relative overflow-hidden'
                                                    : 'bg-surface-card-subtle border border-surface-border hover:border-accent-cyan/50 hover:bg-surface-card-high'"
                                                class="p-4 rounded-xl transition-all flex flex-col justify-between text-left relative">
                                                @if ($savings && $savingsPercent)
                                                    <div
                                                        class="absolute top-0 right-0 bg-accent-cyan-bright text-on-primary-container font-mono text-[9px] px-2 py-0.5 rounded-bl uppercase font-bold tracking-wider">
                                                        Hemat {{ $savingsPercent }}%
                                                    </div>
                                                @endif

                                                <span
                                                    class="font-mono text-xs {{ $savings && $savingsPercent ? 'text-brand-orange font-bold' : 'text-on-surface-subtle' }}">{{ $plan->isPackage() ? 'PAKET' : 'STANDARD' }}</span>
                                                <span
                                                    class="font-headline text-2xl font-extrabold text-on-surface my-1">{{ $plan->durationLabel() }}</span>
                                                <span class="font-mono text-xs text-on-surface font-semibold">
                                                    {{ $rupiah($plan->price) }}</span>
                                                @if ($plan->description)
                                                    <span class="font-body text-[11px] text-on-surface-subtle mt-0.5">
                                                        {{ $plan->description }}</span>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                @empty
                                    <p class="col-span-full py-4 text-center text-xs text-on-surface-subtle">
                                        Belum ada paket aktif. Hubungi admin untuk menambahkan paket.
                                    </p>
                                @endforelse
                            </div>

                            <div x-show="! consoleTypeId"
                                class="py-4 text-center text-xs text-on-surface-subtle bg-surface-card-subtle rounded-xl border border-dashed border-surface-border">
                                Pilih unit terlebih dahulu untuk melihat paket yang tersedia.
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Sticky Summary -->
                    <div class="lg:col-span-4 lg:sticky lg:top-24">
                        <div
                            class="glass-card rounded-2xl p-5 sm:p-7 border border-surface-border shadow-panel flex flex-col gap-5 relative overflow-hidden">
                            <div
                                class="absolute -right-16 -top-16 w-48 h-48 bg-accent-cyan-bright/10 rounded-full blur-3xl pointer-events-none">
                            </div>
                            <div
                                class="absolute -left-16 -bottom-16 w-48 h-48 bg-brand-orange/10 rounded-full blur-3xl pointer-events-none">
                            </div>

                            <!-- Summary Header -->
                            <div
                                class="flex items-center justify-between pb-3 border-b border-surface-border relative z-10">
                                <div>
                                    <span class="font-mono text-[11px] text-on-surface-subtle uppercase tracking-wider block">
                                        Ringkasan Reservasi</span>
                                    <span class="inline-flex items-center gap-1 font-body text-xs text-accent-cyan font-semibold">
                                        <span x-text="selectedUnitCode ?? 'Belum ada unit'"></span>
                                    </span>
                                </div>
                                <span
                                    class="font-headline text-3xl font-extrabold text-accent-cyan tracking-tight"
                                    x-text="selectedUnitCode ?? '--'"></span>
                            </div>

                            <!-- Unit Details Info -->
                            <div
                                class="bg-surface-card-subtle border border-surface-border p-4 rounded-xl flex flex-col gap-3 relative z-10">
                                <div class="flex items-center justify-between font-body text-xs sm:text-sm gap-3">
                                    <span class="text-on-surface-muted flex items-center gap-1.5 shrink-0">
                                        <span class="material-symbols-outlined text-[16px] text-accent-cyan">sports_esports</span>
                                        Tipe Unit
                                    </span>
                                    <span class="text-on-surface font-semibold text-right truncate"
                                        x-text="selectedUnitType ?? '-'"></span>
                                </div>
                                <div class="flex items-center justify-between font-body text-xs sm:text-sm gap-3">
                                    <span class="text-on-surface-muted flex items-center gap-1.5 shrink-0">
                                        <span class="material-symbols-outlined text-[16px] text-accent-cyan">calendar_today</span>
                                        Tanggal
                                    </span>
                                    <span class="text-on-surface font-semibold text-right"
                                        x-text="selectedDayLabel ?? '-'"></span>
                                </div>
                                <div class="flex items-center justify-between font-body text-xs sm:text-sm gap-3">
                                    <span class="text-on-surface-muted flex items-center gap-1.5 shrink-0">
                                        <span class="material-symbols-outlined text-[16px] text-accent-cyan">schedule</span>
                                        Sesi Main
                                    </span>
                                    <span class="text-on-surface font-semibold text-right" x-text="sessionLabel"></span>
                                </div>
                            </div>

                            <!-- Price Breakdown -->
                            <div class="flex flex-col gap-2.5 font-body text-xs sm:text-sm relative z-10">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-on-surface-muted" x-text="selectedPlan ? selectedPlan.name : 'Paket belum dipilih'"></span>
                                    <span class="text-on-surface font-mono shrink-0" x-text="totalText"></span>
                                </div>

                                <div class="flex items-center justify-between text-emerald-600 font-medium"
                                    x-show="selectedPlan && selectedPlan.savings_text" x-cloak>
                                    <span class="flex items-center gap-1">Hemat Promo Paket</span>
                                    <span class="font-mono font-semibold" x-text="selectedPlan ? selectedPlan.savings_text : ''"></span>
                                </div>

                                <div class="flex items-center justify-between text-on-surface-muted">
                                    <span>Metode Pembayaran</span>
                                    <span class="font-mono text-on-surface" x-text="paymentMethod"></span>
                                </div>

                                <div class="h-px w-full bg-surface-border my-1"></div>

                                <div class="flex items-baseline justify-between pt-1">
                                    <div>
                                        <span
                                            class="font-headline text-xs uppercase block font-bold text-on-surface-muted tracking-wider">Total Pembayaran</span>
                                        <span class="font-mono text-[10px] text-on-surface-subtle">Lunas saat konfirmasi</span>
                                    </div>
                                    <span class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface"
                                        x-text="totalText"></span>
                                </div>
                            </div>

                            <!-- Nama Pemesan: satu-satunya isian manual -->
                            <div class="flex flex-col gap-2 pt-1 relative z-10">
                                <label for="customer_name"
                                    class="font-mono text-[11px] text-on-surface-subtle uppercase tracking-wider">Nama Pemesan</label>
                                <input type="text" id="customer_name" name="customer_name" required maxlength="100"
                                    x-model="customerName"
                                    placeholder="Contoh: Dimas Arya"
                                    class="w-full px-4 py-3 rounded-xl bg-surface-card border border-surface-border focus:border-accent-cyan focus:ring-2 focus:ring-accent-cyan/30 font-body text-sm text-on-surface placeholder-on-surface-subtle/60 outline-none transition-all">
                                @error('customer_name')
                                    <p class="font-body text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- CTA Button -->
                            <button type="button" @click="showConfirm = true" :disabled="! canSubmit"
                                class="w-full mt-1 py-3.5 px-6 rounded-xl bg-accent-cyan-bright hover:bg-accent-cyan text-on-primary-container hover:text-white font-headline text-sm sm:text-base font-bold flex items-center justify-center gap-2.5 transition-all shadow-glow-cyan-sm hover:shadow-glow-cyan active:scale-98 disabled:opacity-45 disabled:cursor-not-allowed disabled:shadow-none">
                                <span>Konfirmasi Reservasi</span>
                                <span class="material-symbols-outlined text-[20px]">sports_esports</span>
                            </button>

                            <div
                                class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-card-subtle border border-surface-border text-on-surface-subtle font-body text-[11px] leading-relaxed relative z-10">
                                <span
                                    class="material-symbols-outlined text-[16px] text-accent-cyan flex-shrink-0 mt-0.5">verified_user</span>
                                <span>
                                    Code booking diterbitkan setelah konfirmasi. Tunjukkan ke kasir saat check-in, unit
                                    di-hold maksimal 15 menit dari jadwal.
                                </span>
                            </div>
                        </div>
                    </div>

                    @php
                        $methodIcons = [
                            \App\Models\Payment::METHOD_QRIS => 'qr_code_2',
                            \App\Models\Payment::METHOD_TRANSFER => 'account_balance',
                            \App\Models\Payment::METHOD_EWALLET => 'account_balance_wallet',
                        ];
                    @endphp

                    <!-- Modal Konfirmasi & Pembayaran -->
                    <div x-show="showConfirm" x-cloak @keydown.escape.window="showConfirm = false"
                        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" role="dialog"
                        aria-modal="true" aria-labelledby="modal-konfirmasi-title">
                        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="showConfirm = false"></div>

                        <div class="relative z-10 w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-surface-card border border-surface-border shadow-panel p-5 sm:p-7 flex flex-col gap-5"
                            @click.stop>
                            <!-- Header -->
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-3">
                                    <span
                                        class="flex items-center justify-center w-10 h-10 rounded-xl bg-accent-cyan-bright/15 text-accent-cyan">
                                        <span class="material-symbols-outlined">payments</span>
                                    </span>
                                    <div>
                                        <h3 id="modal-konfirmasi-title"
                                            class="font-headline text-lg font-bold text-on-surface">Konfirmasi &amp; Pembayaran</h3>
                                        <p class="font-body text-xs text-on-surface-subtle">Periksa kembali detail reservasi
                                            sebelum menyelesaikan pembayaran.</p>
                                    </div>
                                </div>
                                <button type="button" @click="showConfirm = false"
                                    class="p-1.5 rounded-lg text-on-surface-subtle hover:text-on-surface hover:bg-surface-card-high transition-colors"
                                    aria-label="Tutup">
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>
                            </div>

                            <!-- Ringkasan -->
                            <div
                                class="bg-surface-card-subtle border border-surface-border rounded-xl p-4 flex flex-col gap-2.5 font-body text-xs sm:text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-on-surface-muted">Unit</span>
                                    <span class="text-on-surface font-semibold text-right">
                                        <span x-text="selectedUnitCode ?? '-'"></span>
                                        <span class="text-on-surface-subtle font-normal"
                                            x-text="selectedUnitType ? ' • ' + selectedUnitType : ''"></span>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-on-surface-muted">Jadwal</span>
                                    <span class="text-on-surface font-semibold text-right"
                                        x-text="selectedDayLabel ?? '-'"></span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-on-surface-muted">Sesi Main</span>
                                    <span class="text-on-surface font-semibold text-right" x-text="sessionLabel"></span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-on-surface-muted">Paket</span>
                                    <span class="text-on-surface font-semibold text-right"
                                        x-text="selectedPlan ? selectedPlan.name : '-'"></span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-on-surface-muted">Nama Pemesan</span>
                                    <span class="text-on-surface font-semibold text-right"
                                        x-text="customerName || '-'"></span>
                                </div>
                            </div>

                            <!-- Metode Pembayaran -->
                            <div class="flex flex-col gap-2">
                                <span
                                    class="font-mono text-[11px] uppercase tracking-wider text-on-surface-subtle">Metode Pembayaran</span>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    @foreach ($paymentMethods as $methodValue => $methodLabel)
                                        <label class="cursor-pointer">
                                            <input class="peer sr-only" type="radio" name="payment_method"
                                                value="{{ $methodValue }}" x-model="paymentMethod"
                                                @checked(old('payment_method', \App\Models\Payment::METHOD_QRIS) === $methodValue)>
                                            <span
                                                class="flex flex-col items-center gap-1.5 rounded-xl border-2 p-3 text-center transition-all"
                                                :class="paymentMethod === '{{ $methodValue }}'
                                                    ? 'border-accent-cyan bg-accent-cyan-bright/10 text-on-surface'
                                                    : 'border-surface-border bg-surface-card text-on-surface-muted hover:border-accent-cyan/50'">
                                                <span
                                                    class="material-symbols-outlined text-[20px] text-accent-cyan">{{ $methodIcons[$methodValue] ?? 'payments' }}</span>
                                                <span class="font-headline text-xs font-semibold">{{ $methodLabel }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('payment_method')
                                    <p class="font-body text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Total -->
                            <div class="flex items-baseline justify-between border-t border-surface-border pt-3">
                                <span
                                    class="font-headline text-xs uppercase font-bold text-on-surface-muted tracking-wider">Total
                                    Pembayaran</span>
                                <span class="font-headline text-2xl font-extrabold text-on-surface"
                                    x-text="totalText"></span>
                            </div>

                            <!-- Aksi -->
                            <div class="flex flex-col-reverse sm:flex-row gap-2">
                                <button type="button" @click="showConfirm = false"
                                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-surface-card-subtle border border-surface-border text-on-surface-muted hover:text-on-surface hover:bg-surface-card-high font-headline text-sm font-semibold transition-all">
                                    Batal
                                </button>
                                <button type="submit" :disabled="! canSubmit"
                                    class="flex-1 w-full px-5 py-3 rounded-xl bg-accent-cyan-bright hover:bg-accent-cyan text-on-primary-container hover:text-white font-headline text-sm font-bold flex items-center justify-center gap-2 transition-all shadow-glow-cyan-sm hover:shadow-glow-cyan active:scale-98 disabled:opacity-45 disabled:cursor-not-allowed disabled:shadow-none">
                                    <span>Bayar &amp; Selesaikan</span>
                                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    @if ($successReservation)
                        @php
                            $successUnit = $successReservation->unit;
                            $successHours = intdiv($successReservation->duration_minutes, 60);
                            $successMinutes = $successReservation->duration_minutes % 60;
                            $successDuration = trim(
                                ($successHours ? $successHours.' Jam' : '').
                                ($successMinutes ? ' '.$successMinutes.' Menit' : '')
                            );
                        @endphp

                        <!-- Popup Reservasi Berhasil + Bukti Pembayaran -->
                        <div x-show="showSuccess" x-cloak @keydown.escape.window="showSuccess = false"
                            class="fixed inset-0 z-[60] flex items-start justify-center overflow-y-auto p-3 sm:p-6"
                            role="dialog" aria-modal="true" aria-labelledby="modal-sukses-title">
                            <div class="fixed inset-0 bg-black/75 backdrop-blur-sm"></div>

                            <div
                                class="relative z-10 my-auto w-full max-w-4xl overflow-hidden rounded-2xl border border-[#263282] bg-[#121745] p-4 text-slate-100 shadow-[0_24px_80px_rgba(3,6,30,0.85)] sm:p-6">
                                <button type="button" @click="showSuccess = false"
                                    class="success-no-print absolute right-3 top-3 z-20 rounded-lg border border-[#263282] bg-[#192160] p-1.5 text-slate-300 transition-colors hover:text-white"
                                    aria-label="Tutup">
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>

                                <div class="flex flex-col items-center gap-2 pb-4 text-center">
                                    <div
                                        class="flex h-14 w-14 items-center justify-center rounded-full border border-[#00d2ff]/50 bg-[#192160] text-emerald-400 shadow-[0_0_30px_rgba(0,210,255,0.28)]">
                                        <span class="material-symbols-outlined text-3xl">check_circle</span>
                                    </div>
                                    <div
                                        class="inline-flex items-center gap-2 rounded-full border border-[#00d2ff]/40 bg-[#141a4e] px-3 py-1 font-mono text-[10px] uppercase tracking-widest text-emerald-300">
                                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400"></span>
                                        Pembayaran Lunas
                                    </div>
                                    <h2 id="modal-sukses-title" class="font-headline text-2xl font-extrabold text-white">
                                        Reservasi Berhasil
                                    </h2>
                                    <p class="max-w-lg text-xs leading-relaxed text-slate-300">
                                        Unit sudah dikunci sesuai jadwal. Simpan bukti pembayaran ini dengan
                                        <span class="font-semibold text-[#38bdf8]">screenshot</span> atau
                                        <span class="font-semibold text-[#38bdf8]">unduh PDF</span>, lalu tunjukkan
                                        kode booking ke kasir saat check-in.
                                    </p>
                                </div>

                                <div class="success-no-print mb-4 flex items-start gap-2.5 rounded-xl border border-amber-400/40 bg-amber-500/10 p-3 text-left">
                                    <span class="material-symbols-outlined mt-0.5 text-[18px] text-amber-300">photo_camera</span>
                                    <p class="text-xs leading-relaxed text-amber-100">
                                        <span class="font-bold">Penting:</span> screenshot popup ini atau tekan
                                        tombol <span class="font-semibold">Unduh PDF</span> sebelum menutup. Bukti
                                        berisi kode booking, jadwal, dan status pembayaran.
                                    </p>
                                </div>

                                <!-- E-Ticket -->
                                <div id="success-ticket"
                                    class="overflow-hidden rounded-2xl border border-[#263282] bg-[#192160]">
                                    <div class="flex h-1.5 w-full overflow-hidden bg-[#263282]">
                                        <div class="w-2/5 bg-gradient-to-r from-[#ff6525] via-[#ff7a36] to-[#00d2ff]"></div>
                                        <div class="w-3/5"></div>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-12">
                                        <div
                                            class="flex flex-col gap-5 border-b border-[#263282] p-5 lg:col-span-8 lg:border-b-0 lg:border-r lg:p-6">
                                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#263282] pb-3">
                                                <div class="flex items-center gap-2.5">
                                                    <div
                                                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#38bdf8]/40 bg-[#141a4e] text-[#ff7a36]">
                                                        <span class="material-symbols-outlined text-xl">sports_esports</span>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs font-extrabold uppercase tracking-wider text-white">
                                                            QARVEXA PASS</p>
                                                        <p class="font-mono text-[10px] uppercase tracking-widest text-[#38bdf8]">
                                                            Bukti Reservasi Resmi</p>
                                                    </div>
                                                </div>
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/50 bg-emerald-950/60 px-2.5 py-1 text-[10px] font-semibold text-emerald-300">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                                    Dikonfirmasi
                                                </span>
                                            </div>

                                            <div
                                                class="relative flex flex-col justify-between gap-4 overflow-hidden rounded-xl border border-[#263282] bg-[#141a4e] p-4 sm:flex-row sm:items-center">
                                                <div class="relative z-10 flex flex-col gap-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        @if ($successUnit?->seat_label)
                                                            <span
                                                                class="rounded border border-[#ff6525]/50 bg-[#ff6525]/20 px-2 py-0.5 font-mono text-[10px] uppercase text-[#ffb59a]">{{ $successUnit->seat_label }}</span>
                                                        @endif
                                                        <span class="text-[11px] text-slate-300">
                                                            {{ $successUnit?->consoleType?->name ?? 'PlayStation' }}
                                                        </span>
                                                    </div>
                                                    <h3
                                                        class="font-headline text-3xl font-extrabold tracking-tight text-white">
                                                        {{ $successUnit?->station_code ?? '-' }}
                                                        <span
                                                            class="material-symbols-outlined align-middle text-xl text-[#38bdf8]">verified</span>
                                                    </h3>
                                                    <p class="text-[11px] text-slate-300">
                                                        {{ $successUnit?->display?->summary() ?: 'Unit siap dimainkan sesuai jadwal.' }}
                                                    </p>
                                                </div>
                                                <div
                                                    class="relative z-10 flex min-w-[110px] flex-col items-start gap-0.5 rounded-xl border border-[#263282] bg-[#192160] px-4 py-3 sm:items-end">
                                                    <span class="font-mono text-[10px] uppercase tracking-wider text-[#38bdf8]">Durasi
                                                        Main</span>
                                                    <span
                                                        class="font-mono text-lg font-bold text-[#ff7a36]">{{ $successDuration ?: $successReservation->duration_minutes.' Menit' }}</span>
                                                    <span class="text-[10px] text-slate-300">{{ $successReservation->duration_minutes }}
                                                        Menit</span>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-2 gap-x-5 gap-y-3 sm:grid-cols-3">
                                                <div class="flex flex-col gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Kode
                                                        Booking</span>
                                                    <span
                                                        class="font-mono text-xs font-bold text-white">{{ $successReservation->booking_code }}</span>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Nama
                                                        Pemesan</span>
                                                    <span
                                                        class="truncate text-xs font-semibold text-white">{{ $successReservation->customer_name }}</span>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Tanggal
                                                        Bermain</span>
                                                    <span
                                                        class="text-xs font-medium text-white">{{ $successReservation->scheduled_start->translatedFormat('l, d F Y') }}</span>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Waktu
                                                        Sesi</span>
                                                    <span class="font-mono text-xs font-bold text-[#38bdf8]">
                                                        {{ $successReservation->scheduled_start->format('H:i') }} -
                                                        {{ $successReservation->scheduled_end->format('H:i') }} WIB
                                                    </span>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Status
                                                        Bayar</span>
                                                    <span class="inline-flex flex-wrap items-center gap-1.5">
                                                        <span
                                                            class="font-mono text-xs font-bold text-emerald-400">{{ $rupiah($successReservation->paid_amount) }}</span>
                                                        <span
                                                            class="rounded border border-emerald-500/40 bg-emerald-950/60 px-1.5 py-0.5 font-mono text-[9px] text-emerald-300">LUNAS</span>
                                                    </span>
                                                </div>
                                                <div class="flex flex-col gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Metode</span>
                                                    <span
                                                        class="text-xs font-semibold text-white">{{ $successReservation->payment_method }}</span>
                                                </div>
                                            </div>

                                            <div class="flex flex-col gap-1.5 border-t border-[#263282] pt-3">
                                                <div
                                                    class="flex items-center justify-between font-mono text-[10px] text-slate-300">
                                                    <span>Check-in</span>
                                                    <span class="font-semibold text-[#38bdf8]">
                                                        {{ $successReservation->scheduled_start->copy()->subMinutes(10)->format('H:i') }}
                                                        WIB</span>
                                                    <span>Checkout
                                                        {{ $successReservation->scheduled_end->format('H:i') }}</span>
                                                </div>
                                                <div
                                                    class="flex h-2 w-full overflow-hidden rounded-full border border-[#263282] bg-[#0e1338]">
                                                    <div class="h-full w-1/4 bg-[#2563eb]"></div>
                                                    <div class="h-full w-2/4 bg-[#00d2ff]"></div>
                                                    <div class="h-full w-1/4 bg-emerald-400"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="flex flex-col items-center justify-between gap-4 bg-[#141a4e] p-5 text-center lg:col-span-4 lg:p-6">
                                            <div class="flex w-full items-center justify-between border-b border-[#263282] pb-2">
                                                <span
                                                    class="font-mono text-[10px] font-semibold uppercase tracking-widest text-[#38bdf8]">Kode
                                                    Check-in</span>
                                                <span class="material-symbols-outlined text-sm text-[#38bdf8]">vpn_key</span>
                                            </div>

                                            <div class="flex w-full flex-col items-center gap-2">
                                                <span class="text-[10px] text-slate-300">Tunjukkan ke staf saat tiba</span>
                                                <div
                                                    class="w-full rounded-xl border-2 border-[#00d2ff]/50 bg-[#0e1338] p-4 shadow-[0_0_24px_rgba(0,210,255,0.2)]">
                                                    <p class="font-mono text-[9px] uppercase tracking-widest text-slate-400">
                                                        Unique Check-in Code</p>
                                                    <p class="mt-0.5 select-all font-mono text-xl font-extrabold tracking-widest text-[#00d2ff]">
                                                        {{ $successReservation->booking_code }}</p>
                                                </div>
                                                <button type="button" @click="copySuccessCode()"
                                                    class="success-no-print inline-flex items-center gap-1.5 rounded-lg border border-[#263282] bg-[#192160] px-3 py-1.5 font-mono text-xs text-slate-200 transition-colors hover:border-[#38bdf8]/50">
                                                    <span class="material-symbols-outlined text-xs"
                                                        x-text="copied ? 'check' : 'content_copy'"></span>
                                                    <span x-text="copied ? 'Tersalin!' : 'Salin Kode'"></span>
                                                </button>
                                            </div>

                                            <div
                                                class="flex w-full items-center justify-between gap-2 rounded-lg border border-[#263282] bg-[#192160] px-3 py-2.5">
                                                <div class="flex flex-col items-start gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Status
                                                        Sesi</span>
                                                    <span
                                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-400">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                                        Siap Dipakai
                                                    </span>
                                                </div>
                                                <div class="h-6 w-px bg-[#263282]"></div>
                                                <div class="flex flex-col items-end gap-0.5">
                                                    <span
                                                        class="font-mono text-[9px] uppercase tracking-wider text-slate-400">Pemain</span>
                                                    <span class="text-xs font-bold text-white">{{ $successReservation->guest_count }}
                                                        Orang</span>
                                                </div>
                                            </div>

                                            <div
                                                class="flex w-full items-center justify-center gap-1.5 border-t border-[#263282] pt-3 text-[10px] text-slate-300">
                                                <span class="material-symbols-outlined text-xs text-emerald-400">verified_user</span>
                                                <span class="font-mono text-[10px] text-[#38bdf8]">Enkripsi
                                                    Terverifikasi</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="success-no-print mt-4 flex flex-col gap-3">
                                    <div x-show="showScreenshotTip" x-cloak
                                        class="rounded-xl border border-[#38bdf8]/40 bg-[#141a4e] p-3 text-xs text-slate-200">
                                        Tekan <span class="font-semibold text-white">Windows + Shift + S</span> (atau
                                        tombol screenshot di perangkat Anda), pilih area e-ticket di atas, lalu simpan
                                        gambarnya sebagai bukti pembayaran.
                                    </div>

                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                        <button type="button" @click="printSuccess()"
                                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-[#ff6525] to-[#ff7a36] px-5 py-3 text-xs font-semibold text-white shadow-[0_0_18px_rgba(255,101,37,0.35)] transition-all hover:brightness-110">
                                            <span class="material-symbols-outlined text-base">download</span>
                                            Unduh PDF / Bukti Pembayaran
                                        </button>
                                        <button type="button" @click="showScreenshotTip = ! showScreenshotTip"
                                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg border border-[#263282] bg-[#192160] px-4 py-3 text-xs font-medium text-slate-200 transition-colors hover:border-[#38bdf8]/50 hover:text-white">
                                            <span class="material-symbols-outlined text-base">photo_camera</span>
                                            Cara Screenshot
                                        </button>
                                        <button type="button" @click="showSuccess = false"
                                            class="inline-flex items-center justify-center rounded-lg border border-[#263282] bg-transparent px-4 py-3 text-xs font-medium text-slate-300 transition-colors hover:text-white">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full bg-surface-dim border-t border-surface-border">
        <div class="w-full px-4 sm:px-8 lg:px-12 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/QARVEXA-logo.png') }}" alt="QARVEXA Logo"
                            class="h-8 w-auto object-contain rounded-md">
                        <span class="font-headline text-xl text-on-surface font-extrabold tracking-tight uppercase">QARVEXA</span>
                    </div>
                    <p class="font-body text-sm text-on-surface-muted max-w-sm leading-relaxed">
                        Booking unit PlayStation dengan harga transparan dari admin, jadwal real-time, dan
                        kode booking instan.
                    </p>
                    <div class="flex items-center gap-3 pt-1">
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-card border border-surface-border font-mono text-xs {{ $isOpenNow ? 'text-accent-cyan' : 'text-on-surface-subtle' }}">
                            <span
                                class="w-2 h-2 rounded-full {{ $isOpenNow ? 'bg-accent-cyan-bright shadow-[0_0_6px_#06b6d4]' : 'bg-on-surface-subtle' }}"></span>
                            {{ $isOpenNow ? 'ONLINE ' . $todayHours->timeRange() . ' WIB' : 'OFFLINE SEKARANG' }}
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-2.5">
                    <span class="font-mono text-xs text-on-surface font-bold uppercase tracking-wider mb-1">Tipe Konsol</span>
                    @forelse ($consoleTabs as $tab)
                        <p class="font-body text-xs sm:text-sm text-on-surface-muted">
                            {{ $tab['name'] }} ({{ $tab['count'] }} Unit)</p>
                    @empty
                        <p class="font-body text-xs sm:text-sm text-on-surface-muted">Belum ada tipe konsol.</p>
                    @endforelse
                </div>

                <div class="lg:col-span-2 flex flex-col gap-2.5">
                    <span class="font-mono text-xs text-on-surface font-bold uppercase tracking-wider mb-1">Navigasi</span>
                    <a href="{{ route('home') }}"
                        class="font-body text-xs sm:text-sm text-on-surface-muted hover:text-accent-cyan transition-colors">Beranda</a>
                    <a href="{{ route('home') }}#unit"
                        class="font-body text-xs sm:text-sm text-on-surface-muted hover:text-accent-cyan transition-colors">Katalog
                        Unit</a>
                    <a href="{{ route('home') }}#lokasi"
                        class="font-body text-xs sm:text-sm text-on-surface-muted hover:text-accent-cyan transition-colors">Lokasi
                        &amp; Jam</a>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-2.5">
                    <span class="font-mono text-xs text-on-surface font-bold uppercase tracking-wider mb-1">Jam Buka</span>
                    @foreach ($operatingHours as $hours)
                        <p class="font-body text-xs sm:text-sm text-on-surface-muted">
                            {{ $hours->dayName() }}: <span class="text-on-surface">{{ $hours->timeRange() }}</span>
                        </p>
                    @endforeach
                </div>
            </div>

            <div
                class="mt-14 pt-8 border-t border-surface-border flex flex-col md:flex-row items-center justify-between gap-4 text-on-surface-subtle">
                <p class="font-body text-xs sm:text-sm">&copy; {{ date('Y') }} QARVEXA Arena. Seluruh hak cipta
                    dilindungi.</p>
                <div class="flex items-center gap-6 font-body text-xs sm:text-sm">
                    <a href="{{ route('home') }}" class="hover:text-on-surface transition-colors">Kebijakan Privasi</a>
                    <a href="{{ route('home') }}" class="hover:text-on-surface transition-colors">Syarat Layanan</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
