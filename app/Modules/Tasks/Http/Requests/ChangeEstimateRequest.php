<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Helpers\Yo;
use App\Modules\Tasks\Dto\Request\Patch\ChangeEstimate\ChangeEstimateDto;
use App\Modules\Tasks\Service\EstimateParser;

class ChangeEstimateRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Yo::user()->can('changeEstimate', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'estimateString' => ['required', 'string'],
        ];
    }

    public function getTransformerClass(): string
    {
        return ChangeEstimateDto::class;
    }

    public function transform(): ChangeEstimateDto
    {
        /** @var ChangeEstimateDto $dto */
        $dto = parent::transform();

        $dto->estimateInMinutes = (new EstimateParser())->toMinutes($this->get('estimateString'));
        $dto->userId = Yo::user()->id;

        return $dto;
    }
}
