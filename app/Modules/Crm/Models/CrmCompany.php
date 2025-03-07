<?php

namespace App\Modules\Crm\Models;

use App\Models\Casts\CastJsonArray;
use App\Models\Traits\Taskable;
use App\Models\User;
use App\Modules\Crm\Database\Factories\CompanyFactory;
use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Base\Traits\Commentable;
use App\Modules\Crm\Modules\Base\Traits\Eventable;
use App\Modules\Tasks\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property string                      $id
 * @property string                      $entity_id
 * @property string                      $inn
 * @property string                      $ogrn
 * @property array                       $warnings             Проблемы
 * @property string                      $responsible_user_id  Ответственный
 * @property string                      $creator_user_id      Пользователь, создавший сделку
 * @property array                       $tags
 * @property Carbon                      $created_at
 * @property int                         $amo_crm_id           ИД компании в АМО СРМ
 *
 * @property-read CrmEntity              $entity
 * @property-read Collection<CrmEvent>   $events
 * @property-read Collection<CrmComment> $comments
 * @property-read Collection<Task>       $tasks
 * @property-read Collection<CrmDeal>    $deals
 * @property-read User                   $responsibleUser
 * @property-read User                   $creatorUser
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

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function creatorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }
}
