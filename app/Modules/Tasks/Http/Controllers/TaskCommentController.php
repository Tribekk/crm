<?php

namespace App\Modules\Tasks\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmCommentFile;
use App\Modules\Tasks\Http\Requests\TaskComment\CreateCommentRequest;
use App\Modules\Tasks\Http\Requests\TaskComment\UpdateCommentRequest;
use App\Modules\Tasks\Http\Requests\TaskComment\UploadCommentRequest;
use App\Modules\Tasks\Http\Resources\TaskComment\TaskCommentResource;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Service\TasksCommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TaskCommentController extends Controller
{
    public function __construct(private readonly TasksCommentService $service)
    {
    }

    /**
     * @param Task $task
     *
     * @return JsonResponse
     */
    public function index(Task $task): JsonResponse
    {
        return ApiResponse::success(TaskCommentResource::collection($this->service->get($task)));
    }

    /**
     * @param Task              $task
     * @param CreateCommentRequest $request
     *
     * @return JsonResponse
     */
    public function store(Task $task, CreateCommentRequest $request): JsonResponse
    {
        Log::debug('[оставлен комментарий к задаче]' . PHP_EOL, [
            'task' => $task->id,
            'message' => $request->message
        ]);
        $comment = $this->service->create($task, $request, $request->getUserId());
        return ApiResponse::success(new TaskCommentResource($comment));
    }

    /**
     * @param Task              $task
     * @param CrmComment           $comment
     * @param UpdateCommentRequest $request
     *
     * @return JsonResponse
     */
    public function update(Task $task, CrmComment $comment, UpdateCommentRequest $request): JsonResponse
    {
        $comment = $this->service->update($comment, $request);
        return ApiResponse::success(new TaskCommentResource($comment));
    }

    /**
     * @param Task              $task
     * @param CrmComment           $comment
     * @param UploadCommentRequest $request
     *
     * @return JsonResponse
     */
    public function upload(Task $task, CrmComment $comment, UploadCommentRequest $request): JsonResponse
    {
        $comment = $this->service->upload($comment, $request);
        return ApiResponse::success(new TaskCommentResource($comment));
    }

    /**
     * @param Task        $task
     * @param CrmComment     $comment
     * @param CrmCommentFile $file
     *
     * @return BinaryFileResponse
     */
    public function download(Task $task, CrmComment $comment, CrmCommentFile $file): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($file->path));
    }

    /**
     * @param Task        $task
     * @param CrmComment     $comment
     * @param CrmCommentFile $file
     *
     * @return JsonResponse
     */
    public function deleteFile(Task $task, CrmComment $comment, CrmCommentFile $file): JsonResponse
    {
        if (Auth::user()->id !== $file->comment->user_id) {
            return ApiResponse::forbidden('Доступ запрещен');
        }
        $this->service->delete($file);
        return ApiResponse::success();
    }
}
