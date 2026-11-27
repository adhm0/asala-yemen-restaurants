<?php

namespace App\Repositories\Contracts;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface MenuRepository
{
    /**
     * Active categories ordered by sort_order, eager-loading products available
     * for the branch and matching optional search and category filters.
     *
     * @return Collection<int, Category>
     */
    public function menuForBranch(Branch $branch, string $search = '', ?string $categorySlug = null): Collection;

    /**
     * Featured products available for the given branch (for the homepage showcase).
     *
     * @return Collection<int, Product>
     */
    public function featuredForBranch(Branch $branch): Collection;

    /**
     * Active categories that have available products for the given branch.
     *
     * @return Collection<int, Category>
     */
    public function categoriesForBranch(Branch $branch, int $limit = 4): Collection;
}
