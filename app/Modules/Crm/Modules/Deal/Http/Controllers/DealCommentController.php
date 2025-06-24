<?php

namespace App\Modules\Crm\Modules\Deal\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmCommentFile;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\CreateCommentRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\UpdateCommentRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\UploadCommentRequest;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealComment\DealCommentResource;
use App\Modules\Crm\Modules\Deal\Service\DealCommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DealCommentController extends Controller
{
    public function __construct(private DealCommentService $service)
    {
    }

    /**
     * @param CrmDeal $deal
     *
     * @return JsonResponse
     */
    public function index(CrmDeal $deal): JsonResponse
    {
        return ApiResponse::success(DealCommentResource::collection($this->service->get($deal)));
    }

    /**
     * @param CrmDeal              $deal
     * @param CreateCommentRequest $request
     *
     * @return JsonResponse
     */
    public function store(CrmDeal $deal, CreateCommentRequest $request): JsonResponse
    {
        $comment = $this->service->create($deal, $request);
        return ApiResponse::success(new DealCommentResource($comment));
    }

    /**
     * @param CrmDeal              $deal
     * @param CrmComment           $comment
     * @param UpdateCommentRequest $request
     *
     * @return JsonResponse
     */
    public function update(CrmDeal $deal, CrmComment $comment, UpdateCommentRequest $request): JsonResponse
    {
        $comment = $this->service->update($comment, $request);
        return ApiResponse::success(new DealCommentResource($comment));
    }

    /**
     * @param CrmDeal              $deal
     * @param CrmComment           $comment
     * @param UploadCommentRequest $request
     *
     * @return JsonResponse
     */
    public function upload(CrmDeal $deal, CrmComment $comment, UploadCommentRequest $request): JsonResponse
    {
        $comment = $this->service->upload($comment, $request);
        return ApiResponse::success(new DealCommentResource($comment));
    }

    /**
     * @param CrmDeal        $deal
     * @param CrmComment     $comment
     * @param CrmCommentFile $file
     *
     * @return BinaryFileResponse
     */
    public function download(CrmDeal $deal, CrmComment $comment, CrmCommentFile $file): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($file->path));
    }

    /**
     * @param CrmDeal        $deal
     * @param CrmComment     $comment
     * @param CrmCommentFile $file
     *
     * @return JsonResponse
     */
    public function deleteFile(CrmDeal $deal, CrmComment $comment, CrmCommentFile $file): JsonResponse
    {
        if (Auth::user()->id !== $file->comment->user_id) {
            return ApiResponse::forbidden('Доступ запрещен');
        }
        $this->service->delete($file);
        return ApiResponse::success();
    }
}
