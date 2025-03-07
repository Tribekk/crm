<?php

namespace App\Modules\Crm\Modules\Bid\Http\Requests;

use App\Enums\BidStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property-read integer $parent_bid_id
 * @property-read integer $bid_id
 * @property-read string  $bank
 * @property-read integer $status
 */
class BidStatusChangeRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parent_bid_id' => ['required', 'int'],
            'bid_id' => ['required', 'int'],
            'bank' => ['required', 'string'],
            'status' => ['required', 'int', Rule::in(array_values(BidStatusEnum::toArray()))],
        ];
    }
}
