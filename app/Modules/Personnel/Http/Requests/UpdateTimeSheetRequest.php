<?php

namespace App\Modules\Personnel\Http\Requests;

use App\Modules\Personnel\Enums\TimeSheetType;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class AddCommentRequest
 *
 * @property-read string   $userId
 * @property-read Carbon   $date
 * @property-read string   $type
 * @property-read int|null $hours
 *
 * @package App\Modules\Tasks\Http\Requests
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateTimeSheetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'userId' => ['required', 'string'],
            'type' => ['required', 'string', Rule::in(TimeSheetType::plain())],
            'hours' => ['nullable', 'int'],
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
            'date' => Carbon::parse($this->date),
        ]);
    }
}
