<?php

declare(strict_types=1);

namespace App\Models\Acts;

use Ramsey\Uuid\Uuid;
use App\Models\Traits\Taggable;
use App\Enums\AgentActStatusEnum;
use App\Models\Casts\CastJsonArray;
use App\Enums\BankAgreementTargetEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\AgentAct
 *
 * @property int                             $id                    ID акта
 * @property int                             $agent_id              ID агента
 * @property float                           $count                 Кол-во БГ
 * @property float                           $sum                   Сумма БГ
 * @property float                           $commission            Сумма КВ
 * @property boolean                         $is_paid               Было оплачено
 * @property string                          $path                  Путь к акту
 * @property string|null                     $sig_path              Путь к подписанному акту
 * @property int                             $sig_flag              Статус подписания акта
 * @property object|array|null               $certificates          Сертификаты
 * @property object|null                     $paid_at               Дата установки флага is_paid.
 * @property array                           $confirmed             Валидность подписей
 * @property boolean                         $hidden_for_agent      Не отображать акт для агента
 * @property \Illuminate\Support\Carbon      $date                  Дата акта
 * @property array                           $tags                  Тэги
 * @property BankAgreementTargetEnum         $agreement_target      Юр. лицо, с которым банк-партнер заключил договор
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \App\Models\AgentUser      $agent                 Агент, по которому генерировался акт
 *
 * @mixin \Eloquent
 */
class Act extends Model
{
    use HasUuids, ChangeModelTrait, HasFactory, Taggable;

    protected $casts = [
        'certificates' => 'object',
        'confirmed' => 'array',
        'tags' => CastJsonArray::class,
        'agreement_target' => CastBankAgreementTarget::class,
    ];

    protected $dates = ['date'];
    protected $guarded = ['id'];

    public array $ignoreAcvity = [
        'updated_at',
    ];

    /**
     * Агент
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo|AgentUser
     */
    public function agent()
    {
        return $this->belongsTo(AgentUser::class, 'agent_id');
    }

    /**
     * Акт никем не подписан
     *
     * @return bool
     */
    public function notSigned(): bool
    {
        return AgentActStatusEnum::from($this->sig_flag)
            ->equals(AgentActStatusEnum::STATUS_NOT_SIGNED());
    }

    /**
     * @return null|string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getContent(): ?string
    {
        $disk = Storage::disk('local');
        if ($disk->exists($this->path)) {
            return $disk->get($this->path) ? : null;
        }
        return null;
    }

    /**
     * @return null|string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getSigContent(): ?string
    {
        $disk = Storage::disk('local');
        if ($disk->exists($this->sig_path)) {
            return $disk->get($this->sig_path) ? : null;
        }
        return null;
    }

    /**
     * @return bool
     */
    public function sigFileExists(): bool
    {
        if (empty($this->sig_path)) {
            return false;
        }
        return Storage::disk('local')->exists($this->sig_path);
    }

    /**
     * @return bool
     */
    public function fileExists(): bool
    {
        if (empty($this->path)) {
            return false;
        }
        return Storage::disk('local')->exists($this->path);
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
