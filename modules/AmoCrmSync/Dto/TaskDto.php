<?php

namespace Modules\AmoCrmSync\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Crm\Models\CrmDeal;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class TaskDto implements Arrayable
{
    use ArrayableDTO;

    public int $amo_crm_id;
    public Carbon $amo_crm_updated_at;
    public string $status;
    public string $type_id;
    public string $title;
    public string $message;
    public string|null $comment = null;
    public string $author_id;
    public string|null $author_leader_id = null;
    public string $responsible_id;
    public string|null $responsible_curator_id = null;
    public Carbon $created_at;
    public Carbon $updated_at;
    public Carbon|null $planned_date = null;
    public Carbon|null $finish_date = null;
    public Carbon|null $start_date = null;
    public Carbon|null $responsible_date = null;
    public string $taskable_type = CrmDeal::class;
    public string $taskable_id;
    public bool $is_viewed_by_responsible_user = true;
    public bool $is_viewed_by_author = true;
    public int $estimate_in_minutes;
    public array $user_chain = [];

}
