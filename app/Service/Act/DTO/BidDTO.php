<?php

namespace App\Service\Agent\Acts\DTO;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class BidDTO implements Arrayable
{
    use ArrayableDTO;
    
    public string $number_request;
    public int $bg_type;
    public string $release_date;
    public string $principal_full_name;
    public string $principal_inn;
    public float $exec_sum;
    public float $final_commission;
    public float $final_reward;
    public float $reward_percent;
    public float $final_reward_percent;
    public array $sub_rewards;
    
}
