<?php

namespace App\Service\Bid\DTO;

use Carbon\Carbon;

class LicenseDto
{
    /**
     * Утверждена ли лицензия
     *
     * @var bool
     */
    public bool $is_accepted;
    /**
     * Номер лицензии
     *
     * @var null|string
     */
    public ?string $number = null;
    /**
     * Орган, выдавший лицензию
     *
     * @var null|string
     */
    public ?string $issuer = null;
    /**
     * Ресурс
     *
     * @var null|string
     */
    public ?string $source = null;
    /**
     * Дата
     *
     * @var null|\Carbon\Carbon
     */
    public ?Carbon $date = null;
    /**
     * Дата начала действия лицензии
     *
     * @var null|\Carbon\Carbon
     */
    public ?Carbon $date_start = null;
    /**
     * Дата окончания действия лицензии
     *
     * @var null|\Carbon\Carbon
     */
    public ?Carbon $date_end = null;
    /**
     * Статус лицензии
     *
     * @var null|string
     */
    public ?string $status = null;
    /**
     * Адреса
     *
     * @var string[]
     */
    public array $addresses = [];
    /**
     * Виды деятельности
     *
     * @var string[]
     */
    public array $services = [];
    /**
     * Вид деятельности
     *
     * @var null|string
     */
    public ?string $activity = null;
    
    /**
     * @param null|string|\Carbon\Carbon $value
     *
     * @return void
     */
    public function setDateAttribute(null|string|Carbon $value): void
    {
        if (is_string($value)) {
            $this->date = Carbon::parse($value);
            return;
        }
        $this->date = $value;
    }
    
    /**
     * @param null|string|\Carbon\Carbon $value
     *
     * @return void
     */
    public function setDateEndAttribute(null|string|Carbon $value): void
    {
        if (is_string($value)) {
            $this->date_end = Carbon::parse($value);
            return;
        }
        $this->date_end = $value;
    }
    
    /**
     * @param null|string|\Carbon\Carbon $value
     *
     * @return void
     */
    public function setDateStartAttribute(null|string|Carbon $value): void
    {
        if (is_string($value)) {
            $this->date_start = Carbon::parse($value);
            return;
        }
        $this->date_start = $value;
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}