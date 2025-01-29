<?php

namespace App\Repository\Agent\DTO;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\UploadedFile;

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

}
