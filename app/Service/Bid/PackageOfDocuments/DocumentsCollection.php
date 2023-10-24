<?php

namespace App\Service\Bid\PackageOfDocuments;

use Illuminate\Support\Collection;

/**
 * Class DocumentsCollection
 *
 * @package App\Service\PackageOfDocuments
 */
class DocumentsCollection extends Collection
{
    /**
     * @param array|Collection $items
     */
    public function __construct(array|Collection $items = [])
    {
        parent::__construct($items);
    }

    /**
     * Получить только системные названия документов из пакета.
     *
     * @return DocumentsCollection
     */
    public function names(): self
    {
        return $this->pluck('name');
    }

    /**
     * Конвертировать в массив.
     *
     * @return array<Document>
     */
    public function toArray(): array
    {
        return json_decode(json_encode($this->all()), true);
    }

    /**
     * @param int $options
     *
     * @return bool|string
     */
    public function toJson($options = 0): bool|string
    {
        return json_encode($this->toArray(), JSON_UNESCAPED_UNICODE | $options);
    }

    /**
     * Есть ли нужный документ в коллекции
     *
     * @param string $documentName
     *
     * @return bool
     */
    public function hasDocument(string $documentName): bool
    {
        return $this->contains(fn (Document $item) => $item->name === $documentName);
    }

    /**
     * @param string $documentName
     *
     * @return Document|null
     */
    public function getDocumentByName(string $documentName): ?Document
    {
        return $this->first(fn (Document $item) => $item->name === $documentName);
    }

    /**
     * @return $this
     */
    public function checkLoad(): self
    {
        $this->each(fn (Document $document) => $document->checkLoad());
        return $this;
    }

    /**
     * @return $this
     */
    public function checkSign(): self
    {
        $this->each(fn (Document $document) => $document->checkSign());
        return $this;
    }

    /**
     * @return $this
     */
    public function generate(): self
    {
        $this->each(fn (Document $document) => $document->generate());
        return $this;
    }

    /**
     * @return $this
     */
    public function fillContent(): self
    {
        $this->each(fn (Document $document) => $document->fillContent());
        return $this;
    }

    /**
     * @return $this
     */
    public function applyQuestionnaireSorting(): self
    {
        # Чтобы анкеты и согласия на обработку КИ были вверху списка
        $sorted = $this->sortBy(function (Document $document) {
            $prefix = +(!($document->name === 'doc_anketa' || $document->name === 'doc_credit_history_consent'));
            return "{$prefix}.{$document->name}";
        })->values();

        return new static($sorted);
    }

    /**
     * @return $this
     */
    public function filterOptional(): self
    {
        return $this->filter(function (Document $document) {
            return $document->section !== 'optional' || $document->hasComment();
        });
    }

}
