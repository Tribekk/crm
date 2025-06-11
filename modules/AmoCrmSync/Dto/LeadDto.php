<?php

namespace Modules\AmoCrmSync\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealCustomerType;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class LeadDto implements Arrayable
{
    use ArrayableDTO;

    public int $amo_crm_id;
    public string $board_id;
    public string $title;
    public string $responsible_user_id;
    public string $creator_user_id;
    public string $state_id;
    public Carbon $created_at;
    public Carbon $updated_at;
    public Carbon $amo_crm_updated_at;
    public Carbon|null $paid_for = null;

    public string|null $company_id = null;
    public string $customer_type = DealCustomerType::CLIENT->value;

    public string|null $customer_id = null;
    public DealClientType|null $client_type = null;
    public string|null $purchase_number = null;
    public float|null $exec_sum = null;
    public float|null $credit_sum = null;
    public DealProductType|null $product_type = null;
    public DealSourceType|null $source_type = null;
    public DealSourceChannel|null $source_channel = null;
    public string|null $refusal_reason = null;
    public bool|null $has_been_in_analytics = null;
    public string|null $manager_user_id = null;
    public string|null $department_id = null;
    public string|null $note = null;
    public float|null $price = null;
    public array $comments = [];
}
