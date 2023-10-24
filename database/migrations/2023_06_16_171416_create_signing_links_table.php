<?php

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
        Schema::create('signing_links', function (Blueprint $table) {
            $table->id();

            $table->string("linkable_type");
            $table->uuid("linkable_id");
            $table->text('link')->comment('Полная ссылка для подписания документов');
            $table->string('hash')->nullable()->comment('Хеш, на основе которого формируется ссылка. Обязателен, если destination = YOFIN');
            $table->enum('destination', ['YOFIN', 'EXTERNAL'])->comment('Куда ведет ссылка на подписание');
            $table->string('type')->nullable()->comment('Класс в который можно скастить данные в столбце parameters');
            $table->json('parameters')->default('{}')->comment('Вспомогательные данные для использования на странице подписания');
            $table->integer('duration')->default(60 * 60 * 24)->nullable()->comment('Срок жизни ссылки в минутах. Если значение null, то ссылка бессрочная');
            $table->boolean('disabled')->default(false)->comment('Флаг, обозначающий, деактивирована ли ссылка');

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
        Schema::dropIfExists('signing_links');
    }
};
