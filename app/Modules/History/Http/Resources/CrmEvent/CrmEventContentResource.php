<?php

namespace App\Modules\History\Http\Resources\CrmEvent;

use App\Enums\Document\DocumentPackageEnum;
use App\Models\Organization;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealIssuedChannel;
use App\Modules\Crm\Enums\DealProductPurpose;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmState;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CrmEventContentResource extends JsonResource
{
    public function __construct(
        private readonly array $content,
    )
    {
        parent::__construct($content);
    }

    public function toArray(Request $request): array
    {
        $response = [];
        foreach ($this->content as $field => $value) {
            $item = [
                'field' => $field,
                'title' => __('crm::fields.' . $field),
                'before' => $value[0],
                'after' => $value[1],
            ];
            if ($field === 'state_id') {
                $item = $this->stateIdChange($item);
            }
            if ($field === 'state') {
                $item = $this->stateIdChangeByName($item);
            }
            if ($field === 'organization_id') {
                $item = $this->organizationIdChange($item);
            }
            if ($field === 'not_targeted') {
                $item = $this->notTargetedChange($item);
            }
            if ($field === 'is_returned') {
                $item = $this->isReturnedChange($item);
            }
            if ($field === 'client_type') {
                $item = $this->clientTypeChange($item);
            }
            if ($field === 'product_type') {
                $item = $this->productTypeChange($item);
            }
            if ($field === 'product_purpose') {
                $item = $this->productPurposeChange($item);
            }
            if ($field === 'source_type') {
                $item = $this->sourceTypeChange($item);
            }
            if ($field === 'source_channel') {
                $item = $this->sourceChannelChange($item);
            }
            if ($field === 'issued_channel') {
                $item = $this->issuedChannelChange($item);
            }
            if ($field === 'accounting_package') {
                $item = $this->accountingPackageChange($item);
            }
            $response[$field] = $item;
        }
        return $response;
    }

    private function stateIdChange(array $item): array
    {
        $item['before'] = $item['before'] ? CrmState::find($item['before']) : null;
        $item['after'] = $item['after'] ? CrmState::find($item['after']) : null;
        return $item;
    }

    private function stateIdChangeByName(array $item): array
    {
        $item['before'] = $item['before'] ? CrmState::findByName($item['before']) : null;
        $item['after'] = $item['after'] ? CrmState::findByName($item['after']) : null;
        return $item;
    }

    private function organizationIdChange(array $item): array
    {
        $item['before'] = $item['before'] ? Organization::find($item['before'])->title : null;
        $item['after'] = $item['after'] ? Organization::find($item['after'])->title : null;
        return $item;
    }

    private function notTargetedChange(array $item): array
    {
        $item['before'] = $item['before'] === true ? 'Да' : 'Нет';
        $item['after'] = $item['after'] === true ? 'Да' : 'Нет';
        return $item;
    }

    private function isReturnedChange(array $item): array
    {
        $item['before'] = $item['before'] === true ? 'Да' : 'Нет';
        $item['after'] = $item['after'] === true ? 'Да' : 'Нет';
        return $item;
    }

    private function issuedChannelChange(array $item): array
    {
        $item['before'] = $item['before'] ? DealIssuedChannel::from($item['before'])->getTitle() : null;
        $item['after'] = $item['after'] ? DealIssuedChannel::from($item['after'])->getTitle() : null;
        return $item;
    }

    private function clientTypeChange(array $item): array
    {
        $item['before'] = $item['before'] ? DealClientType::from($item['before'])->getTitle() : null;
        $item['after'] = $item['after'] ? DealClientType::from($item['after'])->getTitle() : null;
        return $item;
    }

    private function productTypeChange(array $item): array
    {
        $item['before'] = $item['before'] ? DealProductType::from($item['before'])->getTitle() : null;
        $item['after'] = $item['after'] ? DealProductType::from($item['after'])->getTitle() : null;
        return $item;
    }

    private function productPurposeChange(array $item): array
    {
        $item['before'] = $item['before'] ? DealProductPurpose::from($item['before'])->getTitle() : null;
        $item['after'] = $item['after'] ? DealProductPurpose::from($item['after'])->getTitle() : null;
        return $item;
    }

    private function sourceTypeChange(array $item): array
    {
        $item['before'] = $item['before'] ? DealSourceType::from($item['before'])->getTitle() : null;
        $item['after'] = $item['after'] ? DealSourceType::from($item['after'])->getTitle() : null;
        return $item;
    }

    private function sourceChannelChange(array $item): array
    {
        $item['before'] = $item['before'] ? DealSourceChannel::from($item['before'])->getTitle() : null;
        $item['after'] = $item['after'] ? DealSourceChannel::from($item['after'])->getTitle() : null;
        return $item;
    }

    private function accountingPackageChange(array $item): array
    {
        $item['before'] = $item['before'] ? DocumentPackageEnum::from($item['before'])->getTitle() : null;
        $item['after'] = $item['after'] ? DocumentPackageEnum::from($item['after'])->getTitle() : null;
        return $item;
    }
}
