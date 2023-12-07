<?php

declare(strict_types=1);

namespace App\Service\Bid;

use App\Http\ApiResponse;
use App\Models\Bids\Bid;
use Illuminate\Http\JsonResponse;

/**
 * Class BidExtendedServiceService
 *
 * @package App\Service\Bid
 */
class BidExtendedService
{
    /**
     * Верификация пройдена
     *
     * @param Bid $bid
     * @return bool
     */
    public function verificationPassed(Bid $bid): bool
    {
        $bid->extended->verification_passed = true;
        $bid->extended->save();
        return true;
    }
}
