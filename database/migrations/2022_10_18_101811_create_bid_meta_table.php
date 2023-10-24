<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBidMetaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bid_meta', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('bid_id');

            $table->json('foreign_state')->default('[]')->comment('Состояние заявки во внешнем сервисе');
            $table->json('integration_info')->default(json_encode([]))->comment('Дополнительная интеграционная информация');
            $table->timestamp('bank_created_at')->nullable()->comment('Дата создания заявки в банке');
            $table->string('root_external_id')->nullable()->comment('Корневой внешний идентификатор');
            $table->json('postscoring_info')->default('{}')->comment('Данные по отложенному постскорингу, стаус, время начала и тд');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bid_meta');
    }
}
