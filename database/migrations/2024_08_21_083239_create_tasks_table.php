<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Builder::$defaultMorphKeyType = 'uuid';

        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('status')->default('NEW')->comment('Статус задачи');
            $table->uuid('type_id')->comment('Тип задачи');
            $table->string('title')->comment('Заголовок');
            $table->text('message')->comment('Сообщение/Описание задачи');
            $table->uuid('author_id')->comment('Автор задачи');
            $table->uuid('responsible_id')->comment('Ответственный по задаче');
            $table->dateTime('planned_date')->comment('Запланированные дата и время задачи');
            $table->dateTime('finish_date')->nullable()->comment('Дата и время выполнения задачи');
            $table->dateTime('start_date')->nullable()->comment('Дата и время начала работы');

            $table->morphs('taskable');

            $table->foreign('author_id')->references('id')->on('users');
            $table->foreign('responsible_id')->references('id')->on('users');
            $table->foreign('type_id')->references('id')->on('task_types');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
