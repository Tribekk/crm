<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO\CompanyEGRDetails;

use Carbon\Carbon;
use App\Helpers\Helper;
use App\Enums\GenderEnum;

class ShareholderDTO
{
    /** @var string Тип (FL, UL) */
    public string $type = '';
    
    /** @var string Полное наименование или ФИО */
    public string $fullName = '';
    
    /** @var string Пол */
    public string $gender = 'Мужской';
    
    /** @var string ИНН */
    public string $inn = '';
    
    /** @var null|string ОГРН */
    public ?string $ogrn = null;
    
    /** @var null|string Адрес */
    public ?string $address = null;
    
    /** @var \App\Source\Kontur\DTO\CompanyEGRDetails\ShareDTO  Доля в уставном капитале */
    public ShareDTO $share;
    
    /** @var null|\DateTime */
    public ?\DateTime $date;
    
    /** @var null|\DateTime */
    public ?\DateTime $firstDate;
    
    /**
     * Привести к классу ShareholderDTO
     *
     * @param $args
     *
     */
    public function transform($args): void
    {
        if (empty($args)) {
            return;
        }
        if (is_a($args, FounderDTO::class)) {
            $this->plainToClassByFounderDTO($args);
            return;
        }
        $this->type = $args->type ?? 'FL';
        $this->fullName = $args->name ?? $args->fio ?? $args->fullName ?? '';
        $this->gender = $this->getGender();
        $this->inn = $args->innfl ?? $args->inn ?? '';
        $this->ogrn = $args->ogrn ?? null;
        $this->address = $args->address ?? null;
        $this->share = self::getShare($args);
        $this->date = isset($args->date) ? Carbon::createFromFormat('Y-m-d', $args->date) : null;
        $this->firstDate = isset($args->firstDate) ? Carbon::createFromFormat('Y-m-d', $args->firstDate) : null;
    }
    
    /**
     * @return float
     */
    public function getCalculatedSharePercentage(): float
    {
        if ($this->share->percentagePlain) {
            return $this->share->percentagePlain;
        }
        if (!empty($this->share->percentageNominator) && !empty($this->share->percentageDenominator)) {
            return $this->share->percentageNominator / $this->share->percentageDenominator;
        }
        
        return 0;
    }

    /**
     * Получить пол
     *
     * @return string
     */
    public function getGender(): string
    {
        if ($this->type !== 'FL') {
            return 'Мужской';
        }
        
        $gender = Helper::getGenderFromName($this->fullName);
        
        if ($gender->equals(GenderEnum::UNKNOWN())) {
            return 'Мужской';
        }
        
        return $gender->getText();
    }
    
    /**
     * Привести к классу ShareholderDTO из FounderDTO
     *
     * @param FounderDTO $founderDTO
     *
     * @return static
     */
    public function plainToClassByFounderDTO(FounderDTO $founderDTO): void
    {
        $this->type = $founderDTO->type;
        $this->fullName = $founderDTO->fullName;
        $this->inn = $founderDTO->inn;
        $this->ogrn = $founderDTO->ogrn;
        $this->share = $founderDTO->share;
        $this->date = $founderDTO->date;
        $this->firstDate = $founderDTO->firstDate;
    }
    
    /*
     * Доля акционера
     */
    private static function getShare($args): ?ShareDTO
    {
        if (empty($args->capitalSharesPercent)) {
            return new ShareDTO();
        }
        $shareDTO = new ShareDTO();
        $shareDTO->percentagePlain = $args->capitalSharesPercent;
        return $shareDTO;
    }
    
    /**
     * Является ли физическим лицом
     *
     * @return bool
     */
    public function isFL(): bool
    {
        return $this->type === 'FL';
    }
    
    /**
     * Является ли юридическим лицом
     *
     * @return bool
     */
    public function isUL(): bool
    {
        return $this->type === 'UL';
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
