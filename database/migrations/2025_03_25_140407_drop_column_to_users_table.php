<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::delete("DELETE FROM users WHERE type = 'agent'");
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('gender');
            $table->dropColumn('birth_date');
            $table->dropColumn('notification_settings');
            $table->dropColumn('logo');
            $table->dropColumn('receive_email');
            $table->dropColumn('entity_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('type')->nullable();
            $table->string('gender', 10)->nullable()->comment('Пол');
            $table->date('birth_date')->nullable()->comment('Дата рождения');
            $table->json('notification_settings')->nullable()->comment('Настройки уведомлений');
            $table->string('logo')->nullable()->comment('Аватарка пользователя');
            $table->boolean('receive_email')->default(true)->comment('Пользователь согласен получать email уведомления');
            $table->uuid('entity_id')->nullable()->comment('Связанная компания');
            $table->foreign('entity_id')->references('id')->on('entities');
        });
    }
};
