<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmCommentFile;
use App\Modules\Tasks\Http\Requests\TaskComment\CreateCommentRequest;
use App\Modules\Tasks\Http\Requests\TaskComment\UpdateCommentRequest;
use App\Modules\Tasks\Http\Requests\TaskComment\UploadCommentRequest;
use App\Modules\Tasks\Models\Task;
use App\Service\Comment\CommentFileService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

readonly class TasksCommentService
{
    /**
     * @param Task $task
     *
     * @return Collection
     */
    public function get(Task $task): Collection
    {
        return $task->comments()->with(['user', 'files'])->orderBy('created_at')->get();
    }

    /**
     * @param Task                 $task
     * @param CreateCommentRequest $request
     *
     * @return CrmComment
     */
    public function create(Task $task, CreateCommentRequest $request): CrmComment
    {
        /** @var CrmComment $comment */
        $comment = $task->comments()->create([
            'message' => $request->message,
            'user_id' => $request->userId
        ]);
        (new CommentFileService())->upload($comment, $request->prepareAttachments);
        return $comment;
    }

    /**
     * @param CrmComment           $comment
     * @param UpdateCommentRequest $request
     *
     * @return CrmComment
     */
    public function update(CrmComment $comment, UpdateCommentRequest $request): CrmComment
    {
        $comment->message = $request->message;
        $comment->save();
        return $comment;
    }

    /**
     * @param CrmCommentFile $file
     *
     * @return void
     */
    public function delete(CrmCommentFile $file): void
    {
        Storage::disk('local')->delete($file->path);
        $file->delete();
    }

    /**
     * @param CrmComment           $comment
     * @param UploadCommentRequest $request
     *
     * @return CrmComment
     */
    public function upload(CrmComment $comment, UploadCommentRequest $request): CrmComment
    {
        (new CommentFileService())->upload($comment, $request->prepareAttachments);
        return $comment;
    }
}
