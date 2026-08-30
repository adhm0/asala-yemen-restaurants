<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable([
    'branch_id',
    'product_id',
    'price_override',
    'offer_price_override',
    'is_available',
])]
class BranchProduct extends Pivot
{
    public $incrementing = true;

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    protected function casts(): array
    {
        return [
            'price_override' => 'decimal:2',
            'offer_price_override' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }
}
