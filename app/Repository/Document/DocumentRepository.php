<?php

namespace App\Repository\Document;

use App\Enums\Document\DocumentGeneratorMethodEnum;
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

    public function updateOrCreateById(string|null $id, array $data): Document
    {
        return empty($id)
            ? $this->create($data)
            : $this->update(Document::find($id), $data);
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
        if (array_key_exists('priority', $data)) {
            $document->priority = $data['priority'];
        }
        if (array_key_exists('method', $data)) {
            $document->method = $data['method'];
        }
        if (array_key_exists('after_document_id', $data)) {
            $document->after_document_id = $data['after_document_id'];
        }
        if (array_key_exists('rule_framework_agreement', $data)) {
            $document->rule_framework_agreement = $data['rule_framework_agreement'];
        }
        $document->save();
        return $document;
    }

    /**
     * @param string $documentId
     *
     * @return Collection
     */
    public function getDocumentByMethodAndAfterDocumentId(string $documentId): Collection
    {
        return Document::where('method', DocumentGeneratorMethodEnum::AFTER)
            ->where('after_document_id', $documentId)
            ->get();
    }
}
