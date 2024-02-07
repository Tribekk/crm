<?php

declare(strict_types=1);

namespace App\Service\Act\Documents;

use App\Helpers\FileHelper;
use App\Models\Acts\Act;
use App\Models\Documents\BidDocument;
use App\Models\Documents\DocumentFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FileDocumentService
{
    /**
     * Сохранить файл для документа заявки
     *
     * @param Act          $agentAct
     * @param UploadedFile $file
     *
     * @return void
     */
    public static function saveFile(Act $agentAct, UploadedFile $file): void
    {
        $path = ActDocumentHelper::getPathByFilename(
            $agentAct->agent,
            ActDocumentHelper::getFileName($agentAct, $file->getClientOriginalExtension())
        );
        Storage::disk('local')->put($path, $file->getContent());
        self::create($agentAct, $path, ActDocumentHelper::getTitle($agentAct));
    }

    /**
     * Сохранить в базу
     *
     * @param Act    $agentAct
     * @param String $path
     * @param String $title
     *
     * @return void
     */
    public static function create(Act $agentAct, string $path, string $title): void
    {
        DocumentFile::create([
            'fileable_type' => Act::class,
            'fileable_id' => $agentAct->id,
            'hash' => md5(Storage::disk('local')->get($path)),
            'path' => $path,
            'name' => File::basename(Storage::disk('local')->path($path)),
            'title' => $title,
        ]);
    }

    /**
     * Удалить все файлы документа
     *
     * @param Act $agentAct
     *
     * @return void
     */
    public static function removeFiles(Act $agentAct): void
    {
        $files = $agentAct->files;
        $files->each(function (DocumentFile $file) {
            Storage::disk('local')->delete($file->path);
        });
        $agentAct->files()->delete();
    }
}
