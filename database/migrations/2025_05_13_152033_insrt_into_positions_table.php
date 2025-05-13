<?php

use App\Models\Position;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $data = [
            [
                'title' => 'Руководитель',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Финансовый директор',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Главный бухгалтер',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Бухгалтер',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Офис-менеджер',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Уборщица',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Руководитель HR-отделом',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Программист',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Маркетолог',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'РОП',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'ОЗЗ',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Непонятно',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Аналитик',
                'is_manager' => false,
                'is_analyst' => true,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'МОП',
                'is_manager' => true,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Куратор АО',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => true,
                'is_analyst_bo' => false,
                'is_curator_bo' => false,
            ],
            [
                'title' => 'Куратор БО',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => false,
                'is_curator_bo' => true,
            ],
            [
                'title' => 'БО',
                'is_manager' => false,
                'is_analyst' => false,
                'is_curator' => false,
                'is_analyst_bo' => true,
                'is_curator_bo' => false,
            ],
        ];
        foreach ($data as $item) {
            Position::updateOrCreate([
                'title' => $item['title']
            ], $item);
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
