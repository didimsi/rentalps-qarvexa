<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Master monitor arena. Satu layar bisa dipakai banyak unit, jadi relasinya
 * many-to-one dari sisi unit.
 */
class Display extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'model',
        'size_inch',
        'resolution',
        'refresh_hz',
        'panel_type',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'size_inch' => 'integer',
            'refresh_hz' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    /**
     * Ringkasan layar untuk ditilib pada daftar unit.
     */
    public function summary(): string
    {
        return collect([
            $this->size_inch ? "{$this->size_inch}\"" : null,
            $this->resolution,
            $this->refresh_hz ? "{$this->refresh_hz}Hz" : null,
        ])->filter()->implode(' • ');
    }
}
