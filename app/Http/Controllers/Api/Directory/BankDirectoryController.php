<?php

namespace App\Http\Controllers\Api\Directory;

use App\Enums\BankEnum;
use App\Http\ApiResponse;
use App\Models\Directories\DirectoryBank;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

/**
 * Class BankDirectoryController
 *
 * @package App\Http\Controllers\Api\Directory
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BankDirectoryController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return ApiResponse::success(BankEnum::list());
        // return ApiResponse::success(DirectoryBank::get());
    }
}
