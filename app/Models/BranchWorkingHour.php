<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'branch_id',
    'day_of_week',
    'shift_number',
    'opening_time',
    'closing_time',
    'is_closed',
])]
class BranchWorkingHour extends Model
{
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'shift_number' => 'integer',
            'is_closed' => 'boolean',
        ];
    }
}
