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
        $resource['timeSpentInSeconds'] = $this->timeSpentInSeconds($resource);
        $resource['pauseInSeconds'] = $this->pauseInSeconds($resource);
        $resource['countedTimeSpentInSeconds'] = $this->countedTimeSpentInSeconds($resource);
        $resource['timeSpentString'] = $this->timeSpentString($resource);
        $resource['countedTimeSpentString'] = $this->countedTimeSpentString($resource);
        // Просрочена ли задача по таймеру
        $resource['isOverdue'] = $this->isOverdue($resource);
        // Осталось мало времени для выполнения задачи по таймеру
        $resource['isLittle'] = $this->isLittle($resource);
        // Укладывается ли в 24 часа
        $resource['isClosed24'] = $this->isClosed24($resource);
        return $resource;
    }

    /**
     * @param $resource
     *
     * @return int|null
     */
    private function timeSpentInSeconds($resource): int|null
    {
        return !empty($resource['timeSpentInSeconds'] ?? null) ? (int)$resource['timeSpentInSeconds'] : null;
    }

    /**
     * @param $resource
     *
     * @return int|null
     */
    private function pauseInSeconds($resource): int|null
    {
        return !empty($resource['pauseInSeconds'] ?? null) ? (int)$resource['pauseInSeconds'] : null;
    }

    /**
     * @param $resource
     *
     * @return int|null
     */
    private function countedTimeSpentInSeconds($resource): int|null
    {
        return !empty($resource['countedTimeSpentInSeconds'] ?? null) ? (int)$resource['countedTimeSpentInSeconds'] : null;
    }

    /**
     * @param $resource
     *
     * @return int|null
     */
    private function timeSpentString($resource): string|null
    {
        if (empty($resource['timeSpentInSeconds'] ?? null)) {
            return null;
        }
        return (new EstimateParser())->toString($resource['timeSpentInSeconds']);
    }

    /**
     * @param $resource
     *
     * @return int|null
     */
    private function countedTimeSpentString($resource): string|null
    {
        if (empty($resource['countedTimeSpentString'] ?? null)) {
            return null;
        }
        return (new EstimateParser())->toString($resource['countedTimeSpentString']);
    }

    /**
     * @param $resource
     *
     * @return bool
     */
    private function isOverdue($resource): bool
    {
        if (empty($resource['timeSpentInSeconds'] ?? null) || empty($resource['estimateInMinutes']) ?? null) {
            return false;
        }
        return (int)$resource['estimateInMinutes'] * 60 < $resource['timeSpentInSeconds'];
    }

    /**
     * @param $resource
     *
     * @return bool
     */
    private function isLittle($resource): bool
    {
        if (empty($resource['timeSpentInSeconds'] ?? null) || empty($resource['estimateInMinutes']) ?? null) {
            return false;
        }
        return !$resource['isOverdue']
            && $resource['status'] !== TaskStatus::FINISHED->value
            && ($resource['timeSpentInSeconds'] / ((int)$resource['estimateInMinutes'] * 60)) > 0.9;
    }

    /**
     * @param $resource
     *
     * @return bool
     */
    private function isClosed24($resource): bool
    {
        $finishDate = $resource['finishDate'] ? Carbon::parse($resource['finishDate']) : Carbon::now();
        $responsibleDate = $resource['responsibleDate'] ? Carbon::parse($resource['responsibleDate']) : null;
        return empty($responsibleDate) || $finishDate->diffInHours($responsibleDate) < 24;
    }
}
