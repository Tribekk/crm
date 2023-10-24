<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

class CompanyStatusDTO
{
    /** @var string Статус организации */
    public string $statusString = '';
    public ?string $date = null;

    /** @var bool Является ли ликвидированной */
    public bool $dissolved;

    /** @var bool Находится ли в процессе ликвидации */
    public bool $dissolving;

    /** @var bool Является ли банкротом */
    public bool $bankrupting;

    /** @var bool Находится в стадии реорганизации */
    public bool $reorganizing;

    /**
     * Привести к классу CompanyDataDTO
     *
     * @param mixed $args
     *
     */
    public function transform(mixed $args)
    {
        $this->statusString = $args->statusString ?? '';
        $this->dissolved = $args->dissolved ?? false;
        $this->dissolving = $args->dissolving ?? false;
        $this->bankrupting = $args->bankrupting ?? false;
        $this->reorganizing = $args->reorganizing ?? false;
        $this->date = $args->date ?? null;
    }

    /**
     * Является ли компания активной
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return !$this->reorganizing
            && !$this->dissolving
            && !$this->dissolved;
    }

    /**
     * Является ли компания банкротом
     *
     * @return bool
     */
    public function isBankrupting(): bool
    {
        return $this->bankrupting;
    }

    /**
     * Является ли ЮЛ Действующим или
     * Юридическим лицом принято решение об изменении места нахождения или
     * Юридическое лицо находится в процессе реорганизации в форме присоединения к нему других юридических лиц
     *
     * @return bool
     */
    public function isProceed(): bool
    {
        return $this->isActual() || $this->isChangeLocation() || $this->isProcessOfReorganization();
    }

    /**
     * Является ли ЮЛ Действующим
     *
     * @return bool
     */
    public function isActual(): bool
    {
        return $this->statusString === 'Действующее';
    }

    /**
     * Юридическим лицом принято решение об изменении места нахождения
     *
     * @return bool
     */
    public function isChangeLocation(): bool
    {
        return $this->statusString === 'Юридическим лицом принято решение об изменении места нахождения';
    }

    /**
     * Юридическое лицо находится в процессе реорганизации в форме присоединения к нему других юридических лиц
     *
     * @return bool
     */
    public function isProcessOfReorganization(): bool
    {
        return $this->statusString === 'Юридическое лицо находится в процессе реорганизации в форме присоединения к нему других юридических лиц';
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }

}
