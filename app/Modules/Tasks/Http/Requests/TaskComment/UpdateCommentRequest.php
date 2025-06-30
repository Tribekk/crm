<?php

namespace App\Modules\Tasks\Http\Requests\TaskComment;

use App\Modules\Crm\Models\CrmComment;
use App\Modules\FileCloud\Dto\CompanyBased\Request\DirectoryPartialsDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

/**
 * Class AddCommentRequest
 *
 * @property-read string     $message
 * @property-read array|null $prepareAttachments
 * @property-read string     $userId
 *
 * @package App\Modules\Tasks\Http\Requests\TaskComment
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateCommentRequest extends CreateCommentRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return !empty($this->comment) && $this->comment->user_id === Auth::user()->id;
    }
}
