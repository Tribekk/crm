<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Models\Documents\BidDocument;

class BidDocumentHelper
{
    /**
     * Получить директорию для сохранения документа
     *
     * @param BidDocument $bidDocument
     *
     * @return string
     */
    public static function getDirectory(BidDocument $bidDocument): string
    {
        return "bids/{$bidDocument->bid->id}/documents";
    }

    /**
     * Получить путь для сохранения документа
     *
     * @param BidDocument $bidDocument
     * @param String      $filename
     *
     * @return string
     */
    public static function getPathByFilename(BidDocument $bidDocument, String $filename): string
    {
        return self::getDirectory($bidDocument) . '/' . $filename;
    }
}
