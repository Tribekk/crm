<?php

namespace App\Service\Act\DTO;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class StatisticsDTO implements Arrayable
{
    use ArrayableDTO;

    public int $count = 0;

    public float $exec_sum = 0.0;

    public float $final_commission = 0.0;

    public float $total_reward_value = 0.0;

    public float $bank_commission = 0.0;
}
