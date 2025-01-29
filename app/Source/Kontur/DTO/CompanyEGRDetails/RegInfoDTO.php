<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;
use DateTime;

class RegInfoDTO
{
    public ?string $regName;
    public ?string $regNum;
    public ?DateTime $ogrnDate;

    /**
     * Привести к классу RegInfoDTO
     *
     * @param $args
     *
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        $this->regName = $args->regName ?? null;
        $this->regNum = $args->regNum ?? null;
        $this->ogrnDate = isset($args->ogrnDate) ? Carbon::createFromFormat('Y-m-d', $args->ogrnDate) : null;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
