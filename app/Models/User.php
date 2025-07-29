<?php

namespace App\Models;

use App\Helper\Helper;
use App\Models\User\UserMailSetting;
use App\Models\User\UserProductionRate;
use App\Models\User\UserWidget;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\TaskStatusLog;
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
 * @property string                              $email             Email
 * @property string|null                         $phone             Номер телефона
 * @property string                              $password          Пароль
 * @property bool                                $is_blocked        Пользователь заблокирован
 * @property string|null                         $remember_token
 * @property Carbon|null                         $created_at
 * @property Carbon|null                         $updated_at
 * @property string                              $timezone          Часовой пояс
 * @property string                              $department_id     Отдел
 * @property string                              $position_id       Должность
 * @property int                                 $amo_crm_id        ИД пользователя в АМО СРМ
 * @property boolean|null                        $is_seniority      Признак: есть надбавка за выслугу
 * @property boolean                             $is_leader         Признак: является РОП
 * @property float                               $balance           Начальный баланс сотрудника (при переносе)
 * @property float                               $income_start      Принесенный суммарный доход на 01.01.2025
 * @property float                               $step_start        Кол-во выполненных "планов" на 01.01.2025
 * @property float                               $income_12_24      Принесенный доход в декабре 2024
 * @property float                               $income_11_24      Принесенный доход в ноябре 2024
 * @property Carbon|null                         $date_employment   Дата приема на работу
 * @property Carbon|null                         $date_dismissal    Дата увольнения
 * @property string|null                         $curator_id        Куратор пользователя
 * @property array                               $sipuni_channels   Каналы в SIPUNI
 * @property string|null                         $sipuni_name       Имя сотрудника в SIPUNI
 * @property string|null                         $sipuni_short_number   Короткий номер сотрудника в SIPUNI
 * @property boolean                             $has_salary        Имеет ли сотрудник оклад
 * @property array                               $notifications      Уведомления
 *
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
    private const DEFAULT_USER_EMAIL = 'bg2901599@gmail.com';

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
        'phone',
        'email',
        'password',
        'timezone',
        'department_id',
        'position_id',
        'is_seniority',
        'is_leader',
        'date_employment',
        'date_dismissal',
        'curator_id',
        'is_blocked',
        'sipuni_channels',
        'sipuni_name',
        'sipuni_short_number',
        'has_salary',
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
        'is_seniority' => 'boolean',
        'date_employment' => 'datetime:Y-m-d',
        'date_dismissal' => 'datetime:Y-m-d',
        'sipuni_channels' => 'array',
        'has_salary' => 'boolean',
        'notifications' => 'array',
    ];

    /**
     * @return string
     */
    public function getFio(): string
    {
        return Helper::uniteFio($this->first_name, $this->last_name, $this->middle_name);
    }

    /**
     * @return string
     */
    public function getShortFio(): string
    {
        return Helper::shortFio($this->first_name, $this->last_name, $this->middle_name);
    }

    /**
     * Выслать уведомление о сбросе пароля
     *
     * @param string $token
     *
     * @return void
     */
    public function sendPasswordResetNotification($token): void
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
        return $this->position ? ($this->position->is_curator || $this->position->is_curator_bo) : false;
    }

    public function curator(): HasOne
    {
        return $this->hasOne(User::class, 'curator_id', 'id');
    }

    public function curatorPeople(): HasMany
    {
        return $this->hasMany(User::class, 'curator_id', 'id');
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
     * @return TaskStatusLog|null
     */
    public function getLunchToday(): TaskStatusLog|null
    {
        /** @var TaskStatusLog $logRecord */
        $logRecord = TaskStatusLog::where('user_id', $this->id)
            ->where('status', TaskStatus::LUNCH->value)
            ->whereDate('started_at', Carbon::now())
            ->first();
        return $logRecord;
    }

    public static function getDefaultUser(): User
    {
        return User::where('email', self::DEFAULT_USER_EMAIL)->first()
            ?? User::first();
    }

    public function hasNotification(string $notification): bool
    {
        return in_array($notification, $this->notifications);
    }
}
