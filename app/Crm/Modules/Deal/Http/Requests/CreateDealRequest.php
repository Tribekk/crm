<?php

namespace App\Crm\Modules\Deal\Http\Requests;

use App\Crm\Models\CrmBoard;
use App\Crm\Modules\Deal\Dto\CreateDealDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateDealRequest extends FormRequest
{
    public function rules(): array
    {
        /** @var CrmBoard $board */
        $board = null;
        $boardId = $this->post('board')['id'] ?? null;
        $allowedStates = [];

        if ($boardId) {
            $board = CrmBoard::query()->find($boardId);
        }

        if ($board) {
            $allowedStates = collect($board->type->getStates())->map(function (\BackedEnum $state) {
                return $state->value;
            });
        }

        return [
            'title' => ['required', 'string'],
            'sum' => ['required', 'numeric'],
            'boardId' => ['required', 'string', function (string $attribute, string $boardId, \Closure $fail) use ($board) {
                if (!$board) {
                    $fail(__('Воронка не найдена'));
                }
            }],
            'companyId' => ['required', 'string', 'exists:crm_companies,id'],
            'responsibleUserId' => ['required', 'string', 'exists:users,id'],
            'state' => ['required', 'string', Rule::in($allowedStates)],
        ];
    }

    public function toCreateDealDto(): CreateDealDto
    {
        $dto = new CreateDealDto();

        $dto->title = $this->input('title');
        $dto->sum = $this->input('sum');
        $dto->board_id = $this->input('boardId');
        $dto->company_id = $this->input('companyId');
        $dto->responsible_user_id = $this->input('responsibleUserId');
        $dto->state = $this->input('state');

        return $dto;
    }
}
