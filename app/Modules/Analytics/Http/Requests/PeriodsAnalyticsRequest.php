<?php

namespace App\Modules\Analytics\Http\Requests;

use App\Enums\PeriodsEnum;
use App\Modules\Analytics\Dto\AnalyticsFilterDTO;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PeriodsAnalyticsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'period' => ['required', 'array'],
            'period.from' => ['nullable', 'date'],
            'period.to' => ['nullable', 'date'],
            'period.type' => ['required', 'string', Rule::in(PeriodsEnum::plain())],
            'managers' => ['nullable', 'array'],
            'leaders' => ['nullable', 'array'],
            'analytics' => ['nullable', 'array'],
            'curators' => ['nullable', 'array'],
            'search' => ['nullable', 'string'],
        ];
    }

    public function transform(): AnalyticsFilterDTO
    {
        return new AnalyticsFilterDTO([
            'period' => $this->get('period'),
            'managers' => $this->get('managers'),
            'leaders' => $this->get('leaders'),
            'analytics' => $this->get('analytics'),
            'curators' => $this->get('curators'),
            'search' => $this->get('search'),
        ]);
    }

    /**
     * Prepare inputs for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        if (!$this->period ?? null) {
            return;
        }
        $this->merge([
            'period' => array_merge($this->period, [
                'from' => $this->period['from'] ? Carbon::parse($this->period['from']) : null,
                'to' => $this->period['to'] ? Carbon::parse($this->period['to']) : null,
            ]),
        ]);
    }
}
