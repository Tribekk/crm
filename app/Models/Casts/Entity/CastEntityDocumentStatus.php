<?php

namespace App\Models\Casts\Entity;

use App\Enums\Entity\EntityDocumentStatusEnum;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class CastEntityDocumentStatus implements CastsAttributes
{

    /**
     * @param Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return EntityDocumentStatusEnum
     */
    public function get($model, string $key, $value, array $attributes): EntityDocumentStatusEnum
    {
        if (EntityDocumentStatusEnum::isValid($value)) {
            return EntityDocumentStatusEnum::from($value);
        }
        return EntityDocumentStatusEnum::CREATED();
    }

    /**
     * @param Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return array|mixed|string
     */
    public function set($model, string $key, $value, array $attributes)
    {
        if ($value instanceof EntityDocumentStatusEnum) {
            return $value->getValue();
        }
        return EntityDocumentStatusEnum::CREATED()->getValue();
    }
}
