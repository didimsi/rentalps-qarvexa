<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PlaySession;
use App\Models\Reservation;
use App\Models\Unit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $units = Unit::query()
            ->with(['consoleType', 'display'])
            ->orderBy('station_code')
            ->get();

        $runningSessions = PlaySession::query()
            ->with('unit')
            ->running()
            ->orderBy('ends_at')
            ->get()
            ->keyBy('unit_id');

        $reservations = Reservation::query()
            ->with('unit')
            ->forDashboard()
            ->orderBy('scheduled_start')
            ->get();

        $upcomingByUnit = $reservations
            ->where('status', Reservation::STATUS_PENDING)
            ->where('scheduled_end', '>=', now())
            ->groupBy('unit_id');

        return view('admin.dashboard', [
            'units' => $units,
            'runningSessions' => $runningSessions,
            'reservations' => $reservations,
            'upcomingByUnit' => $upcomingByUnit,
            'stats' => $this->stats($units, $runningSessions, $reservations),
            'stationFilters' => $this->stationFilters($units),
            'stations' => $this->stations($units, $runningSessions, $upcomingByUnit),
            'queue' => $this->queue($reservations),
            'nextArrival' => $reservations->where('status', Reservation::STATUS_PENDING)->first(),
            'payments' => Payment::query()
                ->with('unit')
                ->where('paid_at', '>=', now()->subHours(6))
                ->orderByDesc('paid_at')
                ->limit(6)
                ->get(),
            'revenueToday' => Payment::where('paid_at', '>=', now()->startOfDay())->sum('amount'),
        ]);
    }

    /**
     * Empat kartu ringkasan di baris teratas. Semua dihitung dari data nyata,
     * jadi nilainya 0 saat database masih kosong.
     *
     * @param  \Illuminate\Support\Collection<int, Unit>  $units
     * @param  \Illuminate\Support\Collection<int, PlaySession>  $sessions
     * @param  \Illuminate\Support\Collection<int, Reservation>  $reservations
     * @return array<int, array<string, mixed>>
     */
    private function stats($units, $sessions, $reservations): array
    {
        $total = $units->count();
        $active = $units->where('status', Unit::STATUS_READY)->count();

        /* Reservasi yang jadwalnya sedang berjalan ikut dihitung sebagai sesi
           aktif, meski check-in belum membuat baris PlaySession. */
        $liveReservations = $reservations
            ->filter(fn (Reservation $reservation) => now()->between(
                $reservation->scheduled_start,
                $reservation->scheduled_end,
            ))
            ->reject(fn (Reservation $reservation) => $sessions->has($reservation->unit_id));

        $expiring = $sessions->filter(fn (PlaySession $session) => $session->secondsLeft() <= 15 * 60)->count()
            + $liveReservations->filter(fn (Reservation $reservation) => (int) now()->diffInSeconds($reservation->scheduled_end, false) <= 15 * 60)->count();

        $done = $reservations->where('status', Reservation::STATUS_COMPLETED)->count();
        $checkedIn = $reservations->where('status', Reservation::STATUS_CHECKED_IN)->count();
        $pending = $reservations->where('status', Reservation::STATUS_PENDING)->count();

        return [
            [
                'label' => __('Stasiun Terdaftar'),
                'value' => (string) $total,
                'suffix' => __('unit'),
                'icon' => 'sports_esports',
                'empty' => $total === 0,
                'emptyNote' => __('Belum ada unit PS'),
            ],
            [
                'label' => __('Unit Siap Dipakai'),
                'value' => (string) $active,
                'suffix' => __('/ :total unit', ['total' => $total]),
                'icon' => 'check_circle',
                'progress' => $total > 0 ? [
                    'value' => (int) round($active / $total * 100),
                    'caption' => __('Ketersediaan unit'),
                ] : null,
            ],
            [
                'label' => __('Sesi Bermain Aktif'),
                'value' => (string) ($sessions->count() + $liveReservations->count()),
                'suffix' => __('sesi'),
                'icon' => 'group',
                'live' => $expiring > 0 ? __(':count sesi hampir habis', ['count' => $expiring]) : null,
                'liveNote' => $expiring > 0 ? __('Perlu notifikasi') : __('Semua durasi aman'),
            ],
            [
                'label' => __('Reservasi Hari Ini'),
                'value' => (string) $reservations->count(),
                'suffix' => __('booking'),
                'icon' => 'confirmation_number',
                'chips' => [
                    ['label' => __(':count selesai', ['count' => $done]), 'class' => 'text-outline'],
                    ['label' => __(':count check-in', ['count' => $checkedIn]), 'class' => 'text-secondary'],
                    ['label' => __(':count menunggu', ['count' => $pending]), 'class' => 'text-primary'],
                ],
            ],
        ];
    }

    /**
     * Filter cepat di atas kartu stasiun, dihitung dari tipe konsol yang benar-benar ada.
     *
     * @param  \Illuminate\Support\Collection<int, Unit>  $units
     * @return array<int, array<string, mixed>>
     */
    private function stationFilters($units): array
    {
        $filters = [
            ['value' => 'all', 'label' => __('Semua (:count)', ['count' => $units->count()]), 'active' => true],
        ];

        foreach ($units->groupBy('console_type_id') as $group) {
            $type = $group->first()->consoleType;

            $filters[] = [
                'value' => 'type-'.($type?->id ?? 0),
                'label' => ($type?->name ?? __('Tanpa Tipe')).' ('.$group->count().')',
            ];
        }

        return $filters;
    }

    /**
     * Kartu stasiun. Nama customer tidak pernah ikut di sini — hanya di tabel antrean.
     *
     * @param  \Illuminate\Support\Collection<int, Unit>  $units
     * @param  \Illuminate\Support\Collection<int, PlaySession>  $sessions
     * @param  \Illuminate\Support\Collection<int, Reservation>  $upcomingByUnit
     * @return array<int, array<string, mixed>>
     */
    private function stations($units, $sessions, $upcomingByUnit): array
    {
        return $units->map(function (Unit $unit) use ($sessions, $upcomingByUnit) {
            $session = $sessions->get($unit->id);
            $reservation = $upcomingByUnit->get($unit->id)?->first();

            $base = [
                'id' => $unit->id,
                'code' => $unit->station_code,
                'group' => 'type-'.$unit->console_type_id,
                'booth' => $unit->seat_label ?: $unit->consoleType?->name,
                'typeName' => $unit->consoleType?->name,
                'display' => $unit->display?->summary(),
            ];

            /* Maintenance dicek lebih dulu. Unit yang sedang diservis tidak boleh
               tampil sebagai "terpesan" walau ada reservasi yang menunjuk ke sana. */
            if ($unit->status === Unit::STATUS_MAINTENANCE) {
                return $base + [
                    'status' => 'maintenance',
                    'stateIcon' => 'build',
                    'stateLabel' => __('Maintenance'),
                    'stateClass' => 'text-outline',
                    'kind' => 'idle',
                    'stateTitle' => __('Unit Dalam Perawatan'),
                    'stateNote' => $unit->notes ?: __('Sanitasi & pengecekan perangkat'),
                    'stateIconBadge' => 'cleaning_services',
                ];
            }

            if ($session) {
                $secondsLeft = $session->secondsLeft();

                return $base + [
                    'status' => $secondsLeft <= 15 * 60 ? 'expiring' : 'active',
                    'stateIcon' => null,
                    'stateLabel' => $secondsLeft <= 15 * 60 ? __('Segera Habis') : __('Bermain'),
                    'stateClass' => $secondsLeft <= 15 * 60 ? 'text-primary' : 'text-secondary',
                    'kind' => 'session',
                    'title' => $session->game_title,
                    'gear' => $session->controller_note ?: __('DualSense Standard'),
                    'timer' => $session->timerLabel(),
                    'seconds' => $secondsLeft,
                    'totalSeconds' => $session->totalSeconds(),
                    'progress' => $session->progressPercent(),
                    'alert' => $secondsLeft <= 15 * 60,
                ];
            }

            if ($reservation && now()->between($reservation->scheduled_start, $reservation->scheduled_end)) {
                $secondsLeft = max((int) now()->diffInSeconds($reservation->scheduled_end, false), 0);
                $totalSeconds = max((int) $reservation->scheduled_start->diffInSeconds($reservation->scheduled_end), 1);
                $progress = (int) min(round((1 - $secondsLeft / $totalSeconds) * 100), 100);

                return $base + [
                    'status' => $secondsLeft <= 15 * 60 ? 'expiring' : 'active',
                    'stateIcon' => null,
                    'stateLabel' => $secondsLeft <= 15 * 60 ? __('Segera Habis') : __('Bermain'),
                    'stateClass' => $secondsLeft <= 15 * 60 ? 'text-primary' : 'text-secondary',
                    'kind' => 'session',
                    'title' => __('Dimainkan :range', ['range' => $reservation->timeRange()]),
                    'gear' => __('Reservasi :code', ['code' => $reservation->booking_code]),
                    'timer' => gmdate('H:i:s', $secondsLeft),
                    'seconds' => $secondsLeft,
                    'totalSeconds' => $totalSeconds,
                    'progress' => $progress,
                    'alert' => $secondsLeft <= 15 * 60,
                ];
            }

            if ($reservation) {
                return $base + [
                    'status' => 'reserved',
                    'stateIcon' => 'schedule',
                    'stateLabel' => __('Terpesan'),
                    'stateClass' => 'text-tertiary',
                    'kind' => 'booking',
                    'bookingTitle' => __('Dimainkan :range', ['range' => $reservation->timeRange()]),
                    'bookingRef' => __('Ref: :code', ['code' => $reservation->booking_code]),
                    'bookingNote' => __('Menunggu :count pemain', ['count' => $reservation->guest_count]),
                    'footnote' => __('Kedatangan ~:minutes menit lagi', ['minutes' => max((int) $reservation->scheduled_start->diffInMinutes(now()), 0)]),
                    'footnoteAccent' => $reservation->payment_status === Reservation::PAYMENT_PAID ? __('admin.status.payment.paid') : __('Belum DP'),
                ];
            }

            return $base + [
                'status' => 'available',
                'stateIcon' => null,
                'stateLabel' => __('admin.status.unit.ready'),
                'stateClass' => 'text-secondary',
                'kind' => 'idle',
                'stateTitle' => __('Unit Siap Digunakan'),
                'stateNote' => $unit->display?->summary() ?: __('Monitor belum ditentukan'),
                'stateIconBadge' => 'check_circle',
            ];
        })->all();
    }

    /**
     * Antrean reservasi. Inilah satu-satunya tempat nama customer ditampilkan.
     *
     * @param  \Illuminate\Support\Collection<int, Reservation>  $reservations
     * @return array<int, array<string, mixed>>
     */
    private function queue($reservations): array
    {
        return $reservations->map(function (Reservation $reservation) {
            $paid = $reservation->payment_status === Reservation::PAYMENT_PAID;
            $partial = $reservation->payment_status === Reservation::PAYMENT_DP;

            return [
                'code' => $reservation->booking_code,
                'channel' => $reservation->channelLabel(),
                'name' => $reservation->customer_name,
                'party' => __(':count Orang', ['count' => $reservation->guest_count]),
                'station' => $reservation->unit?->station_code ?? __('Unit dihapus'),
                'time' => $reservation->timeRange(),
                'badge' => match ($reservation->payment_status) {
                    Reservation::PAYMENT_PAID => __('admin.status.payment.paid'),
                    Reservation::PAYMENT_DP => __('DP :percent%', ['percent' => round($reservation->paid_amount / max($reservation->total_amount, 1) * 100)]),
                    default => __('admin.status.payment.unpaid'),
                },
                'badgeClass' => $paid ? 'badge--paid' : ($partial ? 'badge--dp' : 'badge--neutral'),
                'action' => $reservation->status === Reservation::STATUS_CHECKED_IN ? __('Mulai Sesi') : __('Verifikasi Masuk'),
                'actionVariant' => $reservation->status === Reservation::STATUS_CHECKED_IN ? 'primary' : 'ghost',
            ];
        })->all();
    }
}
