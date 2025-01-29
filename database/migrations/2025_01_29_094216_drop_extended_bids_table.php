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
        Schema::dropIfExists('extended_bids');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('extended_bids', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('bid_id')->unique()->comment('Заявка для которой рассчитана комиссия');

            $table->float('exec_sum')->comment('Требуемая сумма');
            $table->string('purchase')->nullable()->comment('Номер закупки');
            $table->text('object')->nullable()->comment('Объект закупки');
            $table->float('start_price')->nullable()->comment('Начальная цена контракта');
            $table->float('final_price')->nullable()->comment('Предложенная цена контракта');
            $table->dateTime('release_date')->nullable()->comment('Дата выдачи гарантии. Дата и время получения заявкой статуса 7(STATUS_RELEASED)');
            $table->boolean('avans')->default(false)->comment('Наличие авансирования по гарантируемому контракту');
            $table->float('avans_sum')->nullable()->comment('Сумма аванса');
            $table->boolean('is_closed')->default(false)->comment('Закрытый конкурс');
            $table->string('purchase_code')->nullable()->comment('Идентификационный код закупки (ИКЗ)');
            $table->text('contract_location')->nullable()->comment('Регион оказания услуг/выполнение работ в контракте');
            $table->boolean('is_no_doubt_write_off')->default(false)->comment('Бесспорне списание');
            $table->boolean('is_beneficiary_form')->default(false)->comment('БГ по форме Бенефициара');
            $table->boolean('has_warranty_commitments')->default(false)->comment('Наличие гарантийных обязательств');
            $table->date('auction_date')->nullable()->comment('Дата проведения аукциона в электронной форме');
            $table->date('submission_end_date')->nullable()->comment('Дата окончания срока подачи заявок на участие в электронном аукционе');
            $table->date('alleged_date_issue')->nullable()->comment('Предполагаемая дата выдачи');
            $table->float('integrator_reward')->nullable()->comment('Доход интегратора');
            $table->string('leasing_object')->nullable()->comment('Предмет лизинга');
            $table->string('leasing_purpose')->nullable()->comment('Цель приобретения лизинга');

            $table->float('proposed_price')->nullable(true)->comment('Сумма контракта');
            $table->string('contract_reg_num')->nullable(true)->comment('Номер контракта по закупке');
            $table->date('contract_date')->nullable(true)->comment('Дата заключения контракта по закупке');
            $table->date('purchase_date_publish')->nullable(true)->comment('Дата публикации закупки');
            $table->string('provider_ident_type')->nullable(true)->comment('Способ определения поставщика');
            # Ключи: made:float, left:float
            $table->json('contract_payments')->default('{}')->comment('Платежи по контракту (КИК)');
            $table->boolean('is_big_deal')->default(false)->comment('Является ли сделка крупной');
            $table->text('agent_comment')->nullable()->comment('Комментарий агента');
            $table->text('bank_comment')->nullable()->comment('Комментарий банка');
            $table->text('previous_banks')->nullable()->comment('Банки, в которых ранее рассматривалась заявка');
            $table->text('previous_reject_reasons')->nullable()->comment('Причины отказов (Анкетное поле)');
            $table->boolean('is_ready_to_pay_second_bill')->nullable()->comment('Готовы оплатить "второй счет"');
            $table->boolean('consent_received')->default(true)->comment('Клиентом дано согласие на обработку ПДн');

            $table->date('bidding_date')->nullable()->comment('Дата торгов');
            $table->boolean('exists_in_external_source')->nullable()->comment('Есть информация о закупке во внешнем источнике');
            $table->boolean('one_supplier')->nullable()->comment('Единственный поставщик (без размещения)');
            $table->boolean('without_placement')->nullable()->comment('Без размещения');
            $table->boolean('is_oversupply')->nullable()->comment('Является переобеспечением');
            $table->string('okpd_2')->nullable()->comment('ОКПД-2');
            $table->boolean('is_private_auction')->nullable()->comment('Публиковать в закрытом реестре');
            $table->date('approved_winner_document_date')->nullable()->comment('Дата документа утвердившего победителя');
            $table->string('approved_winner_document_number')->nullable()->comment('№ документа утвердившего победителя');
            $table->date('desired_issue_date')->nullable()->comment('Желаемая дата выдачи');
            $table->boolean('p_505')->nullable()->comment('Признак 505 ПП');
            $table->boolean('warranty_extension')->nullable()->comment('Продление гарантии');
            $table->string('platform_name')->nullable()->comment('Название площадки, на которой проводилась закупка');
            $table->smallInteger('contract_region_code')->nullable()->comment('Код региона оказания услуг/выполнения работ по контракту');
            $table->date('date_next_touch')->nullable()->comment('Дата следующего касания');
            $table->boolean('payment_received')->default(false)->comment('Оплата поступила');
            $table->string('release_documents_representation_type')->nullable()->comment('В каком виде должны быть предоставлены финальные документы');
            $table->text('arbitrage_location')->nullable()->comment('Место рассмотрения споров (арбитраж) по гарантии');
            $table->json('currencies_list')->default('[]')->comment('Список валют');
            $table->string('purchase_lot')->nullable()->comment('Номер лота');
            $table->text('contract_url')->nullable()->comment('Ссылка на контракт в сети интернет');
            $table->boolean('is_benefit_of_another_person')->default(false)->comment('Действует ли клиент к выгоде другого лица на основании агентского договора, договоров поручения, комиссии и доверительного управления');
            $table->boolean('is_one_and_a_half_warranty')->default(false)->comment('Полуторная гарантия (поле для сбера)');
            $table->string('legal_representative_type')->nullable()->comment('Тип представителя юридического лица');
            $table->string('representative_position')->nullable()->comment('Должность представителя');
            $table->json('representative_employer_address')->default('{}')->comment('Адрес работодателя представителя');
            $table->dateTime('deadline_date')->nullable()->comment('Дедлайн по заявке');
        });
    }
};
