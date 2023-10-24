<?php

namespace App\Http\Requests\Bid;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BidListRequest
 *
 * @property-read int $page Номер страницы
 * @property-read int $itemsPerPage Элементов на страницу
 * @property-read object $filter Фильтр
 * @property-read \App\Models\User $user
 *
 * @package App\Http\Requests\Bid
 * @author yzen.dev
 */
class BidListRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'page' => 'sometimes|int',
            'itemsPerPage' => 'sometimes|int',
            'filter' => 'nullable',
        ];
    }

    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge(
            [
                'user' => auth()->user(),
            ]
        );
    }

}
