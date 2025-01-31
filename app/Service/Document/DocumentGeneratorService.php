<?php

namespace App\Service\Document;

use App\Http\Requests\DocumentGenerator\UpdateDocumentGeneratorRequest;
use App\Http\Requests\DocumentGenerator\UploadTemplateRequest;
use App\Models\Document;
use App\Models\DocumentGenerator;
use App\Repository\Document\DocumentGeneratorRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

readonly class DocumentGeneratorService
{
    public function __construct(
        private DocumentGeneratorRepository $repository
    )
    {
    }

    public function getAll(Document $document): Collection
    {
        return $this->repository->allByDocument($document->id);
    }

    public function update(UpdateDocumentGeneratorRequest $request): void
    {
        $priority = 0;
        foreach ($request->generators as $item) {
            if ($item['removable'] ?? false) {
                $this->repository->deleteById($item['id'] ?? null);
                continue;
            }
            $item['priority'] = ++$priority;
            $this->repository->updateOrCreateById($item['id'] ?? null, $item);
        }
    }

    public function upload(UploadTemplateRequest $request): string|null
    {
        $path = $this->getTemplateLocation($request->file->getClientOriginalName());
        if (!Storage::disk('local')->put($path, $request->file->getContent())) {
            return null;
        }
        return $path;
    }

    /**
     * @param string|null $filename
     *
     * @return string
     */
    private function getTemplateLocation(?string $filename = null): string
    {
        return $filename
            ? "templates/crm-deal-accounting-documents/{$filename}"
            : "templates/crm-deal-accounting-documents";
    }
}
