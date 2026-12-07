<?php

namespace Database\Seeders;

use App\Models\ConsoleType;
use App\Models\Display;
use App\Models\OperatingHour;
use Illuminate\Database\Seeder;

/**
 * Seed master data saja: tipe konsol, monitor, dan jam operasional.
 *
 * Sengaja TIDAK mengisi tabel `units`. Unit PS hanya muncul di dashboard
 * setelah admin menambahkannya sendiri lewat halaman "Kelola Stasiun & Unit PS".
 */
class ArenaMasterSeeder extends Seeder
{
    public function run(): void
    {
        $consoleTypes = [
            [
                'name' => 'PlayStation 5',
                'slug' => 'playstation-5',
                'manufacturer' => 'Sony',
                'edition' => 'Disc Edition',
                'storage_gb' => 825,
                'description' => 'Konsol generasi terbaru dengan haptic feedback dan ray tracing.',
            ],
            [
                'name' => 'PlayStation 4 Pro',
                'slug' => 'playstation-4-pro',
                'manufacturer' => 'Sony',
                'edition' => 'Pro',
                'storage_gb' => 1000,
                'description' => 'Konsol 4K dengan target 60fps untuk performa kompetitif.',
            ],
        ];

        foreach ($consoleTypes as $type) {
            ConsoleType::updateOrCreate(['slug' => $type['slug']], $type + ['is_active' => true]);
        }

        $displays = [
            [
                'name' => 'LED 43" 4K 144Hz',
                'brand' => 'AOC',
                'model' => 'AG434UZB',
                'size_inch' => 43,
                'resolution' => '3840x2160',
                'refresh_hz' => 144,
                'panel_type' => 'VA',
                'description' => 'Layar utama arena, refresh tinggi untuk kompetitif.',
            ],
            [
                'name' => 'LED 24" 1080p 100Hz',
                'brand' => 'ViewSonic',
                'model' => 'VA2431G',
                'size_inch' => 24,
                'resolution' => '1920x1080',
                'refresh_hz' => 100,
                'panel_type' => 'IPS',
                'description' => 'Layar ringkas untuk unit reguler.',
            ],
        ];

        foreach ($displays as $display) {
            Display::updateOrCreate(['name' => $display['name']], $display + ['is_active' => true]);
        }

        /* Jam operasional: tutup hari Minggu. */
        $hours = [
            0 => ['08:00', '22:00', true, 'Libur rutin, maintenance mingguan.'],
            1 => ['12:00', '02:00', false, null],
            2 => ['12:00', '02:00', false, null],
            3 => ['12:00', '02:00', false, null],
            4 => ['12:00', '02:00', false, null],
            5 => ['12:00', '03:00', false, 'Ekstensi jam khusus akhir pekan.'],
            6 => ['10:00', '03:00', false, 'Sesi maraton akhir pekan.'],
        ];

        foreach ($hours as $day => [$open, $close, $isClosed, $note]) {
            OperatingHour::updateOrCreate(
                ['day_of_week' => $day],
                ['open_time' => $open, 'close_time' => $close, 'is_closed' => $isClosed, 'note' => $note],
            );
        }
    }
}
