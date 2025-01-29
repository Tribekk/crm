<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('directory_banks');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('directory_banks', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->string('code')->nullable()->comment('Код');
            $table->string('type')->nullable()->comment('Вид');
            $table->string('full_name')->nullable()->comment('Наименование');
            $table->string('short_name')->nullable()->comment('Краткое наименование');
            $table->string('opf')->nullable()->comment('Организационно-правовая форма');
            $table->string('number')->nullable()->comment('Регистрационный номер');
            $table->string('suffix')->nullable()->comment('Суфикс регистрационного номера');
            $table->date('registration_date')->nullable()->comment('Дата регистрации');
            $table->string('license_status')->nullable()->comment('Статус лицензии');
            $table->string('address')->nullable()->comment('Адрес');
            $table->string('ogrn')->nullable()->comment('ОГРН');
            $table->string('name')->nullable()->comment('Техническое наименование');
            $table->timestamps();
        });
    }
};
