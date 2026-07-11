<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IvfFollowup extends Model
{
    use HasUuids;

    const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'followup_date' => 'date',
            'follicle_details' => 'array',
            'endometrium_thickness' => 'decimal:2',
            'e2_level' => 'decimal:2',
            'lh_level' => 'decimal:2',
            'progesterone_level' => 'decimal:2',
            'medications' => 'array',
            'ultrasound_images' => 'array',
            'next_appointment' => 'date',
        ];
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(IvfCycle::class, 'cycle_id');
    }
}
