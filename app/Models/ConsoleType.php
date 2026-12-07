<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Master unit PS yang bisa dipilih admin saat menambah unit baru.
 * Satu baris = satu generasi konsol, bukan unit fisik.
 *
 * Harga sewa juga menempel di sini lewat relasi ratePlans(), bukan di
 * Unit, karena semua unit satu generasi konsol berharga sama.
 */
class ConsoleType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'manufacturer',
        'edition',
        'storage_gb',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'storage_gb' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    /**
     * Seluruh master harga milik tipe konsol ini, aktif maupun nonaktif.
     */
    public function ratePlans(): HasMany
    {
        return $this->hasMany(RatePlan::class);
    }

    /**
     * Hanya harga yang ditampilkan ke pelanggan, urut dari durasi terpendek.
     */
    public function activeRatePlans(): HasMany
    {
        return $this->hasMany(RatePlan::class)
            ->active()
            ->orderBy('duration_minutes');
    }

    /**
     * Tarif per jam yang berlaku. Satu tipe konsol hanya boleh punya satu
     * plan 60 menit, dijamin unique constraint di tabel rate_plans.
     */
    public function hourlyRate(): ?RatePlan
    {
        return $this->activeRatePlans
            ->firstWhere('billing_mode', RatePlan::MODE_HOURLY);
    }

    /**
     * Paket durasi yang lebih murah dari tarif per jam, urut dari yang
     * paling pendek supaya mudah dipindai admin.
     *
     * @return \Illuminate\Support\Collection<int, RatePlan>
     */
    public function packages(): Collection
    {
        return $this->activeRatePlans
            ->where('billing_mode', RatePlan::MODE_PACKAGE)
            ->values();
    }

    /**
     * True kalau tipe konsol ini belum punya tarif per jam, jadi belum
     * boleh dipakai di halaman pemesanan.
     */
    public function hasPricing(): bool
    {
        return $this->hourlyRate() !== null;
    }

    /**
     * Prefix kode unit, dipakai admin sebagai suggesti kode berikutnya.
     */
    public function codePrefix(): string
    {
        return strtoupper(str($this->slug)->replace(['playstation-', 'ps'], '')->substr(0, 3)->value());
    }
}
