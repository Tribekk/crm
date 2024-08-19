<?php

namespace App\Models\Entity;

use App\Helpers\Helper;
use App\Enums\PersonTypeEnum;
use App\Models\Bids\Bid;
use App\Models\Contact;
use App\Models\Traits\Contactable;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Models\Casts\Common\CastAddress;
use App\Models\Casts\Person\CastAccountingType;
use App\Models\Casts\Person\CastTaxationSystem;
use App\Enums\TaxationSystemEnum;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Base\Address;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use App\Enums\AccountingTypeEnum;
use App\Enums\PledgeTypeEnum;
use App\Models\Casts\Person\CastExtraPledgeType;
use Ramsey\Uuid\Uuid;
use Database\Factories\EntityFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Принципал
 *
 * @property integer                        $id                                       ID
 * @property string|null                    $full_name                                Полное наименование организации
 * @property string|null                    $short_name                               Сокращенное наименование организации
 * @property string|null                    $ogrn
 * @property string|null                    $inn
 * @property string|null                    $kpp
 * @property string|null                    $type
 * @property string|null                    $addresss                                 TODO: Использовать legal_address
 * @property string|null                    $egrul_status_name
 * @property string|null                    $status
 * @property string|null                    $date_end
 *
 * @property string|null                    $legal_form                               Организационно-правовая форма
 * @property string|null                    $registration_date                        Дата образования организации
 * @property string|null                    $okpo                                     ОКПО
 * @property string|null                    $okato                                    ОКАТО
 * @property string|null                    $okopf                                    ОКОПФ
 * @property string|null                    $oktmo                                    ОКТМО
 * @property string|null                    $okved                                    ОКВЭД
 * @property string|null                    $okved_description                        ОКВЭД. Расшифровка
 * @property Address                        $legal_address                            Юридический адрес
 * @property Address                        $post_address                             Почтовый адрес
 * @property Address                        $real_address                             Фактический адрес
 * @property integer|null                   $region_code                              Код региона
 * @property string|null                    $contact_name                             Контактная информация (ФИО)
 * @property string|null                    $contact_phone                            Контактная информация (Телефон)
 * @property string|null                    $contact_email                            Контактная информация (Email)
 * @property string|null                    $contact_position                         Название должности
 * @property string|null                    $contact_site                             Контактная информация (Сайт)
 * @property string|null                    $bank_name                                Банк
 * @property string|null                    $bank_bik                                 БИК банка
 * @property string|null                    $bank_account_number                      Расчетный счет
 * @property string|null                    $bank_correspondent_account               Корреспондентский счет
 * @property string|null                    $share_largest_buyer                      Доля крупнейшего покупателя
 * @property string|null                    $term_work_with_bank                      Срок работы с Банком
 * @property string|null                    $number_employees                         Штат сотрудников (до 10 / от 10 до 50 / от 50')
 * @property int|null                       $number_employees_int                     Штат сотрудников числом
 * @property TaxationSystemEnum             $taxation_system                          Система налогообложения
 * @property array                          $affiliates                               Связанные компании
 * @property boolean|null                   $is_long_debt_workers                     Имеет просроченную задолженность перед работниками
 *     по ЗП
 * @property boolean|null                   $is_strategy_fz_213                       Входит в перечень стратегических предприятий в
 *     соответствии с 213-ФЗ
 * @property boolean|null                   $is_license_activity                      Наличие лицензий на право осуществления
 *     деятельности, подлежащей лицензированию. Значение null используется в случае если лицензирование не требуется
 * @property boolean|null                   $is_process_liquid                        Находится в процессе ликвидации или процедуры
 *     банкротства
 * @property boolean|null                   $is_debt_debit                            Имеет просроченную дебиторскую и/или кредиторскую
 *     задолженность, просроченные собственные векселя длительностью свыше 3 месяцев и размере более 25% от общего
 *     объема соответствующей задолженности
 * @property boolean|null                   $is_dept_budget_rf                        Имеет задолженность перед федеральным бюджетом,
 *     бюджетами РФ, местными бюджетами и внебюджетными фондами
 * @property boolean|null                   $is_usa_org_reg                           Страной регистрации (учреждения) Вашей организации
 *     является США
 * @property boolean|null                   $is_usa_org_resident                      Организация является налоговым резидентом США
 * @property boolean|null                   $is_usa_org_boss_fiz                      Физические лица, являющиеся налоговыми резидентами
 *     США
 * @property boolean|null                   $is_usa_org_boss_ur                       Юридические лица, которые зарегистрированы/учреждены
 *     в США
 * @property boolean|null                   $is_public_authority                      Является органом государственной власти, иным
 *     государственным органом, органом местного самоуправления, учреждением, находящимся в их ведении, государственным
 *     внебюджетным фондом, государственной корпорацией или организацией, в которых РФ, субъекты РФ либо муниципальные
 *     образования имеют более 50 процентов акций (долей) в капитале
 * @property boolean|null                   $is_international                         Является международной организацией, иностранным
 *     государством или административно-территориальной единицей иностранных государств, обладающей самостоятельной
 *     правоспособностью
 * @property boolean|null                   $is_emitter                               Является эмитентом ценных бумаг, допущенным к
 *     организованным торгам, которые раскрывают информацию в соответствии с законодательством Российской Федерации о
 *     ценных бумагах
 * @property boolean|null                   $is_foreign                               Является иностранной организацией, ценные бумаги
 *     которой прошли процедуру листинга на иностранной бирже, входящей в перечень, утвержденный Банком России
 * @property boolean|null                   $is_foreign_structure                     Является иностранной структурой без образования
 *     юридического лица, организационная форма которой не предполагает наличия бенефициарного владельца, а также
 *     единоличного исполнительного органа
 * @property boolean|null                   $is_non_resident                          Структура не предполагает наличия ВБ и ЕИО
 * @property boolean|null                   $is_empty_pledge                          Отсутствие на последнюю отчетную дату у Клиента
 *     собственных либо находящихся в пользовании на основании договора аренды основных средств или иного имущества,
 *     необходимых для осуществления деятельности
 *           (производственных мощностей, складских помещений, транспортных средств, торговых точек, офисных помещений
 *     и прочих), в том числе переданных в залог
 * @property boolean|null                   $is_patent_used                           Применение патента
 * @property boolean|null                   $is_management_approval                   Подлежит ли сделка согласованию органом управления
 *     общества в соотвествии
 * @property boolean                        $is_real_address_equals_legal             Фактический адрес соответствует юридическому
 * @property boolean                        $is_post_address_equals_real              Почтовый адрес соответствует фактическому
 *           с
 *           положениями устава общества, ограничивающими полномочия единоличного исполнительного органа?
 * @property boolean|null                   $has_active_credits                       Наличие действующих кредитных продуктов (кредиты,
 *     овердрафты, банковские гарантии
 *           (кроме Экспресс-гарантий), непокрытые аккредитивы) в ПАО "Банк"')
 * @property boolean|null                   $has_bank_file_cabinet                    @deprecated. То же самое что
 *     $has_bank_file_cabinet_debt
 * @property boolean|null                   $has_completed_similar_contracts          Наличие исполненных сопоставимых коммерческих
 *     контрактов
 * @property boolean|null                   $has_entity_surety                        Наличие поручительства ЮЛ
 * @property boolean|null                   $has_property_availability                Наличие недвижимости в активах бизнеса
 * @property boolean                        $has_bank_file_cabinet_debt               Имеет текущую картотеку неоплаченных расчетных документов
 *     к банковским счетам Клиента счетам
 * @property boolean                        $has_less_hundred_employees               Количество работников в штате Клиента не более 100
 *     человек
 * @property boolean                        $has_extra_pledge                         Требуется ли дополнительный залог
 * @property PledgeTypeEnum                 $extra_pledge_type                        Вид залогового имущества
 * @property AccountingTypeEnum             $accounting_type                          Тип ведения бух. учета
 * @property float|null                     $wage_fund_amount                         Среднемесячный фонд оплаты труда (ФОТ)
 * @property string|null                    $branch_number                            Номер записи об аккредитации филиала
 * @property string|null                    $supreme_governing_body                   Высший орган управления
 * @property boolean|null                   $has_board_of_directors                   Наличие Совета директоров в организации
 * @property boolean|null                   $has_other_employees                      В штате имеются работники помимо единого
 *     единоличного исполнительного органа и главного бухгалтера
 * @property string|null                    $registration_address                     Место государственной регистрации (местонахождение)
 *     юридического лица (из учредительных документов юридического лица)
 * @property float|null                     $salary_fund                              Размер фонда оплаты труда
 * @property boolean|null                   $has_claim_from_customer                  Бенефициар предъявлял требования в банки, по
 *     контрактам, исполнителем по которым  выступали Компания
 * @property bool                           $tax_declaration                          Клиент отчитывается путем сдачи налоговых деклараций и
 *     предоставит их по запросу
 * @property bool                           $book_of_accounts                         Клиент ведет книгу учета доходов и расходов и предоставит ее
 *     по запросу
 * @property bool                           $bank_statement                           Клиент предоставит по запросу выписки по расчетному счету
 * @property string|null                    $registration_authority_inn               ИНН регистрирующего органа
 *
 * @property-read User                      $user
 * @property-read Shareholder               $shareholder                              Если ЮЛ является акционером для другого ЮЛ
 * @property-read null|Person               $director                                 ЕИО
 * @property-read null|Person               $signer                                   Подписант клиента
 * @property-read Collection<Shareholder>   $shareholders                             Акционеры ЮЛ
 * @property-read Collection<Person>        $beneficiaries                            Бенефициарные владельцы
 * @property-read Collection<Person>        $persons                                  Все типы ФЛ из таблицы people, связанные
 *     с entity
 * @property-read Collection<FinancialData> $financialDatas                           Фин. данные
 * @property-read Collection<EntityLicense> $licenseList                              Список лицензий
 */
class Entity extends Model
{
    use HasUuids, HasFactory;

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $table = 'entities';

    protected $casts = [
        'legal_address' => CastAddress::class,
        'post_address' => CastAddress::class,
        'real_address' => CastAddress::class,
        'affiliates' => 'array',
        'accounting_type' => CastAccountingType::class,
        'extra_pledge_type' => CastExtraPledgeType::class,
        'taxation_system' => CastTaxationSystem::class,
        'salary_fund' => 'float',
    ];

    /**
     * Пользователь
     *
     * @return HasOneThrough
     */
    public function user(): HasOneThrough
    {
        return $this->hasOneThrough(User::class, EntityUser::class, 'entity_id', 'id', 'id', 'user_id');
    }

    /**
     * @return MorphOne
     */
    public function shareholder(): MorphOne
    {
        return $this->morphOne(Shareholder::class, 'unit');
    }

    /**
     * @return HasMany
     */
    public function shareholders(): HasMany
    {
        return $this->hasMany(Shareholder::class);
    }

    /**
     * @return BelongsToMany
     */
    public function beneficiaries(): BelongsToMany
    {
        return $this
            ->persons()
            ->where('people.type', PersonTypeEnum::BENEFICIARY());
    }

    /**
     * @return BelongsToMany
     */
    public function persons(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'entity_people');
    }

    /**
     * @return HasOneThrough
     */
    public function director(): HasOneThrough
    {
        return $this->hasOneThrough(Person::class, EntityPerson::class, 'entity_id', 'id', 'id', 'person_id')
            ->where('people.type', PersonTypeEnum::DIRECTOR())
            ->latest();
    }

    /**
     * @return HasOneThrough
     */
    public function signer(): HasOneThrough
    {
        return $this->hasOneThrough(Person::class, EntityPerson::class, 'entity_id', 'id', 'id', 'person_id')
            ->where('people.type', PersonTypeEnum::SIGNER())
            ->latest();
    }

    /**
     * @return HasMany
     */
    public function financialDatas(): HasMany
    {
        return $this->hasMany(FinancialData::class);
    }

    /**
     * @return HasMany
     */
    public function licenseList(): HasMany
    {
        return $this->hasMany(EntityLicense::class, 'entity_id', 'id');
    }

    /**
     * Это ИП
     *
     * @return bool
     */
    public function isIp(): bool
    {
        return Helper::isIP($this->inn);
    }

    /**
     * Это юридическое лицо
     *
     * @return bool
     */
    public function isUl(): bool
    {
        return Helper::isUL($this->inn);
    }

    /**
     * Это акционерное общество
     *
     * @return bool
     */
    public function isSharerLegalForm(): bool
    {
        $list = [
            'АО', 'НАО', 'ПАО', 'ЗАО',
            'Акционерные общества',
            'Непубличные акционерные общества',
            'Публичные акционерные общества',
            'Закрытые акционерные общества'
        ];
        return in_array($this->legal_form, $list);
    }

    /**
     * @return HasOne
     */
    public function bid(): HasOne
    {
        return $this->hasOne(Bid::class, 'principal_id');
    }

    /**
     * Generate a new UUID for the model.
     */
    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id'];
    }

    protected static function newFactory(): Factory
    {
        return EntityFactory::new();
    }
}
