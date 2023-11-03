<?php

namespace App\Models\Bids;

use App\Models\Casts\SigningLink\CastParameters;
use ClassTransformer\ClassTransformer;
use App\Models\Casts\SigningLink\CastDestination;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\SigningLinkDestinationEnum;
use Carbon\Carbon;

/**
 * @property int                        $id
 * @property string                     $link          Ссылка на подписание документов
 * @property string|null                $type          Класс в который можно скастить данные в столбце parameters
 * @property mixed                      $parameters    Вспомогательные данные для использования на странице подписания
 * @property int|null                   $duration      Срок жизни ссылки в минутах. Если значение null, то ссылка бессрочная
 * @property SigningLinkDestinationEnum $destination   Куда ведет ссылка на подписание
 * @property string|null                $hash          Хеш, на основе которого формируется ссылка. Обязателен, если destination = yobox
 * @property boolean                    $disabled      Флаг, обозначающий, деактивирована ли ссылка
 * @property Carbon                     $created_at
 * @property Carbon                     $updated_at
 *
 * @property int                        $linkable_id
 * @property string                     $linkable_type
 *
 * @property-read Model                 $linkable
 */
class SigningLink extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'duration' => 'integer',
        'parameters' => CastParameters::class,
        'linkable_id' => 'integer',
        'destination' => CastDestination::class,
    ];

    /**
     * @return MorphTo
     */
    public function linkable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return \Illuminate\Contracts\Support\Arrayable
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function getCastedParameters(): mixed
    {
        if ($this->type === null) {
            return null;
        }
        return ClassTransformer::transform($this->type, $this->parameters);
    }

    /**
     * @return bool
     */
    public function isExpired(): bool
    {
        if ($this->duration === null) {
            return false;
        }

        return $this->created_at->addMinutes($this->duration) < now();
    }

    /**
     * @return bool
     */
    public function isDisabled(): bool
    {
        return $this->disabled === true;
    }

    /**
     * @return \App\Models\SigningLink
     */
    public function disable(): self
    {
        $this->disabled = true;

        return $this;
    }

}
