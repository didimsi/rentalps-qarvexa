<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Sesi bermain nyata di sebuah unit. Berbeda dengan Reservation (rencana),
 * baris ini dibuat saat pelanggan benar-benar mulai bermain.
 */
class PlaySession extends Model
{
    public const STATUS_RUNNING = 'running';
    public const STATUS_FINISHED = 'finished';

    protected $fillable = [
        'unit_id',
        'reservation_id',
        'game_title',
        'player_name',
        'controller_note',
        'started_at',
        'ends_at',
        'extra_minutes',
        'status',
        'rate_per_hour',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ends_at' => 'datetime',
            'finished_at' => 'datetime',
            'extra_minutes' => 'integer',
            'rate_per_hour' => 'integer',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeRunning(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_RUNNING);
    }

    /**
     * Sesi dianggap habis waktu meski barisnya belum di-finish manual.
     */
    public function isExpired(): bool
    {
        return $this->ends_at->isPast();
    }

    public function secondsLeft(): int
    {
        return max((int) Carbon::now()->diffInSeconds($this->ends_at, false), 0);
    }

    public function totalSeconds(): int
    {
        return max((int) $this->started_at->diffInSeconds($this->ends_at, false), 1);
    }

    /**
     * Persentase durasi yang sudah terpakai, dipakai untuk progress bar.
     */
    public function progressPercent(): int
    {
        return (int) min(round((1 - $this->secondsLeft() / $this->totalSeconds()) * 100), 100);
    }

    /**
     * Sisa waktu dalam format HH:MM:SS.
     */
    public function timerLabel(): string
    {
        $seconds = $this->secondsLeft();

        return sprintf(
            '%02d:%02d:%02d',
            intdiv($seconds, 3600),
            intdiv($seconds % 3600, 60),
            $seconds % 60,
        );
    }
}
