<?php

namespace App\Repositories\Contracts;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface MenuRepository
{
    /**
     * Active root categories ordered by sort_order, eager-loading their products
     * available for the given branch.
     *
     * @return Collection<int, Category>
     */
    public function menuForBranch(Branch $branch): Collection;

    /**
     * Featured products available for the given branch (for the homepage showcase).
     *
     * @return Collection<int, Product>
     */
    public function featuredForBranch(Branch $branch): Collection;
}
