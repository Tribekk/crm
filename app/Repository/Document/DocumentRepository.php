<?php

namespace App\Repository\Document;

use App\Models\Document;
use App\Repository\BaseAbstract;
use Illuminate\Support\Collection;

class DocumentRepository extends BaseAbstract
{
    public function __construct(Document $document)
    {
        parent::__construct($document);
    }

    public function all(): Collection
    {
        return $this->model
            ->orderBy('priority')
            ->get();
    }

    public function create(array $data): Document
    {
        return Document::create($data);
    }

    public function update(Document $document, array $data): Document
    {
        if (array_key_exists('object', $data)) {
            $document->object = $data['object'];
        }
        if (array_key_exists('type', $data)) {
            $document->type = $data['type'];
        }
        if (array_key_exists('title', $data)) {
            $document->title = $data['title'];
        }
        $document->save();
        return $document;
    }
}
