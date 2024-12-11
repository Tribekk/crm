<?php

namespace App\Modules\Analytics\Http\Requests;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Foundation\Http\FormRequest;

class DesktopRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'from' => ['required', 'date'],
            'to' => ['required', 'date'],
        ];
    }

    public function transform(): FilterDTO
    {
        return new FilterDTO([
            'from' => $this->get('from'),
            'to' => $this->get('to'),
        ]);
    }
}
