<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('agent_users');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('agent_users', function (Blueprint $table) {
            $table->uuid('id');
            $table->smallInteger('status')->default(0)->comment('0 - Новый агент, 1 - Ожидает договор, 2 - Ожидает подписания, 3 - Договор подписан, 4 - Активен');
            $table->uuid('user_id')->unique();
            $table->uuid('entity_id')->nullable()->unique();
            $table->string('last_name')->nullable()->comment('Фамилия руководителя');
            $table->string('first_name')->nullable()->comment('Имя руководителя');
            $table->string('middle_name')->nullable()->comment('Отчество руководителя');
            $table->text('account_number')->nullable();
            $table->text('bank_account_number')->nullable();
            $table->text('bank_bik')->nullable();
            $table->text('bank_name')->nullable();
            $table->text('based_on')->nullable();
            $table->text('fio')->nullable();
            $table->text('position')->nullable();
            $table->string('taxation_system')->nullable()->comment('Система налогообложения');
            $table->tinyInteger('activity')->unsigned()->nullable();
            $table->uuid('manager_id')->nullable();
            $table->softDeletes();
        });
    }
};
