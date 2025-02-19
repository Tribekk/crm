<?php

namespace App\Crm\Modules\Deal\Http\Resources;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealMail;
use App\Crm\Models\CrmEntity;
use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Opekunov\Centrifugo\Centrifugo;

class DealMailCollectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'email' => $this->resource['email'],
            'items' => DealMailResource::collection($this->resource['items']),
        ];
    }
}
