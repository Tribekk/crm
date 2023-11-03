<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('agent_users');
        Schema::create('agent_users', function (Blueprint $table) {
            $table->uuid('id');

            $table->smallInteger('status')->default(0)->comment('0 - Новый агент, 1 - Ожидает договор, 2 - Ожидает подписания, 3 - Договор подписан, 4 - Активен');
            $table->uuid('user_id')->unique();

            $table->uuid('entity_id')->nullable()->unique();

            $table->integer('priority_status')->default(0)->comment('Статус приоритетности агента');
            $table->string('last_name')->nullable()->comment('Фамилия руководителя');
            $table->string('first_name')->nullable()->comment('Имя руководителя');
            $table->string('middle_name')->nullable()->comment('Отчество руководителя');
            $table->text('account_number')->nullable();
            $table->text('bank_account_number')->nullable();
            $table->text('bank_bik')->nullable();
            $table->text('bank_name')->nullable();
            $table->text('based_on')->nullable();
            $table->text('fio')->nullable();
            $table->text('position')->nullable();
            $table->text('ogrn_file')->nullable();
            $table->text('passport_file')->nullable();
            $table->text('inn_file')->nullable();
            $table->json('sig_agent_certificate_info')->default('{}');
            $table->json('sig_agent_confirmed_files')->default('{}');
            $table->string('comment')->nullable()->comment('Коментарий агента');
            $table->string('agent_authorized_person')->nullable()->comment('Подписант по доверенности');
            $table->string('agent_authorized_position')->nullable()->comment('Должность подписанта');
            $table->string('agent_authorized_based_on')->nullable()->comment('Документ подписанта');
            $table->string('entity_post_address')->nullable()->comment('Почтовый адрес');
            $table->text('agent_contact_person')->nullable()->comment('Контактное лицо агента (ФИО и телефон)');
            $table->dateTime('statement_date')->nullable()->comment('Дата заявления агента');
            $table->string('statement_file')->nullable()->comment('Заявление');
            $table->string('taxation_system')->nullable()->comment('Система налогообложения');
            $table->tinyInteger('activity')->unsigned()->nullable();
            $table->uuid('curator_id')->nullable();

            $table->jsonb('tags')->default('[]')->nullable()->comment('Признаки агентам');
            $table->string('banks')->nullable()->comment('Банки, с которыми работает Агент');
            $table->string('products')->nullable()->comment('Продукты, с которыми работаете');
            $table->string('month_sum')->nullable()->comment('Средний объем выдач в месяц');
            $table->unsignedInteger('personal_domain_id')->nullable()->comment('Персональный домен агента')->unique();
            $table->json('additional_curators')->nullable()->comment('Дополнительные кураторы агента');
            $table->date('registration_date')->nullable()->comment('Дата регистрации/начала работы в данной сфере');
            $table->boolean('check_ecp_when_act_signing')->default(true)->comment('Проверять ЭЦП при подписании актов');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('agent_users', function (Blueprint $table) {
            $table->integer('id');
        });
    }
};
