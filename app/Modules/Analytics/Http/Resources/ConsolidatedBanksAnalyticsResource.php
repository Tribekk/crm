<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Http\Resources;

use App\Crm\Enums\DealAgentPaymentStatus;
use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealIssuedChannel;
use App\Crm\Enums\DealProductType;
use App\Crm\Enums\DealProfileType;
use App\Crm\Enums\DealSourceType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ConsolidatedBanksAnalyticsResource
 *
 * @package App\Modules\Analytics\Http\Resources
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ConsolidatedBanksAnalyticsResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'issuedChannel' => $this->issued_channel ? DealIssuedChannel::from($this->issued_channel)->getTitle() : 'Не указан',
            'rate' => $this->rate,
            'commission' => $this->commission,
        ];
    }
}
