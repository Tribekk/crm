<?php

namespace App\Models;

use App\Enums\UserTypeEnum;
use App\Models\Entity\Entity;
use App\Models\User\AgentUser;
use App\Models\User\UserMailSetting;
use App\Models\User\UserProductionRate;
use App\Models\User\UserWidget;
use App\Modules\Tasks\Models\TaskLunchLog;
use App\Notifications\Events\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;
use Ramsey\Uuid\Uuid;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property string                              $id                ID
 * @property string                              $fio               ФИО
 * @property string                              $last_name         Фамилия
 * @property string                              $first_name        Имя
 * @property string                              $middle_name       Отчество
 * @property string                              $gender            Пол
 * @property string                              $email             Email
 * @property string|null                         $phone             Номер телефона
 * @property string|null                         $type              Тип пользователя
 * @property string                              $password          Пароль
 * @property string                              $logo              Логотип агента
 * @property bool                                $is_blocked        Пользователь заблокирован
 * @property bool                                $receive_email     Пользователь согласен получать email уведомления
 * @property string|null                         $remember_token
 * @property object|array                        $notification_settings
 * @property Carbon|null                         $created_at
 * @property Carbon|null                         $updated_at
 * @property string                              $birth_date        Дата рождения
 * @property string                              $timezone          Часовой пояс
 * @property string                              $department_id     Отдел
 * @property string                              $position_id       Должность
 * @property int                                 $amo_crm_id        ИД пользователя в АМО СРМ
 * @property boolean|null                        $is_seniority      Признак: есть надбавка за выслугу
 * @property boolean                             $is_leader         Признак: является РОП
 * @property float                               $balance           Начальный баланс сотрудника (при переносе)
 * @property Carbon|null                         $date_employment   Дата приема на работу
 * @property string|null                         $curator_id        Куратор пользователя
 * @property string|null                         $entity_id         Связанная компания
 *
 * @property-read AgentUser|null                 $agent
 * @property-read Entity|null                    $entity
 * @property-read Department                     $department        Отдел
 * @property-read Position                       $position          Должность
 * @property-read User                           $curator           Куратор
 * @property-read Collection<User>               $curatorPeople     Подчиненные куратора
 * @property-read Collection<UserProductionRate> $productionRates   Нормативы выработки
 * @property-read Collection<UserWidget>         $widgets           Виджеты пользователя
 * @property-read UserMailSetting|null           $mailSetting       Данные почты для получения писем
 */
class User extends Authenticatable
{
    use HasUuids, HasApiTokens, HasRoles, HasPermissions, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fio',
        'last_name',
        'first_name',
        'middle_name',
        'gender',
        'phone',
        'birth_date',
        'type',
        'email',
        'password',
        'notification_settings',
        'timezone',
        'department_id',
        'position_id',
        'is_seniority',
        'is_leader',
        'date_employment',
        'curator_id',
        'entity_id',
        'is_blocked',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'notification_settings' => 'array',
        'is_seniority' => 'boolean',
        'date_employment' => 'datetime:Y-m-d',
    ];

    /**
     * @return bool
     */
    public function isClient(): bool
    {
        return UserTypeEnum::from($this->type)->equals(UserTypeEnum::TYPE_ENTITY());
    }

    /**
     * @return bool
     */
    public function isAgent(): bool
    {
        return UserTypeEnum::from($this->type)->equals(UserTypeEnum::TYPE_AGENT());
    }

    /**
     * Получение информации об агенте
     *
     * @return HasOne
     */
    public function agent()
    {
        return $this->hasOne(AgentUser::class, 'user_id');
    }

    /**
     * @return bool
     */
    public function isEmployee(): bool
    {
        return UserTypeEnum::from($this->type)
            ->equals(UserTypeEnum::TYPE_EMPLOYEE());
    }

    /**
     * @return string
     */
    public function getFio(): string
    {
        return $this->last_name . ' ' . $this->first_name . ' ' . $this->middle_name;
    }

    /**
     * Выслать уведомление о сбросе пароля
     *
     * @param string $token
     *
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Задать роль пользователю
     *
     * @param array|string $role
     */
    public function setRole(array|string $role): void
    {
        $this->syncRoles($role);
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

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function isCurator(): bool
    {
        return $this->position ? $this->position->is_curator : false;
    }

    public function curator(): HasOne
    {
        return $this->hasOne(User::class, 'curator_id', 'id');
    }

    public function curatorPeople(): HasMany
    {
        return $this->hasMany(User::class, 'curator_id', 'id');
    }

    public function entity(): HasOne
    {
        return $this->hasOne(Entity::class, 'id', 'entity_id');
    }

    public function productionRates(): HasMany
    {
        return $this->hasMany(UserProductionRate::class)->orderBy('year')->orderBy('month');
    }

    public function mailSetting(): HasOne
    {
        return $this->hasOne(UserMailSetting::class, 'user_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function widgets(): HasMany
    {
        return $this->hasMany(UserWidget::class, 'user_id', 'id')
            ->orderBy('priority');
    }

    /**
     * @return TaskLunchLog|null
     */
    public function getLunchToday(): TaskLunchLog|null
    {
        /** @var TaskLunchLog $logRecord */
        $logRecord = TaskLunchLog::where('user_id', $this->id)
            ->whereDate('started_at', Carbon::now())
            ->first();
        return $logRecord;
    }
}
