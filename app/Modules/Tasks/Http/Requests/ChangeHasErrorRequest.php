<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Tasks\Dto\Request\Patch\ChangeHasError\ChangeHasErrorDto;
use Illuminate\Support\Facades\Auth;

class ChangeHasErrorRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Auth::user()->can('changeHasError', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'hasError' => ['required', 'boolean'],
        ];
    }

    public function getTransformerClass(): string
    {
        return ChangeHasErrorDto::class;
    }

    public function transform(): ChangeHasErrorDto
    {
        /** @var ChangeHasErrorDto $dto */
        $dto = parent::transform();
        $dto->userId = Auth::user()->id;
        return $dto;
    }
}
