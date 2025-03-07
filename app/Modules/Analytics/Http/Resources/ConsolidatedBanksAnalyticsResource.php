<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Http\Resources;

use App\Modules\Crm\Enums\DealIssuedChannel;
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
