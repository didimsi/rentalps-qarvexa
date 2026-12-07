<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Jam operasional per hari. Stored per day_of_week (0=Minggu ... 6=Sabtu)
 * supaya mudah dipakai untuk validasi jam reservasi nanti.
 */
class OperatingHour extends Model
{
    /** Nama hari dalam bahasa Indonesia, indexed sesuai day_of_week. */
    public const DAYS = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /** Nilai default saat baris untuk suatu hari belum ada di database. */
    protected const DEFAULTS = [
        'open_time' => '12:00',
        'close_time' => '02:00',
    ];

    protected $fillable = [
        'day_of_week',
        'open_time',
        'close_time',
        'is_closed',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    public function dayName(): string
    {
        return __('admin.days.'.$this->day_of_week);
    }

    /**
     * Rentang jam siap tampil, mis. "12:00 - 02:00" atau "Tutup".
     */
    public function timeRange(): string
    {
        if ($this->is_closed) {
            return __('admin.context.closed');
        }

        return $this->openAt().' - '.$this->closeAt();
    }

    /**
     * Jam buka tanpa detik, mis. "12:00". Tetap aman dipanggil saat hari ini
     * tutup, karena nilainya tetap disimpan di baris yang sama.
     */
    public function openAt(): string
    {
        return $this->clock($this->open_time);
    }

    /**
     * Jam tutup tanpa detik, mis. "02:00".
     */
    public function closeAt(): string
    {
        return $this->clock($this->close_time);
    }

    /**
     * Jam operasional 7 hari, lengkap dengan nilai default supaya halaman
     * admin maupun halaman publik tetap punya jadwal walau tabelnya belum
     * diisi. Urutannya dimulai dari Senin, mengikuti kebiasaan penulisan
     * jadwal di Indonesia.
     *
     * @return array<int, static>
     */
    public static function week(): array
    {
        $stored = static::query()->get()->keyBy('day_of_week');

        $week = [];

        foreach ([1, 2, 3, 4, 5, 6, 0] as $day) {
            $week[$day] = $stored->get($day) ?? new static([
                'day_of_week' => $day,
                'open_time' => self::DEFAULTS['open_time'],
                'close_time' => self::DEFAULTS['close_time'],
                'is_closed' => $day === 0,
                'note' => null,
            ]);
        }

        return $week;
    }

    /**
     * Baris jam operasional untuk hari ini. Selalu ada karena week() sudah
     * mengisi nilai default.
     *
     * @param  array<int, static>|null  $hours
     */
    public static function today(?array $hours = null): static
    {
        $hours ??= self::week();

        return $hours[now()->dayOfWeek];
    }

    /**
     * Hari operasional berikutnya setelah hari ini, dipakai pelanggan yang
     * datang saat arena sedang tutup.
     *
     * @param  array<int, static>|null  $hours
     * @return array{day: string, range: string}|null
     */
    public static function nextOpening(?array $hours = null): ?array
    {
        $hours ??= self::week();

        $today = now()->dayOfWeek;

        for ($step = 1; $step <= 7; $step++) {
            $row = $hours[($today + $step) % 7];

            if ($row && ! $row->is_closed) {
                return ['day' => $row->dayName(), 'range' => $row->timeRange()];
            }
        }

        return null;
    }

    /**
     * True kalau arena sedang buka pada jam sekarang. Baris hari sebelumnya
     * ikut diperiksa karena shift malam yang melewati tengah malam masih
     * berjalan meski sudah berganti hari, jadi "Sabtu 10:00 - 03:00" tetap
     * membuat arena buka sampai Minggu pukul 03:00.
     *
     * @param  array<int, static>|null  $hours
     */
    public static function isOpenNow(?array $hours = null): bool
    {
        $hours ??= self::week();

        $today = now()->dayOfWeek;
        $yesterday = $today === 0 ? 6 : $today - 1;

        foreach ([$hours[$today] ?? null, $hours[$yesterday] ?? null] as $row) {
            if ($row?->coversNow()) {
                return true;
            }
        }

        return false;
    }

    /**
     * True kalau jam sekarang berada di dalam rentang baris ini. Yang
     * dibandingkan hanya jamnya, bukan tanggalnya, jadi baris "Sabtu
     * 10:00 - 03:00" tetap dianggap mencakup Minggu pukul 01:00.
     */
    public function coversNow(): bool
    {
        if ($this->is_closed) {
            return false;
        }

        /* Semua pihak pakai format HH:MM yang sudah di-zero-pad, jadi
           perbandingan string aman dan tidak bergantung locale. */
        $current = Carbon::now()->format('H:i');
        $open = $this->openAt();
        $close = $this->closeAt();

        return $open <= $close
            ? $current >= $open && $current <= $close
            : $current >= $open || $current <= $close;
    }

    /**
     * Kolom time bisa tersimpan sebagai "12:00" (SQLite) atau "12:00:00"
     * (MySQL). Selalu dipotong jadi HH:MM supaya perbandingan string aman.
     */
    protected function clock(?string $time): string
    {
        return substr((string) $time, 0, 5);
    }
}
