<?php

declare(strict_types=1);

namespace App\Service\Purchase;

use App\Source\Tagim\TagimHelper;
use App\Source\Tagim\TagimSource;
use App\Source\Kontur\KonturSource;
use Illuminate\Support\Facades\Log;
use ClassTransformer\ClassTransformer;
use App\Service\Purchase\DTO\PurchaseDTO;

/**
 * Class PurchaseService
 *
 * @package App\Service\Purchase
 */
class PurchaseService
{
    /**
     * Получение информации по закупке
     *
     * @param string $purchaseNumber
     *
     * @return null|\App\Service\Purchase\DTO\PurchaseDTO
     */
    public function getPurchase(string $purchaseNumber): ?PurchaseDTO
    {
        if (TagimHelper::isFKR($purchaseNumber)) {
            return null;
        }
        $number = TagimHelper::sanitizePurchaseNumber($purchaseNumber);
        if ($number === null) {
            return null;
        }
        try {
            $tagimData = TagimSource::getPurchaseData($number);
            if (isset($tagimData->error) || $tagimData === null) {
                return null;
            }
            
            return ClassTransformer::transform(PurchaseDTO::class, $tagimData);
        } catch (\Throwable $exception) {
            Log::error('Получение информации по закупке', [$exception]);
            return null;
        }
    }
}
