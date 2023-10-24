<?php

declare(strict_types=1);

namespace App\Source\Tagim;

use Illuminate\Support\Str;

/**
 * Class TagimHelper
 *
 * @package App\SourceFactory\Tagim
 */
class TagimHelper
{
    /**
     * Относится ли заявка к ФКР
     * @param string $numberPurchase
     *
     * @return bool
     */
    public static function isFKR(string $numberPurchase): bool
    {
        return stripos($numberPurchase, 'fkr') !== false;
    }
    
    /**
     * Получение номера закупки
     *
     * Вслучае если передан URL гос. закупок, получаем из него номер
     *
     * @param string $string
     *
     * @return null|string
     */
    public static function sanitizePurchaseNumber(string $string): ?string
    {
        // Если есть параметр regNumber, вернем его значение
        if (strpos($string, 'regNumber=') != 0) return Str::between($string, 'regNumber=', '&');
        
        // Иначе если есть - вернем номер из 8 и более символов
        $matches = [];
        preg_match('/\d{8,}/', $string, $matches);
        if (count($matches) > 0) return $matches[0];
        
        return null;
    }
}
