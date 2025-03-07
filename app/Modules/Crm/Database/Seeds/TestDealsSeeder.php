<?php

namespace App\Modules\Crm\Database\Seeds;

use App\Enums\UserTypeEnum;
use App\Models\User;
use App\Modules\Crm\Database\Factories\BoardFactory;
use App\Modules\Crm\Database\Factories\DealFactory;
use App\Modules\Crm\Enums\BoardType;
use App\Modules\Crm\Models\CrmBoard;
use Illuminate\Database\Seeder;

class TestDealsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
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
