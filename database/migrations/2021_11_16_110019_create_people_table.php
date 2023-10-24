<?php

use App\Enums\MaritalStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeopleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('people', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('first_name')->nullable()->comment('Имя');
            $table->string('last_name')->nullable()->comment('Фамилия');
            $table->string('middle_name')->nullable()->comment('Отчество');
            $table->string('inn', 12)->nullable()->comment('ИНН');
            $table->string('citizenship')->nullable()->comment('Гражданство');
            $table->date('birth_date')->nullable()->comment('Дата рождения');
            $table->json('birth_place')->default('{}')->comment('Место рождения');
            $table->enum('document_type', ['PASSPORT', 'MIGRATION', 'RESIDENCE', 'TEMPORARY'])->default('PASSPORT')->comment(
                'Тип документа удостоверяющего личность'
            );
            $table->string('document_series')->nullable()->comment('Серия документа удостоверяющего личность');
            $table->string('document_number')->nullable()->comment('Номер документа удостоверяющего личность');
            $table->date('document_date')->nullable()->comment('Дата выдачи документа удостоверяющего личность');
            $table->date('document_expiration_date')->nullable()->comment('Дата истечения документа удостоверяющего личность');
            $table->string('document_code')->nullable()->comment('Код подразделения, выдавшего документ, подтверждающий право пребывания в РФ');
            $table->string('document_issued')->nullable()->comment('Место, где выдали документ, подтверждающий право пребывания в РФ');
            $table->string('position')->nullable()->comment('Должность');
            $table->enum('type', ['DIRECTOR', 'SIGNER', 'SHAREHOLDER', 'BENEFICIARY', 'FL'])->default('FL')->comment('Тип ФЛ');
            $table->float('share')->default(0)->comment('Доля, %');
            $table->json('address')->default('{}')->comment('Адрес прописки');
            $table->json('real_address')->default('{}')->comment('Фактический адрес');
            $table->string('gender')->nullable()->comment('Пол');
            $table->boolean('has_over_25_percent_share')->default(false)->comment('Имеет долю более 25%');
            $table->boolean('can_control')->default(false)->comment('Имеет возможность контролировать любые действия организации');
            $table->boolean('can_decide')->default(false)->comment('Имеет возможность оказывать существенное влияние на решения, принимаемые организацией');
            $table->boolean('can_influence_profit')->default(false)->comment('Имеет возможность оказывать существенное влияние на величину дохода организации');
            $table->boolean('can_influence_decisions')->default(false)->comment(
                'Имеет возможность воздействовать на принимаемые организацией решения об осуществлении сделок (в том числе несущих кредитный риск (выдача кредитов, гарантий и т.д.), а также финансовых операций'
            );
            $table->string('contact_info')->nullable()->comment('Контактная информация');
            $table->string('contact_phone')->nullable()->comment('Контактная информация (Телефон)');
            $table->string('contact_email')->nullable()->comment('Контактная информация (Email)');
            $table->string('contact_site')->nullable()->comment('Контактная информация (Сайт)');

            $table->boolean('is_public_person')->default(false)->comment('Является ли публичным должностным лицом');
            $table->boolean('is_relative_to_public_person')->default(false)->comment('Является ли родственником по отношению к публичным должностным лицам');
            $table->string('snils')->nullable(true)->comment('Снилс');
            $table->string('contact_phone_secondary')->nullable(true)->comment('Доп. контактный телефон');
            $table->boolean('is_signer')->default(true)->comment('Является подписантом');
            $table->boolean('is_guarantor')->default(false)->comment('Является поручителем');
            $table->string('real_address_status')->nullable(true)->comment('Статус проживания по указанному адресу');
            # Ключи: number, issue_date, end_date
            $table->json('power_document')->default('{}')->comment('Данные о доверенности');
            # Ключи: fio, position, relationship
            $table->json('executive')->default('{}')->comment('Данные должностного лица');

            $table->boolean('other_boards_of_directors')->nullable()->default(false)->comment('Участие в Совете директоров в других организациях');
            $table->string('basis_of_authority')->nullable()->comment('Основание полномочий');
            $table->date('eio_protocol_date')->nullable()->comment('Дата протокола ЕИО');
            $table->string('eio_protocol_number')->nullable()->comment('Номер протокола ЕИО');
            $table->enum('marital_status', MaritalStatusEnum::keys())->nullable()->comment('Семейное положение');
            $table->boolean('is_real_address_equals_address')->default(true)->comment('Фактический адрес совпадает с адресом прописки');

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
        Schema::dropIfExists('people');
    }
}
