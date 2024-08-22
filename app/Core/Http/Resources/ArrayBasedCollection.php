<?php

namespace App\Core\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArrayBasedCollection extends JsonResource
{
    public function prepareItems(iterable $records): array
    {
        $items = [];

        foreach ($records as $record) {
            $items[] = new ArrayBasedResource($record);
        }

        return $items;
    }

    public function toArray(Request $request): array
    {
        return $this->prepareItems($this->resource);
    }
}
