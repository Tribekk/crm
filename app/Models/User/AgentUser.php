<?php

namespace App\Models\User;

use App\Enums\AgentActivityEnum;
use App\Enums\AgentStatusEnum;
use App\Models\Entity\Entity;
use App\Models\Traits\ChangeModelTrait;
use App\Models\Traits\EventLogsTrait;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Ramsey\Uuid\Uuid;

/**
 * Агент
 *
 * @property string                    $id                                            ID агента
 * @property integer                   $user_id                                       Пользователь
 * @property integer                   $manager_id                                    ID куратора
 * @property integer|AgentStatusEnum   $status                                        Статус активности агента
 * @property integer|AgentActivityEnum $activity                                      Признак активности агента
 * @property string                    $account_number                                Расчётный счёт
 * @property string                    $bank_account_number                           Корреспондентский счёт
 * @property string                    $bank_bik                                      БИК банка
 * @property string                    $bank_name                                     Наименование банка
 * @property string                    $based_on                                      Документ, на основании которого действует руководитель
 * @property string                    $fio                                           ФИО руководителя
 * @property string                    $last_name                                     Фамилия руководителя
 * @property string                    $first_name                                    Имя руководителя
 * @property string                    $middle_name                                   Отчество руководителя
 * @property string                    $position                                      Должность руководителя
 * @property string                    $taxation_system                               Система налогообложения
 *
 * @property-read User                 $user
 * @property-read Entity               $entity
 * @property-read null|User            $manager
 *
 * @method static Builder withReferralHash(string $hash)                     Агенты с указанным реф. хешем
 */
class AgentUser extends Model
{
    use HasFactory, SoftDeletes;
    use HasUuids, ChangeModelTrait, EventLogsTrait;

    /** @var bool */
    public $timestamps = false;
    public array $ignoreAcvity = [
        'updated_at',
    ];
    /** @var array */
    protected $guarded = [];

    /**
     * Основная информация агента
     *
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Основная информация агента
     *
     * @return BelongsTo
     */
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * Куратор
     *
     * @return BelongsTo
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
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
}
