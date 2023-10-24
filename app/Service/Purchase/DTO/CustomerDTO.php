<?php

declare(strict_types=1);

namespace App\Service\Purchase\DTO;

use App\Helpers\Helper;

/**
 * Class CustomerDTO
 *
 * @package App\Service\Purchase\DTO
 */
class CustomerDTO
{
    /** @var string $address Адрес заказчика */
    public string $address;
    
    /** @var string $fullName Полное наименование организации */
    public string $fullName;
    
    /** @var string $inn Идентификационный номер налогоплательщика (ИНН) */
    public string $inn;
    
    /** @var string $kpp Код причины постановки на учёт (КПП) */
    public string $kpp;
    
    /** @var string $ogrn Основной государственный регистрационный номер (ОГРН) */
    public string $ogrn;
    
    /** @var float $execSum Требуемая сумма */
    public float $execSum;
    
    /** @var float $partSum Требуемая сумма для тендерной */
    public float $partSum;

    /** @var null|float $finalPrice Предложенная цена контракта */
    public ?float $finalPrice;
    
    /** @var null|float $startPrice Начальная (максимальная) цена контракта */
    public ?float $startPrice;
    
    /** @var null|int Код региона заказчика */
    public ?int $regionCode;
    
    /**
     * Преобразование данных к нужному DTO
     *
     * @param mixed $args
     */
    public function transform(mixed $args)
    {
        $this->address = $args->customer_address;
        $this->fullName = $args->customer_full_name;
        $this->inn = $args->customer_inn;
        $this->kpp = $args->customer_kpp;
        $this->ogrn = $args->customer_ogrn;
        $this->finalPrice = isset($args->final_price) ? Helper::toFloat($args->final_price) : 0;
        $this->startPrice = isset($args->start_price) ? Helper::toFloat($args->start_price) : 0;
        $this->partSum = isset($args->partSum) ? Helper::toFloat($args->partSum) : 0.0;
        $this->execSum = isset($args->execSum) ? Helper::toFloat($args->execSum) : 0.0;
        $this->regionCode = isset($args->customer_rf_subject) ? (int) $args->customer_rf_subject : null;
    }
}
