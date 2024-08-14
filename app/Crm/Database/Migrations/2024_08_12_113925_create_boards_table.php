<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('crm_boards', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('title')->comment('Наименование');
            $table->string('type')->comment('Тип воронки');

            $table->unique(['type']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_boards');
    }
};
