<?php

namespace App\Modules\Personnel\Http\Requests;

use App\Helper\Helper;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateDepartmentIncomeRequest
 *
 * @property-read float|null $income_plan
 *
 * @package App\Modules\Personnel\Http\Requests
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateDepartmentIncomeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'income_plan' => ['nullable', 'numeric'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'income_plan' => Helper::toFloat($this->income_plan)
        ]);
    }
}
