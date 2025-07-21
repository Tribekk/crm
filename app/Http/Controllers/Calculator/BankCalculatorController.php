<?php

namespace App\Http\Controllers\Calculator;

use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;

use App\Service\Calculator\BankCalculatorService;
use Illuminate\Http\JsonResponse;

class BankCalculatorController extends Controller
{
    public function __construct(
        private readonly BankCalculatorService $service
    ) {}

    /**
     * Получить список банков для сделки
     *
     * @param string $dealId
     * @return JsonResponse
     */
    public function calculate(string $dealId): JsonResponse
    {
        $banks = $this->service->calculate($dealId);
        return response()->json([
            'data' => $banks
        ]);
    }
}
