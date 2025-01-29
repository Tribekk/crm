<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use Illuminate\Support\Facades\Auth;

class ChangeResponsibleUserRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Auth::user()->can('changeResponsible', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'responsibleUser.id' => ['required', 'string', 'exists:users,id'],
        ];
    }

    public function getTransformerClass(): string
    {
        return ChangeResponsibleDto::class;
    }

    public function transform(): ChangeResponsibleDto
    {
        /** @var ChangeResponsibleDto $dto */
        $dto = parent::transform();
        $dto->userId = Auth::user()->id;
        return $dto;
    }
}
