<?php

namespace App\Modules\Crm\Modules\Deal\Http\Resources\DealComment;

use App\Helper\FormatterHelper;
use App\Modules\Crm\Models\CrmComment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;

class DealCommentResource extends JsonResource
{
    public function __construct(
        private readonly CrmComment $crmComment,
    )
    {
        parent::__construct($this->crmComment);
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->crmComment->id,
            'prepareHtmlMessage' => FormatterHelper::prepareHtmlText($this->crmComment->message),
            'message' => $this->crmComment->message,
            'createdAt' => $this->crmComment->created_at,
            'updatedAt' => $this->crmComment->updated_at,
            'user' => [
                'id' => $this->crmComment->user->id,
                'fio' => $this->crmComment->user->fio,
            ],
            'files' => $this->crmComment->files->map(fn($file) => [
                'id' => File::basename($file->id),
                'name' => File::basename($file->path),
            ])
        ];
    }
}
