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
        Schema::table('entities', function (Blueprint $table) {
            $table->dropColumn('legal_address');
            $table->dropColumn('post_address');
            $table->dropColumn('real_address');
            $table->dropColumn('taxation_system');
            $table->dropColumn('contact_name');
            $table->dropColumn('contact_site');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entities', function (Blueprint $table) {
            $table->json('legal_address')->default('{}')->comment('Юридический адрес');
            $table->json('post_address')->default('{}')->comment('Почтовый адрес');
            $table->json('real_address')->default('{}')->comment('Фактический адрес');
            $table->string('taxation_system')->nullable()->comment('Система налогообложения');
            $table->string('contact_name')->nullable()->comment('Контактная информация (ФИО)');
            $table->string('contact_site')->nullable()->comment('Контактная информация (Сайт)');
        });
    }
};
