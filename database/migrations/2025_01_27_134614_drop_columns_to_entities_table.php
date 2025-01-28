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
        Schema::table('entities', function (Blueprint $table) {
            $table->dropColumn('share_largest_buyer');
            $table->dropColumn('term_work_with_bank');
            $table->dropColumn('contact_position');
            $table->dropColumn('tax_authority_name');
            $table->dropColumn('tax_authority_ogrn_date');
            $table->dropColumn('is_debt_on_loans');
            $table->dropColumn('is_change_of_director');
            $table->dropColumn('is_loss_of_documents');
            $table->dropColumn('is_address_change');
            $table->dropColumn('is_was_held_criminally');
            $table->dropColumn('is_impossibility_of_leadership');
            $table->dropColumn('is_default_on_principal');
            $table->dropColumn('is_no_living_wage');
            $table->dropColumn('is_loan_restructured');
            $table->dropColumn('is_heterogeneous_loan');
            $table->dropColumn('is_no_located_address');
            $table->dropColumn('credit_history_subject_code');
            $table->dropColumn('authorized_capital');
            $table->dropColumn('negative_facts');
            $table->dropColumn('is_regressive_delay');
            $table->dropColumn('is_bank_payments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entities', function (Blueprint $table) {
            $table->string('share_largest_buyer')->nullable()->comment('Доля крупнейшего покупателя');
            $table->string('term_work_with_bank')->nullable()->comment('Срок работы с Банком');
            $table->string('contact_position')->nullable()->comment('Контактная информация (Должность)');
            $table->string('tax_authority_name')->nullable()->comment('Наименование налогового органа (kontur.egrDetails.nalogRegBody.nalogName)');
            $table->date('tax_authority_ogrn_date')->nullable()->comment('Дата получения ОГРН (kontur.egrDetails.nalogRegBody.date)');
            $table->boolean('is_debt_on_loans')->nullable()->default(false)->comment('Имеет просроченную задолженность по всем погашенным и действующим кредитам');
            $table->boolean('is_change_of_director')->nullable()->default(false)->comment('Смена единоличного исполнительного органа Клиента 3 (Три) и более раз за последний календарный год');
            $table->boolean('is_loss_of_documents')->nullable()->default(false)->comment('Неоднократная утрата Клиентом правоустанавливающих, первичных учетных документов, оригиналов договоров и контрактов либо задержки с восстановлением утраченных документов');
            $table->boolean('is_address_change')->nullable()->default(false)->comment('Изменение места постановки Клиента на налоговый учет');
            $table->boolean('is_no_living_wage')->nullable()->default(false)->comment('В течение более чем трех месяцев фактические выплаты сотрудникам, в размере выше официального прожиточного минимума, не осуществлялись');
            $table->boolean('is_was_held_criminally')->nullable()->default(false)->comment('Единоличный исполнительный орган или бенефициарный владелец привлекался к уголовной ответственности');
            $table->boolean('is_impossibility_of_leadership')->nullable()->default(false)->comment('В отношении единоличного исполнительного органа имеются судебные решения о невозможности участия (осуществления руководства) в организации');
            $table->boolean('is_default_on_principal')->nullable()->default(false)->comment('Установлены факты допущения непрерывной просрочки платежа по основному долгу и/или процентов по ссудам, предоставленным Клиенту в Банке');
            $table->boolean('is_regressive_delay')->nullable()->default(false)->comment('Установлены факты допущения непрерывной просрочки платежа по регрессному требованию Банка по оплаченной Гарантии');
            $table->boolean('is_bank_payments')->nullable()->default(false)->comment('Устанолвены факты того, что платежи по основному долгу и (или) по процентам по ссудам, предоставленным Банком, систематически (более 3-х фактов последовательно) осуществляются за счет денежных средств, предоставленных Клиенту Банком');
            $table->boolean('is_loan_restructured')->nullable()->default(false)->comment('Имеется ссуда, предоставленная Клиенту Банком, которая реструктурирована более 2-х раз, при этом, по реструктурированной ссуде имеется просроченные платежи по основному долгу и (или) по процентам');
            $table->boolean('is_heterogeneous_loan')->nullable()->default(false)->comment('У Клиента имеются ссуды Банка, не попадающие под критерии однородности и при этом имеющие индивидуальные признаки обесценения');
            $table->boolean('is_no_located_address')->nullable()->default(false)->comment('Не находится по фактическому адресу');
            $table->string('credit_history_subject_code')->nullable()->comment('Код субъекта кредитной истории');
            $table->unsignedDouble('authorized_capital', 10, 2)->nullable()->comment('Размер уплаченного уставного капитала');
            $table->string('negative_facts')->nullable()->comment('Негативные факторы по клиенту на момент предоставления документов в Банк');
        });
    }
};
