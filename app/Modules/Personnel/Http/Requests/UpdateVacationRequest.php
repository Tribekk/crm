<?php

namespace App\Modules\Personnel\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class AddCommentRequest
 *
 * @property-read string $userId
 * @property-read Carbon $date
 *
 * @package App\Modules\Tasks\Http\Requests
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateVacationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'userId' => ['required', 'string'],
        ];
    }

    /**
     * Prepare inputs for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'date' => Carbon::parse($this->date)
        ]);
    }
}
