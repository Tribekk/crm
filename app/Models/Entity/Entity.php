<?php

namespace App\Models\Entity;

use App\Helper\Helper;
use App\Models\Address;
use App\Models\Casts\Person\CastAccountingType;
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
 * @property string|null                    $address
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
 * @property integer|null                   $region_code                              Код региона
 * @property string|null                    $contact_phone                            Контактная информация (Телефон)
 * @property string|null                    $contact_email                            Контактная информация (Email)
 * @property string|null                    $bank_name                                Банк
 * @property string|null                    $bank_bik                                 БИК банка
 * @property string|null                    $bank_account_number                      Расчетный счет
 * @property string|null                    $bank_correspondent_account               Корреспондентский счет
 * @property string|null                    $oksm                                     Для иностранных компаний: ОКСМ (код страны)
 * @property string|null                    $country                                  Для иностранных компаний: страна
 * @property string|null                    $registration_code                        Для иностранных компаний: регистрационный код
 * @property string|null                    $registration_agency                      Для иностранных компаний: регистратор
 * @property string|null                    $broker_id                                ИД компании в брокере
 * @property string|null                    $address_id                               ИД адреса
 *
 * @property-read null|EntityDirector       $director                                 Директор
 * @property-read null|EntityAccountant     $accountant                               Главный бухгалтер
 * @property-read null|Address              $addressData                              Данные адреса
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
        'accounting_type' => CastAccountingType::class,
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

    public function addressData(): HasOne
    {
        return $this->hasOne(Address::class, 'id', 'address_id');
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
        $contacts = collect($this->morphMany(Contact::class, 'contactable')->get());
        if ($user->hasPermissionTo('company.read.contact')) {
            return $contacts;
        }
        return $contacts->filter(function (Contact $contact) use ($user) {
            return empty($contact->owner_id) || $contact->owner_id === $user->id;
        });
    }
}
