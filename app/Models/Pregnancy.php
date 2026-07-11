<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pregnancy extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'lmp_date' => 'date',
            'edd_date' => 'date',
            'conception_date' => 'date',
            'is_high_risk' => 'boolean',
            'risk_factors' => 'array',
            'delivery_date' => 'date',
            'baby_weight' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function ivfCycle(): BelongsTo
    {
        return $this->belongsTo(IvfCycle::class);
    }

    public function followups(): HasMany
    {
        return $this->hasMany(PregnancyFollowup::class);
    }
}
