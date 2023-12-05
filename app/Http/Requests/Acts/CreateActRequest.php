<?php

namespace App\Http\Requests\Acts;

use Carbon\Carbon;
use App\Models\AgentAct;
use App\Models\AgentUser;
use Illuminate\Validation\Rule;
use App\Enums\BankAgreementTargetEnum;
use App\Repository\Agent\DTO\CreateActDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * @property-read int          $year
 * @property-read int          $month
 * @property-read float        $commission
 * @property-read float        $sum
 * @property-read int          $count
 * @property-read string       $agreementTarget
 * @property-read int          $agentId
 * @property-read UploadedFile $actFile
 * @property-read AgentUser    $agentUser
 */
class CreateActRequest extends FormRequest
{
    
    /**
     * @return string[]
     */
    public function rules(): array
    {
        $actRule = function ($attribute, $value, $fail) {
            $date = Carbon::createFromDate($this->year, $this->month, 1)->startOfMonth();
            $exists = AgentAct::query()
                ->where('date', $date)
                ->where('agent_id', $this->agentId)
                ->where('agreement_target', $this->agreementTarget)
                ->exists();
            
            if ($exists) {
                $fail('На указанную дату для данного агента акт уже существует');
            }
        };
        return [
            'year' => ['required', 'integer'],
            'month' => ['required', 'integer', Rule::in(range(1, 12))],
            'commission' => ['required', 'numeric'],
            'sum' => ['required', 'numeric'],
            'count' => ['required', 'integer'],
            'agreementTarget' => ['required', Rule::in(BankAgreementTargetEnum::toArray())],
            'agentId' => ['required', 'integer', Rule::exists('agent_users', 'id')],
            'actFile' => ['required', 'file', $actRule],
            'agentUser' => ['required'],
        ];
    }
    
    /**
     * @return \App\Repository\Agent\DTO\CreateActDTO
     */
    public function toCreateActDTO(): CreateActDTO
    {
        $dto = new CreateActDTO();
        
        $dto->year = $this->year;
        $dto->month = $this->month;
        $dto->commission = $this->commission;
        $dto->sum = $this->sum;
        $dto->count = $this->count;
        $dto->agreement_target = BankAgreementTargetEnum::from($this->agreementTarget);
        $dto->agent_id = $this->agentId;
        $dto->actFile = $this->actFile;
        
        return $dto;
    }
    
    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge(
            [
                'year' => $this->year ? intval($this->year) : null,
                'month' => $this->month ? intval($this->month) : null,
                'commission' => $this->commission ? floatval($this->commission) : null,
                'sum' => $this->sum ? floatval($this->sum) : null,
                'count' => $this->count ? intval($this->count) : null,
                'agentId' => $this->agentId ? intval($this->agentId) : null,
                'agentUser' => $this->agentId ? AgentUser::query()->find($this->agentId) : null,
            ]
        );
    }
    
    
}