<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Helpers\Yo;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use App\Modules\Tasks\Service\EstimateParser;

class ChangeResponsibleUserRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Yo::user()->can('changeResponsible', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'responsibleUser.id' => ['required', 'string', 'exists:users,id'],
            'estimateString' => ['required', 'string'],
            'message' => ['nullable', 'string'],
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

        $dto->estimateInMinutes = (new EstimateParser())->toMinutes($this->get('estimateString'));
        $dto->userId = Yo::user()->id;

        return $dto;
    }
}
