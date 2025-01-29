<?php

namespace App\Models\Casts\Document;

use App\Enums\Document\DocumentPackageTypeEnum;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class CastDocumentPackageType implements CastsAttributes
{

    /**
     * @param Model  $model
     * @param string $key
     * @param mixed  $value
     * @param array  $attributes
     *
     * @return DocumentPackageTypeEnum
     */
    public function get($model, string $key, $value, array $attributes): DocumentPackageTypeEnum
    {
        return DocumentPackageTypeEnum::tryFrom($value) ?? DocumentPackageTypeEnum::QUESTIONNAIRE;
    }

    /**
     * @param Model  $model
     * @param string $key
     * @param mixed  $value
     * @param array  $attributes
     *
     * @return string
     */
    public function set($model, string $key, $value, array $attributes): string
    {
        if (empty($value)) {
            return DocumentPackageTypeEnum::QUESTIONNAIRE->value;
        }
        if ($value instanceof DocumentPackageTypeEnum) {
            return $value->value;
        }
        $value = DocumentPackageTypeEnum::tryFrom($value) ?? DocumentPackageTypeEnum::QUESTIONNAIRE;
        return $value->value;
    }
}
