<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Models\Documents\BidDocument;
use App\Models\Documents\BidOfferDocument;

class BidDocumentHelper
{
    /**
     * Получить директорию для сохранения документа
     *
     * @param BidDocument|BidOfferDocument $bidDocument
     *
     * @return string
     */
    public static function getDirectory(BidDocument|BidOfferDocument $bidDocument): string
    {
        return "bids/{$bidDocument->bid->id}/documents";
    }

    /**
     * Получить путь для сохранения документа
     *
     * @param BidDocument|BidOfferDocument $bidDocument
     * @param String                       $filename
     *
     * @return string
     */
    public static function getPathByFilename(BidDocument|BidOfferDocument $bidDocument, string $filename): string
    {
        return self::getDirectory($bidDocument) . '/' . $filename;
    }
}
