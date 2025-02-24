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
        Schema::table('tasks', function (Blueprint $table) {
            $table->uuid('author_leader_id')->nullable()->comment('Руководитель автора задачи');
            $table->foreign('author_leader_id')->references('id')->on('users');
        });
        DB::update("UPDATE tasks
            SET author_leader_id = user_leaders.leader_id
            FROM (
                SELECT users.id as user_id,
                       departments.leader_user_id as leader_id
                FROM users
                JOIN departments ON departments.id = users.department_id
            ) as user_leaders
            WHERE user_leaders.user_id = tasks.author_id");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('author_leader_id');
        });
    }
};
