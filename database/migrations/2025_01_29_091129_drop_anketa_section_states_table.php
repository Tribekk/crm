<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('anketa_section_states');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('anketa_section_states', function (Blueprint $table) {
            $table->id();

            $table->uuid('sectionable_id')->comment('Идентификатор модели, к которой относится раздел');
            $table->string('sectionable_type')->comment('Тип модели, к которой относится раздел');
            $table->smallInteger('section_id')->comment('Идентификатор раздела анкеты');
            $table->smallInteger('state')->comment('Статус раздела')->default(0);
            $table->smallInteger('sub_state')->comment('Суб - статус раздела')->nullable();
            $table->json('comments')->comment('Комментарии к разделу')->default('[]');

            $table->timestamps();
        });
    }
};
