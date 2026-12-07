<?php

namespace Tests\Feature;

use App\Models\ConsoleType;
use App\Models\Display;
use App\Models\OperatingHour;
use App\Models\RatePlan;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    use RefreshDatabase;

    /** Senin, 5 Oktober 2026, 10:00 WIB. Dipakai supaya test tidak bergantung
     *  pada hari apa test dijalankan. */
    private const SENIN = '2026-10-05 10:00:00';

    private ConsoleType $ps5;

    private Display $oled;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse(self::SENIN));

        $this->admin = User::create([
            'name' => 'Admin QARVEXA',
            'email' => 'admin@QARVEXA.test',
            'password' => bcrypt('admin123'),
        ]);

        $this->ps5 = ConsoleType::create([
            'name' => 'PlayStation 5',
            'slug' => 'playstation-5',
        ]);

        $this->oled = Display::create([
            'name' => 'Bravia XR 55',
            'brand' => 'Sony',
            'size_inch' => 55,
            'resolution' => '4K',
            'refresh_hz' => 120,
            'is_active' => true,
        ]);

        RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 28000,
            'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        $this->travelBack();

        parent::tearDown();
    }

    public function test_halaman_home_bisa_dibuka_tanpa_login(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Main Lebih Mudah');
    }

    public function test_unit_yang_diinput_admin_muncul_di_halaman_home(): void
    {
        Unit::create([
            'console_type_id' => $this->ps5->id,
            'display_id' => $this->oled->id,
            'station_code' => 'PS5-01',
            'seat_label' => 'Reguler A1',
            'status' => Unit::STATUS_READY,
        ]);

        Unit::create([
            'console_type_id' => $this->ps5->id,
            'display_id' => $this->oled->id,
            'station_code' => 'PS5-02',
            'status' => Unit::STATUS_MAINTENANCE,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('PS5-01');
        $response->assertSee('Reguler A1');
        $response->assertSee('PS5-02');
        $response->assertSee('Maintenance');

        /* Hanya unit berstatus ready yang dihitung sebagai tersedia. */
        $response->assertSee('1 unit tersedia');
        $response->assertSee('1 Unit');
    }

    public function test_harga_per_jam_ditampilkan_dari_rate_plan(): void
    {
        Unit::create([
            'console_type_id' => $this->ps5->id,
            'display_id' => $this->oled->id,
            'station_code' => 'PS5-01',
            'status' => Unit::STATUS_READY,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Rp 28.000/jam');
    }

    public function test_halaman_home_tetap_aman_saat_belum_ada_unit(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Belum ada unit yang terdaftar');
    }

    public function test_jam_operasional_dari_admin_muncul_di_halaman_home(): void
    {
        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '09:00',
            'close_time' => '23:00',
            'is_closed' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('09:00 - 23:00 WIB');
    }

    public function test_hari_yang_ditutup_admin_tampil_sebagai_tutup(): void
    {
        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '12:00',
            'close_time' => '02:00',
            'is_closed' => true,
            'note' => 'Libur panjang nasional.',
        ]);

        OperatingHour::create([
            'day_of_week' => 2,
            'open_time' => '12:00',
            'close_time' => '02:00',
            'is_closed' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Tutup hari ini')
            ->assertSee('Libur panjang nasional.')
            ->assertSee('Buka lagi Selasa, 12:00 - 02:00 WIB');
    }

    public function test_jadwal_mingguan_ditampilkan_urutan_senin_ke_minggu(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        /* Nama hari juga muncul di banner hero saat arena tutup, jadi posisi
           dicari hanya di dalam blok jadwal mingguan. Judulnya sendiri
           berakhiran "Minggu", makanya pencarian dimulai setelah judul. */
        $heading = 'Jadwal Opening Mingguan';
        $offset = strpos($html, $heading);

        $this->assertNotFalse($offset);

        $schedule = substr($html, $offset + strlen($heading));

        $positions = array_map(
            fn (string $day) => strpos($schedule, $day),
            ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
        );

        foreach ($positions as $position) {
            $this->assertNotFalse($position, 'Nama hari tidak ditemukan di halaman home.');
        }

        $sorted = $positions;
        sort($sorted);

        $this->assertSame($sorted, $positions);
    }

    public function test_jam_yang_ditampilkan_bukan_hardcode(): void
    {
        /* Jam default 12:00 - 02:00 harus hilang begitu admin mengubahnya. */
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('12:00 - 02:00 WIB');

        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '15:00',
            'close_time' => '23:30',
            'is_closed' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('15:00 - 23:30 WIB');

        /* Baris Senin sudah tidak memakai jam default lagi. */
        $heading = 'Jadwal Opening Mingguan';
        $offset = strpos($response->getContent(), $heading);
        $schedule = substr((string) $response->getContent(), (int) $offset + strlen($heading));
        $senin = strstr($schedule, 'Senin', true);

        $this->assertStringNotContainsString('12:00 - 02:00', (string) $senin);
    }

    public function test_badge_buka_sekarang_muncul_saat_di_jam_operasional(): void
    {
        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '09:00',
            'close_time' => '23:00',
            'is_closed' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Buka sekarang')
            ->assertSee('tutup pukul 23:00 WIB');
    }

    public function test_badge_tutup_muncul_saat_di_luar_jam_operasional(): void
    {
        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '16:00',
            'close_time' => '23:00',
            'is_closed' => false,
        ]);

        OperatingHour::create([
            'day_of_week' => 2,
            'open_time' => '12:00',
            'close_time' => '02:00',
            'is_closed' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Tutup sekarang');
    }

    public function test_shift_lintas_tengah_malam_masih_dihitung_buka(): void
    {
        /* Sabtu 10:00 - 03:00, jadi Minggu pukul 01:00 masih di dalam shift. */
        $this->travelTo(Carbon::parse('2026-10-11 01:00:00'));

        OperatingHour::create([
            'day_of_week' => 6,
            'open_time' => '10:00',
            'close_time' => '03:00',
            'is_closed' => false,
        ]);

        OperatingHour::create([
            'day_of_week' => 0,
            'open_time' => '12:00',
            'close_time' => '23:00',
            'is_closed' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Buka sekarang');
    }

    public function test_admin_yang_mengubah_jam_langsung_terlihat_di_halaman_home(): void
    {
        $days = [];

        foreach (OperatingHour::DAYS as $day => $name) {
            $days[$day] = [
                'day_of_week' => $day,
                'open_time' => '18:00',
                'close_time' => '23:00',
                'is_closed' => 0,
                'note' => '',
            ];
        }

        $this->actingAs($this->admin)
            ->put(route('admin.stations.hours.update'), ['days' => $days])
            ->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('18:00 - 23:00 WIB');
    }
}
