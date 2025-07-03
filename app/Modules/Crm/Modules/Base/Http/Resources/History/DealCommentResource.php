<?php

namespace App\Modules\Crm\Modules\Base\Http\Resources\History;

use App\Enums\CrmEventEnum;
use App\Helper\FormatterHelper;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

/**
 * Class DealCommentResource
 *
 * @package App\Modules\Crm\Modules\Base\Http\Resources\History
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DealCommentResource extends JsonResource
{
    public function __construct(
        private readonly CrmComment $comment,
    )
    {
        parent::__construct($this->comment);
    }

    public function toArray(Request $request): array
    {
        return [
            'event' => CrmEventEnum::DEAL_COMMENT,
            'id' => $this->comment->id,
            'prepareHtmlMessage' => FormatterHelper::prepareHtmlText($this->comment->message),
            'message' => $this->comment->message,
            'createdAt' => $this->comment->created_at,
            'updatedAt' => $this->comment->updated_at,
            'user' => [
                'id' => $this->comment->user->id,
                'fio' => $this->comment->user->getShortFio(),
            ],
            'files' => $this->comment->files->map(fn($file) => [
                'id' => File::basename($file->id),
                'name' => File::basename($file->path),
            ])
        ];
    }
}
