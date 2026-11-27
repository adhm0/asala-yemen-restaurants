<?php

namespace App\Repositories\Eloquent;

use App\Models\Branch;
use App\Repositories\Contracts\BranchRepository;
use Illuminate\Database\Eloquent\Collection;

class EloquentBranchRepository implements BranchRepository
{
    public function activeBranches(): Collection
    {
        return Branch::query()
            ->active()
            ->ordered()
            ->with(['phones', 'workingHours'])
            ->get();
    }

    public function findActive(string $slug): ?Branch
    {
        return Branch::query()
            ->active()
            ->where('slug', $slug)
            ->with(['phones', 'workingHours'])
            ->first();
    }

    public function mainBranch(): ?Branch
    {
        return Branch::query()
            ->main()
            ->active()
            ->with(['phones', 'workingHours'])
            ->first();
    }

    public function defaultBranch(): ?Branch
    {
        return $this->mainBranch() ?? $this->activeBranches()->first();
    }

    public function workingHoursFor(Branch $branch): Collection
    {
        return $branch->workingHours()->get();
    }
}
