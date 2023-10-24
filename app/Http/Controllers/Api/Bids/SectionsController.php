<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\ApiResponse;
use App\Models\Bids\Bid;
use Illuminate\Http\JsonResponse;
use App\Models\Bids\AnketaSectionState;
use App\Http\Controllers\Controller;
use function \mb_strtolower;

class SectionsController extends Controller
{
    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getStatesList(Bid $bid): JsonResponse
    {
        $result = $bid->sectionStates->map(function (AnketaSectionState $section) {
            return ['name' => mb_strtolower($section->section_id->getKey()), 'state' => $section->state->getKey()];
        });
        return ApiResponse::success(['list' => $result]);
    }
}
