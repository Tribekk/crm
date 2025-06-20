<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\DealComment\CreateCommentRequest;
use App\Service\Comment\CommentFileService;

readonly class DealCommentService
{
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
}
