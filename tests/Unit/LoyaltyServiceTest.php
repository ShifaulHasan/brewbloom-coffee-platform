<?php

namespace Tests\Unit;

use App\Services\LoyaltyService;
use Tests\TestCase;

class LoyaltyServiceTest extends TestCase
{
    private function service(): LoyaltyService
    {
        config(['brewbloom.loyalty' => ['block_points' => 100, 'block_value' => 50, 'max_share' => 0.5]]);

        return new LoyaltyService();
    }

    public function test_points_limit_the_number_of_blocks(): void
    {
        // 250 points = 2 blocks. The order would allow 10.
        $this->assertSame(2, $this->service()->maxBlocks(250, 1000));
    }

    public function test_order_value_limits_the_number_of_blocks(): void
    {
        // 1000 points = 10 blocks, but half of a 200 order is 100, which is 2 blocks of 50.
        $this->assertSame(2, $this->service()->maxBlocks(1000, 200));
    }

    public function test_no_blocks_when_points_are_too_low(): void
    {
        $this->assertSame(0, $this->service()->maxBlocks(99, 1000));
    }

    public function test_never_returns_a_negative_number(): void
    {
        $this->assertSame(0, $this->service()->maxBlocks(500, 0));
    }

    public function test_block_values_come_from_the_config(): void
    {
        $service = $this->service();

        $this->assertSame(100, $service->blockPoints());
        $this->assertSame(50, $service->blockValue());
    }
}