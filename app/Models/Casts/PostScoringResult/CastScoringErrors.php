<?php

namespace App\Models\Casts\PostScoringResult;

use App\Models\Casts\CastJsonArray;

class CastScoringErrors extends CastJsonArray
{
    /**
     * @param $model
     * @param $key
     * @param $value
     * @param $attributes
     *
     * @return array|mixed
     */
    public function get($model, $key, $value, $attributes)
    {
        return array_values(parent::get($model, $key, $value, $attributes));
    }
}
