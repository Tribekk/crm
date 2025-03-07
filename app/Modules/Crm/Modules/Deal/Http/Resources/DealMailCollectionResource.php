<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealMailCollectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'email' => $this->resource['email'],
            'items' => DealMailResource::collection($this->resource['items']),
        ];
    }
}
