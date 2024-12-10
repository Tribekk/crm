<?php

namespace App\Models;

use App\Crm\Models\CrmCompany;
use App\Enums\UserTypeEnum;
use App\Models\Entity\EntityUser;
use App\Modules\FileCloud\Models\FileCloudRecord;
use App\Notifications\Events\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
 * @property string                      $id                ID
 * @property string                      $fio               ФИО @deprecated
 * @property string                      $last_name         Фамилия
 * @property string                      $first_name        Имя
 * @property string                      $middle_name       Отчество
 * @property string                      $gender            Пол
 * @property string                      $email             Email
 * @property string|null                 $phone             Номер телефона
 * @property string|null                 $type              Тип пользователя
 * @property string                      $password          Пароль
 * @property string                      $logo              Логотип агента
 * @property bool                        $is_blocked        Пользователь заблокирован
 * @property bool                        $receive_email     Пользователь согласен получать email уведомления
 * @property bool                        $receive_email_sub Пользователь согласен получать email уведомления суб-агентов
 * @property bool                        $agree_stock       Пользователь согласен участвовать в акции
 * @property bool                        $user_for_sign     Пользователь для подписания
 * @property string|null                 $remember_token
 * @property int|null                    $wallet_id
 * @property string|null                 $referrer
 * @property object|array                $notification_settings
 * @property Carbon|null                 $created_at
 * @property Carbon|null                 $updated_at
 * @property Carbon|null                 $email_verified_at
 * @property string|null                 $invited_by_hash   Реферальный хеш по которому регистрировался пользователь
 * @property string                      $birth_date        Дата рождения
 * @property mixed                       $two_factor_type
 * @property mixed                       $two_factor_secret
 * @property mixed                       $two_factor_confirmed_at
 * @property string                      $timezone          Часовой пояс
 * @property string                      $department_id     Отдел
 * @property int                         $amo_crm_id        ИД пользователя в АМО СРМ
 *
 * @property-read AgentUser|null         $agent
 * @property-read EntityUser|null        $entityUser
 * @property-read Collection|ModelNote[] $notes             Заметки
 * @property-read Department             $department        Отдел
 * @property-read Collection<Model>      $cloudRecords
 * @property-read Collection<CrmCompany> $crmCompaniesCloudRecords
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
        'receive_email' => 'boolean',
        'receive_email_sub' => 'boolean',
        'user_for_sign' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'notification_settings' => 'array',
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

    public function cloudRecords(): HasMany
    {
        return $this->hasMany(FileCloudRecord::class);
    }

    public function crmCompaniesCloudRecords(): HasMany
    {
        return $this->cloudRecords()->where('storagable_type', CrmCompany::class);
    }
}
