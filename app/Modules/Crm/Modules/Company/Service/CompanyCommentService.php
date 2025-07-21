<?php

namespace App\Modules\Crm\Modules\Company\Service;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Modules\Company\Http\Requests\CreateCommentRequest;

readonly class CompanyCommentService
{
    /**
     * @param CrmCompany           $company
     * @param CreateCommentRequest $request
     *
     * @return CrmComment
     */
    public function create(CrmCompany $company, CreateCommentRequest $request): CrmComment
    {
        /** @var CrmComment $comment */
        $comment = $company->comments()->create([
            'message' => $request->message,
            'user_id' => $request->getUserId()
        ]);
        return $comment;
    }
}
