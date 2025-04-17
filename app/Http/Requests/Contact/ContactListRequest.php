<?php

namespace App\Http\Requests\Contact;

use App\Core\Http\Requests\TransformableRequest;
use App\Http\Dto\Contact\CriteriaDto;
use App\Models\User;

/**
 * Class ContactListRequest
 *
 * @package App\Http\Requests\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactListRequest extends TransformableRequest
{
    public function getTransformerClass(): string
    {
        return CriteriaDto::class;
    }

    public function rules(): array
    {
        return [
            'filter' => ['nullable', 'array'],
            'filter.search' => ['nullable', 'string'],
            'sort.direction' => ['nullable', 'string'],
            'sort.column' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1'],
        ];
    }

    protected function prepareForValidation(): void
    {
        /** @var User $user */
        $user = $this->user();
        $this->merge([
            'userId' => $user->id,
            'paginate' => !empty($this->limit) ? ['limit' => $this->limit, 'page' => $this->page ?? 1 ] : null
        ]);
    }
}
