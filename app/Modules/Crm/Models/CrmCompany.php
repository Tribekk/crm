<?php

namespace App\Modules\Crm\Models;

use App\Models\Agent;
use App\Models\Casts\CastJsonArray;
use App\Models\Contact;
use App\Models\Traits\Taskable;
use App\Models\User;
use App\Modules\Crm\Database\Factories\CompanyFactory;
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
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property string                      $id
 * @property string                      $entity_id
 * @property string                      $inn
 * @property string                      $ogrn
 * @property array                       $warnings                  Проблемы
 * @property string                      $responsible_user_id       Ответственный
 * @property string                      $creator_user_id           Пользователь, создавший компанию
 * @property array                       $tags
 * @property Carbon                      $created_at
 * @property int                         $amo_crm_id                ИД компании в АМО СРМ
 * @property ?DealSourceType             $source_type               Источник
 * @property ?DealSourceChannel          $source_channel            Канал источника
 * @property ?string                     $source_agent_id           Агент
 * @property ?string                     $source_agent_contact_id   Менеджера агента (контакт)
 *
 * @property-read CrmEntity              $entity
 * @property-read Collection<CrmEvent>   $events
 * @property-read Collection<CrmComment> $comments
 * @property-read Collection<Task>       $tasks
 * @property-read Collection<CrmDeal>    $deals
 * @property-read Collection<Task>       $dealTasks
 * @property-read Collection<Task>       $activeTasks
 * @property-read Collection<Task>       $dealActiveTasks
 * @property-read User                   $responsibleUser
 * @property-read User                   $creatorUser
 * @property-read Agent|null             $sourceAgent
 * @property-read Contact|null           $sourceAgentContact
 */
class CrmCompany extends Model implements EventableInterface
{
    use HasFactory, HasUuids;
    use Eventable;
    use Commentable;
    use Taskable;

    protected $guarded = ['id'];

    protected $casts = [
        'comments' => CastJsonArray::class,
        'warnings' => CastJsonArray::class,
        'tags' => CastJsonArray::class,
        'created_at' => 'datetime',
        'source_type' => DealSourceType::class,
        'source_channel' => DealSourceChannel::class,
    ];

    protected static function newFactory(): Factory
    {
        return CompanyFactory::new();
    }

    public function entity(): BelongsTo
    {
        return $this->belongsTo(CrmEntity::class);
    }

    public function deals(): HasMany
    {
        return $this->hasMany(CrmDeal::class, 'company_id');
    }

    public function dealTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'crm_deals', 'company_id', 'id', 'id', 'taskable_id');
    }

    public function activeTasks(): Collection
    {
        return $this->tasks()->whereNot('status', TaskStatus::FINISHED)->get();
    }

    public function dealActiveTasks(): Collection
    {
        return $this->dealTasks()->whereNot('status', TaskStatus::FINISHED)->get();
    }

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function creatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function sourceAgent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'source_agent_id');
    }

    public function sourceAgentContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'source_agent_contact_id');
    }
}
