<?php

declare(strict_types=1);

namespace App\Source\Kontur\DTO;

use App\Helpers\Helper;
use App\Models\Base\Address;
use Illuminate\Support\Collection;
use ClassTransformer\ClassTransformer;
use App\Service\Address\AddressService;
use App\Source\Kontur\DTO\CompanyEGRDetails\RegInfoDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\RegBodyDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\HistoryDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\FounderDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\RecordsDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\ActivitiesDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\ShareholderDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\NalogRegBodyDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\StatedCapitalDTO;

class CompanyEGRDetailsDTO
{
    /** @var int Пороговая доля акционера, когда он считается бенефициарным владельцем */
    private const BF_SH_PERSENT = 25;
    
    /** @var string ИНН */
    public string $inn;
    
    /** @var string ОГРН */
    public string $ogrn;
    
    /** @var null|string ОКПО */
    public ?string $okpo = null;
    
    /** @var null|string */
    public ?string $pfrRegNumber = null;
    
    /** @var null|string */
    public ?string $fssRegNumber = null;
    
    /** @var null|string */
    public ?string $fomsRegNumber = null;
    
    /** @var null|\App\Models\Base\Address Адрес */
    public ?Address $address = null;
    
    /** @var null|string Код региона */
    public ?string $regionCode = null;
    
    /** @var ActivitiesDTO Код деятельности (основной) */
    public ActivitiesDTO $principalActivity;
    
    /** @var \Illuminate\Support\Collection Список кодов деятельности */
    public Collection $complementaryActivities;
    
    /** @var RegInfoDTO */
    public RegInfoDTO $regInfo;
    
    /** @var NalogRegBodyDTO */
    public NalogRegBodyDTO $nalogRegBody;
    
    /** @var RegBodyDTO */
    public RegBodyDTO $regBody;
    
    /** @var ?StatedCapitalDTO Уставной капитал */
    public ?StatedCapitalDTO $statedCapital = null;
    
    /** @var \Illuminate\Support\Collection */
    public Collection $egrRecords;
    
    /** @var \Illuminate\Support\Collection */
    public Collection $founders;
    
    /** @var ShareholderDTO */
    public ?ShareholderDTO $registrarOfShareholders = null;
    
    /** @var \Illuminate\Support\Collection Список акционеров */
    public Collection $shareholders;
    
    /** @var HistoryDTO Исторические данные */
    public HistoryDTO $history;
    
    /** @var null Адрес в первоначальном формате */
    public $kAddress = null;
    
    /**
     * Привести к классу CompanyEGRDetailsDTO
     *
     * @param $args
     */
    public function transform($args)
    {
        $this->inn = $args->inn;
        $this->ogrn = $args->ogrn;
        
        $data = $this->isIP() ? $args->IP : $args->UL;
        
        $this->okpo = $data->okpo ?? null;
        $this->pfrRegNumber = $data->pfrRegNumber ?? null;
        $this->fssRegNumber = $data->fssRegNumber ?? null;
        $this->fomsRegNumber = $data->fomsRegNumber ?? null;
        
        $this->kAddress = self::getKAddress($data);
        $this->address = self::getAddress($data);
        $this->regionCode = $data->shortenedAddress->regionCode ?? null;
        
        $this->principalActivity = ClassTransformer::transform(ActivitiesDTO::class, $data->activities->principalActivity ?? null);
        $this->complementaryActivities = self::getComplementaryActivities($data->activities->complementaryActivities ?? []);
        $this->regInfo = ClassTransformer::transform(RegInfoDTO::class, $data->regInfo ?? null);
        $this->nalogRegBody = ClassTransformer::transform(NalogRegBodyDTO::class, $data->nalogRegBody ?? null);
        $this->regBody = ClassTransformer::transform(RegBodyDTO::class, $data->regBody ?? null);
        $this->statedCapital = $this->isIP() ? null
            : ClassTransformer::transform(StatedCapitalDTO::class, $data->statedCapital ?? null);
        $this->egrRecords = self::getEgrRecords($data->egrRecords ?? []);
        
        // Собственники
        $this->founders = self::getFounders($data->foundersUL ?? [], 'UL');
        $this->founders = $this->founders->merge(self::getFounders($data->foundersFL ?? []));
        $this->founders = $this->founders->merge(self::getFounders($data->foundersForeign ?? [], 'FC'));
        if ($this->statedCapital && $this->statedCapital->sum === 0.0) {
            $this->statedCapital->sum = self::statedCapitalCalc($this->founders);
        }
        
        // Акционеры
        $this->registrarOfShareholders = isset($data->registrarOfShareholders)
            ? ClassTransformer::transform(ShareholderDTO::class, $data->registrarOfShareholders) : null;
        $this->shareholders = self::getShareholders($data->shareholders->shareholdersUL ?? [], 'UL');
        $this->shareholders = $this->shareholders->merge(self::getShareholders($data->shareholders->shareholdersFL ?? []));
        $this->shareholders = $this->shareholders->merge(
            self::getShareholders($data->shareholders->shareholdersOther ?? [], 'UL')
        );
        $this->mergeFoundersAndShareholders();
        $this->shareholdersSharePercentCalc();
        
        // История изменений
        $this->history = ClassTransformer::transform(HistoryDTO::class, $data->history ?? null);
    }
    
    /**
     * Акционеры ЮЛ или ФЛ
     *
     * @param string $type
     *
     * @return \Illuminate\Support\Collection
     */
    public function shareholdersByType(string $type = 'FL'): Collection
    {
        return $this->shareholders->filter(function (ShareholderDTO $shareholder) use ($type) {
            return $shareholder->type === $type;
        });
    }
    
    /**
     * Собственники ЮЛ или ФЛ
     *
     * @param string $type
     *
     * @return \Illuminate\Support\Collection
     */
    public function foundersByType(string $type = 'FL'): Collection
    {
        return $this->founders->filter(function (FounderDTO $founder) use ($type) {
            return $founder->type === $type;
        });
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
     * Получить акционера по имени
     *
     * @param string $fullName
     *
     * @return ?ShareholderDTO
     */
    public function getShareholderByName(string $fullName = ''): ?ShareholderDTO
    {
        return $this->shareholders->first(function (ShareholderDTO $shareholder) use ($fullName) {
            return Helper::compressString($shareholder->fullName) === Helper::compressString($fullName);
        });
    }
    
    /**
     * Получить акционера по ИНН
     *
     * @param string $inn
     *
     * @return ?ShareholderDTO
     */
    public function getShareholderByINN(string $inn = ''): ?ShareholderDTO
    {
        return $this->shareholders->first(function (ShareholderDTO $shareholder) use ($inn) {
            return $shareholder->inn === $inn;
        });
    }
    
    /**
     * Получить адрес
     *
     * @param   $data
     *
     * @return null
     */
    private static function getKAddress($data)
    {
        return $data->shortenedAddress ?? null;
    }
    
    /**
     * Получить адрес
     *
     * @param object $data
     *
     * @return null|Address
     */
    private static function getAddress(object $data): ?Address
    {
        $service = new AddressService();
        return $service->makeAddressFromKonturData($data->shortenedAddress ?? new \stdClass());
    }
    
    /**
     * Получить список кодов деятельности
     *
     * @param array $complementaryActivities
     *
     * @return \Illuminate\Support\Collection
     */
    private static function getComplementaryActivities(array $complementaryActivities): Collection
    {
        $result = new Collection();
        foreach ($complementaryActivities as $complementaryActivity) {
            $result->push(ClassTransformer::transform(ActivitiesDTO::class, $complementaryActivity));
        }
        return $result;
    }
    
    /**
     * Получить список кодов деятельности
     *
     * @param array $egrRecords
     *
     * @return \Illuminate\Support\Collection
     */
    private static function getEgrRecords(array $egrRecords): Collection
    {
        $result = new Collection();
        foreach ($egrRecords as $egrRecord) {
            $result->push(ClassTransformer::transform(RecordsDTO::class, $egrRecord));
        }
        return $result;
    }
    
    /**
     * Получить учредителей
     *
     * @param array  $founders
     * @param string $type
     *
     * @return \Illuminate\Support\Collection
     */
    private static function getFounders(array $founders, string $type = 'FL'): Collection
    {
        $result = new Collection();
        foreach ($founders as $founder) {
            $founder->type = $type;
            $result->push(ClassTransformer::transform(FounderDTO::class, $founder));
        }
        return $result;
    }
    
    /**
     * Получить акционеров
     *
     * @param array  $shareholders
     * @param string $type
     *
     * @return \Illuminate\Support\Collection
     */
    private static function getShareholders(array $shareholders, string $type = 'FL'): Collection
    {
        $result = new Collection();
        foreach ($shareholders as $shareholder) {
            $shareholder->type = $type;
            $result->push(ClassTransformer::transform(ShareholderDTO::class, $shareholder));
        }
        return $result;
    }
    
    /**
     * Получить акционеров из собственников
     */
    private function mergeFoundersAndShareholders()
    {
        $this->founders->each(function (FounderDTO $founder) {
            if (!$this->getShareholderByName($founder->fullName)) {
                $this->shareholders->push(ClassTransformer::transform(ShareholderDTO::class, $founder));
            }
        });
        return $this;
    }
    
    /**
     * Подсчитать долю акционеров
     */
    private function shareholdersSharePercentCalc()
    {
        $statedCapital = $this->statedCapital ? $this->statedCapital->sum : null;
        if (empty($statedCapital)) {
            return;
        }
        // $share->percentagePlain = round(100 * $share->percentageNominator / $share->percentageDenominator, 2);
        $this->shareholders->each(function (ShareholderDTO $shareholder) use ($statedCapital) {
            if (empty($shareholder->share->percentagePlain)) {
                $shareholder->share->percentagePlain = round(($shareholder->share->sum / $statedCapital) * 100, 2);
            }
        });
    }
    
    /**
     * Подсчитать уставной капитал
     *
     * @param \Illuminate\Support\Collection $founders
     *
     * @return float
     */
    private static function statedCapitalCalc(Collection $founders): float
    {
        return $founders->sum(function (FounderDTO $founder) {
            return $founder->share->sum;
        });
    }
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    
}
