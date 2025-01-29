<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class NewsListRequest
 *
 * @property-read int    $page         Номер страницы
 * @property-read int    $itemsPerPage Элементов на страницу
 * @property-read object $filter       Фильтр
 *
 * @package App\Http\Requests\Bid
 * @author  yzen.dev
 */
class NewsListRequest extends FormRequest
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

}
