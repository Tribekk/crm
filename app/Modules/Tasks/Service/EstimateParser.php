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

    private function getRegexp(): string
    {
        return '/\s*(?:(\d+)д\s*)?(?:(\d+)ч\s*)?(?:(\d+)м\s*)?/ui';
    }

    public function toString(?int $seconds): string
    {
        $seconds = is_null($seconds) ? 0 : $seconds;
        $days = intdiv($seconds, (24 * 60 * 60));
        $hours = intdiv(($seconds - ($days * 24 * 60 * 60)), 60 * 60);
        $minutes = intdiv(($seconds - ($days * 24 * 60 * 60) - ($hours * 60 * 60)), 60);
        $seconds = $seconds - ($days * 24 * 60 * 60) - ($hours * 60 * 60) - ($minutes * 60);

        $partials = array_filter([
            $days ? sprintf('%dд', $days) : '',
            $hours ? sprintf('%dч', $hours) : '',
            $minutes ? sprintf('%dм', $minutes) : '',
            $seconds ? sprintf('%dс', $seconds) : '',
        ]);

        if (empty($partials)) {
            return '';
        }

        return implode(' ', $partials);
    }

    public function stopwatch(?int $seconds): string
    {
        $seconds = is_null($seconds) ? 0 : $seconds;
        $days = intdiv($seconds, (24 * 60 * 60));
        $hours = intdiv(($seconds - ($days * 24 * 60 * 60)), 60 * 60);
        $minutes = intdiv(($seconds - ($days * 24 * 60 * 60) - ($hours * 60 * 60)), 60);
        $seconds = $seconds - ($days * 24 * 60 * 60) - ($hours * 60 * 60) - ($minutes * 60);

        $partials = array_filter([
            $days ? sprintf('%dд ', $days) : '',
            $hours ? sprintf('%02d:', $hours) : '',
            sprintf('%02d:', $minutes),
            sprintf('%02d', $seconds),
        ]);

        return implode('', $partials);
    }

    public function stopwatchByMinutes(?int $minutes): string
    {
        if (empty($minutes)) {
            return '0:00';
        }
        $hours = intdiv($minutes, 60);
        $minutes = abs($minutes - ($hours * 60));

        $partials = [
            $hours,
            sprintf('%02d', $minutes),
        ];

        return implode(':', $partials);
    }
}
