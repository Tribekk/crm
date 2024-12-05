<?php

namespace App\Modules\Analytics\Http\Requests;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Foundation\Http\FormRequest;

class CreatedBidsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'year' => ['required', 'int'],
            'month' => ['required', 'int'],
        ];
    }

    public function transform(): FilterDTO
    {
        return new FilterDTO([
            'year' => $this->get('year'),
            'month' => $this->get('month'),
        ]);
    }
}
