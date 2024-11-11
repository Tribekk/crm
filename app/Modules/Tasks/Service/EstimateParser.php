<?php

namespace App\Modules\Tasks\Service;

class EstimateParser
{
    public function toMinutes(string $estimateString): int
    {
        preg_match($this->getRegexp(), $estimateString, $matches);

        $days = (int)($matches[1] ?? null);
        $hours = (int)($matches[2] ?? null);
        $minutes = (int)($matches[3] ?? null);

        return ($days * 24 * 60) + ($hours * 60) + ($minutes);
    }

    public function toString(?int $minutes): string
    {
        $minutes = is_null($minutes) ? 0 : $minutes;
        $days = intdiv($minutes, (24 * 60));
        $hours = intdiv(($minutes - ($days * 24 * 60)), 60);
        $minutes = $minutes - ($days * 24 * 60) - ($hours * 60);

        $partials = array_filter([
            $days ? sprintf('%dд', $days) : '',
            $hours ? sprintf('%dч', $hours) : '',
            $minutes ? sprintf('%dм', $minutes) : '',
        ]);

        if (empty($partials)) {
            return '';
        }

        return implode(' ', $partials);
    }

    private function getRegexp(): string
    {
        return '/\s*(?:(\d+)д\s*)?(?:(\d+)ч\s*)?(?:(\d+)м\s*)?/ui';
    }
}
