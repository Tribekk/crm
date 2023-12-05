<?php

namespace App\Http\Requests\Bid;

use App\Enums\BankSlugEnum;
use Illuminate\Validation\Rule;

class HitTheRoadRequest
{
    public array $selectedBanks = [];

    /**
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'selectedBanks' => ['required', 'array', Rule::in(BankSlugEnum::toArray())],
        ];
    }
}
