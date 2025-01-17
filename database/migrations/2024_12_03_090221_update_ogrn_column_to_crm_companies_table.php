<?php

use App\Models\User;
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
        DB::delete("DELETE FROM crm_companies WHERE ogrn IS NULL");
        Schema::table('crm_companies', function (Blueprint $table) {
            $table->string('ogrn')->nullable(false)->change();
            $table->uuid('responsible_user_id')->nullable()->comment('Ответственный за компанию');
            $table->uuid('creator_user_id')->nullable()->comment('Пользователь, создавший компанию');
            $table->foreign('responsible_user_id')->references('id')->on('users');
            $table->foreign('creator_user_id')->references('id')->on('users');
        });
        DB::update("UPDATE crm_companies
            SET responsible_user_id = crm_deals.responsible_user_id,
                creator_user_id = crm_deals.creator_user_id
            FROM crm_deals
            WHERE crm_deals.company_id = crm_companies.id");
        if ($user = User::where('email', 'leliaoff@ya.ru')->first()) {
            DB::update("UPDATE crm_companies SET responsible_user_id = ? WHERE responsible_user_id IS NULL", [
                $user->id
            ]);
            DB::update("UPDATE crm_companies SET creator_user_id = ? WHERE creator_user_id IS NULL", [
                $user->id
            ]);
        }
        Schema::table('crm_companies', function (Blueprint $table) {
            $table->uuid('responsible_user_id')->comment('Ответственный за компанию')->change();
            $table->uuid('creator_user_id')->comment('Пользователь, создавший компанию')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_companies', function (Blueprint $table) {
            $table->string('ogrn')->nullable()->change();
            $table->dropColumn('creator_user_id');
            $table->dropColumn('responsible_user_id');
        });
    }
};
