<?php

namespace App\Crm\Database\Seeds;

use App\Crm\Database\Factories\BoardFactory;
use App\Crm\Database\Factories\DealFactory;
use App\Crm\Enums\BoardType;
use App\Crm\Models\CrmBoard;
use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDealsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['type' => BoardType::LEADS, 'title' => BoardType::LEADS->getTitle(), 'priority' => 2],
            ['type' => BoardType::ACTIVE_CLIENTS, 'title' => BoardType::ACTIVE_CLIENTS->getTitle(), 'priority' => 0],
            ['type' => BoardType::INACTIVE_CLIENTS, 'title' => BoardType::INACTIVE_CLIENTS->getTitle(), 'priority' => 1],
        ];

        $users = User::where('type', UserTypeEnum::TYPE_EMPLOYEE)->get();

        foreach ($data as $boardData) {
            $board = CrmBoard::query()->where('type', $boardData['type']->value)->first();
            if (!$board) {
                $board = (new BoardFactory())->create($boardData);
            }
            (new DealFactory(30))
                ->recycle($users)
                ->recycle($board)
                ->create();
        }
    }
}
