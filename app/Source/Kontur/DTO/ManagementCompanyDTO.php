<?php

namespace App\Source\Kontur\DTO;

use Carbon\Carbon;
use DateTime;

class ManagementCompanyDTO
{
    public ?string $name = null;
    public ?string $inn = null;
    public ?string $ogrn = null;
    public ?DateTime $date = null;
    public ?DateTime $firstDate = null;
    public bool $isInaccuracy = false;
    public ?DateTime $inaccuracyDate = null;

    /**
     * @param $args
     *
     */
    public function transform($args)
    {
        $this->name = $args['name'] ?? null;
        $this->inn = $args['inn'] ?? null;
        $this->ogrn = $args['ogrn'] ?? null;
        $this->date = isset($args['date']) ? Carbon::parse($args['date']) : null;
        $this->firstDate = isset($args['firstDate']) ? Carbon::parse($args['firstDate']) : null;
        $this->isInaccuracy = $args['isInaccuracy'] ?? false;
        $this->inaccuracyDate = isset($args['inaccuracyDate']) ? Carbon::parse($args['inaccuracyDate']) : null;
    }

}
