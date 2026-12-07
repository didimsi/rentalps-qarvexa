<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordRequest;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Halaman "Pengaturan Sistem": bahasa, tema, identitas arena, zona waktu,
     * dan keamanan. Semua preferensi berlaku global untuk semua operator.
     */
    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => Setting::allValues(),
            'themes' => config('settings.themes'),
            'locales' => config('settings.locales'),
            'timezones' => config('settings.timezones'),
            'timeFormats' => config('settings.time_formats'),
            'idleMin' => config('settings.idle_timeout_min'),
            'idleMax' => config('settings.idle_timeout_max'),
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        Setting::setMany($request->validated());

        return redirect()
            ->route('admin.settings.index')
            ->with('status', __('admin.settings.saved'));
    }

    public function updatePassword(PasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('status', __('admin.settings.password_saved'));
    }
}
