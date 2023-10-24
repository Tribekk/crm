<?php

use App\Enums\AgentActStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');

            $table->float('sum')->comment('Сумма БГ');
            $table->float('count')->comment('Кол-во БГ');
            $table->float('commission')->comment('Сумма КВ');
            $table->timestamp('date')->index()->comment('Дата акта');
            $table->string('path')->comment('Путь к акту');
            $table->string('sig_path')->nullable()->comment('Путь к подписанному акту');
            $table->json('certificates')->nullable()->comment('Сертификаты');
            $table->boolean('is_paid')->comment('Было оплачено')->nullable();
            $table->dateTime('paid_at')->nullable()->comment('Дата и время статуса оплаты');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
            $table->smallInteger('sig_flag')->default(AgentActStatusEnum::STATUS_NOT_SIGNED())->comment('Статус подписания акта');
            $table->json('confirmed')->default('{}')->comment('Валидность подписей актов');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('agent_acts');
    }
};
