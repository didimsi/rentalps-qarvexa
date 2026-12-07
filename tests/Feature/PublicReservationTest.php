<?php

namespace Tests\Feature;

use App\Models\ConsoleType;
use App\Models\Display;
use App\Models\OperatingHour;
use App\Models\Payment;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicReservationTest extends TestCase
{
    use RefreshDatabase;

    /** Senin, 5 Oktober 2026, 10:00 WIB. */
    private const SENIN = '2026-10-05 10:00:00';

    private ConsoleType $ps5;

    private ConsoleType $ps4;

    private Unit $unitPs5;

    private Unit $unitMaintenance;

    private RatePlan $perJam;

    private RatePlan $paketTigaJam;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse(self::SENIN));

        /* Jam operasional Senin 08:00 - 23:00, supaya jam uji valid. */
        OperatingHour::create([
            'day_of_week' => 1,
            'open_time' => '08:00',
            'close_time' => '23:00',
            'is_closed' => false,
        ]);

        $oled = Display::create([
            'name' => 'Bravia XR 55',
            'brand' => 'Sony',
            'size_inch' => 55,
            'resolution' => '4K',
            'refresh_hz' => 120,
            'is_active' => true,
        ]);

        $this->ps5 = ConsoleType::create([
            'name' => 'PlayStation 5',
            'slug' => 'playstation-5',
        ]);

        $this->ps4 = ConsoleType::create([
            'name' => 'PlayStation 4 Pro',
            'slug' => 'playstation-4-pro',
        ]);

        $this->perJam = RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Tarif per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 28000,
            'is_active' => true,
        ]);

        $this->paketTigaJam = RatePlan::create([
            'console_type_id' => $this->ps5->id,
            'name' => 'Paket Mabar 3 Jam',
            'billing_mode' => RatePlan::MODE_PACKAGE,
            'duration_minutes' => 180,
            'price' => 75000,
            'is_active' => true,
        ]);

        RatePlan::create([
            'console_type_id' => $this->ps4->id,
            'name' => 'Tarif PS4 per Jam',
            'billing_mode' => RatePlan::MODE_HOURLY,
            'duration_minutes' => 60,
            'price' => 18000,
            'is_active' => true,
        ]);

        $this->unitPs5 = Unit::create([
            'console_type_id' => $this->ps5->id,
            'display_id' => $oled->id,
            'station_code' => 'PS5-01',
            'seat_label' => 'Reguler A1',
            'status' => Unit::STATUS_READY,
        ]);

        $this->unitMaintenance = Unit::create([
            'console_type_id' => $this->ps5->id,
            'display_id' => $oled->id,
            'station_code' => 'PS5-99',
            'status' => Unit::STATUS_MAINTENANCE,
        ]);
    }

    protected function tearDown(): void
    {
        $this->travelBack();

        parent::tearDown();
    }

    /** Payload form yang valid untuk slot pukul 14:00. */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'unit_id' => $this->unitPs5->id,
            'rate_plan_id' => $this->perJam->id,
            'reservation_date' => '2026-10-05',
            'start_time' => '14:00',
            'customer_name' => 'Dimas Arya',
            'customer_phone' => '08123456789',
            'guest_count' => 2,
            'payment_method' => Payment::METHOD_QRIS,
        ], $overrides);
    }

    public function test_halaman_reservasi_bisa_dibuka_tanpa_login(): void
    {
        $this->get(route('reservasi'))
            ->assertOk()
            ->assertSee('Booking Station PlayStation');
    }

    public function test_link_reservasi_di_home_menuju_route_reservasi(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('reservasi').'"', false);
    }

    public function test_halaman_home_tidak_lagi_pakai_anchor_reservasi(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('href="#reservasi"', false);
    }

    public function test_unit_yang_diinput_admin_muncul_di_halaman_reservasi(): void
    {
        $this->get(route('reservasi'))
            ->assertOk()
            ->assertSee('PS5-01')
            ->assertSee('PS5-99')
            ->assertSee('Maintenance');
    }

    public function test_tipe_konsol_dipisah_per_unit(): void
    {
        $oled = Display::firstOrFail();

        Unit::create([
            'console_type_id' => $this->ps4->id,
            'display_id' => $oled->id,
            'station_code' => 'PS4-01',
            'seat_label' => 'Standard Bay',
            'status' => Unit::STATUS_READY,
        ]);

        $html = $this->get(route('reservasi'))->assertOk()->getContent();

        /* Tab menampilkan jumlah unit per tipe konsol dari data admin. */
        $this->assertStringContainsString('PlayStation 5 (2 Unit)', $html);
        $this->assertStringContainsString('PlayStation 4 Pro (1 Unit)', $html);

        /* Setiap unit hanya tampil ketika tab konsolnya aktif. */
        $this->assertStringContainsString(
            'x-show="unitInActiveTab('.$this->unitPs5->console_type_id.')"',
            $html
        );

        $ps4Unit = Unit::where('station_code', 'PS4-01')->firstOrFail();

        $this->assertStringContainsString(
            'x-show="unitInActiveTab('.$ps4Unit->console_type_id.')"',
            $html
        );

        /* Alpine punya pemeriksa tab dan setter untuk meski/rangkai filter. */
        $this->assertStringContainsString('unitInActiveTab(consoleTypeId)', $html);
        $this->assertStringContainsString('pickConsoleType(consoleTypeId)', $html);
    }

    public function test_paket_per_konsol_ikut_tab_aktif(): void
    {
        $html = $this->get(route('reservasi'))->assertOk()->getContent();

        /* Kartu paket memakai filter tab yang sama dengan grid unit. */
        $this->assertStringContainsString('class="contents" x-show="unitInActiveTab(', $html);
        $this->assertStringContainsString('PlayStation 5', $html);
    }

    public function test_harga_paket_muncul_dari_rate_plan_admin(): void
    {
        $this->get(route('reservasi'))
            ->assertOk()
            ->assertSee('Tarif per Jam')
            ->assertSee('Paket Mabar 3 Jam')
            ->assertSee('Rp 28.000')
            ->assertSee('Rp 75.000');
    }

    public function test_paket_nonaktif_tidak_ditampilkan(): void
    {
        $this->perJam->update(['is_active' => false]);

        $this->get(route('reservasi'))
            ->assertOk()
            ->assertDontSee('Tarif per Jam');
    }

    public function test_halaman_aman_saat_belum_ada_unit(): void
    {
        Unit::query()->delete();

        $this->get(route('reservasi'))
            ->assertOk()
            ->assertSee('Belum ada unit PS yang diinput');
    }

    public function test_customer_bisa_menambah_reservasi_dengan_nama_dan_harga_paket(): void
    {
        $response = $this->post(route('reservasi.store'), $this->payload());

        $response->assertRedirect(route('reservasi'));
        $response->assertSessionHas('success');

        $reservation = Reservation::sole();

        $this->assertSame('Dimas Arya', $reservation->customer_name);
        $this->assertSame(28000, $reservation->total_amount);
        $this->assertSame(60, $reservation->duration_minutes);
        $this->assertSame('online', $reservation->channel);
        $this->assertSame(Reservation::STATUS_PENDING, $reservation->status);
        $this->assertSame(Reservation::PAYMENT_PAID, $reservation->payment_status);
        $this->assertSame(Payment::METHOD_QRIS, $reservation->payment_method);
        $this->assertSame(28000, $reservation->paid_amount);
        $this->assertSame($this->unitPs5->id, $reservation->unit_id);
        $this->assertTrue(str_starts_with($reservation->booking_code, 'RES-'));

        /* Pemasukan langsung tercatat supaya laporan keuangan ikut terisi. */
        $payment = Payment::sole();

        $this->assertSame(Payment::KIND_RESERVATION, $payment->kind);
        $this->assertSame(28000, $payment->amount);
        $this->assertSame(Payment::METHOD_QRIS, $payment->method);
        $this->assertSame($this->unitPs5->id, $payment->unit_id);
        $this->assertSame($reservation->id, $payment->reservation_id);
        $this->assertSame('Pelunasan reservasi '.$reservation->booking_code.' - PS5-01', $payment->description);

        /* Jam selesai mengikuti durasi paket yang dipilih admin. */
        $this->assertSame('14:00', $reservation->scheduled_start->format('H:i'));
        $this->assertSame('15:00', $reservation->scheduled_end->format('H:i'));
    }

    public function test_harga_mengikuti_paket_yang_dipilih(): void
    {
        $this->post(route('reservasi.store'), $this->payload([
            'rate_plan_id' => $this->paketTigaJam->id,
        ]))->assertRedirect(route('reservasi'));

        $reservation = Reservation::sole();

        $this->assertSame(75000, $reservation->total_amount);
        $this->assertSame(180, $reservation->duration_minutes);
        $this->assertSame('14:00', $reservation->scheduled_start->format('H:i'));
        $this->assertSame('17:00', $reservation->scheduled_end->format('H:i'));
    }

    public function test_form_hanya_meminta_nama_pemesan(): void
    {
        $this->get(route('reservasi'))
            ->assertOk()
            ->assertSee('Nama Pemesan')
            ->assertSee('name="customer_name"', false)
            /* Form cukup nama, kontak dan catatan tidak lagi ditanyakan. */
            ->assertDontSee('name="customer_phone"', false)
            ->assertDontSee('name="guest_count"', false)
            ->assertDontSee('name="note"', false);
    }

    public function test_form_menampilkan_pilihan_metode_pembayaran(): void
    {
        $this->get(route('reservasi'))
            ->assertOk()
            ->assertSee('Konfirmasi Reservasi')
            ->assertSee('Bayar & Selesaikan')
            ->assertSee('name="payment_method"', false)
            ->assertSee('QRIS')
            ->assertSee('Transfer Bank')
            ->assertSee('E-Wallet');
    }

    public function test_metode_pembayaran_wajib_diisi(): void
    {
        $payload = $this->payload();
        unset($payload['payment_method']);

        $this->post(route('reservasi.store'), $payload)
            ->assertSessionHasErrors('payment_method');

        $this->assertSame(0, Reservation::count());
    }

    public function test_metode_pembayaran_harus_dari_daftar(): void
    {
        $this->post(route('reservasi.store'), $this->payload([
            'payment_method' => 'Bitcoin',
        ]))->assertSessionHasErrors('payment_method');

        $this->assertSame(0, Reservation::count());
        $this->assertSame(0, Payment::count());
    }

    public function test_reservasi_berhasil_hanya_dengan_nama(): void
    {
        $this->post(route('reservasi.store'), [
            'unit_id' => $this->unitPs5->id,
            'rate_plan_id' => $this->perJam->id,
            'reservation_date' => '2026-10-05',
            'start_time' => '14:00',
            'customer_name' => 'Dimas Arya',
            'payment_method' => Payment::METHOD_EWALLET,
        ])->assertRedirect(route('reservasi'));

        $reservation = Reservation::sole();

        $this->assertSame(1, $reservation->guest_count);
        $this->assertNull($reservation->customer_phone);
        $this->assertNull($reservation->note);
        $this->assertSame(Payment::METHOD_EWALLET, $reservation->payment_method);
    }

    public function test_nama_wajib_diisi(): void
    {
        $this->post(route('reservasi.store'), $this->payload(['customer_name' => '']))
            ->assertSessionHasErrors('customer_name');

        $this->assertSame(0, Reservation::count());
    }

    public function test_paket_harus_sesuai_tipe_konsol_unit(): void
    {
        $ps4Plan = RatePlan::where('console_type_id', $this->ps4->id)->firstOrFail();

        $this->post(route('reservasi.store'), $this->payload([
            'rate_plan_id' => $ps4Plan->id,
        ]))->assertSessionHasErrors('rate_plan_id');

        $this->assertSame(0, Reservation::count());
    }

    public function test_unit_maintenance_tidak_bisa_dipesan(): void
    {
        $this->post(route('reservasi.store'), $this->payload([
            'unit_id' => $this->unitMaintenance->id,
        ]))->assertSessionHasErrors('unit_id');

        $this->assertSame(0, Reservation::count());
    }

    public function test_slot_yang_sudah_terisi_ditolak(): void
    {
        $this->post(route('reservasi.store'), $this->payload());

        $response = $this->post(route('reservasi.store'), $this->payload([
            'customer_name' => 'Pemesan Kedua',
        ]));

        $response->assertSessionHasErrors('start_time');

        $message = session('errors')->first('start_time');

        $this->assertStringContainsString('Tidak tersedia', $message);
        $this->assertStringContainsString('14:00 - 15:00 WIB', $message);
        $this->assertSame(1, Reservation::count());
    }

    public function test_slot_bentrok_menyebut_sedang_dimainkan_saat_jamnya(): void
    {
        $this->post(route('reservasi.store'), $this->payload());

        $this->travelTo(Carbon::parse('2026-10-05 14:30:00'));

        $response = $this->post(route('reservasi.store'), $this->payload([
            'start_time' => '14:30',
            'customer_name' => 'Pemesan Kedua',
        ]));

        $response->assertSessionHasErrors('start_time');

        $message = session('errors')->first('start_time');

        $this->assertStringContainsString('Tidak tersedia', $message);
        $this->assertStringContainsString('sedang dimainkan', $message);
        $this->assertStringContainsString('14:00 - 15:00 WIB', $message);
    }

    public function test_jadwal_unit_yang_sudah_dipesan_dikirim_ke_halaman_reservasi(): void
    {
        $this->post(route('reservasi.store'), $this->payload());

        $response = $this->get(route('reservasi'))->assertOk();

        $booked = $response->viewData('bookedByUnit');

        $this->assertArrayHasKey($this->unitPs5->id, $booked);
        $this->assertSame('14:00 - 15:00', $booked[$this->unitPs5->id][0]['range']);

        $response->assertSee('bookedSchedules', false);
    }

    public function test_popup_reservasi_berhasil_menampilkan_bukti_pembayaran(): void
    {
        $this->post(route('reservasi.store'), $this->payload())
            ->assertRedirect(route('reservasi'));

        $reservation = Reservation::sole();

        $response = $this->get(route('reservasi'))->assertOk();

        $response
            ->assertSee('Unduh PDF / Bukti Pembayaran')
            ->assertSee('Cara Screenshot')
            ->assertSee('Simpan bukti pembayaran ini')
            ->assertSee($reservation->booking_code)
            ->assertSee('PS5-01')
            ->assertSeeInOrder(['14:00', '15:00 WIB'])
            ->assertSee('QRIS')
            ->assertSee('LUNAS');

        $this->assertNotNull($response->viewData('successReservation'));
    }

    public function test_reservasi_yang_sedang_berjalan_tampil_di_dashboard_admin(): void
    {
        $admin = User::create([
            'name' => 'Admin QARVEXA',
            'email' => 'admin@QARVEXA.test',
            'password' => bcrypt('admin123'),
        ]);

        $this->post(route('reservasi.store'), $this->payload());

        $this->travelTo(Carbon::parse('2026-10-05 14:30:00'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('PS5-01')
            ->assertSee('Dimainkan 14:00 - 15:00')
            ->assertSee('Bermain');
    }

    public function test_hitung_mundur_dashboard_tidak_menampilkan_angka_desimal(): void
    {
        $admin = User::create([
            'name' => 'Admin QARVEXA',
            'email' => 'admin@QARVEXA.test',
            'password' => bcrypt('admin123'),
        ]);

        $this->post(route('reservasi.store'), $this->payload());

        $this->travelTo(Carbon::parse('2026-10-05 14:30:30.123456'));

        $html = $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/data-seconds="\d+"/', $html);
        $this->assertStringNotContainsString('data-seconds="1769.', $html);
        $this->assertStringContainsString('data-total="3600"', $html);
    }

    public function test_pemberitahuan_sedang_dimainkan_hanya_untuk_hari_ini(): void
    {
        $html = $this->get(route('reservasi'))->assertOk()->getContent();

        $this->assertStringContainsString('Sedang dimainkan sekarang', $html);
        $this->assertStringContainsString('sampai selesai', $html);
        $this->assertStringContainsString('Tidak tersedia', $html);
        $this->assertStringContainsString('Dimainkan', $html);
        $this->assertStringContainsString('unitLiveRange(', $html);
        $this->assertStringContainsString('unitLiveBooking(', $html);
        $this->assertStringContainsString('this.date !== defaults.today', $html);
        $this->assertStringContainsString('this.now = new Date()', $html);
    }

    public function test_slot_penuh_hanya_mengikuti_jadwal_yang_sudah_dibooking(): void
    {
        $html = $this->get(route('reservasi'))->assertOk()->getContent();

        $this->assertStringContainsString('return new Date(booking.start) <= slot && slot < new Date(booking.end);', $html);
        $this->assertStringContainsString('slotHasPlanConflict(', $html);
        $this->assertStringContainsString('! this.slotHasPlanConflict(this.startTime)', $html);
    }

    public function test_hari_yang_ditutup_admin_ditolak(): void
    {
        OperatingHour::create([
            'day_of_week' => 2,
            'open_time' => '08:00',
            'close_time' => '23:00',
            'is_closed' => true,
        ]);

        $this->post(route('reservasi.store'), $this->payload([
            'reservation_date' => '2026-10-06', /* Selasa, ditandai tutup. */
        ]))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Reservation::count());
    }

    public function test_jam_sebelum_buka_ditolak(): void
    {
        OperatingHour::create([
            'day_of_week' => 3,
            'open_time' => '08:00',
            'close_time' => '23:00',
            'is_closed' => false,
        ]);

        $this->post(route('reservasi.store'), $this->payload([
            'reservation_date' => '2026-10-07', /* Rabu, buka 08:00. */
            'start_time' => '06:00',
        ]))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Reservation::count());
    }

    public function test_sesi_yang_melewati_jam_tutup_ditolak(): void
    {
        /* Senin tutup 23:00, jadi paket 3 jam mulai 22:00 berakhir 01:00
           dan tidak boleh diterima. */
        $this->post(route('reservasi.store'), $this->payload([
            'start_time' => '22:00',
            'rate_plan_id' => $this->paketTigaJam->id,
        ]))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Reservation::count());
    }

    public function test_shift_melewati_tengah_malam_diterima(): void
    {
        OperatingHour::create([
            'day_of_week' => 3,
            'open_time' => '16:00',
            'close_time' => '02:00',
            'is_closed' => false,
        ]);

        $this->post(route('reservasi.store'), $this->payload([
            'reservation_date' => '2026-10-07',
            'start_time' => '23:00',
            'rate_plan_id' => $this->perJam->id,
        ]))->assertRedirect(route('reservasi'));

        $reservation = Reservation::sole();

        $this->assertSame('23:00', $reservation->scheduled_start->format('H:i'));
        $this->assertSame('2026-10-08 00:00', $reservation->scheduled_end->format('Y-m-d H:i'));
    }

    public function test_jam_lampau_ditolak(): void
    {
        $this->post(route('reservasi.store'), $this->payload([
            'reservation_date' => '2026-10-05',
            'start_time' => '08:00', /* Sekarang 10:00, jadi sudah lewat. */
        ]))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Reservation::count());
    }

    public function test_slot_yang_baru_15_menit_lalu_ditolak(): void
    {
        /* Ini yang dulu lolos karena ada grace period 30 menit: 09:45 masih
           dianggap "cukup dekat" saat sekarang 10:00. */
        $this->post(route('reservasi.store'), $this->payload([
            'start_time' => '09:45',
        ]))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Reservation::count());
    }

    public function test_slot_pada_menit_yang_sedang_berjalan_masih_diterima(): void
    {
        /* Ketat tidak berarti sampai detik: slot 10:00 boleh dipilih sepanjang
           menit 10:00, baru terkunci setelah lewat ke menit berikutnya. */
        $this->post(route('reservasi.store'), $this->payload([
            'start_time' => '10:00',
        ]))->assertSessionHasNoErrors();

        $this->assertSame('10:00', Reservation::sole()->scheduled_start->format('H:i'));
    }

    public function test_slot_terkunci_setelah_menitnya_berjalan(): void
    {
        /* Slot 10:00 masih boleh dipilih selama menit 10:00, lalu terkunci
           begitu jam berganti ke 10:01. Batasnya per menit, bukan per detik. */
        $this->travelTo(Carbon::parse('2026-10-05 10:01:00'));

        $this->post(route('reservasi.store'), $this->payload([
            'start_time' => '10:00',
        ]))->assertSessionHasErrors('start_time');

        $this->assertSame(0, Reservation::count());
    }

    public function test_halaman_menandai_slot_lampau_sebagai_tidak_tersedia(): void
    {
        /* Lock di layar harus sama rapinya dengan penolakan di server. */
        $html = $this->get(route('reservasi'))->assertOk()->getContent();

        /* Jam 10:00 -> menit ke-600 dari tengah malam. Js::from() meng-escape
           tanda kutip, jadi kunci bisa muncul sebagai now_minutes\u0022:600. */
        $this->assertMatchesRegularExpression(
            '/now_minutes(?:\\\\u0022|")\s*:\s*600/',
            $html,
            'Slot terkunci dihitung dari menit berjalan saat ini.'
        );

        $this->assertStringContainsString(
            'return this.toMinutes(time) < this.nowMinutes;',
            $html
        );

        $this->assertStringNotContainsString(
            'defaults.now_minutes - 30',
            $html,
            'Grace period 30 menit sudah dihapus.'
        );
    }

    public function test_tanggal_lampau_ditolak(): void
    {
        $this->post(route('reservasi.store'), $this->payload([
            'reservation_date' => '2026-10-04',
        ]))->assertSessionHasErrors('reservation_date');

        $this->assertSame(0, Reservation::count());
    }

    public function test_catatan_kosong_diterima(): void
    {
        $this->post(route('reservasi.store'), $this->payload([
            'note' => '',
            'customer_phone' => '',
        ]))->assertRedirect(route('reservasi'));

        $reservation = Reservation::sole();

        $this->assertNull($reservation->note);
        $this->assertNull($reservation->customer_phone);
    }
}
