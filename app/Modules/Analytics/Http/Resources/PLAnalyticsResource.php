<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Http\Resources;

use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealIssuedChannel;
use App\Crm\Enums\DealProductType;
use App\Crm\Enums\DealProfileType;
use App\Crm\Enums\DealSourceType;
use App\Enums\BankEnum;
use App\Enums\PortalEnum;
use App\Helpers\Helper;
use App\Http\Resources\Entity\LicenseResource;
use App\Http\Resources\Entity\PersonFullResource;
use App\Http\Resources\Entity\Shareholder\Raw\ShareholderResource;
use App\Models\Entity\FinancialData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class PLAnalyticsResource
 *
 * @package App\Modules\Analytics\Http\Resources
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class PLAnalyticsResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'period' => $this->period,
            'full_name' => $this->full_name,
            'inn' => $this->inn,
            'product_type' => $this->product_type ? DealProductType::from($this->product_type)->getTitle() : '-',
            'paid_for' => $this->paid_for,
            'issued_type' => $this->getIssued($this),
            'profile_type' => $this->profile_type ? DealProfileType::from($this->profile_type)->getTitle() : '-',
            'sum' => $this->sum,
            'rate' => $this->rate,
            'commission' => $this->commission,
            'source_type' => $this->source_type ? DealSourceType::from($this->source_type)->getTitle() : '-',
            'agent_fio' => $this->agent_fio,
            'client_type' => $this->client_type ? DealClientType::from($this->client_type)->getTitle() : '-',
            'manager_commission' => $this->manager_commission,
            'paid_state' => $this->paid_state,
            'income' => $this->income,
            'manager_fio' => $this->manager_fio,
            'manager_income' => $this->manager_income,
            'leader_fio' => $this->leader_fio,
            'leader_income' => $this->leader_income,
            'company_income' => $this->company_income,
        ];
    }

    /**
     * @param $item
     *
     * @return string
     */
    private function getIssued($item): string
    {
        return match ($item->issued_channel) {
            DealIssuedChannel::AGENT->value => DealIssuedChannel::AGENT->getTitle(),
            DealIssuedChannel::BANK->value => ($item->issued_bank ? BankEnum::from($item->issued_bank)->title() : '-'),
            DealIssuedChannel::PORTAL->value => ($item->issued_portal ? PortalEnum::from($item->issued_portal)->title() : '-'),
            default => '-',
        };
    }

}
