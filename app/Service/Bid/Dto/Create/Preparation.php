<?php

namespace App\Service\Bid\DTO\Create;

use App\Models\Bids\Bid;
use App\Models\Entity;
use Illuminate\Support\Collection;

class Preparation
{
    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return \App\Service\Bid\DTO\Create\BidDTO
     */
    public function fromBid(Bid $bid): BidDTO
    {
        $dto = new BidDTO();

        $dto->avans = $bid->extended->avans ?? false;
        $dto->bgType = $bid->bg_type;
        $dto->contractType = $bid->contract_type;
        $dto->biddingLaw = $bid->bidding_law ?? null;
        $dto->purchase = $bid->extended->purchase ?? null;
        $dto->object = $bid->extended->object ?? null;
        $dto->dateOutput = $bid->date_issue ?? null;
        $dto->dateFinish = $bid->date_finish ?? null;
        $dto->multibidType = $bid->multibid_type ?? null;
        $dto->execSum = $bid->exec_sum;
        $dto->entity = $this->preparePrincipal($bid->principal);

        if ($bid->isMultiBid()) {
            $customers = $this->prepareCustomers($bid);
            $dto->totalCost = $customers->sum('execSum');
        } else {
            $dto->customer = $this->prepareCustomer($bid->customer);
            $dto->totalCost = $bid->exec_sum;
        }

        $dto->source = $bid->source;
        $dto->bankSlug = $bid->bank_slug;
        $dto->is_closed = $bid->extended->is_closed;
        $dto->leasingObject = $bid->extended->leasing_object;
        $dto->leasingPurpose = $bid->extended->leasing_purpose;
        $dto->multiBankGroup = $bid->multibank_group;

        return $dto;
    }

    /**
     * @param \App\Models\Entity $principal
     *
     * @return \App\Service\Bid\DTO\Create\PrincipalDTO
     */
    private function preparePrincipal(Entity $principal): PrincipalDTO
    {
        $dto = new PrincipalDTO();

        $dto->inn = $principal->inn;
        $dto->kpp = $principal->kpp;
        $dto->ogrn = $principal->ogrn;
        $dto->fullName = $principal->full_name;
        $dto->shortName = $principal->short_name;
        $dto->regionCode = $principal->region_code;

        return $dto;
    }

    /**
     * @param null|\App\Models\Entity $customer
     *
     * @return ?CustomerDTO
     */
    private function prepareCustomer(?Entity $customer = null): ?CustomerDTO
    {
        if ($customer === null) {
            return null;
        }

        $dto = new CustomerDTO();

        $dto->inn = $customer->inn;
        $dto->address = $customer->address ?? $customer->legal_address->str;
        $dto->fullName = $customer->full_name;
        $dto->kpp = $customer->kpp;
        $dto->ogrn = $customer->ogrn;
        $dto->regionCode = $customer->region_code;

        return $dto;
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return \Illuminate\Support\Collection
     */
    private function prepareCustomers(Bid $bid): Collection
    {
        $result = new Collection();

        /** @var Bid $bid */
        foreach ($bid->attachedBids as $bid) {
            $customer = $this->prepareCustomer($bid->customer);
            $customer->dateOutput = $bid->date_issue;
            $customer->dateFinish = $bid->date_finish;
            $customer->execSum = $bid->exec_sum;
            $result->push($customer);
        }

        return $result;
    }
}
