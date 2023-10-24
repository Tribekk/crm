<?php

declare(strict_types=1);

namespace App\Service\Purchase\DTO;

/**
 * Class ObjectDTO
 *
 * Информация об объекте закупки
 *
 * @package App\Service\Purchase\DTO
 */
class ObjectDTO
{
    /** @var null|string $name Наименование товара, работы, услуги по КТРУ */
    public ?string $name;
    
    /** @var null|string $okpd2 Код позиции */
    public ?string $okpd2;
    
    /** @var null|float $price Цена за ед., ₽ */
    public ?float $price;
    
    /** @var null|float $sum Стоимость, ₽ */
    public ?float $sum;
    
    /** @var null|int $purchaseLot */
    public ?int $purchaseLot;
    
    /** @var null|float $quantity Количество */
    public ?float $quantity;
    
    /**
     * @param object|array $args
     *
     * @return \App\Service\Purchase\DTO\ObjectDTO
     */
    public function transform($args)
    {
        $this->name = $args->name ?? null;
        $this->okpd2 = $args->okpd2;
        $this->price = (float)$args->price;
        $this->sum = (float)$args->sum;
        $this->purchaseLot = $args->purchase_lot;
    }
}
