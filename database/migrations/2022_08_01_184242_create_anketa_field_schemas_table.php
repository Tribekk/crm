<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnketaFieldSchemasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('anketa_fields_schemas', function (Blueprint $table) {
            $table->id();
            $table->string('bank_slug');
            $table->string('contract_type');
            $table->string('bg_type');
            $table->string('bidding_law');
            $table->json('fields')->default('{}');
            $table->json('documents')->default('{}');
            /** @see \App\Enums\BalancePeriodsEnum */
            $table->json('balance_periods')->default('[]');
            $table->timestamps();

            $table->string('legal_form')->default('All')->comment('Правовая форма');

            $table->unique(['bank_slug', 'contract_type', 'bg_type', 'bidding_law', 'legal_form']);
        });
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('anketa_fields_schemas');
    }
}
