<?php

namespace App\Http\Controllers\Api\Project;

use App\Http\ApiResponse;
use App\Models\ProjectConfig;


/**
 * Class ProjectController
 *
 * @package App\Http\Controllers\Admin
 */
final class FeedbackController
{

    /**
     * Получить список доступных продуктов
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function createOrUpdate()
    {
        ProjectConfig::query()
            ->where('type','=','FEEDBACK')
            ->where('key','=','FEEDBACK_JIVOSITE')
            ->first();
        return ApiResponse::success();
    }

}
