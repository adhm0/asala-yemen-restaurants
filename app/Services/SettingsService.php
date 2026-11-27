<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Restaurant;
use App\Repositories\Contracts\BranchRepository;

class SettingsService
{
    public function __construct(
        private BranchRepository $branchRepository,
    ) {}

    public function restaurant(): ?Restaurant
    {
        return Restaurant::query()->first();
    }

    public function defaultBranch(): ?Branch
    {
        return $this->branchRepository->defaultBranch();
    }

    public function currency(): string
    {
        return $this->restaurant()?->default_currency ?? 'SAR';
    }

    public function locale(): string
    {
        return app()->getLocale();
    }
}
