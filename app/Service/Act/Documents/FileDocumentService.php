<?php

declare(strict_types=1);

namespace App\Service\Act\Documents;

use App\Models\Acts\Act;
use App\Models\Documents\BidDocument;
use App\Models\Documents\DocumentFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Scalar\String_;

class FileDocumentService
{
    /**
     * Сохранить в базу
     *
     * @param Act    $agentAct
     * @param String $path
     * @param String $title
     *
     * @return void
     */
    public static function create(Act $agentAct, String $path, String $title): void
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
