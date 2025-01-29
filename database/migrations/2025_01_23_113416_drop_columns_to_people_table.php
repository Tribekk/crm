<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn('document_type');
            $table->dropColumn('type');
        });
        Schema::table('people', function (Blueprint $table) {
            $table->string('document_type')->default('PASSPORT')->comment(
                'Тип документа удостоверяющего личность'
            );
            $table->string('type')->default('FL')->comment(
                'Тип ФЛ'
            );
            $table->string('power_document')->comment(
                'Документ, подтверждающий полномочия'
            )->nullable()->change();
            $table->dropColumn('share');
            $table->dropColumn('has_over_25_percent_share');
            $table->dropColumn('can_control');
            $table->dropColumn('can_decide');
            $table->dropColumn('can_influence_profit');
            $table->dropColumn('can_influence_decisions');
            $table->dropColumn('is_public_person');
            $table->dropColumn('is_relative_to_public_person');
            $table->dropColumn('snils');
            $table->dropColumn('contact_phone_secondary');
            $table->dropColumn('contact_info');
            $table->dropColumn('contact_phone');
            $table->dropColumn('contact_email');
            $table->dropColumn('contact_site');
            $table->dropColumn('is_signer');
            $table->dropColumn('is_guarantor');
            $table->dropColumn('real_address_status');
            $table->dropColumn('executive');
            $table->dropColumn('other_boards_of_directors');
            $table->dropColumn('basis_of_authority');
            $table->dropColumn('eio_protocol_date');
            $table->dropColumn('eio_protocol_number');
            $table->dropColumn('marital_status');
            $table->dropColumn('is_real_address_equals_address');
        });
        DB::update("UPDATE people SET type = 'DIRECTOR'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('share')->nullable();
            $table->string('has_over_25_percent_share')->nullable();
            $table->string('can_control')->nullable();
            $table->string('can_decide')->nullable();
            $table->string('can_influence_profit')->nullable();
            $table->string('can_influence_decisions')->nullable();
            $table->string('is_public_person')->nullable();
            $table->string('is_relative_to_public_person')->nullable();
            $table->string('snils')->nullable();
            $table->string('contact_phone_secondary')->nullable();
            $table->string('contact_info')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_site')->nullable();
            $table->string('is_signer')->nullable();
            $table->string('is_guarantor')->nullable();
            $table->string('real_address_status')->nullable();
            $table->string('executive')->nullable();
            $table->string('other_boards_of_directors')->nullable();
            $table->string('basis_of_authority')->nullable();
            $table->string('eio_protocol_date')->nullable();
            $table->string('eio_protocol_number')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('is_real_address_equals_address')->nullable();
        });
    }
};
