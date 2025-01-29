<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('bid_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('bid_id');
            $table->uuid('user_id');

            $table->text('message_text')->nullable();
            $table->json('files_attached')->nullable();
            $table->boolean('is_signing')->default(false)->comment('Подписывается');

            $table->boolean('viewed_by_client')->default(0);
            $table->boolean('viewed_by_bank')->default(0);
            $table->json('viewed_users')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('bid_messages');
    }
};
