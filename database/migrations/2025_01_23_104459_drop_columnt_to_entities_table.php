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
            $table->string('type')->nullable();
            $table->string('egrul_status')->nullable();
            $table->string('number_employees')->nullable();
            $table->string('number_employees_int')->nullable();
            $table->string('affiliates')->nullable();
            $table->string('is_long_debt_workers')->nullable();
            $table->string('is_strategy_fz_213')->nullable();
            $table->string('is_license_activity')->nullable();
            $table->string('is_process_liquid')->nullable();
            $table->string('is_debt_debit')->nullable();
            $table->string('is_dept_budget_rf')->nullable();
            $table->string('is_usa_org_reg')->nullable();
            $table->string('is_usa_org_resident')->nullable();
            $table->string('is_usa_org_boss_fiz')->nullable();
            $table->string('is_usa_org_boss_ur')->nullable();
            $table->string('is_public_authority')->nullable();
            $table->string('is_international')->nullable();
            $table->string('is_emitter')->nullable();
            $table->string('is_foreign')->nullable();
            $table->string('is_foreign_structure')->nullable();
            $table->string('is_non_resident')->nullable();
            $table->string('is_empty_pledge')->nullable();
            $table->string('is_patent_used')->nullable();
            $table->string('is_management_approval')->nullable();
            $table->string('is_real_address_equals_legal')->nullable();
            $table->string('is_post_address_equals_real')->nullable();
            $table->string('has_active_credits')->nullable();
            $table->string('has_bank_file_cabinet')->nullable();
            $table->string('has_completed_similar_contracts')->nullable();
            $table->string('has_entity_surety')->nullable();
            $table->string('has_property_availability')->nullable();
            $table->string('has_bank_file_cabinet_debt')->nullable();
            $table->string('has_less_hundred_employees')->nullable();
            $table->string('has_extra_pledge')->nullable();
            $table->string('extra_pledge_type')->nullable();
            $table->string('accounting_type')->nullable();
            $table->string('wage_fund_amount')->nullable();
            $table->string('branch_number')->nullable();
            $table->string('supreme_governing_body')->nullable();
            $table->string('has_board_of_directors')->nullable();
            $table->string('has_other_employees')->nullable();
            $table->string('registration_address')->nullable();
            $table->string('salary_fund')->nullable();
            $table->string('has_claim_from_customer')->nullable();
            $table->string('tax_declaration')->nullable();
            $table->string('book_of_accounts')->nullable();
            $table->string('bank_statement')->nullable();
            $table->string('registration_authority_inn')->nullable();
        });
    }
};
