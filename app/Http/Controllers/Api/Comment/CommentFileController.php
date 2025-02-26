<?php

namespace App\Http\Controllers\Api\Comment;

use App\Crm\Models\CrmCommentFile;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 *
 */
class CommentFileController extends Controller
{
    /**
     *  Скачать файл приложения
     *
     * @param CrmCommentFile $file
     *
     * @return BinaryFileResponse
     */
    public function download(CrmCommentFile $file): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($file->path));
    }

}
