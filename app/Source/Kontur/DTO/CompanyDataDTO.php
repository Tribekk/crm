<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

use Carbon\Carbon;
use App\Helpers\Helper;
use App\Models\Base\Address;
use Illuminate\Support\Collection;
use ClassTransformer\ClassTransformer;
use App\Service\Address\AddressService;

class CompanyDataDTO
{
    /** @var string Префикс для ИП, полный */
    private const IP_PREFIX_FULL = 'Индивидуальный предприниматель ';
    
    /** @var string Префикс для ИП, короткий */
    private const IP_PREFIX_SHORT = 'ИП ';
    
    public string $inn;
    public string $fullName;
    public string $shortName;
    public string $ogrn;
    public string $legalForm;
    public ?string $kpp = null;
    public ?string $okpo = null;
    public ?string $okato = null;
    public ?string $okfs = null;
    public ?string $oktmo = null;
    public ?string $okogu = null;
    public ?string $okopf = null;
    public ?string $opf = null;
    public ?string $okved = null;
    public ?\DateTime $registrationDate = null;
    public ?\DateTime $nalogRegistrationDate = null;
    public ?\DateTime $createdDate = null;
    public ?\DateTime $dissolutionDate = null;
    public ?Address $address = null;
    public ?string $regionCode = null;
    public CompanyStatusDTO $status;
    public CompanyIndividualDTO $individual;
    public CompanyHistoryDTO $history;
    public $kAddress = null;
    /** @var Collection<CompanyIndividualDTO> */
    public Collection $heads;
    /** @var Collection<ManagementCompanyDTO> */
    public Collection $managementCompanies;

    /**
     * @var AddressGarDto
     */
    public AddressGarDto $addressGar;

    /**
     * Привести к классу CompanyDataDTO
     *
     * @param $args
     *
     * @return static
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function transform($args)
    {
        $this->inn = $args->inn;
        
        $data = $this->isIP() ? $args->IP : $args->UL;
        
        $this->fullName = self::getFullName($this, $data);
        $this->shortName = self::getShortName($this, $data);
        $this->ogrn = $args->ogrn;
        $this->kpp = $data->kpp ?? null;
        $this->okpo = $data->okpo ?? null;
        $this->okato = $data->okato ?? null;
        $this->oktmo = $data->oktmo ?? null;
        $this->okopf = $data->okopf ?? null;
        $this->opf = $data->opf ?? null;
        $this->okfs = $data->okfs ?? null;
        $this->okogu = $data->okogu ?? null;
        $this->registrationDate = self::getRegistrationDate($data);
        
        $this->history = self::getHistory($this, $data);
        $this->heads = self::getHeads($this, $data);
        $this->managementCompanies = self::getManagementCompanies($this, $data);
        
        $this->individual = ClassTransformer::transform(CompanyIndividualDTO::class, [
            'fio' => self::getIndividualFIO($this, $data),
            'position' => self::getIndividualPosition($this, $data),
            'inn' => self::getIndividualINN($this, $data),
            'date' => self::getIndividualDate($this, $data),
            'firstDate' => self::getIndividualFirstDate($this, $data),
        ]);
        
        if ($this->individual->isEmpty() && !$this->history->isEmptyIndividuals()) {
            $this->individual = $this->history->individuals->last();
        }
        $this->createdDate = $this->individual->firstDate;
        
        $this->kAddress = self::getKAddress($this, $data);
        $this->address = self::getAddress($this, $data);
        $this->regionCode = $data->legalAddress->parsedAddressRF->regionCode ?? null;
        $this->legalForm = self::getLegalForm($data);
        $this->status = ClassTransformer::transform(CompanyStatusDTO::class, $data->status);
        $this->addressGar = ClassTransformer::transform(AddressGarDto::class, $data);
        $this->addressGar->inn = $this->inn;

        return $this;
    }
    
    /**
     * Является ли организация ИП?
     *
     * @return bool
     */
    public function isIP(): bool
    {
        return Helper::isIP($this->inn);
    }
    
    /**
     * Полное наименование
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return string
     */
    private static function getFullName(CompanyDataDTO $companyDataDTO, mixed $data): string
    {
        return $companyDataDTO->isIP() ? (self::IP_PREFIX_FULL . ($data->fio ?? ''))
            : ($data->legalName->full ?? '');
    }
    
    /**
     * Короткое наименование
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return string
     */
    private static function getShortName(CompanyDataDTO $companyDataDTO, mixed $data): string
    {
        return $companyDataDTO->isIP() ? self::IP_PREFIX_SHORT . $data->fio
            : ($data->legalName->short ?? $data->legalName->readable ?? $data->legalName->full ?? '');
    }
    
    /**
     * Дата регистрации
     *
     * @param mixed $data
     *
     * @return null|\DateTime
     */
    private static function getRegistrationDate(mixed $data): ?\DateTime
    {
        if ($data->registrationDate) {
            return Carbon::createFromFormat('Y-m-d', $data->registrationDate);
        }
        if (!empty($data->legalName->date ?? null)) {
            Carbon::createFromFormat('Y-m-d', $data->legalName->date);
        }
        return null;
    }
    
    /**
     * Получить адрес
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return null|mixed
     */
    private static function getKAddress(CompanyDataDTO $companyDataDTO, mixed $data)
    {
        if ($companyDataDTO->isIP() || empty($data->legalAddress->parsedAddressRF ?? null)) {
            return null;
        }
        return $data->legalAddress->parsedAddressRF;
    }
    
    /**
     * Получить адрес
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return null|\App\Models\Base\Address
     */
    private static function getAddress(CompanyDataDTO $companyDataDTO, mixed $data): ?Address
    {
        if ($companyDataDTO->isIP() || empty($data->legalAddress->parsedAddressRF ?? null)) {
            return null;
        }
        
        $service = new AddressService();
        $address = $service->makeAddressFromKonturData($data->legalAddress->parsedAddressRF ?? new \stdClass());
        $address->okato = $companyDataDTO->okato;
        
        return $address;
    }
    
    /**
     * Получить форму юридического лица
     *
     * @param   $data
     *
     * @return string
     */
    private static function getLegalForm($data): string
    {
        if (isset($data->opf)) {
            return (string)$data->opf;
        }
        $shortLegalForm = mb_substr(($data->legalName->short ?? ''), 0, 4);
        if ($shortLegalForm === 'ОООИ') {
            return 'Общероссийская общественная организация инвалидов';
        }
        $legalForm = strstr($data->legalName->full, '"', true);
        return trim($legalForm !== false ? $legalForm : $data->legalName->full);
    }
    
    /**
     * Получить ФИО ИП/ЕИО
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return null|string
     */
    private static function getIndividualFIO(CompanyDataDTO $companyDataDTO, mixed $data): ?string
    {
        return $companyDataDTO->isIP() ? str_replace(self::IP_PREFIX_SHORT, '', $companyDataDTO->shortName)
            : (empty($data->heads) ? null : ($data->heads[0]->fio ?? null));
    }
    
    /**
     * Получить должность ИП/ЕИО
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return null|string
     */
    private static function getIndividualPosition(CompanyDataDTO $companyDataDTO, mixed $data): ?string
    {
        return $companyDataDTO->isIP() ? trim(self::IP_PREFIX_FULL)
            : (empty($data->heads) ? null : ($data->heads[0]->position ?? null));
    }
    
    /**
     * Получить ИНН ИП/ЕИО
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return null|string
     */
    private static function getIndividualINN(CompanyDataDTO $companyDataDTO, mixed $data): ?string
    {
        return $companyDataDTO->isIP() ? $companyDataDTO->inn
            : (empty($data->heads) ? null : ($data->heads[0]->innfl ?? null));
    }
    
    /**
     * Получить дату ИП/ЕИО
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return null|\DateTime
     */
    private static function getIndividualDate(CompanyDataDTO $companyDataDTO, mixed $data): ?\DateTime
    {
        if ($companyDataDTO->isIP()) {
            return $companyDataDTO->registrationDate;
        }
        $date = (empty($data->heads) ? null : ($data->heads[0]->date ?? null));
        if (!$date) {
            return null;
        }
        return Carbon::createFromFormat('Y-m-d', $date);
    }
    
    /**
     * Получить дату регистрации ИП/ЕИО
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return null|\DateTime
     */
    private static function getIndividualFirstDate(CompanyDataDTO $companyDataDTO, mixed $data): ?\DateTime
    {
        if ($companyDataDTO->isIP()) {
            return $companyDataDTO->registrationDate;
        }
        $date = (empty($data->heads) ? null : ($data->heads[0]->firstDate ?? null));
        if (!$date) {
            return null;
        }
        return Carbon::createFromFormat('Y-m-d', $date);
    }
    
    /**
     * История
     *
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return CompanyHistoryDTO
     */
    private static function getHistory(CompanyDataDTO $companyDataDTO, $data): CompanyHistoryDTO
    {
        $companyHistoryDTO = new CompanyHistoryDTO();
        if ($companyDataDTO->isIP() || empty($data->history)) {
            return $companyHistoryDTO;
        }
        if (!empty($data->history->heads ?? null)) {
            foreach ($data->history->heads as $head) {
                $companyHistoryDTO->individuals->push(
                    ClassTransformer::transform(CompanyIndividualDTO::class, [
                        'fio' => $head->fio ?? null,
                        'position' => $head->position ?? null,
                        'inn' => $head->innfl ?? null,
                        'date' => isset($head->date) ? Carbon::createFromFormat('Y-m-d', $head->date) : null,
                        'firstDate' => isset($head->firstDate) ? Carbon::createFromFormat('Y-m-d', $head->firstDate) : null,
                    ])
                );
            }
        }
        if (!empty($data->history->kpps ?? null)) {
            foreach ($data->history->kpps as $kpp) {
                $companyHistoryDTO->kpps->push(
                    ClassTransformer::transform(CompanyKppDTO::class, [
                        'kpp' => $kpp->kpp ?? null,
                        'date' => isset($kpp->date) ? Carbon::createFromFormat('Y-m-d', $kpp->date) : null,
                    ])
                );
            }
        }
        return $companyHistoryDTO;
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
    /**
     * @param CompanyDataDTO $companyDataDTO
     * @param mixed          $data
     *
     * @return Collection
     */
    private static function getHeads(CompanyDataDTO $companyDataDTO, mixed $data): Collection
    {
        $heads = collect();
        if ($companyDataDTO->isIP() || empty($data->heads)) {
            return $heads;
        }
        
        foreach ($data->heads as $head) {
            $heads->push(
                ClassTransformer::transform(CompanyIndividualDTO::class, [
                    'fio' => $head->fio ?? null,
                    'position' => $head->position ?? null,
                    'inn' => $head->innfl ?? null,
                    'date' => isset($head->date) ? Carbon::createFromFormat('Y-m-d', $head->date) : null,
                    'firstDate' => isset($head->firstDate) ? Carbon::createFromFormat('Y-m-d', $head->firstDate) : null,
                ])
            );
        }
        
        return $heads;
    }
    
    /**
     * @param CompanyDataDTO $dto
     * @param mixed          $data
     *
     * @return \Illuminate\Support\Collection
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    private static function getManagementCompanies(CompanyDataDTO $dto, mixed $data): Collection
    {
        $list = new Collection();
        
        if ($dto->isIP() || empty($data->managementCompanies)) {
            return $list;
        }
        
        foreach ($data->managementCompanies as $company) {
            $companyData = (array)$company;
            $list->push(ClassTransformer::transform(ManagementCompanyDTO::class, $companyData));
        }
        
        return $list;
    }
    
}
