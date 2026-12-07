<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RatePlanRequest;
use App\Models\ConsoleType;
use App\Models\RatePlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    /**
     * Halaman "Billing & Paket Rental".
     *
     * Tempat tunggal admin mengatur harga sewa per jam dan paket durasi.
     * Harga diikat ke TIPE KONSOL, bukan ke unit fisik, jadi mengubah harga
     * PS5 cukup satu baris dan langsung berlaku ke semua unit PS5.
     */
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $consoleTypeId = $request->integer('console_type') ?: null;
        $mode = $request->string('mode')->toString();

        $consoleTypes = ConsoleType::query()
            ->with(['ratePlans' => function ($query) {
                $query->orderBy('duration_minutes');
            }])
            ->orderBy('name')
            ->get();

        $visiblePlans = $consoleTypes
            ->flatMap(fn (ConsoleType $type) => $type->ratePlans->map(fn (RatePlan $plan) => [
                'plan' => $plan,
                'type' => $type,
            ]))
            ->when($consoleTypeId, fn ($collection) => $collection->where('type.id', $consoleTypeId))
            ->when(in_array($mode, array_keys(RatePlan::modes()), true), fn ($collection) => $collection->where('plan.billing_mode', $mode))
            ->when($search !== '', function ($collection) use ($search) {
                $collection->where('plan.name', 'like', "%{$search}%");
            });

        return view('admin.billing.index', [
            'consoleTypes' => $consoleTypes,
            'entries' => $visiblePlans,
            'modes' => RatePlan::modes(),
            'filters' => [
                'search' => $search,
                'console_type' => $consoleTypeId,
                'mode' => in_array($mode, array_keys(RatePlan::modes()), true) ? $mode : '',
            ],
            'summary' => $this->summary($consoleTypes),
        ]);
    }

    public function store(RatePlanRequest $request): RedirectResponse
    {
        $plan = RatePlan::create($request->validated());

        return redirect()
            ->route('admin.billing.index')
            ->with('status', __('Paket harga ":name" berhasil ditambahkan.', ['name' => $plan->name]));
    }

    public function update(RatePlanRequest $request, RatePlan $ratePlan): RedirectResponse
    {
        $ratePlan->update($request->validated());

        return redirect()
            ->route('admin.billing.index')
            ->with('status', __('Paket harga ":name" berhasil diperbarui.', ['name' => $ratePlan->name]));
    }

    public function destroy(RatePlan $ratePlan): RedirectResponse
    {
        $name = $ratePlan->name;

        $ratePlan->delete();

        return redirect()
            ->route('admin.billing.index')
            ->with('status', __('Paket harga ":name" dihapus.', ['name' => $name]));
    }

    /**
     * Empat kartu ringkasan di baris teratas. Semua dihitung dari data nyata,
     * jadi tetap tampil 0 saat admin belum mengisi harga apa pun.
     *
     * @param  \Illuminate\Support\Collection<int, ConsoleType>  $consoleTypes
     * @return array<int, array{label: string, value: string, icon: string, note: string|null}>
     */
    private function summary($consoleTypes): array
    {
        $plans = $consoleTypes->flatMap(fn (ConsoleType $type) => $type->ratePlans);
        $hourlyPrices = $consoleTypes
            ->map(fn (ConsoleType $type) => $type->ratePlans->firstWhere('billing_mode', RatePlan::MODE_HOURLY))
            ->filter();

        $unpriced = $consoleTypes->reject(fn (ConsoleType $type) => $type->hasPricing())->pluck('name');
        $active = $plans->where('is_active', true)->count();

        return [
            [
                'label' => __('Total Paket Harga'),
                'value' => (string) $plans->count(),
                'icon' => 'sell',
                'note' => $plans->isEmpty() ? __('Belum ada harga') : null,
            ],
            [
                'label' => __('Tipe Konsol Bertarif'),
                'value' => $hourlyPrices->count().' / '.$consoleTypes->count(),
                'icon' => 'sports_esports',
                'note' => $unpriced->isEmpty() ? null : __('Belum bertarif: :types', ['types' => $unpriced->join(', ')]),
            ],
            [
                'label' => __('Paket Aktif'),
                'value' => (string) $active,
                'icon' => 'check_circle',
                'note' => $plans->isEmpty() ? null : __('Nonaktif: :count', ['count' => $plans->count() - $active]),
            ],
            [
                'label' => __('Rata-rata Harga per Jam'),
                'value' => $hourlyPrices->isEmpty()
                    ? 'Rp 0'
                    : 'Rp '.number_format((int) round($hourlyPrices->avg('price')), 0, ',', '.'),
                'icon' => 'payments',
                'note' => __(':count tarif per jam terdaftar', ['count' => $hourlyPrices->count()]),
            ],
        ];
    }
}