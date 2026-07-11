<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Embryo extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'freeze_date' => 'date',
            'thaw_date' => 'date',
            'transfer_date' => 'date',
        ];
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(IvfCycle::class, 'cycle_id');
    }
}
