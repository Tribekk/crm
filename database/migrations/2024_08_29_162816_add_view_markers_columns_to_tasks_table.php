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
        Schema::table('tasks', function (Blueprint $table) {
            $table->boolean('is_viewed_by_responsible_user')->default(true)->comment('Была просмотрена исполнителем');
            $table->boolean('is_viewed_by_author')->default(true)->comment('Была просмотрена автором');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('is_viewed_by_responsible_user');
            $table->dropColumn('is_viewed_by_author');
        });
    }
};
