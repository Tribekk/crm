<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmCommentFile;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\CreateCommentRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\UpdateCommentRequest;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\UploadCommentRequest;
use App\Service\Comment\CommentFileService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

readonly class DealCommentService
{
    /**
     * @param CrmDeal $deal
     *
     * @return Collection
     */
    public function get(CrmDeal $deal): Collection
    {
        return $deal->comments()->with(['user', 'files'])->orderBy('created_at')->get();
    }

    /**
     * @param CrmDeal              $deal
     * @param CreateCommentRequest $request
     *
     * @return CrmComment
     */
    public function create(CrmDeal $deal, CreateCommentRequest $request): CrmComment
    {
        /** @var CrmComment $comment */
        $comment = $deal->comments()->create([
            'message' => $request->message,
            'user_id' => $request->user_id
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
