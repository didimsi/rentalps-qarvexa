<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Booking customer. Nama customer sengaja hanya dipakai di halaman antrean
 * reservasi, tidak pernah ditampilkan di kartu unit dashboard.
 */
class Reservation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_NO_SHOW = 'no_show';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_DP = 'dp';
    public const PAYMENT_PAID = 'paid';

    /**
     * @return array<string, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => __('admin.status.reservation.pending'),
            self::STATUS_CHECKED_IN => __('admin.status.reservation.checked_in'),
            self::STATUS_COMPLETED => __('admin.status.reservation.completed'),
            self::STATUS_CANCELLED => __('admin.status.reservation.cancelled'),
            self::STATUS_NO_SHOW => __('admin.status.reservation.no_show'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function channels(): array
    {
        return [
            'online' => __('admin.channel.online'),
            'walk_in' => __('admin.channel.walk_in'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function paymentStatuses(): array
    {
        return [
            self::PAYMENT_UNPAID => __('admin.status.payment.unpaid'),
            self::PAYMENT_DP => __('admin.status.payment.dp'),
            self::PAYMENT_PAID => __('admin.status.payment.paid'),
        ];
    }

    public function channelLabel(): string
    {
        return self::channels()[$this->channel] ?? $this->channel;
    }

    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? $this->status;
    }

    public function paymentStatusLabel(): string
    {
        return self::paymentStatuses()[$this->payment_status] ?? $this->payment_status;
    }

    protected $fillable = [
        'booking_code',
        'user_id',
        'unit_id',
        'customer_name',
        'customer_phone',
        'guest_count',
        'channel',
        'scheduled_start',
        'scheduled_end',
        'duration_minutes',
        'status',
        'payment_status',
        'payment_method',
        'total_amount',
        'paid_amount',
        'note',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_start' => 'datetime',
            'scheduled_end' => 'datetime',
            'checked_in_at' => 'datetime',
            'guest_count' => 'integer',
            'duration_minutes' => 'integer',
            'total_amount' => 'integer',
            'paid_amount' => 'integer',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function playSessions(): HasMany
    {
        return $this->hasMany(PlaySession::class);
    }

    /**
     * Reservasi yang masih relevan untuk tampil di halaman hari ini.
     */
    public function scopeForDashboard(Builder $query): Builder
    {
        return $query
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_CHECKED_IN])
            ->where('scheduled_start', '<', now()->addDay())
            ->where('scheduled_end', '>=', now()->subHours(2));
    }

    public function timeRange(): string
    {
        $start = $this->scheduled_start->format('H:i');
        $end = $this->scheduled_end->format('H:i');
        $hours = $this->duration_minutes / 60;

        return "{$start} - {$end} ({$hours} Jam)";
    }

    public function remainingAmount(): int
    {
        return max($this->total_amount - $this->paid_amount, 0);
    }
}
