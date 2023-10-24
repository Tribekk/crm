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
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany|\App\Models\Traits\Taggable
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function clientDocuments(): MorphMany
    {
        return $this->documents()->where('cabinet', Document::CABINET_AGENT);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function bankDocuments(): MorphMany
    {
        return $this->documents()->where('cabinet', Document::CABINET_BANK);
    }

    /**
     * @param string $documentName
     * @param array  $args
     *
     * @return \App\Models\Documents\Document
     */
    public function document(string $documentName, array $args = []): Document
    {
        $type = $args['type'] ?? null;

        /** @var Document $document */
        $document = $this->documents()
            ->firstOrNew(['name' => $documentName, 'type' => $type], ['tags' => []]);

        if (!$document->exists) {
            $document->fill(array_merge(['cabinet' => Document::CABINET_AGENT], $args));
        }

        return $document;
    }
}
