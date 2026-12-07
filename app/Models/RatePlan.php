<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Satu baris harga sewa untuk satu tipe konsol: bisa tarif per jam, bisa
 * paket durasi. Admin mengelompokkannya lewat ConsoleType::ratePlans().
 *
 * Harga di sini adalah master, bukan harga final. Saat sesi benar-benar mulai,
 * nilainya disalin ke play_sessions.rate_per_hour supaya riwayat billing tidak
 * berubah saat admin memperbarui master harga.
 */
class RatePlan extends Model
{
    use HasFactory;

    public const MODE_HOURLY = 'hourly';
    public const MODE_PACKAGE = 'package';

    /**
     * @return array<string, string>
     */
    public static function modes(): array
    {
        return [
            self::MODE_HOURLY => __('Tarif per Jam'),
            self::MODE_PACKAGE => __('Paket Durasi'),
        ];
    }

    protected $fillable = [
        'console_type_id',
        'name',
        'billing_mode',
        'duration_minutes',
        'price',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function consoleType(): BelongsTo
    {
        return $this->belongsTo(ConsoleType::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Plan jenis paket durasi. Tarif per jam tidak termasuk.
     */
    public function isPackage(): bool
    {
        return $this->billing_mode === self::MODE_PACKAGE;
    }

    /**
     * Label durasi untuk ditampilkan, mis. "1 Jam" atau "90 Menit".
     */
    public function durationLabel(): string
    {
        if ($this->duration_minutes % 60 === 0) {
            $hours = intdiv($this->duration_minutes, 60);

            return $hours.' Jam';
        }

        return $this->duration_minutes.' Menit';
    }

    /**
     * Harga dalam rupiah penuh, mis. 28000.
     */
    public function hourlyRate(): ?int
    {
        return $this->consoleType?->hourlyRate()?->price;
    }

    /**
     * Selisih rupiah paket ini bila dibeli per jam, mis. paket 3 jam Rp 75.000
     * hemat Rp 9.000 dari tarif per jam Rp 28.000.
     *
     * Mengembalikan null untuk plan per jam atau saat tipe konsol belum
     * punya tarif per jam sebagai pembanding.
     */
    public function savingsAgainst(?int $perHourPrice = null): ?int
    {
        $perHourPrice ??= $this->hourlyRate();

        if ($perHourPrice === null || ! $this->isPackage()) {
            return null;
        }

        $savings = ($perHourPrice * intdiv($this->duration_minutes, 60)) - $this->price;

        return max($savings, 0);
    }

    /**
     * Potongan harga paket dalam persen, dibulatkan. Null kalau tidak ada
     * tarif per jam yang bisa dibandingkan atau paketnya tidak lebih murah.
     */
    public function savingsPercent(?int $perHourPrice = null): ?int
    {
        $savings = $this->savingsAgainst($perHourPrice);

        if (! $savings) {
            return null;
        }

        $baseline = ($perHourPrice ?? $this->hourlyRate() ?? 0) * intdiv($this->duration_minutes, 60);

        if ($baseline <= 0) {
            return null;
        }

        return (int) round($savings / $baseline * 100);
    }
}