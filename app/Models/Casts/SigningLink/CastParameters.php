<?php

namespace App\Models\Casts\SigningLink;

use App\Enums\ClientPageEnum;
use App\Service\Bid\SigningLink\Bid\DTO\ChangesSigningDTO;
use App\Service\Bid\SigningLink\Bid\DTO\ChatSigningDTO;
use App\Service\Bid\SigningLink\Bid\DTO\OfferSigningDTO;
use App\Service\Bid\SigningLink\Bid\DTO\QuestionnaireSigningDTO;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Support\Arrayable;

class CastParameters implements CastsAttributes
{

    /**
     * @param        $model
     * @param string $key
     * @param        $value
     * @param array  $attributes
     *
     * @return mixed
     * @throws ClassNotFoundException
     */
    public function get($model, string $key, $value, array $attributes): mixed
    {
        $array = json_decode($value, true);

        $type = $attributes['type'];
        if ($type === null) {
            return [];
        }

        if (empty($value)) {
            return [];
        }

        return match ($type) {
            ClientPageEnum::QUESTIONNAIRE_PAGE => Hydrator::init()->create(QuestionnaireSigningDTO::class, $array),
            ClientPageEnum::OFFER_PAGE => Hydrator::init()->create(OfferSigningDTO::class, $array),
            ClientPageEnum::DISCUSSION_PAGE => Hydrator::init()->create(ChatSigningDTO::class, $array),
            ClientPageEnum::CHANGES_PAGE => Hydrator::init()->create(ChangesSigningDTO::class, $array),
            default => $array,
        };

    }

    /**
     * @param        $model
     * @param string $key
     * @param        $value
     * @param array  $attributes
     *
     * @return array|mixed
     */
    public function set($model, string $key, $value, array $attributes): mixed
    {
        if (is_a($value, Arrayable::class)) {
            return json_encode($value->toArray(), JSON_UNESCAPED_UNICODE);
        }

        return json_encode((array)$value, JSON_UNESCAPED_UNICODE);
    }

}
