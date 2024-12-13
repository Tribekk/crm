<?php

namespace App\Crm\Models;

use App\Crm\Database\Factories\DealFactory;
use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealIssuedChannel;
use App\Crm\Enums\DealProductType;
use App\Crm\Enums\DealSourceChannel;
use App\Crm\Enums\DealSourceType;
use App\Crm\Modules\Base\Contracts\EventableInterface;
use App\Crm\Modules\Base\Traits\Commentable;
use App\Crm\Modules\Base\Traits\Eventable;
use App\Enums\BankEnum;
use App\Enums\PortalEnum;
use App\Models\Department;
use App\Models\Documents\DocumentFile;
use App\Models\Traits\Taskable;
use App\Models\User;
use App\Modules\Tasks\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
 * @property string                        $id
 * @property string                        $company_id               Идентификатор компании
 * @property string                        $board_id                 Воронка
 * @property string                        $responsible_user_id      Ответственный
 * @property string                        $creator_user_id          Пользователь, создавший сделку
 * @property ?string                       $manager_user_id          Менеджер
 * @property string                        $title                    Наименование сделки
 * @property string                        $state                    Статус в воронке
 * @property ?string                       $purchase_number          Номер закупки
 * @property ?float                        $exec_sum                 Сумма БГ
 * @property ?float                        $credit_sum               Сумма кредита
 * @property ?float                        $budget_company           Бюджет на компанию
 * @property ?float                        $budget_agent             Бюджет на агента
 * @property ?DealClientType               $client_type              Тип клиента
 * @property ?DealProductType              $product_type             Вид БГ
 * @property ?DealSourceType               $source_type              Источник
 * @property ?DealSourceChannel            $source_channel           Канал источника
 * @property ?string                       $refusal_reason           Причина отказа
 * @property ?string                       $department_id            Отдел
 * @property boolean                       $has_been_in_analytics    Была в отделе аналитики
 * @property Carbon                        $created_at
 * @property Carbon                        $updated_at
 * @property Carbon                        $paid_for
 * @property ?integer                      $amo_crm_id               ИД сделки в АМО СРМ
 * @property ?Carbon                       $amo_crm_updated_at       Дата обновления из АМО СРМ
 * @property ?string                       $issued_channel           Канал выдачи выдачи
 * @property ?string                       $issued_bank              Банк выдачи
 * @property ?string                       $issued_portal            Портал выдачи
 * @property ?string                       $profile_type             ЛК выдачи
 * @property ?float                        $rate                     Тариф на банк/портал
 * @property ?float                        $commission               Сумма комиссионного вознаграждения
 * @property ?float                        $income                   Доход
 * @property ?float                        $company_income           Доход компании
 *
 * @property-read CrmCompany               $company
 * @property-read CrmBoard                 $board
 * @property-read User                     $responsibleUser
 * @property-read User                     $manager
 * @property-read User                     $creatorUser
 * @property-read Collection<CrmEvent>     $events
 * @property-read Collection<CrmComment>   $comments
 * @property-read Department               $department
 * @property-read Collection<Task>         $tasks
 * @property-read Collection<DocumentFile> $documents
 * @property-read Collection<CrmDealBid>   $bids
 */
class CrmDeal extends Model implements EventableInterface
{
    use HasFactory, HasUuids;
    use Eventable;
    use Commentable;
    use Taskable;

    protected $guarded = ['id'];

    protected $casts = [
        'exec_sum' => 'float',
        'credit_sum' => 'float',
        'budget_company' => 'float',
        'budget_agent' => 'float',
        'client_type' => DealClientType::class,
        'product_type' => DealProductType::class,
        'source_type' => DealSourceType::class,
        'source_channel' => DealSourceChannel::class,
        'issued_channel' => DealIssuedChannel::class,
        'issued_bank' => BankEnum::class,
        'issued_portal' => PortalEnum::class,
        'rate' => 'float',
        'commission' => 'float',
        'income' => 'float',
        'company_income' => 'float',
    ];

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function creatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(CrmCompany::class, 'company_id');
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

    public function documents(): MorphMany
    {
        return $this->morphMany(DocumentFile::class, 'fileable');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(CrmDealBid::class, 'crm_deal_id')->orderBy('created_at');
    }

    protected static function newFactory(): Factory
    {
        return DealFactory::new();
    }
}
