<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Tasks\Dto\Request\Patch\ChangeIsUrgency\ChangeIsUrgencyDto;
use Illuminate\Support\Facades\Auth;

class ChangeIsUrgencyRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Auth::user()->can('changeIsUrgency', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'isUrgency' => ['required', 'boolean'],
        ];
    }

    public function getTransformerClass(): string
    {
        return ChangeIsUrgencyDto::class;
    }

    public function transform(): ChangeIsUrgencyDto
    {
        /** @var ChangeIsUrgencyDto $dto */
        $dto = parent::transform();
        $dto->userId = Auth::user()->id;
        return $dto;
    }
}
