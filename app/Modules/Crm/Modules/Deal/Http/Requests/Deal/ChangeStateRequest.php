<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Dto\ChangeStateDto;
use BackedEnum;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeStateRequest extends FormRequest
{
    public function rules(): array
    {
        /** @var CrmBoard $board */
        $board = null;
        $boardId = $this->post('boardId');
        $allowedStates = [];

        if ($boardId) {
            $board = CrmBoard::query()->find($boardId);
        }

        if ($board) {
            $allowedStates = collect($board->type->getStates())->map(function (BackedEnum $state) {
                return $state->value;
            });
        }

        return [
            'boardId' => ['required', 'string', function (string $attribute, string $boardId, Closure $fail) use ($board) {
                if (!$board) {
                    $fail(__('Воронка не найдена'));
                }
            }],
            'state' => ['required', 'string', Rule::in($allowedStates), function ($attribute, string $state, Closure $fail) use ($board) {
                if ($board?->id === $this->getDeal()->board_id && $state === $this->getDeal()->state) {
                    $fail(__('Уже находится в указанном статусе'));
                }
            }],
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
        $dto->board_id = $this->input('boardId');
        $dto->state = $this->input('state');

        return $dto;
    }
}
