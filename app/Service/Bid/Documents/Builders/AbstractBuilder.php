<?php

namespace App\Service\Bid\Documents\Builders;

use App\Models\Bids\Bid;
use App\Service\Documents\EcpSigning\HashMaker;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Bid\PackageOfDocuments\Document as PackageDocument;

abstract class AbstractBuilder
{


    /**
     * Если не null, то в коллекции после вызова build будут оставлены документы, принадлежащие указанным банкам
     *
     * @var null|array
     */
    protected array|null $bankSlugs = null;

    /**
     * Сформированная коллекция для отображения в ЛК агента/клиента
     *
     * @var \Illuminate\Support\Collection
     */
    protected Collection $agentCollection;

    public function __construct(
        protected Bid $bid
    ) {
    }

    /**
     * @param array $bankSlugs
     *
     * @return $this
     */
    public function forBanks(array $bankSlugs): self
    {
        $this->bankSlugs = $bankSlugs;
        return $this;
    }

    /**
     * @param string $bankSlug
     *
     * @return bool
     */
    public function isBankIncluded(string $bankSlug): bool
    {
        if ($this->bankSlugs === null) {
            return true;
        }
        return in_array($bankSlug, $this->bankSlugs);
    }

    /**
     * Набор документов для отображения на странице агента
     *
     * @return \Illuminate\Support\Collection<PackageDocument>
     */
    public function getAgentCollection(): Collection
    {
        return $this->agentCollection;
    }

    /**
     * Плоская коллекция документов для отображения на странице подписания клиентом без разбивки по категориям
     *
     * @return DocumentsCollection<PackageDocument>
     */
    public function getClientCollection(): DocumentsCollection
    {
        return new DocumentsCollection($this->agentCollection);
    }

    /**
     * Плоская коллекция документов для подписания. Может отличаться от getPlainCollection
     *
     * @return DocumentsCollection<PackageDocument>
     */
    public function getSigningCollection(): DocumentsCollection
    {
        $list = $this->prepareSigningCollection();

        /** @var PackageDocument $packageDocument */
        foreach ($list as $packageDocument) {
            if (!$packageDocument->uploaded) {
                continue;
            }
            $hashType = $this->getHashType($packageDocument);
            $packageDocument->hashType = $hashType->getValue();
            $packageDocument->ecpHash = HashMaker::using($hashType)
                ->makeFromFile(Storage::disk('local')->path($packageDocument->path));
        }

        return $list->filter(fn (PackageDocument $document) => !empty($document->ecpHash));
    }

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $document
     *
     * @return HashTypeEnum
     */
    protected function getHashType(PackageDocument $document): HashTypeEnum
    {
        return HashTypeEnum::HASH_BASE_64();
    }

    /**
     * Плоская коллекция документов для подписания
     *
     * @return DocumentsCollection
     */
    abstract public function prepareSigningCollection(): DocumentsCollection;

    /**
     * @return AbstractBuilder
     */
    abstract public function build(): self;

}
