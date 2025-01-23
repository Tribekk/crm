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
        Schema::table('entities', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('egrul_status');
            $table->dropColumn('number_employees');
            $table->dropColumn('number_employees_int');
            $table->dropColumn('affiliates');
            $table->dropColumn('is_long_debt_workers');
            $table->dropColumn('is_strategy_fz_213');
            $table->dropColumn('is_license_activity');
            $table->dropColumn('is_process_liquid');
            $table->dropColumn('is_debt_debit');
            $table->dropColumn('is_dept_budget_rf');
            $table->dropColumn('is_usa_org_reg');
            $table->dropColumn('is_usa_org_resident');
            $table->dropColumn('is_usa_org_boss_fiz');
            $table->dropColumn('is_usa_org_boss_ur');
            $table->dropColumn('is_public_authority');
            $table->dropColumn('is_international');
            $table->dropColumn('is_emitter');
            $table->dropColumn('is_foreign');
            $table->dropColumn('is_foreign_structure');
            $table->dropColumn('is_non_resident');
            $table->dropColumn('is_empty_pledge');
            $table->dropColumn('is_patent_used');
            $table->dropColumn('is_management_approval');
            $table->dropColumn('is_real_address_equals_legal');
            $table->dropColumn('is_post_address_equals_real');
            $table->dropColumn('has_active_credits');
            $table->dropColumn('has_bank_file_cabinet');
            $table->dropColumn('has_completed_similar_contracts');
            $table->dropColumn('has_entity_surety');
            $table->dropColumn('has_property_availability');
            $table->dropColumn('has_bank_file_cabinet_debt');
            $table->dropColumn('has_less_hundred_employees');
            $table->dropColumn('has_extra_pledge');
            $table->dropColumn('extra_pledge_type');
            $table->dropColumn('accounting_type');
            $table->dropColumn('wage_fund_amount');
            $table->dropColumn('branch_number');
            $table->dropColumn('supreme_governing_body');
            $table->dropColumn('has_board_of_directors');
            $table->dropColumn('has_other_employees');
            $table->dropColumn('registration_address');
            $table->dropColumn('salary_fund');
            $table->dropColumn('has_claim_from_customer');
            $table->dropColumn('tax_declaration');
            $table->dropColumn('book_of_accounts');
            $table->dropColumn('bank_statement');
            $table->dropColumn('registration_authority_inn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entities', function (Blueprint $table) {
        });
    }
};
