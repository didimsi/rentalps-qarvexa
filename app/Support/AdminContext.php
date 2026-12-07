<?php

namespace App\Support;

use App\Models\OperatingHour;
use App\Models\Setting;

/**
 * Data konteks yang dipakai bersama oleh seluruh halaman admin.
 * Dipisah dari controller supaya sidebar & topbar di semua view konsisten.
 */
class AdminContext
{
    /**
     * Identitas operator yang sedang login.
     *
     * @return array{name: string, role: string, avatar: string}
     */
    public static function operator($user): array
    {
        return [
            'name' => $user?->name ?? __('admin.context.default_admin'),
            'role' => __('admin.context.role_super_admin'),
            'avatar' => $user?->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user?->name ?? 'Admin').'&background=15183b&color=e6e9f5',
        ];
    }

    /**
     * @return array{branch: string, nodeId: string, cluster: string, latency: string, logo: string, address: string}
     */
    public static function node(): array
    {
        return [
            'branch' => Setting::get('branch_name', 'Senopati Main Lounge'),
            'nodeId' => Setting::get('node_id', 'PLY-JKT-01'),
            'cluster' => Setting::get('cluster', 'Arena Cluster 01'),
            'address' => Setting::get('address', 'Senopati, Jakarta Selatan'),
            'latency' => '12ms',
            'logo' => asset('images/QARVEXA-logo.png'),
        ];
    }

    /**
     * @return array<int, array{code: string, short: string, label: string}>
     */
    public static function shifts(): array
    {
        return [
            ['code' => 'day', 'short' => __('admin.context.shift_day_short'), 'label' => __('admin.context.shift_day')],
            ['code' => 'night', 'short' => __('admin.context.shift_night_short'), 'label' => __('admin.context.shift_night')],
        ];
    }

    /**
     * Jam operasional hari ini, untuk banner operasional.
     *
     * @return array{label: string, value: string}
     */
    public static function todayHours(): array
    {
        $hours = OperatingHour::today();

        return [
            'label' => $hours->dayName(),
            'value' => $hours->is_closed ? __('admin.context.closed_today') : $hours->timeRange().' WIB',
        ];
    }
}
