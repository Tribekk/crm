<?php

namespace App\Models\Entity;

use App\Enums\AccountingTypeEnum;
use App\Enums\TaxationSystemEnum;
use App\Helper\Helper;
use App\Models\Base\Address;
use App\Models\Casts\Common\CastAddress;
use App\Models\Casts\Person\CastAccountingType;
use App\Models\Casts\Person\CastTaxationSystem;
use App\Models\Contact;
use App\Models\User;
use Database\Factories\EntityFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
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
 * @property string|null                    $contact_site                             Контактная информация (Сайт)
 * @property string|null                    $bank_name                                Банк
 * @property string|null                    $bank_bik                                 БИК банка
 * @property string|null                    $bank_account_number                      Расчетный счет
 * @property string|null                    $bank_correspondent_account               Корреспондентский счет
 * @property TaxationSystemEnum             $taxation_system                          Система налогообложения
 * @property AccountingTypeEnum             $accounting_type                          Тип ведения бух. учета
 * @property string|null                    $broker_id                                ИД компании в брокере
 *
 * @property-read null|EntityDirector       $director                                 Директор
 * @property-read null|EntityAccountant     $accountant                               Главный бухгалтер
 * @property-read Collection<EntityFounder> $founders                                 Учредители (включая тех, что были удалены)
 * @property-read Collection<EntityFounder> $actualFounders                           Учредители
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

    protected static function newFactory(): Factory
    {
        return EntityFactory::new();
    }

    public function director(): HasOne
    {
        return $this->hasOne(EntityDirector::class, 'entity_id');
    }

    public function accountant(): HasOne
    {
        return $this->hasOne(EntityAccountant::class, 'entity_id');
    }

    public function founders(): HasMany
    {
        return $this->hasMany(EntityFounder::class, 'entity_id');
    }

    public function actualFounders(): HasMany
    {
        return $this->hasMany(EntityFounder::class, 'entity_id')
            ->where(function (Builder $query) {
                $query->whereNull('is_deleted')->orWhere('is_deleted', false);
            });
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
     * Это ЮЛ
     *
     * @return bool
     */
    public function isUL(): bool
    {
        return Helper::isUL($this->inn);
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

    public function getAllowedContacts(User $user): Collection
    {
        if ($user->hasPermissionTo('company.read.contact')) {
            return $this->morphMany(Contact::class, 'contactable')->get();
        }
        return $this->morphMany(Contact::class, 'contactable')
            ->whereNull('owner_id')
            ->orWhere('owner_id', $user->id)
            ->get();
    }
}
