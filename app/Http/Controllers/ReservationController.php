<?php

namespace App\Http\Controllers;

use App\Models\OperatingHour;
use App\Models\Payment;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function history(): View
    {
        App::setLocale('id');
        Carbon::setLocale('id');

        $reservations = Reservation::query()
            ->with(['unit.consoleType', 'unit.display'])
            ->where('user_id', auth()->id())
            ->orderByDesc('scheduled_start')
            ->get();

        $operatingHours = OperatingHour::week();
        $todayHours = OperatingHour::today($operatingHours);

        return view('reservasi-saya', [
            'reservations' => $reservations,
            'isOpenNow' => OperatingHour::isOpenNow($operatingHours),
            'nextOpening' => OperatingHour::nextOpening($operatingHours),
            'todayHours' => $todayHours,
        ]);
    }

    public function create(): View
    {
        /* Halaman publik selalu berbahasa Indonesia, terlepas dari bahasa
           yang dipilih admin untuk area operasional. */
        App::setLocale('id');
        Carbon::setLocale('id');

        $operatingHours = OperatingHour::week();
        $todayHours = OperatingHour::today($operatingHours);
        $isOpenNow = OperatingHour::isOpenNow($operatingHours);
        $nextOpening = OperatingHour::nextOpening($operatingHours);

        $units = Unit::query()
            ->with(['consoleType.activeRatePlans', 'display'])
            ->orderBy('station_code')
            ->get();

        $ratePlans = RatePlan::query()
            ->where('is_active', true)
            ->with('consoleType')
            ->orderBy('console_type_id')
            ->orderBy('price')
            ->get();

        $successReservation = null;

        if ($reservationId = session('reservation_success')) {
            $successReservation = Reservation::query()
                ->with(['unit.consoleType', 'unit.display'])
                ->find($reservationId);
        }

        return view('reservasi', [
            'units' => $units,
            'ratePlans' => $ratePlans,
            'operatingHours' => $operatingHours,
            'todayHours' => $todayHours,
            'isOpenNow' => $isOpenNow,
            'nextOpening' => $nextOpening,
            'calendar' => $this->bookingCalendar($operatingHours),
            'consoleTabs' => $this->consoleTabs($units),
            'paymentMethods' => Payment::METHODS,
            'bookedByUnit' => $this->bookedSchedules(),
            'successReservation' => $successReservation,
        ]);
    }

    /**
     * Jadwal yang sudah dipesan per unit untuk 7 hari ke depan. Dipakai
     * halaman reservasi supaya slot bentrok langsung tampil "tidak tersedia"
     * beserta rentang jam bermainnya, tanpa menunggu server menolak.
     *
     * @return array<int, array<int, array<string, string>>>
     */
    private function bookedSchedules(int $days = 7): array
    {
        $rangeStart = now()->startOfDay();
        $rangeEnd = $rangeStart->copy()->addDays($days);

        return Reservation::query()
            ->whereIn('status', [
                Reservation::STATUS_PENDING,
                Reservation::STATUS_CHECKED_IN,
            ])
            ->where('scheduled_start', '<', $rangeEnd)
            ->where('scheduled_end', '>', $rangeStart)
            ->orderBy('scheduled_start')
            ->get()
            ->groupBy('unit_id')
            ->map(fn (Collection $group) => $group
                ->map(fn (Reservation $reservation) => [
                    'start' => $reservation->scheduled_start->toIso8601String(),
                    'end' => $reservation->scheduled_end->toIso8601String(),
                    'date' => $reservation->scheduled_start->format('Y-m-d'),
                    'start_time' => $reservation->scheduled_start->format('H:i'),
                    'end_time' => $reservation->scheduled_end->format('H:i'),
                    'range' => $reservation->scheduled_start->format('H:i').' - '.$reservation->scheduled_end->format('H:i'),
                ])
                ->values()
                ->all())
            ->all();
    }

    /**
     * Tab tipe konsol untuk unit yang diinput admin. Ikon dibedakan dari
     * nama tipe supaya hardcode "PS4" tidak dipakai sebagai penentu.
     *
     * @param  \Illuminate\Database\Eloquent\Collection<int, Unit>  $units
     * @return Collection<int, array<string, mixed>>
     */
    private function consoleTabs($units)
    {
        return $units
            ->groupBy('console_type_id')
            ->map(function ($group, $consoleTypeId) {
                $consoleType = $group->first()->consoleType;
                $name = $consoleType?->name ?? 'Konsol';

                return [
                    'id' => (int) $consoleTypeId,
                    'name' => $name,
                    'count' => $group->count(),
                    'icon' => str_contains($name, '4') ? 'sports_esports' : 'videogame_asset',
                ];
            })
            ->values();
    }

    /**
     * Chip tanggal dan daftar slot jam untuk beberapa hari ke depan. Slot
     * disusun dari jam operasional admin, jadi pilihan di layar selalu
     * mungkin diterima server. Hari yang ditutup admin tetap ikut
     * dikirim supaya bisa ditampilkan sebagai "Tutup".
     *
     * @param  array<int, OperatingHour>  $operatingHours
     * @return array<int, array<string, mixed>>
     */
    private function bookingCalendar(array $operatingHours, int $days = 7): array
    {
        $calendar = [];

        for ($offset = 0; $offset < $days; $offset++) {
            $date = now()->startOfDay()->addDays($offset);
            $hours = $operatingHours[$date->dayOfWeek];

            $slots = [];

            if (! $hours->is_closed) {
                $open = $date->copy()->setTimeFromTimeString($hours->openAt());
                $close = $date->copy()->setTimeFromTimeString($hours->closeAt());

                /* Shift yang melewati tengah malam tetap benar, jadi "10:00 -
                 * 02:00" menghasilkan slot sampai pukul 01:30. */
                if ($close->lte($open)) {
                    $close = $close->copy()->addDay();
                }

                for ($cursor = $open->copy(); $cursor->lt($close); $cursor->addMinutes(30)) {
                    $slots[] = $cursor->format('H:i');
                }
            }

            $calendar[] = [
                'date' => $date->format('Y-m-d'),
                'eyebrow' => match ($offset) {
                    0 => 'Hari Ini',
                    1 => 'Besok',
                    default => $date->format('D'),
                },
                'day' => $date->format('d M'),
                'weekday' => $date->translatedFormat('l'),
                'full' => $date->translatedFormat('l, d F Y'),
                'is_closed' => $hours->is_closed,
                'slots' => $slots,
            ];
        }

        return $calendar;
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'unit_id' => ['required', 'integer', Rule::exists('units', 'id')],
            'rate_plan_id' => ['required', 'integer', Rule::exists('rate_plans', 'id')],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:20'],
            'note' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(array_keys(Payment::METHODS))],
        ]);

        $unit = Unit::with('consoleType')->findOrFail($validated['unit_id']);
        $ratePlan = RatePlan::active()->findOrFail($validated['rate_plan_id']);

        if (! $unit->isBookable()) {
            return back()
                ->withErrors(['unit_id' => 'Unit '.$unit->station_code.' sedang maintenance dan tidak bisa dipesan.'])
                ->withInput();
        }

        if ($ratePlan->console_type_id !== $unit->console_type_id) {
            return back()
                ->withErrors(['rate_plan_id' => 'Paket yang dipilih tidak sesuai dengan tipe konsol unit ini.'])
                ->withInput();
        }

        $date = Carbon::parse($validated['reservation_date']);
        $startTime = Carbon::createFromFormat('H:i', $validated['start_time']);
        $scheduledStart = $date->setTime($startTime->hour, $startTime->minute, 0);

        $durationMinutes = $ratePlan->duration_minutes ?: 60;
        $scheduledEnd = $scheduledStart->copy()->addMinutes($durationMinutes);

        /* Slot yang jam mulainya sudah lewat langsung ditolak. Pembandingnya
           now()->startOfMinute() supaya slot pada menit yang sedang berjalan
           masih bisa dipilih, dan agar sama persis dengan isSlotLocked()
           di halaman reservasi. */
        if ($scheduledStart->lt(now()->startOfMinute())) {
            return back()
                ->withErrors(['start_time' => 'Jam mulai sudah lewat. Silakan pilih jam yang masih tersedia.'])
                ->withInput();
        }

        if (! $this->withinOperatingHours($scheduledStart, $scheduledEnd)) {
            return back()
                ->withErrors(['start_time' => 'Jam tersebut di luar jam operasional arena yang diatur admin.'])
                ->withInput();
        }

        if ($scheduledEnd->lte($scheduledStart)) {
            return back()
                ->withErrors(['rate_plan_id' => 'Durasi paket tidak valid, hubungi admin.'])
                ->withInput();
        }

        $conflict = Reservation::query()
            ->where('unit_id', $unit->id)
            ->whereIn('status', [
                Reservation::STATUS_PENDING,
                Reservation::STATUS_CHECKED_IN,
            ])
            ->where('scheduled_start', '<', $scheduledEnd)
            ->where('scheduled_end', '>', $scheduledStart)
            ->orderBy('scheduled_start')
            ->first();

        if ($conflict) {
            $range = $conflict->scheduled_start->format('H:i')
                .' - '.$conflict->scheduled_end->format('H:i');

            $state = now()->between($conflict->scheduled_start, $conflict->scheduled_end)
                ? 'sedang dimainkan'
                : 'sudah dibooking';

            return back()
                ->withErrors(['start_time' => 'Tidak tersedia. Unit '.$unit->station_code.' '.$state.' pada '.$range.' WIB. Silakan pilih jam lain.'])
                ->withInput();
        }

        $bookingCode = $this->uniqueBookingCode();
        $paymentMethod = Payment::METHODS[$validated['payment_method']];
        $totalAmount = (int) $ratePlan->price;

        $reservation = DB::transaction(function () use (
            $bookingCode,
            $unit,
            $validated,
            $scheduledStart,
            $scheduledEnd,
            $durationMinutes,
            $totalAmount,
            $paymentMethod
        ) {
            $reservation = Reservation::create([
                'booking_code' => $bookingCode,
                'user_id' => auth()->id(),
                'unit_id' => $unit->id,
                'customer_name' => trim($validated['customer_name']),
                'customer_phone' => $this->clean($validated['customer_phone'] ?? null),
                'guest_count' => $validated['guest_count'] ?? 1,
                'channel' => 'online',
                'scheduled_start' => $scheduledStart,
                'scheduled_end' => $scheduledEnd,
                'duration_minutes' => $durationMinutes,
                'status' => Reservation::STATUS_PENDING,
                'payment_status' => Reservation::PAYMENT_PAID,
                'payment_method' => $paymentMethod,
                'total_amount' => $totalAmount,
                'paid_amount' => $totalAmount,
                'note' => $this->clean($validated['note'] ?? null),
            ]);

            Payment::create([
                'unit_id' => $unit->id,
                'reservation_id' => $reservation->id,
                'kind' => Payment::KIND_RESERVATION,
                'amount' => $totalAmount,
                'method' => $paymentMethod,
                'description' => 'Pelunasan reservasi '.$bookingCode.' - '.$unit->station_code,
                'paid_at' => now(),
            ]);

            return $reservation;
        });

        return redirect()
            ->route('reservasi')
            ->with('reservation_success', $reservation->id)
            ->with('success', 'Reservasi berhasil dan sudah lunas via '.$paymentMethod.'. Kode booking: '.$reservation->booking_code.'. Silakan tunjukkan ke kasir saat check-in.');
    }

    /**
     * Bersihkan input opsional: string kosong dari form sudah diubah middleware
     * Laravel menjadi null, jadi cukup dikembalikan apa adanya.
     */
    private function clean(?string $value): ?string
    {
        return $value;
    }

    /**
     * Kode booking acak 8 huruf, dijamin unik karena kolomnya unique.
     */
    private function uniqueBookingCode(): string
    {
        do {
            $code = 'RES-'.strtoupper(Str::random(8));
        } while (Reservation::where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * Cek seluruh rentang sesi masih di dalam jam operasional hari itu.
     * Shift yang melewati tengah malam ikut dihitung, jadi baris
     * "12:00 - 02:00" tetap menerima sesi yang berakhir lewat tengah malam.
     */
    private function withinOperatingHours(Carbon $start, Carbon $end): bool
    {
        $hours = OperatingHour::week()[$start->dayOfWeek];

        if ($hours->is_closed) {
            return false;
        }

        $open = Carbon::createFromFormat('Y-m-d H:i', $start->format('Y-m-d').' '.$hours->openAt());
        $close = Carbon::createFromFormat('Y-m-d H:i', $start->format('Y-m-d').' '.$hours->closeAt());

        if ($close->lte($open)) {
            $close = $close->copy()->addDay();
        }

        return $start->gte($open) && $end->lte($close);
    }
}
