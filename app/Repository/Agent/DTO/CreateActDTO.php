<?php

namespace App\Repository\Agent\DTO;

use Illuminate\Http\UploadedFile;
use App\Enums\BankAgreementTargetEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CreateActDTO implements Arrayable
{
    use ArrayableDTO;
    
    public int $agent_id;
    public float $sum;
    public int $count;
    public float $commission;
    public UploadedFile $actFile;
    
    public int $year;
    public int $month;
    public BankAgreementTargetEnum $agreement_target;
    
}