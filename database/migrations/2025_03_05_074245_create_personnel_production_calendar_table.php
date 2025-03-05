<?php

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
        Schema::create('personnel_production_calendar', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('date')->comment('Дата');
            $table->string('type')->default('FREE')->comment('Тип: выходной или сокращенный день');
            $table->string('title')->nullable()->comment('Описание');
        });
        $data = [
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-01',
                'type' => 'FREE',
                'title' => 'Новогодние каникулы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-02',
                'type' => 'FREE',
                'title' => 'Новогодние каникулы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-03',
                'type' => 'FREE',
                'title' => 'Новогодние каникулы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-04',
                'type' => 'FREE',
                'title' => 'Новогодние каникулы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-05',
                'type' => 'FREE',
                'title' => 'Новогодние каникулы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-06',
                'type' => 'FREE',
                'title' => 'Новогодние каникулы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-07',
                'type' => 'FREE',
                'title' => 'Рождество Христово'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-01-08',
                'type' => 'FREE',
                'title' => 'Новогодние каникулы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-02-23',
                'type' => 'FREE',
                'title' => 'Дени защитника Отечества'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-03-07',
                'type' => 'SHORT',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-03-08',
                'type' => 'FREE',
                'title' => 'Международный женский день'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-04-30',
                'type' => 'SHORT',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-05-01',
                'type' => 'FREE',
                'title' => 'Праздник весны и труда'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-05-02',
                'type' => 'FREE',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-05-08',
                'type' => 'FREE',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-05-09',
                'type' => 'FREE',
                'title' => 'День Победы'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-06-11',
                'type' => 'SHORT',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-06-12',
                'type' => 'FREE',
                'title' => 'День России'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-06-13',
                'type' => 'FREE',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-11-01',
                'type' => 'SHORT',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-11-03',
                'type' => 'FREE',
                'title' => null
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-11-04',
                'type' => 'FREE',
                'title' => 'День народного единства'
            ],
            [
                'id' => Uuid::uuid7()->toString(),
                'date' => '2025-12-31',
                'type' => 'FREE',
                'title' => null
            ],
        ];
        foreach ($data as $item) {
            DB::insert("INSERT INTO personnel_production_calendar VALUES (:id, :date, :type, :title)", $item);
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_production_calendar');
    }
};
