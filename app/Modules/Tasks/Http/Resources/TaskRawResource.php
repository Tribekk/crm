<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Helper\ArrayDotBasedConverter;
use App\Helper\FormatterHelper;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskRawResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $resource = ArrayDotBasedConverter::convertItem($this->resource);

        if (array_key_exists('estimateInMinutes', $resource)) {
            $resource['estimateString'] = (new EstimateParser())->toString((int)$resource['estimateInMinutes'] * 60);
        }

        if (array_key_exists('userChain', $resource)) {
            $resource['userChain'] = json_decode($resource['userChain'], true);
            $resource['lastUserIdInChain'] = $resource['userChain'][count($resource['userChain']) - 1] ?? null;
        }

        if (array_key_exists('timeSpentInSeconds', $resource)) {
            $resource['timeSpentInSeconds'] = (int)$resource['timeSpentInSeconds'];
            $resource['timeSpentString'] = (new EstimateParser())->toString($resource['timeSpentInSeconds']);
            $resource['stopwatch'] = (new EstimateParser())->stopwatch($resource['timeSpentInSeconds']);
        }

        $resource['message'] = FormatterHelper::prepareHtmlText($resource['message'] ?? null);

        return $resource;
    }
}
