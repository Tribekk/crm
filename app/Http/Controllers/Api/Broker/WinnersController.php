<?php

namespace App\Http\Controllers\Api\Broker;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Broker\WinnerExcelRequest;
use App\Http\Requests\Broker\WinnerRequest;
use App\Source\Broker\BrokerSource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

/**
 * Class WinnersController
 *
 * @package App\Http\Controllers\Broker
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class WinnersController extends Controller
{
    public function __construct(private readonly BrokerSource $source)
    {

    }

    /**
     * @param WinnerRequest $request
     *
     * @return JsonResponse
     */
    public function index(WinnerRequest $request): JsonResponse
    {
        try {
            $response = $this->source->getWinners($request->all());
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function get(string $id): JsonResponse
    {
        try {
            $response = $this->source->getWinner($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param WinnerExcelRequest $request
     *
     * @return BinaryFileResponse|null
     */
    public function excel(WinnerExcelRequest $request): ?BinaryFileResponse
    {
        try {
            $path = $this->source->getWinnersToExcel($request->all());
            return response()->download(Storage::path($path))->deleteFileAfterSend();
        } catch (Throwable $exception) {
            return null;
        }
    }
}
