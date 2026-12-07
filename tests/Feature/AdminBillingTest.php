<?php

namespace Tests\Feature;

use App\Models\ConsoleType;
use App\Models\RatePlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBillingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private ConsoleType $ps5;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin QARVEXA',
            'email' => 'admin@QARVEXA.test',
            'password' => bcrypt('admin123'),
        ]);

        $this->ps5 = ConsoleType::create([
            'name' => 'PlayStation 5',
            'slug' => 'playstation-5',
        ]);
    }

    public function test_guest_tidak_bisa_membuka_halaman_billing(): void
    {
        $this->get(route('admin.billing.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_melihat_daftar_harga_kelompok_per_tipe_konsol(): void
    {
        RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 28000,
        ]);

        RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Paket 2 Jam',
            'billing_mode' => RatePlan::MODE_PACKAGE,
            'duration_minutes' => 120,
            'price' => 54000,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.billing.index'));

        $response->assertOk();
        $response->assertSee('Billing & Paket Rental');
        $response->assertSee('PlayStation 5');
        $response->assertSee('Tarif per Jam');
        $response->assertSee('Rp 28.000');
        $response->assertSee('Paket 2 Jam');
        $response->assertSee('Rp 54.000');
    }

    public function test_admin_bisa_menambah_paket_harga(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.billing.store'), [
            'console_type_id' => $this->ps5->id,
            'name' => 'Paket Mabar 3 Jam',
            'billing_mode' => RatePlan::MODE_PACKAGE,
            'duration_minutes' => 180,
            'price' => 75000,
        ]);

        $response->assertRedirect(route('admin.billing.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('rate_plans', [
            'console_type_id' => $this->ps5->id,
            'name' => 'Paket Mabar 3 Jam',
            'duration_minutes' => 180,
            'price' => 75000,
        ]);
    }

    public function test_pemisah_ribuan_pada_harga_dibuang_sebelum_disimpan(): void
    {
        $this->actingAs($this->admin)->post(route('admin.billing.store'), [
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => '28.000',
        ]);

        $this->assertDatabaseHas('rate_plans', [
            'console_type_id' => $this->ps5->id,
            'duration_minutes' => 60,
            'price' => 28000,
        ]);
    }

    public function test_durasi_yang_sudah_terpakai_ditolak(): void
    {
        RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 28000,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.billing.store'), [
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif Per Jam Ganda',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 30000,
        ]);

        $response->assertSessionHasErrors('duration_minutes');
        $this->assertSame(1, RatePlan::count());
    }

    public function test_durasi_yang_sama_boleh_ada_di_tipe_konsol_lain(): void
    {
        $ps4 = ConsoleType::create([
            'name' => 'PlayStation 4 Pro',
            'slug' => 'playstation-4-pro',
        ]);

        $base = [
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
        ];

        $this->actingAs($this->admin)->post(route('admin.billing.store'), $base + [
            'console_type_id' => $this->ps5->id,
            'price' => 28000,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.billing.store'), $base + [
                'console_type_id' => $ps4->id,
                'price' => 15000,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, RatePlan::count());
    }

    public function test_admin_bisa_mengubah_harga_yang_lama_tanpa_melandai_diri_sendiri(): void
    {
        $plan = RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 28000,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.billing.update', $plan), [
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => '32.000',
        ]);

        $response->assertRedirect(route('admin.billing.index'));
        $this->assertSame(32000, $plan->fresh()->price);
    }

    public function test_admin_bisa_menghapus_paket_harga(): void
    {
        $plan = RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Paket 2 Jam',
            'billing_mode' => RatePlan::MODE_PACKAGE,
            'duration_minutes' => 120,
            'price' => 54000,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.billing.destroy', $plan))
            ->assertRedirect(route('admin.billing.index'));

        $this->assertDatabaseMissing('rate_plans', ['id' => $plan->id]);
    }

    public function test_harga_paket_lebih_murah_dihitung_sebagai_hemat(): void
    {
        $this->ps5->ratePlans()->create([
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 28000,
        ]);

        $package = $this->ps5->ratePlans()->create([
            'name' => 'Paket Mabar 3 Jam',
            'billing_mode' => RatePlan::MODE_PACKAGE,
            'duration_minutes' => 180,
            'price' => 75000,
        ]);

        $package = $package->fresh('consoleType');

        $this->assertSame(9000, $package->savingsAgainst(28000));
        $this->assertSame(11, $package->savingsPercent(28000));
        $this->assertSame('3 Jam', $package->durationLabel());
        $this->assertSame('1 Jam', $this->ps5->hourlyRate()->durationLabel());
        $this->assertSame(1, $this->ps5->packages()->count());
    }

    public function test_paket_yang_lebih_mahal_tidak_dilaporkan_sebagai_hemat(): void
    {
        $package = $this->ps5->ratePlans()->create([
            'name' => 'Paket 2 Jam',
            'billing_mode' => RatePlan::MODE_PACKAGE,
            'duration_minutes' => 120,
            'price' => 70000,
        ]);

        $this->assertSame(0, $package->savingsAgainst(28000));
        $this->assertNull($package->savingsPercent(28000));
    }
}