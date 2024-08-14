<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Crm\Database\Factories\DealFactory;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmDeal;
use Tests\TestCase;

class BoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_creation(): void
    {
        $factory = new DealFactory();

        /** @var CrmDeal $deal */
        $deal = $factory
            ->recycle(User::factory()->create())
            ->recycle(CrmBoard::factory()->create())
            ->create();

        $this->assertNotEmpty($deal->id);
    }
}
