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
        Schema::create('post_scoring_results', function (Blueprint $table) {
            $table->id();

            $table->uuid('bid_id')->comment('Заявка');
            $table->string('bank_slug')->comment('Банк, в котором проводили постскоринг');
            $table->json('validation_errors')->default('{}')->comment('Ошибки валидации, возникшие в процессе постскоринга. С указанием полей');
            $table->json('scoring_errors')->default('[]')->comment('Ошибки постсткоринга');

            $table->unique(['bid_id', 'bank_slug']);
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
        Schema::dropIfExists('post_scoring_results');
    }
};
