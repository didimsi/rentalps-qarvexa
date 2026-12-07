<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Unit konsol fisik milik arena. Baris di tabel ini hanya muncul di dashboard
 * setelah admin menginputnya lewat halaman "Kelola Stasiun & Unit PS".
 */
class Unit extends Model
{
    use HasFactory;

    /**
     * Status yang boleh dipilih admin. "reserved" dan "active" tidak di sini
     * karena keduanya turunan dari sesi bermain / reservasi yang sedang berjalan.
     */
    public const STATUS_READY = 'ready';
    public const STATUS_MAINTENANCE = 'maintenance';

    /**
     * Label status yang sudah dilokalkan. Konstanta di atas tetap dipakai
     * sebagai nilai yang disimpan di database.
     *
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_READY => __('admin.status.unit.ready'),
            self::STATUS_MAINTENANCE => __('admin.status.unit.maintenance'),
        ];
    }

    protected $fillable = [
        'console_type_id',
        'display_id',
        'station_code',
        'seat_label',
        'notes',
        'status',
        'is_private',
    ];

    protected function casts(): array
    {
        return [
            'is_private' => 'boolean',
        ];
    }

    public function consoleType(): BelongsTo
    {
        return $this->belongsTo(ConsoleType::class);
    }

    /**
     * True kalau unit boleh langsung dipilih pelanggan di halaman publik.
     * Unit maintenance tetap ditampilkan, tapi tidak bisa dibooking.
     */
    public function isBookable(): bool
    {
        return $this->status === self::STATUS_READY;
    }

    public function display(): BelongsTo
    {
        return $this->belongsTo(Display::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function playSessions(): HasMany
    {
        return $this->hasMany(PlaySession::class);
    }

    /**
     * Sesi yang masih berjalan di unit ini.
     */
    public function runningSession(): ?PlaySession
    {
        return $this->playSessions()->where('status', 'running')->latest('started_at')->first();
    }

    /**
     * Reservasi terdekat yang belum selesai, untuk ditampilkan di kartu unit.
     */
    public function upcomingReservation(): ?Reservation
    {
        return $this->reservations()
            ->whereIn('status', [Reservation::STATUS_PENDING, Reservation::STATUS_CHECKED_IN])
            ->where('scheduled_start', '>=', now()->subHour())
            ->orderBy('scheduled_start')
            ->first();
    }
}
