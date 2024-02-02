<?php

namespace App\Models;

use App\Enums\AgentActivityEnum;
use App\Models\Bids\Bid;
use App\Models\Entity\Entity;
use App\Models\Traits\EventLogsTrait;
use Carbon\Carbon;
use App\Enums\BidTagsEnum;
use App\Enums\AgentStatusEnum;
use App\Enums\AgentPriorityStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Collection;
use Ramsey\Uuid\Uuid;

/**
 * Агент
 *
 * @property string                          $id                                            ID агента
 * @property integer                         $user_id                                       Пользователь
 * @property integer                         $manager_id                                    ID куратора
 * @property integer|AgentStatusEnum         $status                                        Статус активности агента
 * @property integer|AgentActivityEnum       $activity                                      Признак активности агента
 * @property integer|AgentPriorityStatusEnum $priority_status                               Статус агента
 * @property string                          $account_number                                Расчётный счёт
 * @property string                          $bank_account_number                           Корреспондентский счёт
 * @property string                          $bank_bik                                      БИК банка
 * @property string                          $bank_name                                     Наименование банка
 * @property string                          $based_on                                      Документ, на основании которого действует руководитель
 * @property string                          $fio                                           ФИО руководителя
 * @property string                          $last_name                                     Фамилия руководителя
 * @property string                          $first_name                                    Имя руководителя
 * @property string                          $middle_name                                   Отчество руководителя
 * @property string                          $position                                      Должность руководителя
 * @property string                          $ogrn_file                                     Скан свидетельства ОРГН
 * @property string                          $passport_file                                 Копия паспорта индивидуального предпринимателя
 * @property string                          $inn_file                                      Скан свидетельства ИНН
 * @property array                           $sig_agent_certificate_info                    Информация о сертификате агента
 * @property array                           $sig_agent_confirmed_files                     Какие файлы подписаны агентом, и когда
 * @property string                          $statement_file                                Заявление
 * @property string                          $statement_m_file                              Заявление
 * @property string                          $statement_yofin_file                          Заявление
 * @property string                          $taxation_system                               Система налогообложения
 * @property string                          $agent_authorized_person                       ФИО подписанта по доверенности
 * @property string                          $agent_authorized_position                     Должность подписанта по доверенности
 * @property string                          $agent_authorized_based_on                     Документ, на основании которого действует подписант
 * @property integer                         $personal_domain_id                            Связь с таблицей personal_domains
 * @property string                          $referral_hash                                 Хеш для реферальной ссылки агента
 * @property string                          $banks                                         Банки, с которыми работает Агент
 * @property string                          $products                                      Продукты, с которыми работаете
 * @property string                          $site                                          Средний объем выдач в месяц
 * @property string                          $month_sum                                     Адрес сайта, соцсети
 * @property array|string                    $tags                                          Признаки агента
 * @property array                           $additional_curators                           Признаки агента
 * @property integer                         $comment                                       Комментарий агента
 * @property string                          $registration_date                             Дата регистрации/начала работы в данной сфере
 * @property bool                            $check_ecp_when_act_signing                    Проверять ЭЦП при подписании актов
 *
 * @property-read \App\Models\User           $user
 * @property-read \App\Models\Entity\Entity  $entity
 * @property-read null|\App\Models\User      $manager
 * @property-read bool                       $registeredThisMonth
 * @property-read Collection<Bid>            $bids                                          Заявки агента
 *
 * @method static Builder withReferralHash(string $hash)                     Агенты с указанным реф. хешем
 */
class AgentUser extends Model
{
    use HasFactory, SoftDeletes;
    use HasUuids, ChangeModelTrait, EventLogsTrait;

    /** @var bool */
    public $timestamps = false;

    /** @var array */
    protected $guarded = [];

    /** @var array */
    protected $casts = [
        'signed_info' => 'array',
        'sig_agent_certificate_info' => 'array',
        'sig_agent_confirmed_files' => 'array',
        'tags' => 'array',
    ];

    public array $ignoreAcvity = [
        'updated_at',
    ];

    /**
     * Основная информация агента
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Основная информация агента
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * Куратор
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }


    /**
     * Организация является ИП
     *
     * @return bool
     */
    public function isIP(): bool
    {
        return strlen($this->entity->inn) === 12;
    }


    /**
     * Организация является ЮЛ
     *
     * @return bool
     */
    public function isUL(): bool
    {
        return strlen($this->entity->inn) === 10;
    }

    /**
     * Проверка зарегистрирован ли пользователь в текущем месяце
     *
     * @return bool
     */
    public function registeredThisMonth(): bool
    {
        return Carbon::parse($this->user->created_at)->greaterThan(Carbon::now()->subMonth());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany|\App\Models\Traits\Taggable
     */
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'user_id', 'user_id');
    }

    /**
     * Облагается ли деятельность НДС
     *
     * @return bool
     */
    public function hasNDS(): bool
    {
        return !empty($this->taxation_system) && $this->taxation_system !== 'УСН';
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
