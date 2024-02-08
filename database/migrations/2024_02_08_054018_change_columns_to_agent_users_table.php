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
        Schema::table('agent_users', function (Blueprint $table) {
            $table->dropColumn('priority_status');
            $table->dropColumn('ogrn_file');
            $table->dropColumn('passport_file');
            $table->dropColumn('inn_file');
            $table->dropColumn('sig_agent_certificate_info');
            $table->dropColumn('sig_agent_confirmed_files');
            $table->dropColumn('comment');
            $table->dropColumn('agent_authorized_person');
            $table->dropColumn('agent_authorized_position');
            $table->dropColumn('agent_authorized_based_on');
            $table->dropColumn('entity_post_address');
            $table->dropColumn('agent_contact_person');
            $table->dropColumn('statement_date');
            $table->dropColumn('statement_file');
            $table->dropColumn('tags');
            $table->dropColumn('banks');
            $table->dropColumn('products');
            $table->dropColumn('month_sum');
            $table->dropColumn('personal_domain_id');
            $table->dropColumn('additional_curators');
            $table->dropColumn('registration_date');
            $table->dropColumn('check_ecp_when_act_signing');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agent_users', function (Blueprint $table) {
            $table->integer('priority_status')->default(0)->comment('Статус приоритетности агента');
            $table->text('ogrn_file')->nullable();
            $table->text('passport_file')->nullable();
            $table->text('inn_file')->nullable();
            $table->json('sig_agent_certificate_info')->default('{}');
            $table->json('sig_agent_confirmed_files')->default('{}');
            $table->string('comment')->nullable()->comment('Комментарий агента');
            $table->string('agent_authorized_person')->nullable()->comment('Подписант по доверенности');
            $table->string('agent_authorized_position')->nullable()->comment('Должность подписанта');
            $table->string('agent_authorized_based_on')->nullable()->comment('Документ подписанта');
            $table->string('entity_post_address')->nullable()->comment('Почтовый адрес');
            $table->text('agent_contact_person')->nullable()->comment('Контактное лицо агента (ФИО и телефон)');
            $table->dateTime('statement_date')->nullable()->comment('Дата заявления агента');
            $table->text('statement_file')->nullable()->comment('Заявление');
            $table->jsonb('tags')->default('[]')->nullable()->comment('Признаки агентам');
            $table->string('banks')->nullable()->comment('Банки, с которыми работает Агент');
            $table->string('products')->nullable()->comment('Продукты, с которыми работаете');
            $table->string('month_sum')->nullable()->comment('Средний объем выдач в месяц');
            $table->unsignedInteger('personal_domain_id')->nullable()->comment('Персональный домен агента')->unique();
            $table->json('additional_curators')->nullable()->comment('Дополнительные кураторы агента');
            $table->date('registration_date')->nullable()->comment('Дата регистрации/начала работы в данной сфере');
            $table->boolean('check_ecp_when_act_signing')->default(true)->comment('Проверять ЭЦП при подписании актов');
        });
    }
};
