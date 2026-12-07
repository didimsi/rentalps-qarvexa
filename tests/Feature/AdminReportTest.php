<?php

namespace Tests\Feature;

use App\Models\ConsoleType;
use App\Models\Payment;
use App\Models\PlaySession;
use App\Models\Reservation;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.reports.index'))->assertRedirect(route('admin.login'));
    }

    public function test_halaman_laporan_tampil_saat_data_kosong(): void
    {
        $admin = User::create([
            'name' => 'Admin QARVEXA',
            'email' => 'admin@qarvexa.test',
            'password' => bcrypt('admin123'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Laporan & Rekapitulasi Keuangan')
            ->assertSee('Total Pendapatan Kotor')
            ->assertSee('Belum ada transaksi');
    }

    public function test_halaman_laporan_menghitung_data_nyata(): void
    {
        $admin = User::create([
            'name' => 'Admin QARVEXA',
            'email' => 'admin@qarvexa.test',
            'password' => bcrypt('admin123'),
        ]);

        $type = ConsoleType::create(['name' => 'PlayStation 5', 'slug' => 'playstation-5']);
        $unit = Unit::create([
            'console_type_id' => $type->id,
            'station_code' => 'PS5-01',
            'status' => 'ready',
        ]);

        Reservation::create([
            'booking_code' => 'BK-001',
            'unit_id' => $unit->id,
            'customer_name' => 'Kevin',
            'guest_count' => 2,
            'channel' => 'online',
            'scheduled_start' => Carbon::now()->subHour(),
            'scheduled_end' => Carbon::now()->addHour(),
            'duration_minutes' => 120,
            'status' => Reservation::STATUS_COMPLETED,
            'payment_status' => Reservation::PAYMENT_PAID,
            'total_amount' => 280000,
            'paid_amount' => 280000,
        ]);

        PlaySession::create([
            'unit_id' => $unit->id,
            'game_title' => 'Gran Turismo 7',
            'started_at' => Carbon::now()->subHours(2),
            'ends_at' => Carbon::now()->addHour(),
            'status' => PlaySession::STATUS_FINISHED,
            'rate_per_hour' => 70000,
            'finished_at' => Carbon::now()->subHour(),
        ]);

        Payment::create([
            'unit_id' => $unit->id,
            'kind' => Payment::KIND_RESERVATION,
            'amount' => 280000,
            'method' => 'QRIS BCA',
            'description' => 'Pelunasan booking BK-001',
            'paid_at' => Carbon::now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.index'));

        $response->assertOk();
        $response->assertSee('Rp 280.000');
        $response->assertSee('PS5-01');
        $response->assertSee('QRIS BCA');
        $response->assertSee('Diterima');
        $response->assertSee('Pelunasan booking BK-001');
    }
}
