<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Crm\Database\Factories\DealFactory;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmDeal;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
