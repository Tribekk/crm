<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;
use DateTime;

class RecordsDTO
{
    public ?string $grn;
    public ?string $name;
    public ?string $regName;
    public ?string $regCode;
    public ?DateTime $date;

    /**
     * Привести к классу RecordsDTO
     *
     * @param $args
     *
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        $this->grn = $args->grn ?? null;
        $this->name = $args->name ?? null;
        $this->regName = $args->regName ?? null;
        $this->regCode = $args->regCode ?? null;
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
