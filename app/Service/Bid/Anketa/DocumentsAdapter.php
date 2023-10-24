<?php

namespace App\Service\Bid\Anketa;

use App\Service\Bid\Anketa\Dto\DocumentDTO;
use ClassTransformer\ClassTransformer;
use Illuminate\Support\Collection;

class DocumentsAdapter extends AnonymousAdapter
{
    public function apply(Collection $fields): Collection
    {
        return $fields->map(function (array $collection) {
            return collect($collection)->map(function (array $document) {
                return ClassTransformer::transform(DocumentDTO::class, $document);
            });
        });
    }
}
