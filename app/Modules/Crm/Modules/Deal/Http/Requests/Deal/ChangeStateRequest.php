<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmState;
use App\Modules\Crm\Modules\Deal\Dto\ChangeStateDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeStateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'stateId' => ['required', 'string', Rule::exists(CrmState::class, 'id')],
        ];
    }

    private function getDeal(): ?CrmDeal
    {
        /** @var CrmDeal $deal */
        $deal = $this->route('deal');
        return $deal;
    }

    public function toChangeStateDto(): ChangeStateDto
    {
        $dto = new ChangeStateDto();
        $dto->id = $this->getDeal()->id;
        $dto->state_id = $this->input('stateId');
        return $dto;
    }
}
