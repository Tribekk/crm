<?php

declare(strict_types=1);

namespace App\Service\Bid\Documents;

use App\Helpers\FileHelper;
use App\Models\Documents\BidDocument;
use App\Models\Documents\DocumentFile;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\File;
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
        self::create($bidDocument, $path);
    }

    /**
     * Сохранить в базу
     * @param BidDocument $bidDocument
     * @param String      $path
     *
     * @return void
     */
    public static function create(BidDocument $bidDocument, String $path): void
    {
        DocumentFile::create([
            'fileable_type' => BidDocument::class,
            'fileable_id' => $bidDocument->id,
            'hash' => md5(Storage::disk('local')->get($path)),
            'path' => $path,
            'name' => File::basename(Storage::disk('local')->path($path)),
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
        return BidDocumentHelper::getPathByFilename($bidDocument, $filename);
    }
}
