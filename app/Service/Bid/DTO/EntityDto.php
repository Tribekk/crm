<?php

namespace App\Service\Bid\DTO;

use Carbon\Carbon;
use App\Models\Base\Address;
use App\Enums\PledgeTypeEnum;
use App\Enums\TaxationSystemEnum;
use App\Enums\AccountingTypeEnum;
use App\Source\Kontur\DTO\CompanyEGRDetails\ShareDTO;

use function is_string;

class EntityDto
{
    /**
     * ОГРН
     *
     * @var null|string
     */
    public ?string $ogrn = null;
    /**
     * КПП
     *
     * @var null|string
     */
    public ?string $kpp = null;
    /**
     * ОКПО
     *
     * @var null|string
     */
    public ?string $okpo = null;
    /**
     * ОКАТО
     *
     * @var null|string
     */
    public ?string $okato = null;
    /**
     * ОКТМО
     *
     * @var null|string
     */
    public ?string $oktmo = null;
    /**
     * ОКОПФ
     *
     * @var null|string
     */
    public ?string $okopf = null;
    /**
     * Дата образования организации
     *
     * @var null|\Carbon\Carbon
     */
    public Carbon|null $registration_date = null;

    public ?string $egrul_status_name = null;
    public ?string $status = null;
    public ?string $date_end = null;
    /**
     * ОКВЭД
     *
     * @var null|string
     */
    public ?string $okved = null;
    /**
     * ОКВЭД. Расшифровка
     *
     * @var null|string
     */
    public ?string $okved_description = null;
    /**
     * Организационно-правовая форма
     *
     * @var null|string
     */
    public ?string $legal_form = null;
    /**
     * Полное наименование организации
     *
     * @var null|string
     */
    public ?string $full_name = null;
    /**
     * Сокращенное наименование организации
     *
     * @var null|string
     */
    public ?string $short_name = null;
    /**
     * Код региона
     *
     * @var null|int
     */
    public ?int $region_code = null;
    /**
     * Юридический адрес
     *
     * @var null|\App\Models\Base\Address
     */
    public Address|null $legal_address = null;
    /**
     * Фактический адрес
     *
     * @var null|\App\Models\Base\Address
     */
    public Address|null $real_address = null;
    /**
     * Почтовый адрес
     *
     * @var null|\App\Models\Base\Address
     */
    public Address|null $post_address = null;
    /**
     * Штат сотрудников
     *
     * @var null|int
     */
    public ?int $number_employees = null;
    /**
     * Система налогообложения
     *
     * @var null|\App\Enums\TaxationSystemEnum
     * @see TaxationSystemEnum
     */
    public ?TaxationSystemEnum $taxation_system = null;
    /**
     * Связанные компании
     *
     * @var \App\Service\Bid\DTO\AffiliateDto[]
     */
    public array $affiliates = [];
    /**
     * Контактная информация (ФИО)
     *
     * @var null|string
     */
    public ?string $contact_name = null;
    /**
     * Сайт
     *
     * @var null|string
     */
    public ?string $contact_site = null;

    /**
     * Контактная информация (Email)
     *
     * @var null|string
     */
    public ?string $contact_email = null;
    /**
     * Контактная информация (Телефон)
     *
     * @var null|string
     */
    public ?string $contact_phone = null;
    /**
     * Название должности
     *
     * @var null|string
     */
    public ?string $contact_position = null;
    /**
     * ИНН
     *
     * @var string
     */
    public string $inn;
    /**
     * Доля
     *
     * @var \App\Source\Kontur\DTO\CompanyEGRDetails\ShareDTO
     */
    public ShareDTO $share;
    /**
     * Банк
     *
     * @var null|string
     */
    public ?string $bank_name = null;
    /**
     * БИК банка
     *
     * @var null|string
     */
    public ?string $bank_bik = null;
    /**
     * Рассчётный счёт
     *
     * @var null|string
     */
    public ?string $bank_account_number = null;
    /**
     * Размер уплаченного уставного капитала
     *
     * @var float|null
     */
    public ?float $authorized_capital = null;
    /**
     * Корреспондентский счёт
     *
     * @var null|string
     */
    public ?string $bank_correspondent_account = null;
    /**
     * Доля крупнешйего покупателя
     *
     * @var null|string
     */
    public ?string $share_largest_buyer = null;
    /**
     * Срок работы с Банком
     *
     * @var null|string
     */
    public ?string $term_work_with_bank = null;
    /**
     * Имеет просроченную задолженность перед работниками по ЗП
     *
     * @var null|bool
     */
    public ?bool $is_long_debt_workers = false;
    /**
     * Входит в перечень стратегических предприятий в соответствии с 213-ФЗ
     *
     * @var null|bool
     */
    public ?bool $is_strategy_fz_213 = null;
    /**
     * Наличие лицензий на право осуществления деятельности, подлежащей лицензированию. Значение null используется в случае если лицензирование не требуется
     *
     * @var null|bool
     */
    public ?bool $is_license_activity = null;
    /**
     * Находится в процессе ликвидации или процедуры банкротства
     *
     * @var null|bool
     */
    public ?bool $is_process_liquid = null;
    /**
     * Имеет просроченную дебиторскую и/или кредиторскую задолженность,
     * просроченные собственные векселя длительностью свыше 3 месяцев и размере более 25% от общего объема соответствующей задолженности
     *
     * @var null|bool
     */
    public ?bool $is_debt_debit = null;
    /**
     * Имеет задолженность перед федеральным бюджетом, бюджетами РФ, местными
     * бюджетами и внебюджетными фондами
     *
     * @var null|bool
     */
    public ?bool $is_dept_budget_rf = null;
    /**
     * Страной регистрации (учреждения) Вашей организации является США
     *
     * @var null|bool
     */
    public ?bool $is_usa_org_reg = null;
    /**
     * Организация является налоговым резидентом США
     *
     * @var null|bool
     */
    public ?bool $is_usa_org_resident = null;
    /**
     * Физические лица, являющиеся налоговыми резидентами США
     *
     * @var null|bool
     */
    public ?bool $is_usa_org_boss_fiz = null;
    /**
     * Юридические лица, которые зарегистрированы/учреждены в США
     *
     * @var null|bool
     */
    public ?bool $is_usa_org_boss_ur = null;
    /**
     * Является органом государственной власти, иным государственным органом,
     * органом местного самоуправления, учреждением, находящимся в их ведении, государственным внебюджетным фондом, государственной корпорацией или
     * организацией, в которых РФ, субъекты РФ либо муниципальные образования имеют более 50 процентов акций (долей) в капитале
     *
     * @var null|bool
     */
    public ?bool $is_public_authority = null;
    /**
     * Является международной организацией, иностранным государством или
     * административно-территориальной единицей иностранных государств, обладающей самостоятельной правоспособностью
     *
     * @var null|bool
     */
    public ?bool $is_international = null;
    /**
     * Является эмитентом ценных бумаг, допущенным к организованным торгам,
     * которые раскрывают информацию в соответствии с законодательством Российской Федерации о ценных бумагах
     *
     * @var null|bool
     */
    public ?bool $is_emitter = null;
    /**
     * Является иностранной организацией, ценные бумаги которой прошли процедуру
     * листинга на иностранной бирже, входящей в перечень, утвержденный Банком России
     *
     * @var null|bool
     */
    public ?bool $is_foreign = null;
    /**
     * Является иностранной структурой без образования юридического лица,
     * организационная форма которой не предполагает наличия бенефициарного владельца, а также единоличного исполнительного органа
     *
     * @var null|bool
     */
    public ?bool $is_foreign_structure = null;
    /**
     * Структура не предполагает наличия ВБ и ЕИО
     *
     * @var null|bool
     */
    public ?bool $is_non_resident = null;
    /**
     * Отсутствие на последнюю отчетную дату у Клиента собственных либо
     * находящихся в пользовании на основании договора аренды основных средств или иного имущества, необходимых для осуществления деятельности
     * (производственных мощностей, складских помещений, транспортных средств, торговых точек, офисных помещений и прочих), в том числе переданных в залог
     *
     * @var null|bool
     */
    public ?bool $is_empty_pledge = null;
    /**
     * Применение патента
     *
     * @var null|bool
     */
    public ?bool $is_patent_used = null;
    /**
     * Подлежит ли сделка согласованию органом управления общества в соотвествии
     *
     * @var null|bool
     */
    public ?bool $is_management_approval = null;
    /**
     * Наличие действующих кредитных продуктов (кредиты, овердрафты, банковские гарантии,
     * (кроме Экспресс-гарантий), непокрытые аккредитивы) в ПАО "Банк"')
     *
     * @var null|bool
     */
    public ?bool $has_active_credits = null;
    /**
     * Наличие исполненных сопоставимых коммерческих контрактов
     *
     * @var null|bool
     */
    public ?bool $has_completed_similar_contracts = null;
    /**
     * Наличие поручительства ЮЛ
     *
     * @var null|bool
     */
    public ?bool $has_entity_surety = null;
    /**
     * Наличие недвижимости в активах бизнеса
     *
     * @var null|bool
     */
    public ?bool $has_property_availability = null;
    /**
     * Имеет текущую картотеку неоплаченных расчетных документов к банковским счетам Клиента
     *
     * @var bool
     */
    public bool $has_bank_file_cabinet_debt = false;

    /**
     * Требуется ли дополнительный залог
     *
     * @var bool
     */
    public bool $has_extra_pledge = false;

    /**
     * Имеет просроченную задолженность по всем погашенным и действующим кредитам
     *
     * @var bool|null
     */
    public ?bool $is_debt_on_loans = null;

    /**
     * Смена единоличного исполнительного органа Клиента 3 (Три) и более раз за последний календарный год
     *
     * @var bool|null
     */
    public ?bool $is_change_of_director = null;

    /**
     * Неоднократная утрата Клиентом правоустанавливающих, первичных учетных документов, оригиналов договоров и контрактов либо задержки с восстановлением утраченных документов
     *
     * @var bool|null
     */
    public ?bool $is_loss_of_documents = null;

    /**
     * Изменение места постановки Клиента на налоговый учет
     *
     * @var bool|null
     */
    public ?bool $is_address_change = null;

    /**
     * В течение более чем трех месяцев фактические выплаты сотрудникам, в размере выше официального прожиточного минимума, не осуществлялись
     *
     * @var bool|null
     */
    public ?bool $is_no_living_wage = null;

    /**
     * Единоличный исполнительный орган или бенефициарный владелец привлекался к уголовной ответственности
     *
     * @var bool|null
     */
    public ?bool $is_was_held_criminally = null;

    /**
     * В отношении единоличного исполнительного органа имеются судебные решения о невозможности участия (осуществления руководства) в организации
     *
     * @var bool|null
     */
    public ?bool $is_impossibility_of_leadership = null;

    /**
     * Установлены факты допущения непрерывной просрочки платежа по основному долгу и/или процентов по ссудам, предоставленным Клиенту в Банке
     *
     * @var bool|null
     */
    public ?bool $is_default_on_principal = null;

    /**
     * Установлены факты допущения непрерывной просрочки платежа по регрессному требованию Банка по оплаченной Гарантии
     *
     * @var bool|null
     */
    public ?bool $is_regressive_delay = null;

    /**
     * Устанолвены факты того, что платежи по основному долгу и (или) по процентам по ссудам, предоставленным Банком, систематически (более 3-х фактов последовательно) осуществляются за счет денежных средств, предоставленных Клиенту Банком
     *
     * @var bool|null
     */
    public ?bool $is_bank_payments = null;

    /**
     * Имеется ссуда, предоставленная Клиенту Банком, которая реструктурирована более 2-х раз, при этом, по реструктурированной ссуде имеется просроченные платежи по основному долгу и (или) по процентам
     *
     * @var bool|null
     */
    public ?bool $is_loan_restructured = null;

    /**
     * У Клиента имеются ссуды Банка, не попадающие под критерии однородности и при этом имеющие индивидуальные признаки обесценения
     *
     * @var bool|null
     */
    public ?bool $is_heterogeneous_loan = null;

    /**
     * Не находится по фактическому адресу
     *
     * @var bool|null
     */
    public ?bool $is_no_located_address = null;

    /**
     * Вид залогового имущества
     *
     * @var null|\App\Enums\PledgeTypeEnum
     */
    public ?PledgeTypeEnum $extra_pledge_type = null;

    /**
     * Тип ведения бух. учета
     *
     * @var null|\App\Enums\AccountingTypeEnum
     */
    public ?AccountingTypeEnum $accounting_type = null;

    /**
     * Среднемесячный фонд оплаты труда (ФОТ)
     *
     * @var null|float
     */
    public ?float $wage_fund_amount = null;

    /**
     * Номер записи об аккредитации филиала
     *
     * @var null|string
     */
    public ?string $branch_number = null;

    /**
     * Высший орган управления
     *
     * @var null|string
     */
    public ?string $supreme_governing_body = null;
    /**
     * Наличие Совета директоров в организации
     *
     * @var null|bool
     */
    public ?bool $has_board_of_directors = null;
    /**
     * В штате имеются работники помимо единого единоличного исполнительного органа и главного бухгалтера
     *
     * @var null|bool
     */
    public ?bool $has_other_employees = null;
    /**
     * Размер фонда оплаты труда
     *
     * @var null|float
     */
    public ?float $salary_fund = null;
    /**
     * Бенефициар предъявлял требования в банки, по контрактам, исполнителем по которым  выступали Компания
     *
     * @var null|bool
     */
    public ?bool $has_claim_from_customer = null;
    /**
     * Клиент отчитывается путем сдачи налоговых деклараций и предоставит их по запросу
     *
     * @var null|bool
     */
    public ?bool $tax_declaration = null;
    /**
     * Наименование налогового органа - nalogName(kontur.egrDetails.nalogRegBody.nalogName)
     *
     * @var string|null
     */
    public ?string $tax_authority_name = null;
    /**
     * Дата получения ОГРН (kontur.egrDetails.nalogRegBody.date)
     *
     * @var Carbon|null
     */
    public ?Carbon $tax_authority_ogrn_date = null;
    /**
     * Клиент ведет книгу учета доходов и расходов и предоставит ее по запросу
     *
     * @var null|bool
     */
    public ?bool $book_of_accounts = null;
    /**
     * Клиент предоставит по запросу выписки по расчетному счету
     *
     * @var null|bool
     */
    public ?bool $bank_statement = null;
    /**
     * ИНН регистрирующего органа
     *
     * @var null|string
     */
    public ?string $registration_authority_inn = null;

    /** @var string|null Код субъекта кредитной истории */
    public ?string $credit_history_subject_code = null;

    /**
     * @param null|\App\Enums\TaxationSystemEnum $value
     *
     * @return void
     */
    public function setTaxationSystemAttribute(?TaxationSystemEnum $value): void
    {
        if (is_null($value) || is_null($value->getValue())) {
            return;
        }

        $this->taxation_system = $value;
    }

    /**
     * @param null|\App\Enums\PledgeTypeEnum $value
     *
     * @return void
     */
    public function setExtraPledgeTypeAttribute(?PledgeTypeEnum $value): void
    {
        if (is_null($value) || is_null($value->getValue())) {
            return;
        }

        $this->extra_pledge_type = $value;
    }

    /**
     * @param null|\App\Enums\AccountingTypeEnum $value
     *
     * @return void
     */
    public function setAccountingTypeAttribute(?AccountingTypeEnum $value): void
    {
        if (is_null($value) || is_null($value->getValue())) {
            return;
        }

        $this->accounting_type = $value;
    }

    /**
     * @param mixed $value
     * @return void
     */
    public function setTaxAuthorityOgrnDateAttribute(mixed $value): void
    {
        if ($value) {
            $this->tax_authority_ogrn_date = is_string($value) ? Carbon::parse($value) : $value;
        }
    }

    /**
     * @param mixed $value
     * @return void
     */
    public function setRegistrationDateAttribute(mixed $value): void
    {
        if (is_null($value)) {
            return;
        }

        if (is_string($value)) {
            $value = Carbon::parse($value);
        }

        $this->registration_date = $value;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
