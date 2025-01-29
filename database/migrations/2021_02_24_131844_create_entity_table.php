<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('entities', function (Blueprint $table) {
            $table->uuid('id');

            $table->string('status')->nullable();
            $table->string('egrul_status')->nullable();
            $table->string('egrul_status_name')->nullable();
            $table->string('date_end')->nullable();

            $table->string('full_name', 500)->nullable();
            $table->string('short_name', 500)->nullable();
            $table->string('inn', 12)->nullable();
            $table->string('ogrn', 15)->nullable();
            $table->string('kpp', 30)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('type')->nullable()->comment('Тип связи [principal, customer, agent]');

            $table->string('legal_form')->nullable()->comment('Организационно-правовая форма');
            $table->date('registration_date')->nullable()->comment('Дата образования организации');
            $table->string('registration_authority_inn', 12)->nullable()->comment('ИНН регистрирующего органа');
            $table->string('registration_address')->nullable()->comment('Место государственной регистрации (местонахождение) юридического лица (из учредительных документов юридического лица)');
            $table->string('okpo')->nullable()->comment('ОКПО');
            $table->string('okato')->nullable()->comment('ОКАТО');
            $table->string('okopf')->nullable()->comment('ОКОПФ');
            $table->string('oktmo')->nullable()->comment('ОКТМО');
            $table->string('okved')->nullable()->comment('ОКВЭД');
            $table->string('okved_description')->nullable()->comment('ОКВЭД. Расшифровка');
            $table->json('legal_address')->default('{}')->comment('Юридический адрес');
            $table->json('post_address')->default('{}')->comment('Почтовый адрес');
            $table->boolean('is_post_address_equals_real')->default(true)->comment('Почтовый адрес соответствует фактическому');
            $table->json('real_address')->default('{}')->comment('Фактический адрес');
            $table->unsignedSmallInteger('region_code')->nullable()->comment('Код региона');
            $table->string('contact_name')->nullable()->comment('Контактная информация (ФИО)');
            $table->string('contact_phone')->nullable()->comment('Контактная информация (Телефон)');
            $table->string('contact_email')->nullable()->comment('Контактная информация (Email)');
            $table->string('contact_site')->nullable()->comment('Контактная информация (Сайт)');
            $table->string('bank_name')->nullable()->comment('Банк');
            $table->string('bank_bik')->nullable()->comment('БИК банка');
            $table->string('bank_account_number')->nullable()->comment('Расчетный счет');
            $table->string('bank_correspondent_account')->nullable()->comment('Корреспондентский счет');
            $table->string('share_largest_buyer')->nullable()->comment('Доля крупнейшего покупателя');
            $table->string('term_work_with_bank')->nullable()->comment('Срок работы с Банком');
            $table->string('number_employees')->nullable()->comment('Штат сотрудников (до 10 / от 10 до 50 / от 50');
            $table->string('taxation_system')->nullable()->comment('Система налогообложения');
            $table->json('affiliates')->default('[]')->comment('Связанные компании');
            $table->boolean('is_long_debt_workers')->default(false)->nullable()->comment('Имеет просроченную задолженность перед работниками по ЗП');
            $table->boolean('is_strategy_fz_213')->default(false)->nullable()->comment('Входит в перечень стратегических предприятий в соответствии с 213-ФЗ');
            $table->boolean('is_license_activity')->default(false)->nullable()->comment('Наличие лицензий на право осуществления деятельности, подлежащей лицензированию. Значение null используется в случае если лицензирование не требуется');
            $table->boolean('is_process_liquid')->default(false)->nullable()->comment('Находится в процессе ликвидации или процедуры банкротства');
            $table->boolean('is_debt_debit')->default(false)->nullable()->comment('Имеет просроченную дебиторскую и/или кредиторскую задолженность, просроченные собственные векселя длительностью свыше 3 месяцев и размере более 25% от общего объема соответствующей задолженности');
            $table->boolean('is_dept_budget_rf')->default(false)->nullable()->comment('Имеет задолженность перед федеральным бюджетом, бюджетами РФ, местными бюджетами и внебюджетными фондами');
            $table->boolean('is_usa_org_reg')->default(false)->nullable()->comment('Страной регистрации (учреждения) Вашей организации является США');
            $table->boolean('is_usa_org_resident')->default(false)->nullable()->comment('Организация является налоговым резидентом США');
            $table->boolean('is_usa_org_boss_fiz')->default(false)->nullable()->comment('Физические лица, являющиеся налоговыми резидентами США');
            $table->boolean('is_usa_org_boss_ur')->default(false)->nullable()->comment('Юридические лица, которые зарегистрированы/учреждены в США');
            $table->boolean('is_public_authority')->default(false)->nullable()->comment('Является органом государственной власти, иным государственным органом, органом местного самоуправления, учреждением, находящимся в их ведении, государственным внебюджетным фондом, государственной корпорацией или организацией, в которых РФ, субъекты РФ либо муниципальные образования имеют более 50 процентов акций (долей) в капитале');
            $table->boolean('is_international')->default(false)->nullable()->comment('Является международной организацией, иностранным государством или административно-территориальной единицей иностранных государств, обладающей самостоятельной правоспособностью');
            $table->boolean('is_emitter')->default(false)->nullable()->comment('Является эмитентом ценных бумаг, допущенным к организованным торгам, которые раскрывают информацию в соответствии с законодательством Российской Федерации о ценных бумагах');
            $table->boolean('is_foreign')->default(false)->nullable()->comment('Является иностранной организацией, ценные бумаги которой прошли процедуру листинга на иностранной бирже, входящей в перечень, утвержденный Банком России');
            $table->boolean('is_foreign_structure')->default(false)->nullable()->comment('Является иностранной структурой без образования юридического лица, организационная форма которой не предполагает наличия бенефициарного владельца, а также единоличного исполнительного органа');
            $table->boolean('is_non_resident')->default(false)->nullable()->comment('Структура не предполагает наличия ВБ и ЕИО');
            $table->boolean('is_empty_pledge')->default(false)->nullable()->comment('Отсутствие на последнюю отчетную дату у Клиента собственных либо находящихся в пользовании на основании договора аренды основных средств или иного имущества, необходимых для осуществления деятельности (производственных мощностей, складских помещений, транспортных средств, торговых точек, офисных помещений и прочих), в том числе переданных в залог');
            $table->boolean('is_patent_used')->default(false)->nullable()->comment('Применение патента');
            $table->boolean('is_management_approval')->default(false)->nullable()->comment('Подлежит ли сделка согласованию органом управления общества в соотвествии с положениями устава общества, ограничивающими полномочия единоличного исполнительного органа?');
            $table->boolean('has_active_credits')->nullable()->comment('Наличие действующих кредитных продуктов (кредиты, овердрафты, банковские гарантии (кроме Экспресс-гарантий), непокрытые аккредитивы) в ПАО "Банк"');
            $table->boolean('has_bank_file_cabinet')->nullable()->comment('Наличие картотеки');
            $table->boolean('has_completed_similar_contracts')->nullable()->comment('Наличие исполненных сопоставимых коммерческих контрактов');
            $table->boolean('has_entity_surety')->nullable()->comment('Наличие поручительства ЮЛ');
            $table->boolean('has_property_availability')->nullable()->comment('Наличие недвижимости в активах бизнеса');

            $table->boolean('has_bank_file_cabinet_debt')->default(false)->comment('Имеет текущую картотеку неоплаченных расчетных документов к банковским счетам');
            $table->boolean('has_extra_pledge')->default(false)->comment('Требуется ли дополнительный залог');
            $table->string('extra_pledge_type')->nullable(true)->comment('Вид залогового имущества');
            $table->string('accounting_type')->nullable(true)->comment('Тип ведения бух. учета [PERSONAL, HEAD_BUH, THIRD_PARTY_COMPANY, THIRD_PARTY_PERSONAL]');
            $table->float('wage_fund_amount')->nullable(true)->comment('Среднемесячный фонд оплаты труда (ФОТ)');
            $table->boolean('has_less_hundred_employees')->default(true)->comment('Количество работников в штате Клиента не более 100 человек');
            $table->boolean('is_real_address_equals_legal')->default(true)->comment('Фактический адрес соответствует юридическому');
            $table->string('branch_number')->nullable()->comment('Номер записи об аккредитации филиала');
            $table->boolean('has_board_of_directors')->nullable()->default(false)->comment('Наличие Совета директоров в организации');
            $table->boolean('has_other_employees')->nullable()->default(true)->comment('В штате имеются работники помимо единого единоличного исполнительного органа и главного бухгалтера');
            $table->float('salary_fund')->nullable()->comment('Размер фонда оплаты труда');
            $table->boolean('has_claim_from_customer')->nullable()->comment('Бенефициар предъявлял  требования в банки, по контрактам, исполнителем по которым  выступали Компания');

            $table->string('contact_position')->nullable()->comment('Контактная информация (Должность)');
            $table->boolean('tax_declaration')->nullable()->comment('Отчитывается путем сдачи налоговых деклараций и предоставит их по запросу');
            $table->boolean('book_of_accounts')->nullable()->comment('Ведет книгу учета доходов и расходов и предоставит ее по запросу');
            $table->boolean('bank_statement')->nullable()->comment('Предоставит по запросу выписки по расчетному счету');
            $table->integer('number_employees_int')->nullable()->comment('Штат сотрудников числом');
            $table->string('supreme_governing_body')->nullable()->comment('Высший орган управления');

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
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('entities');
    }
}
