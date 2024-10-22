<?php

namespace App\Modules\FileCloud\Http\Controllers;

use App\Helpers\Yo;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\FileCloud\Http\Requests\CompanyBased\CopyDirectoryRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\CopyFilesRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\CreateCompanyFolderRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\CreateFolderRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\DeleteFileRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\DownloadFileRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\ListContentRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\UpdateFileRequest;
use App\Modules\FileCloud\Http\Requests\CompanyBased\UploadFileRequest;
use App\Modules\FileCloud\Service\CompanyBasedStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CompanyBasedController extends Controller
{
    public function listContent(ListContentRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $list = $storage->listContent($request->transform());

        return ApiResponse::success($list);
    }

    public function uploadFile(UploadFileRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $storage->putFile($request->transform());

        return ApiResponse::success();
    }

    public function downloadFile(DownloadFileRequest $request, CompanyBasedStorage $storage): StreamedResponse|JsonResponse
    {
        $content = $storage->getFile($request->transform());
        if (!$content) {
            return ApiResponse::notFound('Файл не найден');
        }

        return Response::streamDownload(function () use ($content) {
            echo $content;
        }, $request->route('fileName'));
    }

    public function deleteFile(DeleteFileRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $storage->deleteFile($request->transform());

        return ApiResponse::success();
    }

    public function renameFile(UpdateFileRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $storage->updateFile($request->transform());

        return ApiResponse::success();
    }

    public function createCompanyFolder(CreateCompanyFolderRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $storage->createCompanyFolder($request->transform());

        return ApiResponse::success();
    }

    public function copyFiles(CopyFilesRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $storage->copyFiles($request->transform());

        return ApiResponse::success();
    }

    public function copyDirectory(CopyDirectoryRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $storage->copyDirectory($request->transform());

        return ApiResponse::success();
    }

    public function createDirectory(CreateFolderRequest $request, CompanyBasedStorage $storage): JsonResponse
    {
        $storage->createDirectory($request->transform());
        return ApiResponse::success();
    }
}
