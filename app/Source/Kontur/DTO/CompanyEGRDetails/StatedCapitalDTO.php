<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;
use DateTime;

class StatedCapitalDTO
{
    public float $sum = 0.0;
    public ?DateTime $date;

    /**
     * Привести к классу StatedCapitalDTO
     *
     * @param $args
     *
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        $this->sum = ($args->sum ?? 0.0);
        $this->date = isset($args->date) ? Carbon::createFromFormat('Y-m-d', $args->date) : null;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
