<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\BranchWorkingHour;
use App\Repositories\Contracts\BranchRepository;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class WorkingHoursService
{
    public function __construct(
        private BranchRepository $branchRepository,
    ) {}

    /**
     * Whether a branch is currently open. Accounts for overnight shifts whose
     * closing_time is earlier than their opening_time (spillover from the
     * previous day). Handles multiple shifts per day.
     */
    public function isOpen(Branch $branch, ?CarbonImmutable $at = null): bool
    {
        $at ??= CarbonImmutable::now();
        $hours = $this->branchRepository->workingHoursFor($branch);

        return $this->isOpenFor($hours, $at);
    }

    /**
     * A plain collection of "open" flags for each branch (useful for listings).
     *
     * @param  Collection<int, Branch>  $branches
     * @return array<int, bool> keyed by branch id
     */
    public function openStatusFor(Collection $branches, ?CarbonImmutable $at = null): array
    {
        return $branches->mapWithKeys(fn (Branch $branch) => [$branch->id => $this->isOpen($branch, $at)])->all();
    }

    /**
     * Evaluate open/closed for a set of hours at a given instant.
     *
     * @param  Collection<int, BranchWorkingHour>  $hours
     */
    private function isOpenFor(Collection $hours, CarbonImmutable $at): bool
    {
        $day = $at->dayOfWeek;
        $time = $at->format('H:i');

        $today = $hours->where('day_of_week', $day);
        $yesterday = $hours->where('day_of_week', ($day + 6) % 7);

        // Overnight spillover from the previous day: closing_time < opening_time.
        foreach ($yesterday as $row) {
            if ($row->is_closed || $row->opening_time === null || $row->closing_time === null) {
                continue;
            }

            if ($row->closing_time < $row->opening_time && $time < $row->closing_time) {
                return true;
            }
        }

        foreach ($today as $row) {
            if ($row->is_closed || $row->opening_time === null || $row->closing_time === null) {
                continue;
            }

            if ($row->closing_time < $row->opening_time) {
                // Overnight shift started today and continues past midnight.
                if ($time >= $row->opening_time) {
                    return true;
                }

                continue;
            }

            if ($time >= $row->opening_time && $time < $row->closing_time) {
                return true;
            }
        }

        return false;
    }
}
