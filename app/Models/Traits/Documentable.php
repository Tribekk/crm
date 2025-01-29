<?php

namespace App\Models\Traits;

use App\Models\Documents\Document;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 *
 */
trait Documentable
{
    /**
     * @param string $documentName
     * @param array  $args
     *
     * @return Document
     */
    public function document(string $documentName, array $args = []): Document
    {
        $type = $args['type'] ?? null;

        /** @var Document $document */
        $document = $this->documents()
            ->firstOrNew(['name' => $documentName, 'type' => $type], ['tags' => []]);

        if (!$document->exists) {
            $document->fill($args);
        }

        return $document;
    }

    /**
     * @return MorphMany
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
