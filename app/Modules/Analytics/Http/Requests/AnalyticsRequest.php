<?php

namespace App\Modules\Analytics\Http\Requests;

use App\Modules\Analytics\Dto\AnalyticsFilterDTO;
use Illuminate\Foundation\Http\FormRequest;

class AnalyticsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'year' => ['required', 'int'],
            'month' => ['required', 'int'],
            'managers' => ['nullable', 'array'],
            'leaders' => ['nullable', 'array'],
            'profileTypes' => ['nullable', 'array'],
            'issuedTypes' => ['nullable', 'array'],
        ];
    }

    public function transform(): AnalyticsFilterDTO
    {
        return new AnalyticsFilterDTO([
            'year' => $this->get('year'),
            'month' => $this->get('month'),
            'managers' => $this->get('managers'),
            'leaders' => $this->get('leaders'),
            'profileTypes' => $this->get('profileTypes'),
            'issuedTypes' => $this->get('issuedTypes'),
        ]);
    }
}
