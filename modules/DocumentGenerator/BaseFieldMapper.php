<?php

namespace Modules\DocumentGenerator;

use App\Helpers\Formatters;
use Carbon\Carbon;
use Modules\DocumentGenerator\Enum\FieldEnum;

class BaseFieldMapper
{
    use Formatters;

    public function getField(string $field): string
    {
        return match ($field) {
            FieldEnum::CURRENT_DATE->value => Carbon::now()->format('d.m.Y'),
            FieldEnum::CURRENT_DATE_FULL_TEXT->value => $this->generateFullTextDate(Carbon::now()),
            FieldEnum::CURRENT_MONTH_FULL_TEXT->value => $this->generateFullTextMonth(Carbon::now()),
            FieldEnum::NUMBER->value => 666,
            default => '',
        };
    }

    public function getBlock(string $block): ?array
    {
        return [[]];
    }
}
