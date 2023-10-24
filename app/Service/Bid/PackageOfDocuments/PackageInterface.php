<?php

namespace App\Service\Bid\PackageOfDocuments;

/**
 * Interface PackageInterface
 *
 * @package App\Service\PackageOfDocuments
 */
interface PackageInterface
{
    /**
     * Получить пакет документов для одной заявки
     *
     * @return DocumentsCollection
     */
    public function getSingleCollection(): DocumentsCollection;
}
