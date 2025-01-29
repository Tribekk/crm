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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('email_verified_at');
            $table->dropColumn('phone_verify_at');
            $table->dropColumn('referrer');
            $table->dropColumn('utm');
            $table->dropColumn('invited_by_hash');
            $table->dropColumn('user_for_sign');
            $table->dropColumn('curator_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('referrer')->nullable();
            $table->dateTime('phone_verify_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->text('utm')->nullable()->comment('UTM метка - откуда пришел пользователь');
            $table->string('invited_by_hash')->nullable()->comment('Реферальный хеш по которому регистрировался пользователь');
            $table->boolean('user_for_sign')->default(false)->comment('Пользователь для подписания');
            $table->unsignedInteger('curator_id')->nullable();
        });
    }
};
