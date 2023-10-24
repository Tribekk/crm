<?php

namespace App\Service\Bid\Anketa;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class AnonymousAdapter
{
    protected static array $collectionKeysMap = [
        'entity' => 'principal',
        'extended_bid' => 'extended',
    ];

    /**
     *
     * @param string $name
     *
     * @return string
     */
    protected function getActualCollectionName(string $name): string
    {
        $convertedName = Str::snake($name);

        if (isset(self::$collectionKeysMap[$convertedName])) {
            return self::$collectionKeysMap[$convertedName];
        }
        return $convertedName;
    }

    abstract public function apply(Collection $fields): Collection;

}
