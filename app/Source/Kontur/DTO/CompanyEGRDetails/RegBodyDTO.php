<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;
use DateTime;

class RegBodyDTO
{
    public ?string $nalogCode;
    public ?string $nalogName;
    public ?string $nalogRegAddress;
    public ?DateTime $date;

    /**
     * Привести к классу RegBodyDTO
     *
     * @param $args
     *
     */
    public function transform($args)
    {
        if (empty($args)) {
            return;
        }
        $this->nalogCode = $args->nalogCode ?? null;
        $this->nalogName = $args->nalogName ?? null;
        $this->nalogRegAddress = $args->nalogRegAddress ?? null;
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
