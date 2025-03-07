<?php

namespace App\Modules\Crm\Modules\Bid\Http\Requests;

use App\Enums\BidTypeEnum;
use App\Enums\ContractTypeEnum;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property-read integer $product
 * @property-read integer $type
 * @property-read Carbon  $finishDate
 * @property-read float   $sum
 * @property-read ?string $purchase
 */
class CreateBidRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'product' => ['required', 'int', Rule::in(array_values(ContractTypeEnum::toArray()))],
            'type' => ['required', 'int', Rule::in(array_values(BidTypeEnum::toArray()))],
            'finishDate' => ['required', 'date'],
            'sum' => ['required', 'numeric'],
            'purchase' => ['nullable', 'string'],
        ];
    }
}
