<?php

namespace App\Http\Requests\PurchaseSearch;

use App\Http\Dto\Role\CreateRoleDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SearchRequest
 *
 * @property-read string $link
 *
 * @package App\Http\Requests\PurchaseSearch
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class SearchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'link' => 'required|string',
        ];
    }
}
