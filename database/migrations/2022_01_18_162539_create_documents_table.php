<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('hash')->comment('Хэш наименования документа');
            $table->string('documentable_type');
            $table->uuid('documentable_id');
            $table->string('path')->nullable(true)->comment('Расположение файла на local диске');
            $table->string('original_file_name', 500)->nullable()->comment('Оригинальное имя файла');
            $table->text('comment')->nullable()->comment('Комментарий к документу');
            $table->text('title')->comment('Полное текстовое наименование документа')->change();
            $table->string('name')->comment('Служебное наименование документа');
            $table->string('title')->comment('Полное текстовое наименование документа');
            $table->string('type')->nullable()->comment('Тип документа отосящийся к одному и тому же наименованию(name) документа');
            $table->string('formed_at')->nullable()->comment('Дата формирования документа');
            $table->enum('cabinet', ['AGENT', 'BANK'])->comment('К какому кабинету относится документ (AGENT, BANK)');
            $table->string('foreign_identifier')->nullable()->comment('Идентификатор документа в стороннем сервисе');
            $table->json('tags')->default('[]')->comment('Набор тэгов для документа');
            $table->json('files')->nullable()->comment('Список файлов, если документ содержит несколько файлов');
            $table->timestamps();
        });

        DB::statement('CREATE UNIQUE INDEX documents_name_documentable_type_documentable_id_type_index
                ON documents (name, documentable_type, documentable_id, type)
                WHERE type IS NOT NULL');

        DB::statement('CREATE UNIQUE INDEX documents_name_documentable_type_documentable_id_index
                ON documents (name, documentable_type, documentable_id)
                WHERE type IS NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('documents');
    }
}
