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
        Schema::table('users', function (Blueprint $table) {
            $table->text('utm')->nullable()->comment('UTM метка - откуда пришел пользователь');
            $table->text('referrer')->nullable();
            $table->string('invited_by_hash')->nullable()->comment('Реферальный хеш по которому регистрировался пользователь');
            $table->boolean('user_for_sign')->default(false)->comment('Пользователь для подписания');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['utm', 'referrer', 'invited_by_hash', 'user_for_sign']);
        });
    }
};
