<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::delete("DELETE FROM task_logs WHERE task_id IN (
            SELECT tasks.id FROM tasks
            LEFT JOIN crm_deals ON crm_deals.id = tasks.taskable_id
            WHERE crm_deals.title IS NULL)");
        DB::delete("DELETE FROM task_work_logs WHERE task_id IN (
            SELECT tasks.id FROM tasks
            LEFT JOIN crm_deals ON crm_deals.id = tasks.taskable_id
            WHERE crm_deals.title IS NULL)");
        DB::delete("DELETE FROM tasks WHERE id IN (
            SELECT tasks.id FROM tasks
            LEFT JOIN crm_deals ON crm_deals.id = tasks.taskable_id
            WHERE crm_deals.title IS NULL)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
