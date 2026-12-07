<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OperatingHourRequest;
use App\Http\Requests\Admin\UnitRequest;
use App\Models\ConsoleType;
use App\Models\Display;
use App\Models\OperatingHour;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StationController extends Controller
{
    /**
     * Halaman "Kelola Stasiun & Unit PS".
     * Unit PS baru muncul di dashboard setelah admin menambahkannya di sini.
     */
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $consoleTypeId = $request->integer('console_type') ?: null;
        $status = $request->string('status')->toString();

        $units = Unit::query()
            ->with(['consoleType', 'display'])
            ->withCount(['reservations', 'playSessions'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('station_code', 'like', "%{$search}%")
                        ->orWhere('seat_label', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->when($consoleTypeId, fn ($query) => $query->where('console_type_id', $consoleTypeId))
            ->when(
                in_array($status, array_keys(Unit::statuses()), true),
                fn ($query) => $query->where('status', $status),
            )
            ->orderBy('station_code')
            ->paginate(12)
            ->withQueryString();

        return view('admin.stations.index', [
            'units' => $units,
            'consoleTypes' => ConsoleType::orderBy('name')->get(),
            'displays' => Display::where('is_active', true)->orderBy('size_inch')->get(),
            'statuses' => Unit::statuses(),
            'operatingHours' => OperatingHour::week(),
            'filters' => [
                'search' => $search,
                'console_type' => $consoleTypeId,
                'status' => $status,
            ],
            'summary' => [
                'total' => Unit::count(),
                'ready' => Unit::where('status', 'ready')->count(),
                'maintenance' => Unit::where('status', 'maintenance')->count(),
                'without_display' => Unit::whereNull('display_id')->count(),
            ],
        ]);
    }

    public function store(UnitRequest $request): RedirectResponse
    {
        $unit = Unit::create($request->validated());

        return redirect()
            ->route('admin.stations.index')
            ->with('status', __('Unit :code berhasil ditambahkan.', ['code' => $unit->station_code]));
    }

    public function update(UnitRequest $request, Unit $unit): RedirectResponse
    {
        $unit->update($request->validated());

        return redirect()
            ->route('admin.stations.index')
            ->with('status', __('Unit :code berhasil diperbarui.', ['code' => $unit->station_code]));
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $code = $unit->station_code;

        $unit->delete();

        return redirect()
            ->route('admin.stations.index')
            ->with('status', __('Unit :code dihapus dari daftar stasiun.', ['code' => $code]));
    }

    /**
     * Simpan jam operasional 7 hari sekaligus dari tabel di halaman stasiun.
     */
    public function updateHours(OperatingHourRequest $request): RedirectResponse
    {
        $days = $request->validated()['days'];

        foreach ($days as $day) {
            OperatingHour::updateOrCreate(
                ['day_of_week' => $day['day_of_week']],
                [
                    'open_time' => $day['open_time'],
                    'close_time' => $day['close_time'],
                    'is_closed' => (bool) ($day['is_closed'] ?? false),
                    'note' => $day['note'] ?? null,
                ],
            );
        }

        return redirect()
            ->route('admin.stations.index')
            ->with('status', __('Jam operasional :count hari berhasil disimpan.', ['count' => count($days)]));
    }
}
