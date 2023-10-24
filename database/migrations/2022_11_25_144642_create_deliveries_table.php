<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('bid_id');
            $table->string('receipt_code')->nullable()->comment('Номер квитанции об отправки (трек-код)');
            $table->string('recipient_fio')->nullable()->comment('ФИО получателя');
            $table->json('address')->default('{}')->comment('Адрес доставки');
            $table->enum('type', ['PICKUP', 'POST', 'COURIER_CLIENT', 'COURIER', 'COURIER_DHL', 'EMS_POST'])->nullable()->comment('Тип доставки');
            $table->enum('state', ['NOT_REQUESTED', 'NEED_NOT', 'REQUESTED', 'SENT'])->default('NOT_REQUESTED')->comment('Статус доставки');
            $table->text('contact_fio')->nullable()->comment('ФИО контактного лица');
            $table->string('contact_phone')->nullable()->comment('Номер телефона контактного лица');
            $table->string('contact_email')->nullable()->comment('email контактного лица');
            $table->text('note')->nullable()->comment('Дополнительная информация, комментарий');
            $table->dateTime('sent_at')->nullable()->comment('Дата отправки');
            $table->string('urgency_comment')->nullable()->comment('Обоснование срочности - Важность');
            $table->enum('urgency', ['REGULAR', 'HIGH'])->default('REGULAR')->comment('Срочность');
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
        Schema::dropIfExists('deliveries');
    }
}
