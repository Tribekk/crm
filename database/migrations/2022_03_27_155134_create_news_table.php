<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id')->comment('Кто создал новость');
            $table->string('type', 20)->comment('Тип новости');
            $table->string('title', 100)->nullable()->comment('Заголовок новости');
            $table->json('background')->nullable()->comment('Цвет подложки');
            $table->json('banners')->nullable()->comment('Изображения новости');
            $table->float('delay')->default(10)->comment('Длина показа новости');
            $table->integer('number_views')->default(0)->comment('Количество просмотров');
            $table->timestamp('start_at')->comment('Дата и время начала показа');
            $table->timestamp('end_at')->comment('Дата и время окончания показа');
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
        Schema::dropIfExists('news');
    }
}
