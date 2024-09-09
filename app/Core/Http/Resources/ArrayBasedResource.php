<?php

namespace App\Core\Http\Resources;

use App\Helpers\ArrayDotBasedConverter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArrayBasedResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ArrayDotBasedConverter::convertItem($this->resource);
    }
}
