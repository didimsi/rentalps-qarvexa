<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceAdminIdleTimeout
{
    /**
     * Logout otomatis setelah tidak ada aktivitas selama batas menit yang
     * diatur di Pengaturan Sistem.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $minutes = max((int) Setting::get('idle_timeout', 30), 0);

        if ($minutes > 0) {
            $last = (int) $request->session()->get('admin_last_activity_at', 0);

            if ($last > 0 && (time() - $last) > $minutes * 60) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('admin.login')
                    ->with('status', __('admin.auth.idle_logout'));
            }
        }

        $request->session()->put('admin_last_activity_at', time());

        return $next($request);
    }
}
