<?php

namespace App\Crm\Database\Seeds;

use App\Crm\Database\Factories\BoardFactory;
use App\Crm\Enums\BoardType;
use Illuminate\Database\Seeder;

class BoardsSeeder extends Seeder
{
    public function run(): void
    {
        (new BoardFactory())->create(['type' => BoardType::LEADS, 'title' => BoardType::LEADS->getTitle()]);
        (new BoardFactory())->create(['type' => BoardType::ACTIVE_CLIENTS, 'title' => BoardType::ACTIVE_CLIENTS->getTitle()]);
        (new BoardFactory())->create(['type' => BoardType::INACTIVE_CLIENTS, 'title' => BoardType::INACTIVE_CLIENTS->getTitle()]);
    }
}
