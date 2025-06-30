<?php

namespace App\Repository\Document;

use App\Models\DocumentGenerator;
use App\Repository\BaseAbstract;
use Illuminate\Support\Collection;

class DocumentGeneratorRepository extends BaseAbstract
{
    public function __construct(DocumentGenerator $generator)
    {
        parent::__construct($generator);
    }

    public function allByDocument(string $documentId): Collection
    {
        return $this->model
            ->where('document_id', $documentId)
            ->orderBy('priority')
            ->get();
    }

    public function updateOrCreateById(string|null $id, array $data): DocumentGenerator
    {
        return empty($id)
            ? $this->create($data)
            : $this->update(DocumentGenerator::find($id), $data);
    }

    public function create(array $data): DocumentGenerator
    {
        return DocumentGenerator::create($data);
    }

    public function update(DocumentGenerator $generator, array $data): DocumentGenerator
    {
        if (array_key_exists('title', $data)) {
            $generator->title = $data['title'];
        }
        if (array_key_exists('generator', $data)) {
            $generator->generator = $data['generator'];
        }
        if (array_key_exists('template', $data)) {
            $generator->template = $data['template'];
        }
        if (array_key_exists('rule_legal_form', $data)) {
            $generator->rule_legal_form = $data['rule_legal_form'];
        }
        if (array_key_exists('rule_organization', $data)) {
            $generator->rule_organization = $data['rule_organization'];
        }
        if (array_key_exists('rule_package', $data)) {
            $generator->rule_package = $data['rule_package'];
        }
        if (array_key_exists('priority', $data)) {
            $generator->priority = $data['priority'];
        }
        if (array_key_exists('method', $data)) {
            $generator->method = $data['method'];
        }
        $generator->save();
        return $generator;
    }

    public function deleteById(string|null $id): bool
    {
        if (empty($id)) {
            return false;
        }
        return $this->delete(DocumentGenerator::find($id));
    }
}
