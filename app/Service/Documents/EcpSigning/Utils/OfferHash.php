<?php

namespace App\Service\Documents\EcpSigning\Utils;

use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;

class OfferHash
{
    /**
     * @param HashTypeEnum $type
     */
    public function __construct(
        private HashTypeEnum $type
    )
    {
    }

    /**
     * @return HashTypeEnum
     */
    public function getType(): HashTypeEnum
    {
        return $this->type;
    }

    /**
     * @param string $value
     *
     * @return string
     */
    public function decode(string $value): string
    {
        if ($this->type->equals(HashTypeEnum::HASH_BASE_64())) {
            return base64_decode($value);
        }
        return $value;
    }
}
