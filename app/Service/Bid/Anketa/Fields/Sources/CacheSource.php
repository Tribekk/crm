<?php

namespace App\Service\Bid\Anketa\Fields\Sources;

use Illuminate\Support\Collection;

class CacheSource extends AbstractSource
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function getData(): Collection
    {
        return collect($this->bid->anketaFieldsCache->fresh()->fields);
    }

    /**
     * @return bool
     */
    public function hasData(): bool
    {
        $this->bid->load('anketaFieldsCache');
        return !empty(optional($this->bid->anketaFieldsCache)->fresh()->fields);
    }

    /**
     * @param array $fields
     *
     * @return void
     */
    public function setData(array $fields): void
    {
        /** @var \App\Models\Bids\Bids\AnketaFieldsCache $cache */
        $cache = $this->bid->anketaFieldsCache()->firstOrNew();

        $cache->fields = $fields;
        $cache->save();
    }

    /**
     * @return void
     */
    public function clear(): void
    {
        /** @var \App\Models\Bids\Bids\AnketaFieldsCache $cache */
        $cache = $this->bid->anketaFieldsCache()->firstOrNew();

        if (!$cache->exists) {
            return;
        }

        $cache->fields = [];
        $cache->save();
    }
}
