<?php

use App\Enums\BidProcessingStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateBidsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->uuid('id');
            $table->unsignedBigInteger('number', true);

            $table->string('external_id')->default('0')->comment('Внешний ID заявки (У партнера)');

            $table->uuid('user_id');
            $table->uuid('principal_id');
            $table->uuid('customer_id')->nullable();
            $table->uuid('multi_bank_parent_id')->nullable()->comment('ID мастер-заявки для заявок мультибанк заявок');
            $table->uuid('inherited_from_bid')->nullable()->comment('Номер заявки, от которой произвелось наследование данных');
            $table->uuid('manager_id')->nullable();
            $table->uuid('curator_id')->nullable();

            $table->string('process')->default('local_base')->comment('local_base, local_lite, yofin');

            $table->string('number_request')->comment('Номер заявки');
            $table->unsignedInteger('status')->comment('Статус заявки');
            $table->string('bidding_law')->nullable()->comment('Номер ФЗ');
            $table->string('bg_type')->nullable()->comment('Тип Гарантии');
            $table->integer('contract_type')->comment('Тип контракта');
            $table->integer('bg_days')->default(0)->comment('Срок БГ');
            $table->float('exec_sum')->nullable()->comment('Требуемая сумма');
            $table->timestamp('apply_date')->nullable()->comment('Дата подачи заявки в банк');
            $table->integer('group_id')->nullable()->comment('Идентификатор группы заявки ');
            $table->string('group_type')->nullable()->comment('Тип групповой заявки. Несколько заказчиков либо несколько лотов');
            $table->string('source')->comment('Хост банка-партнера, на котором создана заявка');
            $table->string('bank_slug')->nullable()->comment('Ключ банка-партнера, на котором создана заявка');
            $table->date('date_issue')->nullable()->comment('Дата выдачи');
            $table->date('date_finish')->nullable()->comment('Дата окончания');
            $table->boolean('auto_offer')->default(false)->comment('Автоматическое предложение');

            $table->boolean('urgency')->default(false)->comment('Срочная заявка');
            $table->string('urgency_level')->default('DEFAULT')->comment('Уровень срочности заявки');
            $table->text('reasons_refusal')->nullable()->comment('Причина отказа');
            $table->dateTime('active_at')->nullable(true)->comment('Временная метка последней активности по заявке. Обновляется при смене статуса, либо вручную куратором');
            $table->json('misc')->default('{}')->comment('Различные данные по заявке');
            $table->json('tags')->default('[]')->comment('Тэги');
            $table->json('settings')->default('{}')->comment('Персональные настройки по заявке');
            $table->enum('processing_status', BidProcessingStatusEnum::toArray())->nullable()->comment('Статус обработки заявки до момента передачи в банк');
            $table->boolean('is_multi_bank_master_bid')->default(false)->comment('Является ли заявка мультибанк мастер заявкой');
            $table->boolean('is_detached_from_multi_bank')->default(false)->comment('Была ли заявка отделена от мультибанк мастер заявки');
            $table->tinyInteger('agent_activity')->unsigned()->nullable()->comment('Признак активности агента на момент создания заявки');
            $table->json('selected_banks')->default('[]')->comment('Банки, которые были выбраны для подачи. Требуется по большей части для мультибанк мастер заявок');
            $table->boolean('hide')->default(false)->comment('Скрыть заявку (Например в аналитике)');
            $table->softDeletes();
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
        Schema::dropIfExists('bids');
    }
}
