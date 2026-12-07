<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PlaySession;
use App\Models\Reservation;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Pilihan rentang laporan. Nilai ini dipakai sebagai query string "period".
     */
    /**
     * @return array<string, string>
     */
    private static function periods(): array
    {
        return [
            'today' => __('Hari Ini'),
            '7d' => __('7 Hari'),
            'month' => __('Bulan Ini'),
        ];
    }

    /**
     * Halaman "Laporan & Keuangan".
     *
     * Semua angka dihitung dari tabel payments, play_sessions, dan reservations
     * pada rentang tanggal yang dipilih. Tidak ada data contoh, jadi saat
     * database masih kosong halaman tetap tampil dengan nilai 0 dan empty state.
     */
    public function index(Request $request): View
    {
        $period = $request->string('period')->toString();

        if (! array_key_exists($period, self::periods())) {
            $period = 'month';
        }

        $kind = $request->string('kind')->toString();

        if (! in_array($kind, [
            'all',
            Payment::KIND_RESERVATION,
            Payment::KIND_SESSION,
            Payment::KIND_EXTENSION,
        ], true)) {
            $kind = 'all';
        }

        $search = trim($request->string('search')->toString());

        [$start, $end] = $this->periodRange($period);
        $previous = $this->previousRange($start, $end);

        $payments = Payment::query()
            ->with(['unit.consoleType', 'reservation'])
            ->whereBetween('paid_at', [$start, $end])
            ->orderByDesc('paid_at')
            ->get();

        $previousTotal = (int) Payment::query()
            ->whereBetween('paid_at', [$previous[0], $previous[1]])
            ->sum('amount');

        $reservations = Reservation::query()
            ->whereBetween('scheduled_start', [$start, $end])
            ->get();

        $sessions = PlaySession::query()
            ->with('unit.consoleType')
            ->whereBetween('started_at', [$start, $end])
            ->get();

        return view('admin.reports.index', [
            'period' => $period,
            'periods' => self::periods(),
            'periodLabel' => $this->periodLabel($start, $end),
            'start' => $start,
            'end' => $end,
            'kind' => $kind,
            'search' => $search,
            'summary' => $this->summary($payments, $previousTotal, $reservations),
            'trend' => $this->trend($payments, $start, $end),
            'channels' => $this->channels($payments),
            'stations' => $this->stations($sessions, $payments),
            'ledger' => $this->ledger($kind, $search, $start, $end),
            'ledgerKinds' => [
                'all' => __('Semua Transaksi'),
                Payment::KIND_RESERVATION => __('Reservasi'),
                Payment::KIND_SESSION => __('Sesi Bermain'),
                Payment::KIND_EXTENSION => __('Perpanjangan'),
            ],
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function periodRange(string $period): array
    {
        $now = Carbon::now();

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            '7d' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()],
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfDay()],
        };
    }

    /**
     * Rentang pembanding dengan jumlah hari yang sama, tepat sebelum periode aktif.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function previousRange(Carbon $start, Carbon $end): array
    {
        $days = (int) $start->diffInDays($end) + 1;

        return [$start->copy()->subDays($days), $start->copy()->subSecond()];
    }

    private function periodLabel(Carbon $start, Carbon $end): string
    {
        $locale = app()->getLocale();

        if ($start->isSameDay($end)) {
            return $start->copy()->locale($locale)->isoFormat('D MMMM Y');
        }

        return $start->copy()->locale($locale)->isoFormat('D MMM').' - '.$end->copy()->locale($locale)->isoFormat('D MMM Y');
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Payment>  $payments
     * @param  \Illuminate\Support\Collection<int, Reservation>  $reservations
     * @return array<int, array<string, string|null>>
     */
    private function summary($payments, int $previousTotal, $reservations): array
    {
        $gross = (int) $payments->sum('amount');
        $transactions = $payments->count();
        $reservationRevenue = (int) $payments
            ->where('kind', Payment::KIND_RESERVATION)
            ->sum('amount');
        $sessionRevenue = (int) $payments
            ->whereIn('kind', [Payment::KIND_SESSION, Payment::KIND_EXTENSION])
            ->sum('amount');
        $reservationCount = $payments->where('kind', Payment::KIND_RESERVATION)->count();
        $sessionCount = $payments
            ->whereIn('kind', [Payment::KIND_SESSION, Payment::KIND_EXTENSION])
            ->count();
        $completed = $reservations->where('status', Reservation::STATUS_COMPLETED)->count();

        $average = $transactions > 0 ? (int) round($gross / $transactions) : 0;
        $growth = $previousTotal > 0
            ? round((($gross - $previousTotal) / $previousTotal) * 100, 1)
            : null;

        return [
            [
                'label' => __('Total Pendapatan Kotor'),
                'value' => $this->rupiah($gross),
                'icon' => 'account_balance_wallet',
                'iconClass' => 'text-primary',
                'delta' => $growth === null ? null : ($growth >= 0 ? '+' : '').$growth.'%',
                'deltaClass' => $growth !== null && $growth < 0 ? 'text-error' : 'text-secondary',
                'deltaIcon' => $growth !== null && $growth < 0 ? 'trending_down' : 'trending_up',
                'note' => $previousTotal > 0
                    ? __('vs periode sebelumnya (:amount)', ['amount' => $this->rupiah($previousTotal)])
                    : __('Belum ada pembanding periode sebelumnya'),
            ],
            [
                'label' => __('Pendapatan Reservasi'),
                'value' => $this->rupiah($reservationRevenue),
                'icon' => 'event_available',
                'iconClass' => 'text-secondary',
                'delta' => null,
                'deltaClass' => null,
                'deltaIcon' => null,
                'note' => __(':count transaksi pelunasan reservasi', ['count' => $reservationCount]),
            ],
            [
                'label' => __('Sesi & Perpanjangan'),
                'value' => $this->rupiah($sessionRevenue),
                'icon' => 'timer',
                'iconClass' => 'text-tertiary',
                'delta' => null,
                'deltaClass' => null,
                'deltaIcon' => null,
                'note' => __(':count transaksi sesi bermain', ['count' => $sessionCount]),
            ],
            [
                'label' => __('Total Transaksi Kas'),
                'value' => number_format($transactions, 0, ',', '.'),
                'suffix' => __('transaksi'),
                'icon' => 'receipt_long',
                'iconClass' => 'text-outline',
                'delta' => null,
                'deltaClass' => null,
                'deltaIcon' => null,
                'note' => $transactions > 0
                    ? __('Rata-rata :amount per transaksi', ['amount' => $this->rupiah($average)])
                    : __(':count reservasi selesai pada periode ini', ['count' => $completed]),
            ],
        ];
    }

    /**
     * Bucket pendapatan harian untuk grafik batang.
     *
     * @param  \Illuminate\Support\Collection<int, Payment>  $payments
     * @return array{days: array<int, array<string, mixed>>, max: int}
     */
    private function trend($payments, Carbon $start, Carbon $end): array
    {
        $buckets = [];
        $cursor = $start->copy()->startOfDay();
        $last = $end->copy()->startOfDay();

        while ($cursor->lte($last)) {
            $buckets[$cursor->toDateString()] = [
                'date' => $cursor->copy(),
                'label' => $cursor->copy()->locale(app()->getLocale())->isoFormat('D MMM'),
                'rental' => 0,
                'session' => 0,
                'total' => 0,
            ];

            $cursor->addDay();
        }

        foreach ($payments as $payment) {
            $key = $payment->paid_at?->toDateString();

            if ($key === null || ! isset($buckets[$key])) {
                continue;
            }

            $amount = (int) $payment->amount;

            if ($payment->kind === Payment::KIND_RESERVATION) {
                $buckets[$key]['rental'] += $amount;
            } else {
                $buckets[$key]['session'] += $amount;
            }

            $buckets[$key]['total'] += $amount;
        }

        $max = max(array_column($buckets, 'total') ?: [0]);
        $count = count($buckets);
        $labelStep = $count > 16 ? 5 : ($count > 10 ? 2 : 1);
        $index = 0;

        foreach ($buckets as &$bucket) {
            $bucket['totalHeight'] = $max > 0 ? round($bucket['total'] / $max * 100, 1) : 0;
            $bucket['rentalShare'] = $bucket['total'] > 0
                ? round($bucket['rental'] / $bucket['total'] * 100, 1)
                : 0;
            $bucket['sessionShare'] = $bucket['total'] > 0
                ? round($bucket['session'] / $bucket['total'] * 100, 1)
                : 0;
            $bucket['showLabel'] = $index % $labelStep === 0 || $index === $count - 1;
            $index++;
        }

        unset($bucket);

        return [
            'days' => array_values($buckets),
            'max' => (int) $max,
        ];
    }

    /**
     * Proporsi metode pembayaran dari transaksi pada periode aktif.
     *
     * @param  \Illuminate\Support\Collection<int, Payment>  $payments
     * @return array<int, array{label: string, amount: int, count: int, share: float}>
     */
    private function channels($payments): array
    {
        $total = (int) $payments->sum('amount');

        return $payments
            ->groupBy(fn (Payment $payment) => $payment->method ?: __('Tanpa metode'))
            ->map(fn ($group, $method) => [
                'label' => $method,
                'amount' => (int) $group->sum('amount'),
                'count' => $group->count(),
                'share' => $total > 0 ? round((int) $group->sum('amount') / $total * 100, 1) : 0,
            ])
            ->sortByDesc('amount')
            ->values()
            ->all();
    }

    /**
     * Performa tiap unit konsol pada periode aktif.
     *
     * @param  \Illuminate\Support\Collection<int, PlaySession>  $sessions
     * @param  \Illuminate\Support\Collection<int, Payment>  $payments
     * @return array<int, array<string, mixed>>
     */
    private function stations($sessions, $payments): array
    {
        $units = Unit::query()
            ->with(['consoleType', 'display'])
            ->orderBy('station_code')
            ->get();

        $sessionsByUnit = $sessions->groupBy('unit_id');
        $revenueByUnit = $payments
            ->whereNotNull('unit_id')
            ->groupBy('unit_id')
            ->map(fn ($group) => (int) $group->sum('amount'));
        $totalRevenue = max((int) $payments->sum('amount'), 1);

        return $units
            ->map(function (Unit $unit) use ($sessionsByUnit, $revenueByUnit, $totalRevenue) {
                $unitSessions = $sessionsByUnit->get($unit->id, collect());
                $revenue = (int) ($revenueByUnit->get($unit->id) ?? 0);

                $hours = $unitSessions->sum(function (PlaySession $session) {
                    $finish = $session->finished_at ?? $session->ends_at ?? $session->started_at;

                    return max((int) $session->started_at->diffInMinutes($finish, false), 0) / 60;
                });

                return [
                    'code' => $unit->station_code,
                    'type' => $unit->consoleType?->name ?? __('Tanpa tipe'),
                    'spec' => $unit->display?->summary() ?: ($unit->seat_label ?: __('Monitor belum ditentukan')),
                    'private' => $unit->is_private,
                    'sessions' => $unitSessions->count(),
                    'hours' => round($hours, 1),
                    'rate' => $hours > 0 ? (int) round($revenue / $hours) : 0,
                    'revenue' => $revenue,
                    'share' => round($revenue / $totalRevenue * 100, 1),
                ];
            })
            ->filter(fn (array $row) => $row['sessions'] > 0 || $row['revenue'] > 0)
            ->sortByDesc('revenue')
            ->take(8)
            ->values()
            ->all();
    }

    /**
     * Mutasi kas terbaru, sudah difilter sesuai tab dan pencarian admin.
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    private function ledger(string $kind, string $search, Carbon $start, Carbon $end)
    {
        return Payment::query()
            ->with(['unit.consoleType', 'reservation'])
            ->whereBetween('paid_at', [$start, $end])
            ->when($kind !== 'all', fn ($query) => $query->where('kind', $kind))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner
                        ->where('description', 'like', "%{$search}%")
                        ->orWhere('method', 'like', "%{$search}%")
                        ->orWhereHas('unit', fn ($unit) => $unit->where('station_code', 'like', "%{$search}%"))
                        ->orWhereHas('reservation', fn ($reservation) => $reservation->where('booking_code', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('paid_at')
            ->paginate(10)
            ->withQueryString();
    }

    private function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
