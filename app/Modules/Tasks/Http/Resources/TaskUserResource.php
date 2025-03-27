<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Helper\ArrayDotBasedConverter;
use App\Helper\FormatterHelper;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Models\TaskLunchLog;
use App\Modules\Tasks\Repository\TaskRepository;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class TaskUserResource extends JsonResource
{
    public function __construct(
        private readonly User|null $user,
    )
    {
        parent::__construct($this->user);
    }

    public function toArray(Request $request): array
    {
        return [
            'fio' => $this->user->fio ?? null,
            'id' => $this->user->id ?? null
        ];
    }
}
