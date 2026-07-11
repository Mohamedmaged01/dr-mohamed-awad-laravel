<?php

namespace App\Models;

use App\Enums\IvfStage;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IvfCycle extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'current_stage' => IvfStage::class,
            'stimulation_start_date' => 'date',
            'egg_retrieval_date' => 'date',
            'embryo_transfer_date' => 'date',
            'pregnancy_test_date' => 'date',
            'end_date' => 'date',
            'is_pregnant' => 'boolean',
            'medications' => 'array',
            'total_cost' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function followups(): HasMany
    {
        return $this->hasMany(IvfFollowup::class, 'cycle_id');
    }

    public function embryos(): HasMany
    {
        return $this->hasMany(Embryo::class, 'cycle_id');
    }
}
