<?php

namespace App\Repositories\Contracts;

use App\Models\Branch;
use App\Models\BranchWorkingHour;
use Illuminate\Database\Eloquent\Collection;

interface BranchRepository
{
    /**
     * Active branches ordered by sort_order, eager-loading phones and working hours.
     *
     * @return Collection<int, Branch>
     */
    public function activeBranches(): Collection;

    public function findActive(string $slug): ?Branch;

    public function mainBranch(): ?Branch;

    public function defaultBranch(): ?Branch;

    /**
     * Working hours for a branch, keyed by day_of_week (with all shifts).
     *
     * @return Collection<int, BranchWorkingHour>
     */
    public function workingHoursFor(Branch $branch): Collection;
}
