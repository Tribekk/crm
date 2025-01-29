<?php

namespace App\Http\Resources\Bid\Anketa;

use App\Models\Bids\Bid;
use App\Source\PartnerIntegration\YoRobot\Exception\AuthException;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Arr;

class BalanceFieldsCollection extends ResourceCollection
{

    /**
     * @param                 $resource
     * @param \App\Models\Bid $bid
     */
    public function __construct($resource, private Bid $bid)
    {
        parent::__construct($resource);
    }

    /**
     * @param $request
     *
     * @return array
     * @throws AuthException
     */
    public function toArray($request): array
    {
        $result = [];

        $fields = $this->collection;

        foreach ($fields['bid']['principal']['quarters'] as $quarterKey => $quarter) {
            $quarterPath = 'bid.principal.quarters.' . $quarterKey;
            $bankSlugs = empty($quarter['bankSlugs']) ? [$this->bid->bank_slug] : $quarter['bankSlugs'];
            Arr::set($result, $quarterPath . '.year', $quarter['year']);
            Arr::set($result, $quarterPath . '.quarter', $quarter['quarter']);
            Arr::set($result, $quarterPath . '.bankSlugs', $bankSlugs);
        }

        foreach ($fields['bid']['principal']['balances'] as $balanceKey => $value) {
            $balancePath = 'bid.principal.balances.' . $balanceKey;
            $bankSlugs = empty($quarter['bankSlugs']) ? [$this->bid->bank_slug] : $quarter['bankSlugs'];
            Arr::set($result, $balancePath . '.bankSlugs', $bankSlugs);
        }

        return $result;
    }
}
