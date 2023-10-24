<?php

namespace App\Http\Controllers\Api\Project;

use App\Http\ApiResponse;


/**
 * Class ProjectController
 *
 * @package App\Http\Controllers\Admin
 */
final class ProjectController
{

    /**
     * Получить список доступных продуктов
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function productList()
    {
        return ApiResponse::success(config('project.bid.products'));
    }

}
