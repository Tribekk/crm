<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShareholdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shareholders', function (Blueprint $table) {
            $table->uuid('id');

            $table->uuid('entity_id')->comment('ID принципала, к которому относится акционер');
            $table->uuid('shareholder_id')->comment('ID акционера в связанной таблице через shareholder_type');
            $table->json('share')->default('{}')->comment('Информация о доле акционера');
            $table->string('shareholder_type')->comment('Модель с которой связан акционер. Person либо Entity');
            $table->boolean('is_resident')->comment('Является ли резидетном РФ');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shareholders');
    }
}
