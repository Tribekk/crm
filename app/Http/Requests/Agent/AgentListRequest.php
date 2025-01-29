<?php

namespace App\Http\Requests\Agent;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class BidListRequest
 *
 * @property-read int    $page         Номер страницы
 * @property-read int    $itemsPerPage Элементов на страницу
 * @property-read object $filter       Фильтр
 *
 * @package App\Http\Requests\Agent
 * @author  yzen.dev
 */
class AgentListRequest extends FormRequest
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
