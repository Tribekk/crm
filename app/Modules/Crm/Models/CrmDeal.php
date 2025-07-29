<?php

namespace App\Modules\Crm\Models;

use App\Enums\Document\DocumentPackageEnum;
use App\Models\Contact;
use App\Models\Department;
use App\Models\File;
use App\Models\Organization;
use App\Models\Traits\Taskable;
use App\Models\User;
use App\Modules\Crm\Database\Factories\DealFactory;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealIssuedChannel;
use App\Modules\Crm\Enums\DealProductPurpose;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Base\Traits\Commentable;
use App\Modules\Crm\Modules\Base\Traits\Eventable;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property string                                     $id
 * @property string                                     $company_id               Идентификатор компании
 * @property string                                     $board_id                 Воронка
 * @property string                                     $state_id                 Статус
 * @property string                                     $responsible_user_id      Ответственный
 * @property string                                     $creator_user_id          Пользователь, создавший сделку
 * @property ?string                                    $manager_user_id          Менеджер
 * @property string                                     $title                    Наименование сделки
 * @property ?float                                     $preliminary_budget       Предварительный бюджет
 * @property ?string                                    $purchase_number          Номер закупки
 * @property ?string                                    $purchase_link            Ссылка на закупку
 * @property ?string                                    $purchase_contract_number Номер договора
 * @property ?float                                     $exec_sum                 Сумма БГ
 * @property ?float                                     $credit_sum               Сумма кредита
 * @property ?DealClientType                            $client_type              Тип клиента
 * @property ?DealProductType                           $product_type             Вид продукта
 * @property ?DealProductPurpose                        $product_purpose          Тип продукта
 * @property ?DealSourceType                            $source_type              Источник
 * @property ?DealSourceChannel                         $source_channel           Канал источника
 * @property boolean                                    $is_returned              Признак: вернувшийся
 * @property boolean                                    $not_targeted             Признак: не целевой (для Источника - "Вход")
 * @property ?string                                    $refusal_reason           Причина отказа
 * @property ?string                                    $department_id            Отдел
 * @property boolean                                    $has_been_in_analytics    Была в отделе аналитики
 * @property Carbon                                     $created_at
 * @property Carbon                                     $updated_at
 * @property Carbon                                     $planned_date             Планируемая дата
 * @property ?Carbon                                    $paid_for                 Дата оплаты
 * @property ?integer                                   $amo_crm_id               ИД сделки в АМО СРМ
 * @property ?Carbon                                    $amo_crm_updated_at       Дата обновления из АМО СРМ
 * @property ?DealIssuedChannel                         $issued_channel           Канал выдачи выдачи
 * @property ?string                                    $issued_bank              Банк выдачи продукта (для документов)
 * @property ?string                                    $profile_type             ЛК выдачи
 * @property ?string                                    $note                     Примечание клиента
 * @property ?string                                    $organization_id          Организация, через которую осуществляется деятельность
 * @property ?Carbon                                    $warranty_end_date        Срок продукта
 * @property ?string                                    $beneficiary_id           ИД бенефициара по закупке
 * @property ?string                                    $procurement_object       Объект закупки
 * @property string                                     $customer_type            Тип заказчика
 * @property string                                     $customer_id              ИД заказчика
 * @property string|null                                $accounting_comment       Комментарий бухгалтерии
 * @property DocumentPackageEnum|null                   $accounting_package       Какой пакет формировать для бухгалтерских документов
 * @property boolean                                    $is_framework_agreement   Признак: рамочный договор
 * @property ?string                                    $framework_agreement_number Номер рамочного договора
 * @property ?Carbon                                    $framework_agreement_date   Дата рамочного договора
 *
 * @property-read CrmState                              $state
 * @property-read CrmCompany                            $company
 * @property-read CrmBoard                              $board
 * @property-read User                                  $responsibleUser
 * @property-read User                                  $manager
 * @property-read User                                  $creatorUser
 * @property-read Collection<CrmEvent>                  $events
 * @property-read Collection<CrmComment>                $comments
 * @property-read Department                            $department
 * @property-read Collection<Task>                      $tasks
 * @property-read Collection<Task>                      $activeTasks
 * @property-read Collection<File>                      $files
 * @property-read Collection<CrmDealBid>                $bids
 * @property-read Collection<CrmDealAgent>              $dealAgents
 * @property-read CrmDealCommission                     $commission
 * @property-read Organization                          $organization
 * @property-read CrmEntity                             $beneficiary
 * @property-read CrmEntity                             $customer
 * @property-read Collection<CrmDealAccountingDocument> $accountingDocuments
 * @property-read Collection<CrmDealMail>               $mails                  Электронные письма
 * @property-read Collection<CrmDealSipuni>             $calls                  Звонки
 */
class CrmDeal extends Model implements EventableInterface
{
    use HasFactory, HasUuids;
    use Eventable;
    use Commentable;
    use Taskable;
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'exec_sum' => 'float',
        'credit_sum' => 'float',
        'preliminary_budget' => 'float',
        'client_type' => DealClientType::class,
        'product_type' => DealProductType::class,
        'product_purpose' => DealProductPurpose::class,
        'source_type' => DealSourceType::class,
        'source_channel' => DealSourceChannel::class,
        'is_returned' => 'boolean',
        'not_targeted' => 'boolean',
        'issued_channel' => DealIssuedChannel::class,
        'warranty_end_date' => 'datetime:Y-m-d',
        'planned_date' => 'datetime:Y-m-d',
        'paid_for' => 'datetime:Y-m-d',
        'accounting_package' => DocumentPackageEnum::class,
        'is_framework_agreement' => 'boolean',
        'framework_agreement_date' => 'datetime:Y-m-d',
    ];

    protected static function newFactory(): Factory
    {
        return DealFactory::new();
    }

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function creatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    /**
     * Статус
     *
     * @return BelongsTo
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(CrmState::class, 'state_id');
    }

    /**
     * Клиент
     *
     * @return BelongsTo
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(CrmCompany::class, 'company_id');
    }

    /**
     * Бенефициар по закупке
     *
     * @return HasOne
     */
    public function beneficiary(): HasOne
    {
        return $this->hasOne(CrmEntity::class, 'id', 'beneficiary_id');
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(CrmBoard::class, 'board_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(CrmDealBid::class, 'crm_deal_id')->orderBy('created_at');
    }

    public function dealAgents(): HasMany
    {
        return $this->hasMany(CrmDealAgent::class, 'deal_id')->orderBy('created_at');
    }

    public function commission(): HasOne
    {
        return $this->hasOne(CrmDealCommission::class, 'deal_id');
    }

    public function organization(): HasOne
    {
        return $this->hasOne(Organization::class, 'id', 'organization_id');
    }

    public function accountingDocuments(): HasMany
    {
        return $this->hasMany(CrmDealAccountingDocument::class, 'crm_deal_id')->orderBy('created_at');
    }

    public function mails(): HasMany
    {
        return $this->hasMany(CrmDealMail::class, 'crm_deal_id')->orderBy('created_at');
    }

    public function calls(): HasMany
    {
        return $this->hasMany(CrmDealSipuni::class, 'crm_deal_id')->orderBy('created_at');
    }

    public function customer(): HasOne
    {
        return $this->hasOne(CrmEntity::class, 'id', 'customer_id');
    }

    public function activeTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'taskable_id')
            ->whereNot('status', TaskStatus::FINISHED)
            ->orderBy('created_at');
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

    /**
     * Сделка закрыта по месяцу, если месяц создания сделки не совпадает с текущим месяцем
     * Исключение для тех, у кого есть привилегия
     *
     * @param User $user
     *
     * @return bool
     */
    public function isClosedByMonth(User $user): bool
    {
        if ($user->hasPermissionTo('deal.write.statisticsByMonth')) {
            return false;
        }
        return !$this->created_at->clone()->startOfMonth()->equalTo(Carbon::now()->startOfMonth());
    }
}
