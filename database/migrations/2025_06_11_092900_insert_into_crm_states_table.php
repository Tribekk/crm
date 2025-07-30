<?php

use App\Modules\Crm\Models\CrmBoard;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $activeClientBoard = CrmBoard::where('type', 'ACTIVE_CLIENTS')->first();
        if (!$activeClientBoard) {
            $activeClientBoard = CrmBoard::create([
                'title' => 'Клиенты в активной работе',
                'type' => 'ACTIVE_CLIENTS',
                'priority' => 0
            ]);
        }
        $inactiveClientBoard = CrmBoard::where('type', 'INACTIVE_CLIENTS')->first();
        if (!$inactiveClientBoard) {
            $inactiveClientBoard = CrmBoard::create([
                'title' => 'Клиенты без активной работы',
                'type' => 'INACTIVE_CLIENTS',
                'priority' => 1
            ]);
        }
        $data = [
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'NEW_BID',
                'board_id' => $activeClientBoard->id,
                'title' => 'Новая заявка',
                'color' => 'blue',
                'priority' => 0,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'DOCUMENTS_REQUESTED',
                'board_id' => $activeClientBoard->id,
                'title' => 'Документы у клиента запросили',
                'color' => 'yellow-light',
                'priority' => 1,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'DOCUMENTS_RECEIVED',
                'board_id' => $activeClientBoard->id,
                'title' => 'Документы от клиента получили',
                'color' => 'pink',
                'priority' => 2,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'ANALYZING_BID',
                'board_id' => $activeClientBoard->id,
                'title' => 'Заявка в отделе аналитики',
                'color' => 'purple',
                'priority' => 3,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'SENT_TO_BANK',
                'board_id' => $activeClientBoard->id,
                'title' => 'Заявка в банк отправлена',
                'color' => 'purple-light',
                'priority' => 4,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'APPROVED',
                'board_id' => $activeClientBoard->id,
                'title' => 'Одобрено',
                'color' => 'orange',
                'priority' => 5,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'PAID',
                'board_id' => $activeClientBoard->id,
                'title' => 'Оплачено',
                'color' => 'green',
                'priority' => 6,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'FOR_REMOVAL',
                'board_id' => $inactiveClientBoard->id,
                'title' => 'Клиенты на удаление',
                'color' => 'yellow',
                'priority' => 7,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'WITHOUT_DOCUMENTS',
                'board_id' => $inactiveClientBoard->id,
                'title' => 'Клиент без документов',
                'color' => 'blue',
                'priority' => 8,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'WITH_DOCUMENTS',
                'board_id' => $inactiveClientBoard->id,
                'title' => 'Уже есть документы',
                'color' => 'yellow-light',
                'priority' => 9,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'ANALYTICS',
                'board_id' => $inactiveClientBoard->id,
                'title' => 'Был в отделе аналитики',
                'color' => 'pink',
                'priority' => 10,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'WAS_APPROVED',
                'board_id' => $inactiveClientBoard->id,
                'title' => 'Уже было одобрение',
                'color' => 'purple',
                'priority' => 11,
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'name' => 'FOR_CALLS',
                'board_id' => $inactiveClientBoard->id,
                'title' => 'На обзвон',
                'color' => 'purple-light',
                'priority' => 12,
            ],
        ];
        foreach ($data as $value) {
            DB::insert("INSERT INTO crm_states (id, name, board_id, title, color, priority) VALUES (:id, :name, :board_id, :title, :color, :priority)", $value);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
