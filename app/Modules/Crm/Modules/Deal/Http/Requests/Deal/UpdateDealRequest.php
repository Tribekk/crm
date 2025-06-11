<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmState;
use Illuminate\Validation\Rule;

/**
 * Class UpdateDealRequest
 *
 * @property-read CrmDeal $deal
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateDealRequest extends CreateDealRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        return array_merge($rules, [
            'state.id' => ['required', 'string', Rule::exists(CrmState::class, 'id')],
        ]);
    }
}
