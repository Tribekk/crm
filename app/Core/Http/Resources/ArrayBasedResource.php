<?php

namespace App\Core\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

class ArrayBasedResource extends JsonResource
{
    public function prepareItem(array|object $record): array
    {
        $item = [];
        foreach ((array)$record as $key => $value) {
            Arr::set($item, $key, $value);
        }

        return $item;
    }

    public function toArray(Request $request): array
    {
        return $this->prepareItem($this->resource);
    }
}
