<?php

namespace App\Models\Casts\Document;

use App\Models\DTO\LogicalRuleDTO;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class CastDocumentConditions implements CastsAttributes
{

    /**
     * @param Model  $model
     * @param string $key
     * @param mixed  $value
     * @param array  $attributes
     *
     * @return Collection<LogicalRuleDTO>
     */
    public function get($model, string $key, $value, array $attributes): Collection
    {
        if (empty($value)) {
            return collect();
        }
        return collect(json_decode($value))->map(function ($item) {
            return LogicalRuleDTO::transform($item);
        });
    }

    /**
     * @param Model  $model
     * @param string $key
     * @param mixed  $value
     * @param array  $attributes
     *
     * @return null|string
     */
    public function set($model, string $key, $value, array $attributes): ?string
    {
        if (empty($value) || collect($value)->isEmpty()) {
            return null;
        }
        return json_encode($value);
    }
}
