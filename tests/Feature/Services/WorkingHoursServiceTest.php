<?php

namespace Tests\Feature\Services;

use App\Models\Branch;
use App\Models\BranchWorkingHour;
use App\Models\Restaurant;
use App\Services\WorkingHoursService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkingHoursServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeBranch(): Branch
    {
        $restaurant = Restaurant::factory()->create();

        return Branch::factory()->create(['restaurant_id' => $restaurant->id]);
    }

    private function addHours(Branch $branch, int $dayOfWeek, string $opening, string $closing, int $shift = 1): BranchWorkingHour
    {
        return BranchWorkingHour::create([
            'branch_id' => $branch->id,
            'day_of_week' => $dayOfWeek,
            'shift_number' => $shift,
            'opening_time' => $opening,
            'closing_time' => $closing,
            'is_closed' => false,
        ]);
    }

    public function test_returns_open_within_single_shift(): void
    {
        $branch = $this->makeBranch();
        $this->addHours($branch, 2, '12:00', '16:00');

        $at = CarbonImmutable::parse('2026-08-25 13:30'); // Tuesday

        $this->assertTrue(app(WorkingHoursService::class)->isOpen($branch, $at));
    }

    public function test_returns_closed_outside_single_shift(): void
    {
        $branch = $this->makeBranch();
        $this->addHours($branch, 2, '12:00', '16:00');

        $at = CarbonImmutable::parse('2026-08-25 17:00');

        $this->assertFalse(app(WorkingHoursService::class)->isOpen($branch, $at));
    }

    public function test_returns_open_in_second_shift_of_the_day(): void
    {
        $branch = $this->makeBranch();
        $this->addHours($branch, 2, '12:00', '16:00', 1);
        $this->addHours($branch, 2, '19:00', '23:00', 2);

        $at = CarbonImmutable::parse('2026-08-25 20:00');

        $this->assertTrue(app(WorkingHoursService::class)->isOpen($branch, $at));
    }

    public function test_returns_closed_between_shifts(): void
    {
        $branch = $this->makeBranch();
        $this->addHours($branch, 2, '12:00', '16:00', 1);
        $this->addHours($branch, 2, '19:00', '23:00', 2);

        $at = CarbonImmutable::parse('2026-08-25 17:30');

        $this->assertFalse(app(WorkingHoursService::class)->isOpen($branch, $at));
    }

    public function test_returns_open_in_overnight_shift_spillover(): void
    {
        $branch = $this->makeBranch();
        $this->addHours($branch, 0, '19:00', '01:00', 1);

        // Monday 00:30 — still within Sunday's shift that spilled past midnight.
        $at = CarbonImmutable::parse('2026-08-24 00:30');

        $this->assertTrue(app(WorkingHoursService::class)->isOpen($branch, $at));
    }

    public function test_returns_closed_before_overnight_shift_starts(): void
    {
        $branch = $this->makeBranch();
        $this->addHours($branch, 0, '19:00', '01:00', 1);

        // Sunday 18:00 — before the overnight shift begins.
        $at = CarbonImmutable::parse('2026-08-23 18:00');

        $this->assertFalse(app(WorkingHoursService::class)->isOpen($branch, $at));
    }

    public function test_returns_open_after_midnight_when_shift_continues(): void
    {
        $branch = $this->makeBranch();
        $this->addHours($branch, 0, '19:00', '01:00', 1);

        // Sunday 23:30 — within the shift on its starting day.
        $at = CarbonImmutable::parse('2026-08-23 23:30');

        $this->assertTrue(app(WorkingHoursService::class)->isOpen($branch, $at));
    }

    public function test_returns_closed_on_full_day_closure(): void
    {
        $branch = $this->makeBranch();
        BranchWorkingHour::create([
            'branch_id' => $branch->id,
            'day_of_week' => 5,
            'shift_number' => 1,
            'opening_time' => null,
            'closing_time' => null,
            'is_closed' => true,
        ]);

        $at = CarbonImmutable::parse('2026-08-28 15:00'); // Friday

        $this->assertFalse(app(WorkingHoursService::class)->isOpen($branch, $at));
    }
}
