<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Setiap penerimaan kas: pelunasan reservasi, sesi walk-in, atau perpanjangan.
 */
class Payment extends Model
{
    public const KIND_RESERVATION = 'reservation';
    public const KIND_SESSION = 'session';
    public const KIND_EXTENSION = 'extension';

    public const METHOD_QRIS = 'QRIS';
    public const METHOD_TRANSFER = 'Transfer Bank';
    public const METHOD_EWALLET = 'E-Wallet';

    public const METHODS = [
        self::METHOD_QRIS => 'QRIS',
        self::METHOD_TRANSFER => 'Transfer Bank',
        self::METHOD_EWALLET => 'E-Wallet',
    ];

    protected $fillable = [
        'unit_id',
        'reservation_id',
        'play_session_id',
        'kind',
        'amount',
        'method',
        'description',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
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

    public function playSession(): BelongsTo
    {
        return $this->belongsTo(PlaySession::class);
    }
}
