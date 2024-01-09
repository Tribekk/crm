<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Helpers\FileHelper;
use App\Models\Documents\BidDocument;
use App\Models\Documents\DocumentFile;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileDocumentService
{
    /**
     * Сохранить файл для документа заявки
     *
     * @param BidDocument  $bidDocument
     * @param UploadedFile $file
     * @param int          $index
     *
     * @return void
     */
    public static function saveFile(BidDocument $bidDocument, UploadedFile $file, int $index = 0): void
    {
        $path = self::getFilePath($bidDocument, $file);
        Storage::disk('local')->put($path, $file->getContent());
        DocumentFile::create([
            'fileable_type' => BidDocument::class,
            'fileable_id' => $bidDocument->id,
            'hash' => self::getFileHash($file),
            'path' => $path,
            'name' => $file->getClientOriginalName(),
            'title' => ($bidDocument->documentPackage->title ?? null) . (!empty($index) ? "_{$index}" : ''),
        ]);
    }

    /**
     * Удалить все файлы документа
     *
     * @param BidDocument $bidDocument
     *
     * @return void
     */
    public static function removeFiles(BidDocument $bidDocument): void
    {
        $files = $bidDocument->files;
        $files->each(function (DocumentFile $file) {
            Storage::disk('local')->delete($file->path);
        });
        $bidDocument->files()->delete();
    }

    /**
     * Получить путь к сохраняемому файлу
     *
     * @param BidDocument  $bidDocument
     * @param UploadedFile $file
     *
     * @return string
     */
    private static function getFilePath(BidDocument $bidDocument, UploadedFile $file): string
    {
        $filename = FileHelper::generateBasenameWithStamp(
            "{$bidDocument->documentPackage->name}.{$file->getClientOriginalExtension()}"
        );
        return "bids/{$bidDocument->bid->id}/documents/{$filename}";
    }

    /**
     * Получить хеш содержимого файла
     *
     * @param UploadedFile $file
     *
     * @return string
     */
    private static function getFileHash(UploadedFile $file): string
    {
        return md5($file->getContent());
    }
}
