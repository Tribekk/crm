<?php

namespace App\Modules\Crm\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->boolean('has_been_in_analytics')->default(false)->comment('Была в отделе аналитики');
            $table->uuid('manager_user_id')->nullable();
            $table->uuid('department_id')->nullable();

            $table->foreign('manager_user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('has_been_in_analytics');
            $table->dropColumn('manager_user_id');
            $table->dropColumn('department_id');
        });
    }
};
