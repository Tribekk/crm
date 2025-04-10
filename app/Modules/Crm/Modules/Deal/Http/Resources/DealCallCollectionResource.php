<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealCallCollectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'phone' => $this->resource['phone'],
            'items' => DealCallResource::collection($this->resource['items']),
        ];
    }
}
