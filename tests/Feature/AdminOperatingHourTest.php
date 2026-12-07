<?php

namespace Tests\Feature;

use App\Models\OperatingHour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOperatingHourTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin QARVEXA',
            'email' => 'admin@QARVEXA.test',
            'password' => bcrypt('admin123'),
        ]);
    }

    /**
     * Payload 7 hari yang selalu valid, supaya tiap test hanya mengubah
     * satu hal.
     *
     * @param  array<int, array<string, mixed>>  $overrides
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function payload(array $overrides = []): array
    {
        $days = [];

        foreach (OperatingHour::DAYS as $day => $name) {
            $days[$day] = array_merge([
                'day_of_week' => $day,
                'open_time' => '12:00',
                'close_time' => '02:00',
                'is_closed' => 0,
                'note' => '',
            ], $overrides[$day] ?? []);
        }

        return ['days' => $days];
    }

    public function test_guest_tidak_bisa_mengubah_jam_operasional(): void
    {
        $this->put(route('admin.stations.hours.update'), $this->payload())
            ->assertRedirect(route('admin.login'));

        $this->assertSame(0, OperatingHour::count());
    }

    public function test_halaman_stasiun_menampilkan_form_jam_operasional(): void
    {
        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '10:00',
            'close_time' => '23:00',
            'is_closed' => false,
            'note' => 'Shift pagi',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.stations.index'));

        $response->assertOk();
        $response->assertSee('Jam Operasional');
        $response->assertSee('Simpan Jam Operasional');

        foreach (OperatingHour::DAYS as $name) {
            $response->assertSee($name);
        }
    }

    public function test_admin_bisa_menyimpan_jam_operasional_semua_hari(): void
    {
        $response = $this->actingAs($this->admin)->put(
            route('admin.stations.hours.update'),
            $this->payload([
                0 => ['is_closed' => 1, 'note' => 'Maintenance mingguan.'],
                6 => ['open_time' => '09:30', 'close_time' => '03:00', 'note' => 'Sesi maraton.'],
            ]),
        );

        $response->assertRedirect(route('admin.stations.index'));
        $response->assertSessionHas('status');

        $this->assertSame(7, OperatingHour::count());

        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => 0,
            'open_time' => '12:00',
            'close_time' => '02:00',
            'is_closed' => true,
            'note' => 'Maintenance mingguan.',
        ]);

        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => 6,
            'open_time' => '09:30',
            'close_time' => '03:00',
            'is_closed' => false,
        ]);
    }

    public function test_jam_operasional_lama_ditimpa_bukan_mendua(): void
    {
        OperatingHour::create([
            'day_of_week' => 3,
            'open_time' => '12:00',
            'close_time' => '02:00',
            'is_closed' => false,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.stations.hours.update'), $this->payload([
                3 => ['open_time' => '14:00', 'close_time' => '23:30'],
            ]))
            ->assertSessionHasNoErrors();

        $rabu = OperatingHour::where('day_of_week', 3)->sole();

        $this->assertSame('14:00', substr((string) $rabu->open_time, 0, 5));
        $this->assertSame('23:30', substr((string) $rabu->close_time, 0, 5));
        $this->assertSame(7, OperatingHour::count());
    }

    public function test_hari_yang_kurang_ditolak(): void
    {
        $payload = $this->payload();
        unset($payload['days'][5]);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.stations.hours.update'), $payload);

        $response->assertSessionHasErrors('days');
        $this->assertSame(0, OperatingHour::count());
    }

    public function test_jam_buka_dan_jam_tutup_yang_sama_ditolak(): void
    {
        $response = $this->actingAs($this->admin)->put(
            route('admin.stations.hours.update'),
            $this->payload([2 => ['open_time' => '15:00', 'close_time' => '15:00']]),
        );

        $response->assertSessionHasErrors('days.2.close_time');
        $this->assertSame(0, OperatingHour::count());
    }

    public function test_jam_buka_sama_dengan_jam_tutup_boleh_kalau_hari_tutup(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.stations.hours.update'), $this->payload([
                0 => ['is_closed' => 1, 'open_time' => '00:00', 'close_time' => '00:00'],
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => 0,
            'is_closed' => true,
        ]);
    }

    public function test_format_jam_yang_salah_ditolak(): void
    {
        $response = $this->actingAs($this->admin)->put(
            route('admin.stations.hours.update'),
            $this->payload([4 => ['open_time' => 'sore']]),
        );

        $response->assertSessionHasErrors('days.4.open_time');
        $this->assertSame(0, OperatingHour::count());
    }

    public function test_hari_yang_dobel_ditolak(): void
    {
        $payload = $this->payload();
        $payload['days'][2]['day_of_week'] = 1;

        $response = $this->actingAs($this->admin)
            ->put(route('admin.stations.hours.update'), $payload);

        $response->assertSessionHasErrors('days.2.day_of_week');
        $this->assertSame(0, OperatingHour::count());
    }

    public function test_jam_operasional_baru_tampil_di_banner_hari_ini(): void
    {
        $today = now()->dayOfWeek;

        $this->actingAs($this->admin)
            ->put(route('admin.stations.hours.update'), $this->payload([
                $today => ['open_time' => '08:00', 'close_time' => '21:00'],
            ]))
            ->assertSessionHasNoErrors();

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('08:00 - 21:00 WIB');
    }

    public function test_hari_yang_ditutup_tampil_sebagai_tutup_hari_ini(): void
    {
        $today = now()->dayOfWeek;

        $this->actingAs($this->admin)->put(
            route('admin.stations.hours.update'),
            $this->payload([$today => ['is_closed' => 1]]),
        )->assertSessionHasNoErrors();

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Tutup hari ini');
    }

    /**
     * Knop di kanan harus berarti "buka". Ini mengunci arah sakelar supaya
     * tidak terbalik lagi: checkbox centang mengirim is_closed = 0.
     */
    public function test_sakelar_knop_kanan_berarti_buka(): void
    {
        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '08:00',
            'close_time' => '23:00',
            'is_closed' => true,
            'note' => '',
        ]);

        $html = $this->actingAs($this->admin)->get(route('admin.stations.index'))->getContent();

        $this->assertStringContainsString('data-hours-closed', (string) $html);

        /* Value tersembunyi = tutup, jadi baris yang sedang buka tidak
           akan mengirim angka 1 sampai sakelarnya diklik. */
        preg_match('/<input type="hidden" name="days\[1\]\[is_closed\]" value="(\d)"\s+data-hours-closed>/', (string) $html, $matches);

        $this->assertSame('1', $matches[1] ?? null, 'Input tersembunyi harus bernilai 1 (tutup).');

        preg_match('/data-hours-toggle(\s+checked)?\s*>/', (string) $html, $matches);

        $this->assertArrayNotHasKey(1, $matches, 'Baris yang is_closed = 1 tidak boleh centang.');
    }

    public function test_menonaktifkan_sakelar_menandai_hari_sebagai_buka(): void
    {
        $today = now()->dayOfWeek;

        /* Nilai 0 = sakelar knop kanan, nilai 1 = knop kiri. */
        $this->actingAs($this->admin)->put(
            route('admin.stations.hours.update'),
            $this->payload([$today => ['open_time' => '08:00', 'close_time' => '23:00', 'is_closed' => 0]]),
        )->assertSessionHasNoErrors();

        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => $today,
            'is_closed' => false,
            'open_time' => '08:00',
            'close_time' => '23:00',
        ]);
    }

    /**
     * Hanya hari ini yang buka, hari lain ditutup, supaya tidak ada baris
     * shift tengah malam dari hari lain yang ikut menutupi jam uji.
     *
     * @return array<int, array<string, mixed>>
     */
    private function onlyTodayOpen(int $day, string $open, string $close): array
    {
        $overrides = [];

        foreach (OperatingHour::DAYS as $key => $name) {
            $overrides[$key] = ['is_closed' => 1];
        }

        $overrides[$day] = ['open_time' => $open, 'close_time' => $close, 'is_closed' => 0];

        return $overrides;
    }

    /**
     * Regresi: jam 14:31 pernah salah dibaca "tutup" walau jadwalnya
     * 08:00 - 23:00, karena perbandingan jamnya tidak konsisten formatnya.
     */
    public function test_setengah_jari_melihat_hari_yang_baru_dibuka_sebagai_buka(): void
    {
        $this->travelTo(now()->copy()->setTime(14, 31));

        $today = now()->dayOfWeek;

        $this->actingAs($this->admin)->put(
            route('admin.stations.hours.update'),
            $this->payload($this->onlyTodayOpen($today, '08:00', '23:00')),
        )->assertSessionHasNoErrors();

        $this->assertTrue(OperatingHour::isOpenNow());

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('08:00 - 23:00 WIB');
    }

    public function test_jam_sebelum_buka_dan_setelah_tutup_tidak_terbuka(): void
    {
        $today = now()->dayOfWeek;

        $this->actingAs($this->admin)->put(
            route('admin.stations.hours.update'),
            $this->payload($this->onlyTodayOpen($today, '08:00', '23:00')),
        )->assertSessionHasNoErrors();

        $this->travelTo(now()->copy()->setTime(7, 30));
        $this->assertFalse(OperatingHour::isOpenNow(), 'Jam 07:30 belum masuk jadwal.');

        $this->travelTo(now()->copy()->setTime(23, 30));
        $this->assertFalse(OperatingHour::isOpenNow(), 'Jam 23:30 sudah lewat jam tutup.');

        $this->travelTo(now()->copy()->setTime(14, 31));
        $this->assertTrue(OperatingHour::isOpenNow(), 'Jam 14:31 di dalam 08:00 - 23:00.');
    }
}
