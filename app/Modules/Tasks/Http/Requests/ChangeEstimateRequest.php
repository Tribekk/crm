<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Tasks\Dto\Request\Patch\ChangeEstimate\ChangeEstimateDto;
use App\Modules\Tasks\Service\EstimateParser;
use Illuminate\Support\Facades\Auth;

class ChangeEstimateRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Auth::user()->can('changeEstimate', $this->route('task'));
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
        $dto->userId = Auth::user()->id;

        return $dto;
    }
}
