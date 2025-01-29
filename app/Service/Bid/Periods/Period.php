<?php

namespace App\Service\Bid\Periods;

/**
 *
 */
class Period
{
    /**
     * @param int $year
     * @param int $quarter
     */
    public function __construct(
        public int $year,
        public int $quarter
    )
    {

    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toString();
    }

    /**
     * e.g. 2022_4
     *
     * @return string
     */
    public function toString(): string
    {
        return sprintf('%d_%d', $this->year, $this->quarter);
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return ['year' => $this->year, 'quarter' => $this->quarter];
    }

    /**
     * @param int $amount
     *
     * @return Period
     */
    public function subQuarters(int $amount): self
    {
        for ($i = 0; $i < $amount; $i++) {
            $this->quarter--;

            if ($this->quarter == 0) {
                $this->quarter = 4;
                $this->year--;
            }
        }

        return $this;
    }

    /**
     * Вернет год с четвертым кварталом, если не текущий год
     *
     * @param int $amount
     *
     * @return Period
     */
    public function subYears(int $amount): self
    {
        $this->year -= $amount;
        if ($amount >= 1) {
            $this->quarter = 4;
        }
        return $this;
    }

    /**
     * @param Period $period
     *
     * @return bool
     */
    public function equals(Period $period): bool
    {
        return $this->year === $period->year
            && $this->quarter === $period->quarter;
    }

    /**
     * Greater than
     *
     * @param Period $period
     *
     * @return bool
     */
    public function gt(Period $period): bool
    {
        if ($this->year > $period->year) {
            return true;
        }
        if ($this->year === $period->year) {
            return $this->quarter > $period->quarter;
        }
        return false;
    }
}
