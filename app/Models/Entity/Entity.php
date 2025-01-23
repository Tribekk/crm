<?php

namespace App\Models\Entity;

use App\Enums\AccountingTypeEnum;
use App\Enums\PersonTypeEnum;
use App\Enums\PledgeTypeEnum;
use App\Enums\TaxationSystemEnum;
use App\Helpers\Helper;
use App\Models\Base\Address;
use App\Models\Bids\Bid;
use App\Models\Casts\Common\CastAddress;
use App\Models\Casts\Person\CastAccountingType;
use App\Models\Casts\Person\CastExtraPledgeType;
use App\Models\Casts\Person\CastTaxationSystem;
use App\Models\User;
use Database\Factories\EntityFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Ramsey\Uuid\Uuid;

/**
 * Принципал
 *
 * @property string                         $id                                       ID
 * @property string|null                    $full_name                                Полное наименование организации
 * @property string|null                    $short_name                               Сокращенное наименование организации
 * @property string|null                    $ogrn
 * @property string|null                    $inn
 * @property string|null                    $kpp
 * @property string|null                    $address                                  TODO: Использовать legal_address
 * @property string|null                    $egrul_status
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
 * @property TaxationSystemEnum             $taxation_system                          Система налогообложения
 * @property AccountingTypeEnum             $accounting_type                          Тип ведения бух. учета
 *
 * @property-read User                      $user
 * @property-read Shareholder               $shareholder                              Если ЮЛ является акционером для другого ЮЛ
 * @property-read null|Person               $director                                 ЕИО
 * @property-read null|Person               $accountant                               Главный бухгалтер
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
        'accounting_type' => CastAccountingType::class,
        'taxation_system' => CastTaxationSystem::class,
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
    public function accountant(): HasOneThrough
    {
        return $this->hasOneThrough(Person::class, EntityPerson::class, 'entity_id', 'id', 'id', 'person_id')
            ->where('people.type', PersonTypeEnum::ACCOUNTANT())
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
     * Это ИП
     *
     * @return bool
     */
    public function isIp(): bool
    {
        return Helper::isIP($this->inn);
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
