<?php

namespace App\Modules\Tasks\Http\Resources;

use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Tasks\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskTargetResource extends JsonResource
{
    public function __construct(
        private readonly Task $task,
    )
    {
        parent::__construct($this->task);
    }

    public function toArray(Request $request): TaskTargetDealResource|TaskTargetCompanyResource|TaskTargetUserResource|array
    {
        if ($this->task->taskable instanceof CrmDeal) {
            /** @var CrmDeal $deal */
            $deal = $this->task->taskable;
            return (new TaskTargetDealResource($deal));
        }
        if ($this->task->taskable instanceof CrmCompany) {
            /** @var CrmCompany $company */
            $company = $this->task->taskable;
            return (new TaskTargetCompanyResource($company));
        }
        if ($this->task->taskable instanceof User) {
            /** @var User $user */
            $user = $this->task->taskable;
            return (new TaskTargetUserResource($user));
        }
        return [
            'id' => $this->task->taskable_id,
            'title' => $this->task->taskable_id,
        ];
    }
}
