<?php

namespace App\Http\Controllers\Api\Comment;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmCommentFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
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

    /**
     *  Удалить файл приложения
     *
     * @param CrmCommentFile $file
     *
     * @return JsonResponse
     */
    public function remove(CrmCommentFile $file): JsonResponse
    {
        if (Auth::user()->id !== $file->comment->user_id) {
            return ApiResponse::forbidden('Доступ запрещен');
        }
        Storage::disk('local')->delete($file->path);
        $file->delete();
        return ApiResponse::success();
    }

}
