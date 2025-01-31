<?php

namespace App\Service\Document;

use App\Http\Dto\Department\CreateDepartmentDto;
use App\Http\Requests\Document\CreateDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentPriorityRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use App\Models\Department;
use App\Models\Document;
use App\Repository\Document\DocumentRepository;
use Illuminate\Support\Collection;

readonly class DocumentService
{
    public function __construct(
        private DocumentRepository $repository
    )
    {
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function create(CreateDocumentRequest $request): Document
    {
        return $this->repository->create($request->toArray());
    }

    public function update(Document $document, UpdateDocumentRequest $request): Document
    {
        return $this->repository->update($document, $request->toArray());
    }

    public function delete(Document $document): bool
    {
        return $this->repository->delete($document);
    }

    public function priority(UpdateDocumentPriorityRequest $request): void
    {
        foreach ($request->documents as $i => $item) {
            $this->repository->updateOrCreateById($item['id'], [
                'priority' => $i + 1
            ]);
        }
    }
}
