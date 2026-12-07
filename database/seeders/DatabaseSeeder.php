<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
         * Admin default supaya halaman /admin bisa langsung dicoba.
         * Password: admin123
         */
        $this->call(AdminSeeder::class);

        /*
         * Master data arena (tipe konsol, monitor, jam operasional).
         * Tidak termasuk unit PS — itu diinput admin lewat dashboard.
         */
        $this->call(ArenaMasterSeeder::class);

        /*
         * Master harga sewa per tipe konsol. Harus setelah ArenaMasterSeeder
         * karena tabel rate_plans menunjuk ke console_types.
         */
        $this->call(RatePlanSeeder::class);

        /*
         * Preferensi global area admin (bahasa, tema, identitas arena,
         * zona waktu, dan keamanan).
         */
        $this->call(SettingsSeeder::class);
    }
}
