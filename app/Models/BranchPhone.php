<?php

namespace App\Models;

use App\Enums\BranchPhoneType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'branch_id',
    'phone_number',
    'type',
    'is_primary',
    'sort_order',
])]
class BranchPhone extends Model
{
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    protected function casts(): array
    {
        return [
            'type' => BranchPhoneType::class,
            'is_primary' => 'boolean',
        ];
    }
}
