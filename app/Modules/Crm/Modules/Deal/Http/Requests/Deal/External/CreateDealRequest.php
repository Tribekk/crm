<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal\External;

use App\Modules\Crm\Models\CrmDeal;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateDealRequest
 *
 * @property-read CrmDeal $deal
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateDealRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type' => ['required', 'string'],
            // 'phone' => ['required', 'string'],
            'productType' => ['required_if:type:bg', 'string'],
            // 'productPurpose' => ['required_if:type:bg', 'string'],
            // 'sum' => ['required_if:type:bg', 'string'],
            // 'legalForm' => ['required_if:type:credit', 'string'],
            // 'inn' => ['required_if:type:credit', 'string', 'regex:/^([\d]{10})$|^([\d]{12})$/i'],
            // 'period' => ['required_if:type:credit', 'string'],
            // 'revenue' => ['required_if:type:credit', 'string'],
            'email' => ['nullable', 'string'],
        ];
    }
}
