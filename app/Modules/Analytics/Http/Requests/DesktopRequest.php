<?php

namespace App\Modules\Analytics\Http\Requests;

use App\Enums\PeriodsEnum;
use App\Modules\Analytics\Dto\DesktopFilterDTO;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DesktopRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'period' => ['required', 'array'],
            'period.from' => ['nullable', 'date'],
            'period.to' => ['nullable', 'date'],
            'period.type' => ['required', 'string', Rule::in(PeriodsEnum::plain())],
            'managers' => ['nullable', 'array'],
            'managers.selected' => ['nullable', 'array'],
            'managers.type' => ['nullable', 'string', Rule::in('all', 'my', 'list')],
        ];
    }

    public function transform(): DesktopFilterDTO
    {
        return new DesktopFilterDTO([
            'period' => $this->get('period'),
            'managers' => $this->get('managers'),
        ]);
    }

    /**
     * Prepare inputs for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'period' => array_merge($this->period, [
                'from' => $this->period['from'] ? Carbon::parse($this->period['from']) : null,
                'to' => $this->period['to'] ? Carbon::parse($this->period['to']) : null,
            ]),
        ]);
    }
}
