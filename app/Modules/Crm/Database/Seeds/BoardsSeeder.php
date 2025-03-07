<?php

namespace App\Modules\Crm\Database\Seeds;

use App\Modules\Crm\Database\Factories\BoardFactory;
use App\Modules\Crm\Enums\BoardType;
use App\Modules\Crm\Models\CrmBoard;
use Illuminate\Database\Seeder;

class BoardsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['type' => BoardType::ACTIVE_CLIENTS, 'title' => BoardType::ACTIVE_CLIENTS->getTitle()],
            ['type' => BoardType::INACTIVE_CLIENTS, 'title' => BoardType::INACTIVE_CLIENTS->getTitle()],
        ];

        foreach ($data as $boardData) {
            $board = CrmBoard::query()->where('type', $boardData['type']->value)->first();
            if ($board) {
                continue;
            }
            (new BoardFactory())->create($boardData);
        }
    }
}
