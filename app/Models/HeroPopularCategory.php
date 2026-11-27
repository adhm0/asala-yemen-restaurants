<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['hero_setting_id', 'category_id', 'sort_order'])]
class HeroPopularCategory extends Model
{
    protected $table = 'hero_setting_category';

    public function heroSetting(): BelongsTo
    {
        return $this->belongsTo(HeroSetting::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
