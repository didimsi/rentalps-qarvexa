<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('settings.defaults', []) as $key => $value) {
            Setting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => (string) $value],
            );
        }

        Setting::flushCache();
    }
}
