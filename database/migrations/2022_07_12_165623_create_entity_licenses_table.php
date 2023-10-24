<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntityLicensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('entity_licenses', function (Blueprint $table) {
            $table->id();
            $table->uuid('entity_id');

            $table->string('number')->nullable()->comment('Номер лицензии');
            $table->text('issuer')->nullable()->comment('Орган, выдавший лицензию');
            $table->text('source')->nullable()->comment('Ресурс');
            $table->date('date')->nullable()->comment('Дата');
            $table->date('date_start')->nullable()->comment('Дата начала действия лицензии');
            $table->date('date_end')->nullable()->comment('Дата окончания действия лицензии');
            $table->string('status')->nullable()->comment('Статус лицензии');
            $table->json('addresses')->default('[]')->comment('Адреса');
            $table->text('activity')->nullable()->comment('Вид деятельности');
            $table->json('services')->default('[]')->comment('Виды деятельности');
            $table->boolean('is_accepted')->default(true)->comment('Утверждена ли лицензия (соответствует ЕГРЮЛ)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('entity_licenses');
    }
}
