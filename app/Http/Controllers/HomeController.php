<?php

namespace App\Http\Controllers;

use App\Models\ConsoleType;
use App\Models\Display;
use App\Models\OperatingHour;
use App\Models\Unit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

/**
 * Halaman publik untuk pelanggan. Semua angka unit, monitor, dan jam
 * operasional di sini diambil dari data yang sama dengan dashboard admin,
 * jadi admin cukup ubah lewat "Kelola Stasiun & Unit PS" tanpa menyentuh
 * view.
 */
class HomeController extends Controller
{
    /** Berapa unit yang ditampilkan di section "Unit Tersedia". */
    private const SHOWCASE_LIMIT = 12;

    public function index(): View
    {
        /* Halaman publik selalu berbahasa Indonesia, terlepas dari bahasa
           yang dipilih admin untuk area operasional. */
        App::setLocale('id');
        Carbon::setLocale('id');

        $operatingHours = OperatingHour::week();

        $consoleTypes = ConsoleType::query()
            ->where('is_active', true)
            ->withCount(['units' => fn ($query) => $query->where('status', Unit::STATUS_READY)])
            ->orderByDesc('units_count')
            ->orderBy('name')
            ->get();

        $displays = Display::query()
            ->where('is_active', true)
            ->withCount('units')
            ->orderByDesc('units_count')
            ->orderByDesc('size_inch')
            ->get();

        $units = Unit::query()
            ->with(['consoleType.activeRatePlans', 'display'])
            ->orderBy('station_code')
            ->limit(self::SHOWCASE_LIMIT)
            ->get();

        $readyUnits = Unit::where('status', Unit::STATUS_READY)->count();

        $todayHours = OperatingHour::today($operatingHours);

        return view('home', [
            'units' => $units,
            'unitTotal' => Unit::count(),
            'readyUnits' => $readyUnits,
            'consoleTypes' => $consoleTypes,
            'displays' => $displays,
            'spotlightUnit' => $units->firstWhere('status', Unit::STATUS_READY) ?? $units->first(),
            'operatingHours' => $operatingHours,
            'todayHours' => $todayHours,
            'isOpenNow' => OperatingHour::isOpenNow($operatingHours),
            'nextOpening' => OperatingHour::nextOpening($operatingHours),
            'facts' => $this->facts($consoleTypes, $displays, $todayHours, $readyUnits),
        ]);
    }

    /**
     * Empat angka kunci di section key facts. Dihitung di sini supaya view
     * tidak perlu tahu cara menghitungnya.
     *
     * @param  Collection<int, ConsoleType>  $consoleTypes
     * @param  Collection<int, Display>  $displays
     * @return array<int, array{value: string, label: string}>
     */
    protected function facts(Collection $consoleTypes, Collection $displays, OperatingHour $todayHours, int $readyUnits): array
    {
        $facts = [];

        foreach ($consoleTypes->take(2) as $type) {
            $facts[] = [
                'value' => $type->units_count.' Unit',
                'label' => $type->name,
            ];
        }

        if ($display = $displays->first()) {
            $facts[] = [
                'value' => $display->summary() ?: $display->name,
                'label' => $display->brand ?: 'Monitor arena',
            ];
        }

        $facts[] = [
            'value' => $todayHours->is_closed ? 'Tutup' : $todayHours->timeRange(),
            'label' => 'Operasional '.OperatingHour::DAYS[now()->dayOfWeek].' (WIB)',
        ];

        /* Jaring pengaman supaya baris key facts tetap terisi walau master
           data konsol atau monitor belum diinput admin. */
        $fallbacks = [
            ['value' => $readyUnits.' Unit', 'label' => 'Siap dibooking pelanggan'],
            ['value' => $consoleTypes->count().' Tipe', 'label' => 'Konsol tersedia di arena'],
            ['value' => '7 Hari', 'label' => 'Jadwal operasional lengkap'],
        ];

        foreach ($fallbacks as $fallback) {
            if (count($facts) >= 4) {
                break;
            }

            $facts[] = $fallback;
        }

        return array_slice($facts, 0, 4);
    }
}
