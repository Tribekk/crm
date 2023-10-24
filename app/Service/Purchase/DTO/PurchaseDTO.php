<?php

declare(strict_types=1);

namespace App\Service\Purchase\DTO;

use Carbon\Carbon;
use ClassTransformer\ClassTransformer;

/**
 * Class PurchaseDTO
 *
 * @package App\Service\Purchase\DTO
 */
class PurchaseDTO
{
    /** @var array<\App\Service\Purchase\DTO\CustomerDTO> Массив бенефициаров(заказчиков) */
    public array $customers;
    
    /** @var string $datePublish Дата размещения закупки */
    public string $datePublish;
    
    /** @var string|null Дата проведения аукциона в электронной форме */
    public ?string $auctionDate = null;
    
    /** @var string|null Дата окончания срока подачи заявок на участие в электронном аукционе */
    public ?string $submissionEndDate = null;

    /** @var string|null Предполагаемая дата выдачи */
    public ?string $allegedDateIssue = null;
    
    /** @var null|string $fz ФЗ */
    public ?string $fz;
    
    /** @var null|array<\App\Service\Purchase\DTO\LotDTO> Массив лотов */
    public ?array $lots = null;
    
    /** @var string $object Объект закупки */
    public string $object;
    
    /** @var null|array<\App\Service\Purchase\DTO\ObjectDTO> */
    public ?array $objects = null;
    
    /** @var string Номер закупки */
    public string $purchase;
    
    /** @var null|string Идентификационный код закупки (ИКЗ) */
    public ?string $purchaseCode = null;
    
    /** @var null|bool Является переобеспечением */
    public ?bool $contractConcluded = null;
    
    /**
     * Приведение данных к DTO
     *
     * @param mixed $args
     *
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function transform(mixed $args)
    {
        foreach ($args->customers as $item) {
            $this->customers [] = ClassTransformer::transform(CustomerDTO::class, $item);
        }
        if (isset($args->lots)) {
            foreach ($args->lots as $item) {
                $this->lots [] = ClassTransformer::transform(LotDTO::class, $item);
            }
        }
        if (isset($args->objects)) {
            foreach ($args->objects as $item) {
                $this->objects [] = ClassTransformer::transform(ObjectDTO::class, $item);
            }
        }
        $this->datePublish = Carbon::parse($args->date_publish)->format('Y-m-d');
        $fz = [44 => '44-ФЗ', 223 => '223-ФЗ', 615 => '185-ФЗ', 185 => '185-ФЗ'];
        $this->fz = $fz[$args->fz] ?? null;
        $this->object = $args->object;
        $this->purchase = $args->purchase;
        $this->purchaseCode = $args->purchaseCode ?? null;
        $this->auctionDate = !empty($args->auction_date) ? Carbon::parse($args->auction_date)->format('Y-m-d') : null;
        $this->submissionEndDate = !empty($args->date_end) ? Carbon::parse($args->date_end)->format('Y-m-d') : null;
        $this->contractConcluded = $args->contract_concluded ?? null;
    }
}
