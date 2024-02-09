<?php

namespace App\Models\Bids;

use App\Models\Casts\Bid\CastMisc;
use App\Models\Casts\Bid\CastProcessingStatus;
use App\Models\Casts\Bid\CastSettings;
use App\Models\Casts\Bid\CastUrgencyLevel;
use App\Models\Casts\CastJsonArray;
use App\Models\Entity\Entity;
use App\Models\ModelNote;
use App\Models\User;
use App\Models\Traits\Taggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Collection;
use App\Models\Traits\Documentable;
use Illuminate\Notifications\Notification;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\JSONStructures\Bid\Misc;
use App\Enums\UrgencyLevelEnum;
use App\Models\JSONStructures\Bid\Settings;
use App\Enums\BidProcessingStatusEnum;
use Ramsey\Uuid\Uuid;

/**
 * Class Bid
 *
 * @property string                              $id
 * @property string                              $external_id                 Внешний номер заявки в банке
 * @property int                                 $number
 * @property string                              $number_request              Строковый номер заявки в банке
 * @property int                                 $user_id
 * @property int                                 $manager_id
 * @property int                                 $curator_id
 * @property int                                 $principal_id
 * @property int                                 $customer_id
 * @property float                               $exec_sum
 * @property bool                                $auto_offer                  По заявке имеется автоматическое предложение
 * @property int                                 $status                      Статус заявки
 * @property string                              $bidding_law                 Номер ФЗ
 * @property string                              $process
 * @property int                                 $bg_type                     Тип БГ
 * @property int                                 $contract_type               Тип продукта
 * @property int                                 $bg_days                     Срок на который запрашивается заявка
 * @property int                                 $group_id                    Номер группы (для групповых заявок)
 * @property string                              $group_type                  Тип групповой заявки
 * @property string                              $source                      Хост банка, в котором находится заявка
 * @property string                              $bank_slug                   Ключ банка, в котором находится заявка
 * @property string                              $date_issue                  Дата выдачи
 * @property string                              $date_finish                 Дата окончания
 * @property bool                                $is_corporate                Признак корпоративной заявки
 * @property string                              $created_at                  Дата создания заявки
 * @property string                              $updated_at                  Дата изменения заявки
 * @property null|string                         $active_at                   Временная метка последней активности по заявке. Обновляется при смене
 *     статуса, либо вручную куратором
 * @property array                               $tags                        Теги
 * @property Commission                          $commission                  Комиссия
 * @property bool                                $is_accepted                 Принято ли предложение клиентом (данные приходят с платформы банка) TODO: для банков
 *     не имеющих своей платформы yorobot, нужно реализовать заполнение
 * @property bool                                $is_synced_with_bank         Данные заявки были синхронизированы с банком (т.е. пришли из банка после
 *     скоринга и были сохранены на yobox)
 * @property null|int                            $inherited_from_bid          Номер заявки, от которой произвелось наследование данных
 * @property bool                                $urgency                     Срочная заявка @deprecated
 * @property UrgencyLevelEnum                    $urgency_level               Уровень срочности заявки
 * @property string                              $reasons_refusal             Причина отказа
 * @property Misc                                $misc                        Различные данные по заявке
 * @property Settings                            $settings                    Персональные настройки по заявке
 * @property int|null                            $multi_bank_parent_id        ID мастер-заявки для заявок мультибанк заявок
 * @property BidProcessingStatusEnum             $processing_status           Статус обработки заявки до момента передачи в банк
 * @property array                               $selected_banks              Банки, которые были выбраны для подачи. Требуется по большей части для
 *     мультибанковских мастер-заявок
 * @property SigningLink|null                    $lastSigningLink             Самая свежая ссылка на подписания по заявке
 * @property bool                                $is_multi_bank_master_bid    Является ли заявка мультибанк мастер заявкой
 * @property bool                                $is_detached_from_multi_bank Была ли заявка отделена от мультибанк мастер заявки (заявки отделяются
 *     для индивидуальной подачи, при получении ошибки скоринга, при ошибке валидации от банка или после направления в
 *     банк)
 *
 * @property-read User                           $user                        Пользователь подавший заявку
 * @property-read User                           $manager                     Менеджер, взявший заявку на рассмотрение
 * @property-read Entity                         $principal                   Принципал по заявке
 * @property-read null|Entity                    $customer                    Заказчик
 * @property-read BidMeta                        $meta                        Мета данные заявки
 * @property-read ?BidCustomer                   $bidCustomer                 Данные относящиеся к сущности заказчика
 * @property-read ExtendedBid                    $extended                    Расширенная информация по заявке
 * @property-read null|Bid                       $linkedBid                   Привязанная заявка в рамках мультипродукта
 * @property-read EloquentCollection             $documents                   Все документы по заявке
 * @property-read Collection<ModelNote>          $notes                       Статусы разделов заявки
 * @property-read Delivery                       $delivery                    Данные по доставке
 * @property-read Collection<BidLog>             $logs
 * @property-read Collection<BidMessage>         $chatMessages                Сообщения чата
 *
 * @property-read PostScoringResult              $postScoringResult           Результаты пост скоринга
 * @property-read Collection<SigningLink>        $signingLinks                Ссылки для подписания заявки
 * @property-read Collection<AnketaSectionState> $sectionStates               Статусы разделов заявки
 * @property-read null|AnketaFieldsCache         $anketaFieldsCache           Закешированные поля анкеты
 * @property-read Collection<Bid>                $multiBankChildBids          Дочерние заявки для текущей мастер-заявки
 *
 * @package App\Models
 */
class Bid extends Model
{
    use HasUuids, HasFactory, ChangeModelTrait, SoftDeletes, Documentable, Taggable;

    protected $casts = [
        'external_id' => 'string',
        'bg_days' => 'integer',
        'bg_type' => 'integer',
        'contract_type' => 'integer',
        'group_id' => 'integer',
        'auto_offer' => 'bool',
        'exec_sum' => 'float',
        'tags' => CastJsonArray::class,
        'misc' => CastMisc::class,
        'urgency_level' => CastUrgencyLevel::class,
        'settings' => CastSettings::class,
        'processing_status' => CastProcessingStatus::class,
        'selected_banks' => 'array',
    ];

    protected $guarded = ['id'];

    public array $ignoreAcvity = [
        'updated_at',
    ];

    /**
     * Поиск заявки по номеру
     *
     * @param string $number
     *
     * @return Builder|Model
     */
    public static function findByNumber(string $number): Builder|Model
    {
        return self::query()->firstWhere('number_request', '=', $number);
    }

    /**
     * Расширенная информация о заявке
     *
     * @return HasOne|ExtendedBid
     */
    public function extended()
    {
        return $this->hasOne(ExtendedBid::class);
    }

    /**
     * Информация о комиссии заявки
     *
     * @return HasOne
     */
    public function commission()
    {
        return $this->hasOne(Commission::class);
    }

    /**
     * @return BelongsTo|Entity
     */
    public function principal()
    {
        return $this->belongsTo(Entity::class, 'principal_id');
    }

    /**
     * @return BelongsTo|Entity
     */
    public function customer()
    {
        return $this->belongsTo(Entity::class, 'customer_id');
    }

    /**
     * @return HasOne
     */
    public function bidCustomer(): HasOne
    {
        return $this->hasOne(BidCustomer::class);
    }

    /**
     * Пользователь, подавший заявку
     *
     * @return BelongsTo|User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Менеджер, взявший заявку на рассмотрение
     *
     * @return BelongsTo|User
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function sectionStates(): MorphMany
    {
        return $this->morphMany(AnketaSectionState::class, 'sectionable');
    }

    /**
     * @return HasOne
     */
    public function anketaFieldsCache(): HasOne
    {
        return $this->hasOne(AnketaFieldsCache::class);
    }

    /**
     * Является ли заявка групповой
     *
     * @return bool
     */
    public function isMultiBid(): bool
    {
        return $this->group_id !== null;
    }

    /**
     * Список заявок в группе (если несколько лотов, или несколько заказчиков)
     *
     * @return Collection<Bid>
     */
    public function getRelatedBids(): Collection
    {
        return self::query()->where('group_id', '=', $this->group_id)->get()->sort();
    }

    /**
     * Добавить в избранное
     *
     * @return bool
     */
    public function turnFavorite(): bool
    {
        $exists = DB::table('favorite_bids')
            ->where('bid_id', '=', $this->id)
            ->where('user_id', '=', Auth::id())
            ->exists();

        if ($exists) {
            DB::table('favorite_bids')
                ->where('bid_id', '=', $this->id)
                ->where('user_id', '=', Auth::id())
                ->delete();
            return true;
        }
        return DB::table('favorite_bids')->insert(['bid_id' => $this->id, 'user_id' => Auth::id()]);
    }

    /**
     * Избранная заявка у пользователя
     *
     * @param int $userId
     *
     * @return bool
     */
    public function isFavorite(int $userId): bool
    {
        return DB::table('favorite_bids')
            ->where('bid_id', '=', $this->id)
            ->where('user_id', '=', $userId)
            ->exists();
    }

    /**
     * @return HasOne
     */
    public function meta(): HasOne
    {
        return $this->hasOne(BidMeta::class, 'bid_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function notes(): MorphMany
    {
        return $this->morphMany(ModelNote::class, 'subjectable', 'subject_type', 'subject_id');
    }

    /**
     * @return HasOne
     */
    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    /**
     * @return HasMany
     */
    public function logs(): HasMany
    {
        return $this->hasMany(BidLog::class, 'bid_id');
    }

    /**
     * Изменить статус
     *
     * @param int $status
     *
     * @return void
     */
    public function updateStatus(int $status): void
    {
        $this->status = $status;
        $this->save();
    }

    /**
     * @param Notification $instance
     *
     * @return void
     */
    public function notify(Notification $instance): void
    {
        $this->user->notify($instance);
        if ($this->manager) {
            $this->manager->notify($instance);
            return;
        }
        if ($this->user->agent && $this->user->agent->manager) {
            $this->user->agent->manager->notify($instance);
        }
    }

    /**
     * @return HasMany
     */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(BidMessage::class);
    }

    /**
     * @return MorphMany
     */
    public function signingLinks(): MorphMany
    {
        return $this->morphMany(SigningLink::class, 'linkable');
    }

    /**
     * @return MorphOne
     */
    public function lastSigningLink(): MorphOne
    {
        return $this->morphOne(SigningLink::class, 'linkable')->orderByDesc('id');
    }

    /**
     * @return HasMany
     */
    public function multiBankChildBids(): HasMany
    {
        return $this->hasMany(Bid::class, 'multi_bank_parent_id');
    }

    public function attachedMultiBankBids(): HasMany
    {
        return $this->hasMany(Bid::class, 'multi_bank_parent_id', 'multi_bank_parent_id');
    }


    /**
     * @return HasOne
     */
    public function postScoringResult(): HasOne
    {
        return $this->hasOne(PostScoringResult::class);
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
