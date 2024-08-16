<?php

namespace App\Crm\Database\Seeds;

use App\Crm\Database\Factories\BoardFactory;
use App\Crm\Database\Factories\DealFactory;
use App\Crm\Enums\BoardType;
use Illuminate\Database\Seeder;

class TestDealsSeeder extends Seeder
{
    public function run(): void
    {
        $leadsBoard = (new BoardFactory())->create(['type' => BoardType::LEADS, 'title' => BoardType::LEADS->getTitle()]);
        $activeClientsBoard = (new BoardFactory())->create(['type' => BoardType::ACTIVE_CLIENTS, 'title' => BoardType::ACTIVE_CLIENTS->getTitle()]);
        $inactiveClientsBoard = (new BoardFactory())->create(['type' => BoardType::INACTIVE_CLIENTS, 'title' => BoardType::INACTIVE_CLIENTS->getTitle()]);

        (new DealFactory(30))->recycle($leadsBoard)->create();
        (new DealFactory(30))->recycle($activeClientsBoard)->create();
        (new DealFactory(30))->recycle($inactiveClientsBoard)->create();
    }
}
