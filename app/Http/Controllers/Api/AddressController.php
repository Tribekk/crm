<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Requests\Address\CleanRequest;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Service\Address\AddressService;
use App\Http\Requests\Address\SuggestionsRequest;
use App\Http\Requests\Address\FormatDaDataAddressRequest;

class AddressController extends Controller
{
    /**
     * @param \App\Service\Address\AddressService $service
     * @param \App\Http\Requests\Address\FormatDaDataAddressRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function formatDaDataAddress(AddressService $service, FormatDaDataAddressRequest $request): JsonResponse
    {
        return ApiResponse::success([
            'address' => $service->makeAddressFromDaData($request->originString, $request->data),
        ]);
    }

    /**
     * @param \App\Service\Address\AddressService $service
     * @param \App\Http\Requests\Address\SuggestionsRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAddressSuggestions(AddressService $service, SuggestionsRequest $request): JsonResponse
    {
        return ApiResponse::success(['list' => $service->suggestAddresses($request->string)]);
    }

    /**
     * @param \App\Service\Address\AddressService $service
     * @param \App\Http\Requests\Address\SuggestionsRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFmsUnitSuggestions(AddressService $service, SuggestionsRequest $request): JsonResponse
    {
        return ApiResponse::success(['list' => $service->suggestFmsUnit($request->string)]);
    }

    /**
     * @param AddressService $service
     * @param CleanRequest $request
     * @return JsonResponse
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \ReflectionException
     */
    public function getCleanAddress(AddressService $service, CleanRequest $request): JsonResponse
    {
        return ApiResponse::success(['address' => $service->cleanAddress($request->string)]);
    }

}
