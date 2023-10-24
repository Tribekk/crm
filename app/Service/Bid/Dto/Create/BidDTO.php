<?php

declare(strict_types=1);

namespace App\Service\Bid\DTO\Create;

use Carbon\Carbon;
use App\Enums\ContractTypeEnum;
use ClassTransformer\ClassTransformer;

class BidDTO
{
    public bool $avans = false;
    public ?int $bgType = null;
    public int $contractType;
    public ?string $biddingLaw = null;
    public ?string $purchase = null;
    public ?string $purchaseCode = null;
    public null|string|float $execSum = null;
    public ?string $object = null;
    public ?string $dateOutput = null;
    public ?string $dateFinish = null;
    public ?string $multibidType = null;
    public string $auctionDate;
    public float $totalCost = 0.0;
    public ?string $guaranteeNum = null;
    public ?float $startPrice = null;
    public ?float $finalPrice = null;
    public ?string $leasingObject = null;
    public ?string $leasingPurpose = null;
    /**
     * Является переобеспечением
     *
     * @var null|bool
     */
    public ?bool $isOversupply = null;

    public string $source = '';
    public string $bankSlug = '';
    public bool $is_closed = false;
    public PrincipalDTO $entity;

    public ?CustomerDTO $customer;
    public array $customers;
    public ?int $multiBankGroup = null;
    public ?string $multiBankParentId = null;

    /**
     * Приведение данных к DTO
     *
     * @param array $args
     *
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function transform(array $args)
    {
        $this->avans = $args['avans'] ?? false;
        $this->bgType = $args['bgType'];
        $this->contractType = $args['contractType'];
        $this->biddingLaw = $args['biddingLaw'] ?? null;
        $this->purchase = $args['purchase'] ?? null;
        $this->purchaseCode = $args['purchaseCode'] ?? null;
        $this->object = $args['object'] ?? null;
        $this->dateOutput = Carbon::now()->format('Y-m-d');
        $this->dateFinish = $args['dateFinish'] ?? null;
        $this->startPrice = $args['startPrice'] ?? null;
        $this->finalPrice = $args['finalPrice'] ?? null;
        $this->isOversupply = $args['is_oversupply'] ?? null;

        $this->multibidType = $args['multibidType'] ?? null;
        $this->multiBankGroup = $args['multiBankGroup'] ?? null;
        $this->multiBankParentId = $args['multiBankParentId'] ?? null;

        $this->entity = ClassTransformer::transform(PrincipalDTO::class, $args['entity']);

        $this->execSum = isset($args['execSum']) ? (float)$args['execSum'] : null;
        $this->totalCost = $this->execSum ?? 0.0;

        if (isset($args['customer']) && !empty($args['customer'])) {
            $this->totalCost = (float)($args['customer']['execSum'] ?? $args['execSum']);
            $this->customer = ClassTransformer::transform(CustomerDTO::class, $args['customer']);
        } else {
            if (isset($args['customers']) && !empty($args['customers'])) {
                $this->totalCost = 0;
                foreach ($args['customers'] as $customer) {
                    $this->totalCost += (float)$customer['execSum'];
                    $customer = ClassTransformer::transform(CustomerDTO::class, $customer);
                    $customer->dateOutput = Carbon::now()->format('Y-m-d');
                    $this->customers [] =$customer;
                }
            }
        }

        $this->source = $args['source'] ?? $this->source;
        $this->bankSlug = $args['bankSlug'] ?? $this->bankSlug;
        $this->is_closed = $args['is_closed'] ?? $this->is_closed;
        $this->leasingObject = $args['leasingObject'] ?? $this->leasingObject;
        $this->leasingPurpose = $args['leasingPurpose'] ?? $this->leasingPurpose;
    }
}
