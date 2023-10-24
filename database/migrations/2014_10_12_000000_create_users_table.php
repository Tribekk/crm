<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('last_name')->nullable()->comment('Фамилия');
            $table->string('first_name')->nullable()->comment('Имя');
            $table->string('middle_name')->nullable()->comment('Отчество');
            $table->string('fio');
            $table->string('type')->nullable();
            $table->string('gender', 10)->nullable()->comment('Пол');
            $table->date('birth_date')->nullable()->comment('Дата рождения');

            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phone')->nullable();
            $table->dateTime('phone_verify_at')->nullable();

            $table->string('password');
            $table->string('timezone', 40)->nullable()->nullable('Часовой пояс пользователя');

            $table->json('notification_settings')->nullable()->comment('Настройки уведомлений');
            $table->string('logo')->nullable()->comment('Аватарка пользователя');

            $table->unsignedInteger('curator_id')->nullable();

            $table->boolean('is_blocked')->comment('Пользователь заблокирован')->default(false);

            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
