<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmDeal;
use BackedEnum;
use Closure;
use Illuminate\Validation\Rule;

/**
 * Class UpdateDealRequest
 *
 * @property-read CrmDeal $deal
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateDealRequest extends CreateDealRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        /** @var CrmBoard $board */
        $board = null;
        $boardId = $this->post('board')['id'] ?? null;
        $allowedStates = [];

        if ($boardId) {
            $board = CrmBoard::query()->find($boardId);
        }

        if ($board) {
            $allowedStates = collect($board->type->getStates())->map(function (BackedEnum $state) {
                return $state->value;
            });
        }

        return array_merge($rules, [
            'state' => ['required', 'string', Rule::in($allowedStates)],
            'board.id' => ['required', 'string', function (string $attribute, string $boardId, Closure $fail) use ($board) {
                if (!$board) {
                    $fail(__('Воронка не найдена'));
                }
            }],
        ]);
    }
}
