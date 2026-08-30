<?php

namespace App\Repositories\Eloquent;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\Contracts\MenuRepository;
use Illuminate\Database\Eloquent\Collection;

class EloquentMenuRepository implements MenuRepository
{
    public function menuForBranch(Branch $branch): Collection
    {
        return Category::query()
            ->active()
            ->root()
            ->ordered()
            ->with(['products' => function ($query) use ($branch) {
                $query->available()
                    ->availableForBranch($branch)
                    ->ordered()
                    ->with(['branches', 'primaryImage']);
            }])
            ->get();
    }

    public function featuredForBranch(Branch $branch): Collection
    {
        return Product::query()
            ->featured()
            ->available()
            ->availableForBranch($branch)
            ->ordered()
            ->with(['category', 'branches', 'primaryImage'])
            ->get();
    }
}
