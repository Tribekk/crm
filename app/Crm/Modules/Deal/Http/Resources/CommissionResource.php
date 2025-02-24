<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmDealCommission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommissionResource extends JsonResource
{
    public function __construct(
        private readonly CrmDealCommission $commission,
    )
    {
        parent::__construct($commission);
    }

    public function toArray(Request $request): array
    {
        return [
            'rate' => round($this->commission->rate, 2),
            'commission' => round($this->commission->commission, 2),
            'commissionPaymentStatus' => $this->commission->commission_payment_status,
            'budgetCompany' => round($this->commission->budget_company, 2),
            'budget' => round($this->commission->budget, 2),
            'budgetPaymentStatus' => $this->commission->budget_payment_status,
        ];
    }
}
