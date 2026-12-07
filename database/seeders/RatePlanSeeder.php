<?php

namespace Database\Seeders;

use App\Models\ConsoleType;
use App\Models\RatePlan;
use Illuminate\Database\Seeder;

/**
 * Seed master harga sewa per tipe konsol: satu tarif per jam plus beberapa
 * paket durasi yang lebih murah daripada dijemur per jam.
 *
 * Semua nilai di sini hanya titik awal. Admin bebas mengubahnya lewat
 * halaman "Billing & Paket Rental" tanpa perlu menyentuh seeder lagi.
 *
 * Pakar updateOrCreate supaya aman dijalankan berulang, dan kuncinya memakai
 * (console_type_id, duration_minutes) sesuai unique constraint di tabel
 * rate_plans. Kalau admin sudah mengubah harga lewat dashboard lalu seeder
 * dijalankan lagi, angka baris tersebut akan ditimpa kembali ke nilai
 * bawaan di file ini.
 */
class RatePlanSeeder extends Seeder
{
    /**
     * Harga dalam rupiah penuh per tipe konsol, dicocokkan lewat slug.
     *
     * @var array<string, array<int, array<string, mixed>>>
     */
    private const PLANS = [
        'playstation-5' => [
            [
                'name' => 'Tarif per Jam',
                'billing_mode' => RatePlan::MODE_HOURLY,
                'duration_minutes' => 60,
                'price' => 28000,
                'description' => 'Tarif dasar untuk sesi 1 jam. Bisa diperpanjang per jam.',
            ],
            [
                'name' => 'Paket 2 Jam',
                'billing_mode' => RatePlan::MODE_PACKAGE,
                'duration_minutes' => 120,
                'price' => 54000,
                'description' => 'Hemat Rp 2.000 dibanding dibayar per jam.',
            ],
            [
                'name' => 'Paket Mabar 3 Jam',
                'billing_mode' => RatePlan::MODE_PACKAGE,
                'duration_minutes' => 180,
                'price' => 75000,
                'description' => 'Paket rame. Termasuk 2 energy drink gratis.',
            ],
        ],
        'playstation-4-pro' => [
            [
                'name' => 'Tarif per Jam',
                'billing_mode' => RatePlan::MODE_HOURLY,
                'duration_minutes' => 60,
                'price' => 15000,
                'description' => 'Tarif dasar untuk sesi 1 jam. Bisa diperpanjang per jam.',
            ],
            [
                'name' => 'Paket 2 Jam',
                'billing_mode' => RatePlan::MODE_PACKAGE,
                'duration_minutes' => 120,
                'price' => 28000,
                'description' => 'Hemat Rp 2.000 dibanding dibayar per jam.',
            ],
            [
                'name' => 'Paket 3 Jam',
                'billing_mode' => RatePlan::MODE_PACKAGE,
                'duration_minutes' => 180,
                'price' => 39000,
                'description' => 'Paket paling hemat untuk sesi panjang.',
            ],
        ],
    ];

    public function run(): void
    {
        foreach (self::PLANS as $slug => $plans) {
            $consoleType = ConsoleType::where('slug', $slug)->first();

            if (! $consoleType) {
                $this->command?->warn("Tipe konsol {$slug} tidak ada, harga dilewati.");

                continue;
            }

            foreach ($plans as $plan) {
                RatePlan::updateOrCreate(
                    [
                        'console_type_id' => $consoleType->id,
                        'duration_minutes' => $plan['duration_minutes'],
                    ],
                    $plan + ['is_active' => true],
                );
            }
        }
    }
}