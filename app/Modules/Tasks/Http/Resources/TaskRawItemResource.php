<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Helper\ArrayDotBasedConverter;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Service\EstimateParser;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskRawItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $resource = ArrayDotBasedConverter::convertItem($this->resource);

        if (array_key_exists('timeSpentInSeconds', $resource)) {
            $resource['timeSpentInSeconds'] = (int)$resource['timeSpentInSeconds'];
            $resource['timeSpentString'] = (new EstimateParser())->toString($resource['timeSpentInSeconds']);
        }

        $resource['isOverdue'] = false;
        $resource['isLittle'] = false;
        if (
            !empty($resource['timeSpentInSeconds'] ?? null)
            && !empty($resource['estimateInMinutes']) ?? null
        ) {
            // Просрочена ли задача по таймеру
            $resource['isOverdue'] = (int)$resource['estimateInMinutes'] * 60 < $resource['timeSpentInSeconds'];
            // Осталось мало времени для выполнения задачи по таймеру
            $resource['isLittle'] = !$resource['isOverdue']
                && $resource['status'] !== TaskStatus::FINISHED->value
                && ($resource['timeSpentInSeconds'] / ((int)$resource['estimateInMinutes'] * 60)) > 0.9;
        }

        $finishDate = $resource['finishDate'] ? Carbon::parse($resource['finishDate']) : Carbon::now();
        $responsibleDate = $resource['responsibleDate'] ? Carbon::parse($resource['responsibleDate']) : null;
        $resource['isClosed24'] = empty($responsibleDate) || $finishDate->diffInHours($responsibleDate) < 24;
        $resource['isClosed24t'] = empty($responsibleDate) ? null : $finishDate->diffInHours($responsibleDate);

        return $resource;
    }
}
