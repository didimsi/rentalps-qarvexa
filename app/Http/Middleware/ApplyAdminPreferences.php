<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ApplyAdminPreferences
{
    /**
     * Terapkan bahasa, tema, zona waktu, dan format jam global ke seluruh
     * area admin. Nilai yang tidak valid otomatis jatuh ke default.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $values = Setting::allValues();

        $locale = array_key_exists($values['locale'] ?? '', config('settings.locales'))
            ? $values['locale']
            : 'id';

        $theme = array_key_exists($values['theme'] ?? '', config('settings.themes'))
            ? $values['theme']
            : 'sky';

        $timezone = array_key_exists($values['timezone'] ?? '', config('settings.timezones'))
            ? $values['timezone']
            : 'Asia/Jakarta';

        $timeFormat = array_key_exists($values['time_format'] ?? '', config('settings.time_formats'))
            ? $values['time_format']
            : '24';

        App::setLocale($locale);
        Carbon::setLocale($locale === 'id' ? 'id' : 'en');
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);

        $timezoneLabel = match ($timezone) {
            'Asia/Jakarta' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => 'UTC',
        };

        $clockPattern = $timeFormat === '12' ? 'h:i A' : 'H:i';

        View::share([
            'adminLocale' => $locale,
            'adminTheme' => $theme,
            'adminTimeFormat' => $timeFormat,
            'adminTimezone' => $timezone,
            'adminTimezoneLabel' => $timezoneLabel,
            'themeClass' => $theme === 'dark' ? 'theme-dark' : 'theme-light theme-'.$theme,
            'adminClock' => fn ($time) => $time ? $time->format($clockPattern) : '',
        ]);

        return $next($request);
    }
}
