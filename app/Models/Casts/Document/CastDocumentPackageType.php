<?php

namespace App\Models\Casts\Document;

use App\Enum\Document\DocumentPackageTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CastDocumentPackageType implements CastsAttributes
{

    /**
     * @param Model $model
     * @param string $key
     * @param mixed $value
     * @param array $attributes
     *
     * @return DocumentPackageTypeEnum
     */
    public function get($model, string $key, $value, array $attributes): DocumentPackageTypeEnum
    {
        return DocumentPackageTypeEnum::tryFrom($value) ?? DocumentPackageTypeEnum::QUESTIONNAIRE;
    }

    /**
     * @param Model $model
     * @param string $key
     * @param mixed $value
     * @param array $attributes
     *
     * @return string
     */
    public function set($model, string $key, $value, array $attributes): string
    {
        if (empty($value)) {
            return DocumentPackageTypeEnum::QUESTIONNAIRE->value;
        }
        if ($value instanceof  DocumentPackageTypeEnum::class) {
            return $value->value;
        }
        $value = DocumentPackageTypeEnum::tryFrom($value) ?? DocumentPackageTypeEnum::QUESTIONNAIRE;
        return $value->value;
    }
}
