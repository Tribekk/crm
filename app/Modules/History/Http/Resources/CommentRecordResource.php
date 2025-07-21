<?php

namespace App\Modules\History\Http\Resources;

use App\Enums\CrmEventEnum;
use App\Helper\FormatterHelper;
use App\Models\TaskType;
use App\Models\User;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Enums\TaskStatus;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLog;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class CommentRecordResource extends JsonResource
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
            'event' => $this->getEvent(),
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

    /**
     * @return CrmEventEnum|null
     */
    private function getEvent(): CrmEventEnum|null
    {
        return match ($this->comment->commentable_type) {
            CrmDeal::class => CrmEventEnum::DEAL_COMMENT,
            CrmCompany::class => CrmEventEnum::COMPANY_COMMENT,
            Task::class => CrmEventEnum::TASK_COMMENT,
            default => null,
        };
    }
}
