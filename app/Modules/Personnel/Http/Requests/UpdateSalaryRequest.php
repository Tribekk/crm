<?php

namespace App\Modules\Personnel\Http\Requests;

use App\Modules\Personnel\Http\Repository\Dto\SalaryDto;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateSalaryRequest
 *
 * @property-read string      $user_id
 * @property-read Carbon      $period
 * @property-read float|null  $salary
 * @property-read float|null  $advance
 * @property-read Carbon|null $advance_paid_for
 * @property-read float|null  $official_salary
 * @property-read float|null  $balance
 * @property-read float|null  $paid
 * @property-read Carbon|null $paid_for
 *
 * @package App\Modules\Tasks\Http\Requests
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateSalaryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'string'],
            'period' => ['required', 'date'],
            'salary' => ['nullable', 'numeric'],
            'advance' => ['nullable', 'numeric'],
            'advance_paid_for' => ['nullable', 'date'],
            'official_salary' => ['nullable', 'numeric'],
            'balance' => ['nullable', 'numeric'],
            'paid' => ['nullable', 'numeric'],
            'paid_for' => ['nullable', 'date'],
        ];
    }

    public function toSalaryDto(): SalaryDto
    {
        $dto = new SalaryDto($this->user_id, $this->period);
        $dto->salary = $this->salary;
        $dto->advance = $this->advance;
        $dto->advancePaidFor = $this->advance_paid_for;
        $dto->officialSalary = $this->official_salary;
        $dto->balance = $this->balance;
        $dto->paid = $this->paid;
        $dto->paidFor = $this->paid_for;
        return $dto;
    }
}
