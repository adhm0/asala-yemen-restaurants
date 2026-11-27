<?php

namespace App\Repositories\Eloquent;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\Contracts\MenuRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;

class EloquentMenuRepository implements MenuRepository
{
    public function menuForBranch(Branch $branch, string $search = '', ?string $categorySlug = null): Collection
    {
        $products = function (Builder|Relation $query) use ($branch, $search): void {
            $query->available()->availableForBranch($branch)->ordered();

            if ($search !== '') {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereLike('name->ar', '%'.$search.'%')
                        ->orWhereLike('name->en', '%'.$search.'%')
                        ->orWhereLike('description->ar', '%'.$search.'%')
                        ->orWhereLike('description->en', '%'.$search.'%');
                });
            }
        };

        return Category::query()
            ->active()
            ->ordered()
            ->when($categorySlug !== null, fn (Builder $query) => $query->where('slug', $categorySlug))
            ->when($search !== '' || $categorySlug !== null, fn (Builder $query) => $query->whereHas('products', $products))
            ->with(['products' => function (Builder|Relation $query) use ($products): void {
                $products($query);
                $query->with(['branches', 'primaryImage']);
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

    public function categoriesForBranch(Branch $branch, int $limit = 4): Collection
    {
        return Category::query()
            ->active()
            ->ordered()
            ->whereHas('products', fn (Builder $query) => $query->available()->availableForBranch($branch))
            ->limit($limit)
            ->get();
    }
}
