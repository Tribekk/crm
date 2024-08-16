<?php

namespace App\Crm\Database\Seeds;

use App\Crm\Database\Factories\BoardFactory;
use App\Crm\Database\Factories\DealFactory;
use App\Crm\Enums\BoardType;
use App\Crm\Models\CrmBoard;
use Illuminate\Database\Seeder;

class TestDealsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['type' => BoardType::LEADS, 'title' => BoardType::LEADS->getTitle()],
            ['type' => BoardType::ACTIVE_CLIENTS, 'title' => BoardType::ACTIVE_CLIENTS->getTitle()],
            ['type' => BoardType::INACTIVE_CLIENTS, 'title' => BoardType::INACTIVE_CLIENTS->getTitle()],
        ];

        foreach ($data as $boardData) {
            $board = CrmBoard::query()->where('type', $boardData['type']->value)->first();
            if (!$board) {
                $board = (new BoardFactory())->create($boardData);
            }
            (new DealFactory(30))->recycle($board)->create();
        }
    }
}
