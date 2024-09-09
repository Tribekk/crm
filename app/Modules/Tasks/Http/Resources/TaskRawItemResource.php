<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Helpers\ArrayDotBasedConverter;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskRawItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $resource = ArrayDotBasedConverter::convertItem($this->resource);

        if (array_key_exists('timeSpentInSeconds', $resource)) {
            $resource['timeSpentInSeconds'] = (int)$resource['timeSpentInSeconds'];
            $resource['timeSpentString'] = (new EstimateParser())->toString($resource['timeSpentInSeconds'] / 60);
        }

        return $resource;
    }
}
