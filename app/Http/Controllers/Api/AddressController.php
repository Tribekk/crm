<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Address\CleanRequest;
use App\Http\Requests\Address\FormatDaDataAddressRequest;
use App\Http\Requests\Address\SuggestionsRequest;
use App\Service\Address\AddressService;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;
use ReflectionException;

class AddressController extends Controller
{
    /**
     * @param AddressService             $service
     * @param FormatDaDataAddressRequest $request
     *
     * @return JsonResponse
     */
    public function formatDaDataAddress(AddressService $service, FormatDaDataAddressRequest $request): JsonResponse
    {
        return ApiResponse::success([
            'address' => $service->makeAddressFromDaData($request->originString, $request->data),
        ]);
    }

    /**
     * @param AddressService     $service
     * @param SuggestionsRequest $request
     *
     * @return JsonResponse
     */
    public function getAddressSuggestions(AddressService $service, SuggestionsRequest $request): JsonResponse
    {
        return ApiResponse::success(['list' => $service->suggestAddresses($request->string)]);
    }

    /**
     * @param AddressService     $service
     * @param SuggestionsRequest $request
     *
     * @return JsonResponse
     */
    public function getFmsUnitSuggestions(AddressService $service, SuggestionsRequest $request): JsonResponse
    {
        return ApiResponse::success(['list' => $service->suggestFmsUnit($request->string)]);
    }

    /**
     * @param AddressService $service
     * @param CleanRequest   $request
     *
     * @return JsonResponse
     * @throws GuzzleException
     * @throws ReflectionException
     */
    public function getCleanAddress(AddressService $service, CleanRequest $request): JsonResponse
    {
        return ApiResponse::success(['address' => $service->cleanAddress($request->string)]);
    }

}
