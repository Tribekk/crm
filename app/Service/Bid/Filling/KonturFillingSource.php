<?php

namespace App\Service\Bid\Filling;

use App\Models\Entity\FinancialData;
use App\Service\Bid\DTO\FullBidDto;
use App\Service\Bid\Periods\QuarterPeriod;
use App\Service\FinancialData\BalanceService;
use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Helpers\Helper;
use App\Enums\GenderEnum;
use App\Enums\PersonPositionEnum;
use App\Enums\TaxationSystemEnum;
use App\Service\Bid\DTO\AffiliateDto;
use App\Service\Bid\DTO\BalanceDto;
use App\Service\Bid\DTO\BeneficiaryDto;
use App\Service\Bid\DTO\CompanyShareholderDto;
use App\Service\Bid\DTO\DirectorDto;
use App\Service\Bid\DTO\LicenseDto;
use App\Service\Bid\DTO\PersonShareholderDto;
use App\Service\Bid\DTO\PrincipalDto;
use App\Source\Kontur\DTO\CompanyAnalyticsDTO;
use App\Source\Kontur\DTO\CompanyDataDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\ShareDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\ShareholderDTO;
use App\Source\Kontur\DTO\CompanyEGRDetailsDTO;
use App\Source\Kontur\DTO\CompanyIndividualDTO;
use App\Source\Kontur\KonturData;
use App\Source\Kontur\KonturMethods;
use App\Source\Kontur\KonturSource;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KonturFillingSource implements FillingSourceInterface
{
    /**
     * Текущая заявка (обновляемая).
     *
     */
    protected Bid $bid;

    /**
     * @var KonturData
     */
    protected KonturData $principalKonturData;

    /**
     * @var \App\Source\Kontur\DTO\CompanyDataDTO
     */
    protected CompanyDataDTO $companyData;

    /**
     * @var \App\Source\Kontur\DTO\CompanyEGRDetailsDTO
     */
    protected CompanyEGRDetailsDTO $companyEGRDetails;

    /**
     * @var \App\Source\Kontur\DTO\CompanyAnalyticsDTO
     */
    protected CompanyAnalyticsDTO $companyAnalytics;

    /**
     * InheritanceFromKontur constructor.
     *
     * @param Bid $bid
     *
     * @throws ClassNotFoundException
     * @throws \ReflectionException
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;

        $this->fillKonturData();
    }

    /**
     *
     * @return void
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    private function fillKonturData(): void
    {
        $inn = $this->bid->principal->inn;

        $this->principalKonturData = KonturSource::get(
            $inn,
            [
                KonturMethods::METHOD_COMPANY_AFFILIATES()->getValue(),
                KonturMethods::METHOD_SITES()->getValue(),
            ]
        );

        $this->companyData = KonturSource::getReq($inn);
        $this->companyEGRDetails = KonturSource::getEGRDetails($inn);
        $this->companyAnalytics = KonturSource::getAnalytics($inn, $this->companyData->ogrn);

        DB::table('address')->updateOrInsert([
            'inn' => $this->companyData->inn,
            'type' => $this->companyData->addressGar->type
        ], $this->companyData->addressGar->toArray());
    }

    /**
     * Формирование данных о принципале
     */
    protected function getPrincipal(): PrincipalDto
    {
        $principal = new PrincipalDto();

        $principal->inn = $this->companyData->inn;
        $principal->ogrn = $this->companyData->ogrn;
        $principal->kpp = $this->companyData->kpp;
        $principal->okpo = $this->companyData->okpo ?? $this->companyEGRDetails->okpo;
        $principal->okato = $this->companyData->okato;
        $principal->oktmo = $this->companyData->oktmo;
        $principal->okopf = $this->companyData->okopf;
        $principal->registration_date = $this->companyData->registrationDate;

        $principal->egrul_status_name = $this->companyData->status->statusString;
        $principal->status = $this->companyData->status->dissolved ? 'LIQUIDATED' : 'ACTUAL';
        $principal->date_end = $this->companyData->status->dissolved ? $this->companyData->status->date : null;

        $principal->okved = $this->companyEGRDetails->principalActivity->code;
        $principal->okved_description = $this->companyEGRDetails->principalActivity->text;
        $principal->legal_form = $this->companyData->legalForm;
        $principal->full_name = $this->companyData->fullName;
        $principal->short_name = $this->companyData->shortName;
        $principal->region_code = $this->companyData->regionCode ?? $this->companyEGRDetails->regionCode;
        $principal->authorized_capital = $this->companyEGRDetails->statedCapital?->sum;

        if (!$this->bid->principal->isIp()) {
            $principal->legal_address = $this->companyData->address ?? $this->companyEGRDetails->address;
            $principal->real_address = $this->companyData->address ?? $this->companyEGRDetails->address;
            $principal->post_address = $this->companyData->address ?? $this->companyEGRDetails->address;
        }

        if ($this->companyAnalytics->analytics->has('q7022')) {
            $principal->number_employees = (int)$this->companyAnalytics->analytics['q7022'];
        }

        if ($this->companyAnalytics->analytics->has('m7027')) {
            $principal->taxation_system = TaxationSystemEnum::USN_6();
        } else {
            $principal->taxation_system = TaxationSystemEnum::OSNO();
        }
        $principal->tax_authority_name = $this->companyEGRDetails->nalogRegBody->nalogName;
        $principal->tax_authority_ogrn_date = $this->companyEGRDetails->nalogRegBody->date ?
            Carbon::parse($this->companyEGRDetails->nalogRegBody->date) : null;

        if (!empty($this->principalKonturData->companyAffiliates)) {
            $affiliates = [];
            foreach ($this->principalKonturData->companyAffiliates as $company) {
                if (empty($company->inn)) {
                    continue;
                }

                if (!empty($company->UL->status->dissolved) && $company->UL->status->dissolved) {
                    continue;
                }

                if (!empty($company->IP->status->dissolved) && $company->IP->status->dissolved) {
                    continue;
                }

                $affiliate = [
                    'inn' => $company->inn,
                    'name' => $company->IP->fio ?? $company->UL->legalName->short ?? null,
                ];
                $affiliates[$company->inn] = $affiliate;
            }

            $principal->affiliates = ClassTransformer::transformCollection(AffiliateDto::class, array_values($affiliates));
        }

        if (isset($this->principalKonturData->sites->sites) && !empty($this->principalKonturData->sites->sites)) {
            $principal->contact_site = Helper::getSite($this->principalKonturData->sites->sites[0]);
        }

        return $principal;
    }

    /**
     * Заполнить данные о директоре
     *
     * @return \App\Service\Bid\DTO\DirectorDto
     */
    private function getDirector(): DirectorDto
    {
        $director = new DirectorDto();

        $nameParts = Helper::getFioClient($this->companyData->individual->fio);
        $director->first_name = $nameParts['firstName'];
        $director->last_name = $nameParts['lastName'];
        $director->middle_name = $nameParts['middleName'];
        $director->inn = $this->companyData->individual->inn;

        $director->position = PersonPositionEnum::fromLowerCaseText($this->companyData->individual->position)->getText()
            ?? $this->companyData->individual->position;

        $director->gender = Helper::getGenderFromName($this->companyData->individual->fio);
        $share = new ShareDTO();
        $share->percentagePlain = 0.0;
        $director->share = $share;

        # Доля директора
        $individualShareholder = $this->companyEGRDetails->getShareholderByINN($this->companyData->individual->inn ?? '');
        if ($individualShareholder) {
            $director->share->percentagePlain = $individualShareholder->share->percentagePlain ?? 0.0;
        }

        return $director;
    }

    /**
     * Получить учредов юридический лиц
     *
     * @return array
     */
    private function getCompaniesShareholders(): array
    {
        $shareholders = [];

        /** @var \App\Source\Kontur\DTO\CompanyEGRDetails\ShareholderDTO $konturShareholder */
        foreach ($this->companyEGRDetails->shareholders->where('type', 'UL')->whereNotNull('inn')->where('inn', '!=', '') as $konturShareholder) {
            $shareholder = new CompanyShareholderDto();

            $shareholder->share = $konturShareholder->share;
            $shareholder->full_name = $konturShareholder->fullName;
            $shareholder->inn = $konturShareholder->inn;
            $shareholder->ogrn = $konturShareholder->ogrn;
            $shareholder->is_resident = true;

            $shareholders[] = $shareholder;
        }

        return $shareholders;
    }

    /**
     * Получить учредов физиков
     *
     * @return array
     */
    private function getPersonsShareholders(): array
    {
        $shareholders = [];

        /** @var \App\Source\Kontur\DTO\CompanyEGRDetails\ShareholderDTO $konturShareholder */
        foreach ($this->companyEGRDetails->shareholders->where('type', 'FL')->whereNotNull('inn')->where('inn', '!=', '') as $konturShareholder) {
            $shareholder = new PersonShareholderDto();

            $nameParts = Helper::getFioClient($konturShareholder->fullName);

            $shareholder->share = $konturShareholder->share;
            $shareholder->inn = $konturShareholder->inn;
            $shareholder->is_resident = true;
            $shareholder->first_name = $nameParts['firstName'];
            $shareholder->last_name = $nameParts['lastName'];
            $shareholder->middle_name = $nameParts['middleName'];

            $shareholders[] = $shareholder;
        }

        return $shareholders;
    }

    /**
     * Получить бенефициаров
     *
     * @return array
     */
    private function getBeneficiaries(): array
    {
        $beneficiaries = [];

        if ($this->bid->principal->isIp()) {
            $beneficiaries[] = $this->getIpBeneficiary();

            return $beneficiaries;
        }

        $validBeneficiaries = $this->filterShareholdersForBeneficiaries(
            $this->companyEGRDetails->shareholders,
            $this->companyData->individual
        );

        foreach ($validBeneficiaries as $konturBeneficiary) {
            $beneficiary = new BeneficiaryDto();

            $nameParts = Helper::getFioClient($konturBeneficiary->fullName);
            $beneficiary->first_name = $nameParts['firstName'];
            $beneficiary->last_name = $nameParts['lastName'];
            $beneficiary->middle_name = $nameParts['middleName'];
            $beneficiary->inn = $konturBeneficiary->inn;
            $beneficiary->share = $konturBeneficiary->share;
            $beneficiary->gender = $konturBeneficiary->gender === 'Мужской' ? GenderEnum::MALE : ($konturBeneficiary->gender === 'Женский' ? GenderEnum::FEMALE : GenderEnum::UNKNOWN);

            $beneficiaries[] = $beneficiary;
        }

        return $beneficiaries;
    }

    /**
     * @param \Illuminate\Support\Collection $shareholders
     * @param \App\Source\Kontur\DTO\CompanyIndividualDTO $director
     *
     * @return \Illuminate\Support\Collection
     */
    public function filterShareholdersForBeneficiaries(Collection $shareholders, CompanyIndividualDTO $director): Collection
    {
        $filteredShareholders = $shareholders
            ->filter(function (ShareholderDTO $shareholder) {
                return $shareholder->isFL()
                    && $shareholder->getCalculatedSharePercentage() >= 25
                    && !empty($shareholder->inn);
            });

        if ($filteredShareholders->isEmpty()) {
            return new Collection();
        }

        # 1. Если есть учредитель с долей более 25% и он являетстя ген. диром, то он будет единственным БВ
        $directorBeneficiary = $filteredShareholders->first(function (ShareholderDTO $shareholder) use ($director) {
            return $shareholder->share->percentagePlain > 25 && $director->inn === $shareholder->inn;
        });

        if ($directorBeneficiary !== null) {
            return new Collection([$directorBeneficiary]);
        }

        # 2. Если все учредители с равными долями, то все они считаются БВ
        /** @var ShareholderDTO $comparableShareholder */
        $comparableShareholder = $filteredShareholders->first();
        $compareValue = $comparableShareholder->getCalculatedSharePercentage();
        if ($filteredShareholders->every(fn(ShareholderDTO $shareholder) => $shareholder->getCalculatedSharePercentage() === $compareValue)) {
            return $filteredShareholders;
        }

        # 3. Добавляем в БВ учредителей с равными бОльшими долями. Либо если учредитель с макс. долей, то он будет единственным БВ
        $maxSharePercentage = $filteredShareholders->max(fn(ShareholderDTO $shareholder) => $shareholder->getCalculatedSharePercentage());

        return $filteredShareholders
            ->filter(fn(ShareholderDTO $shareholder) => $shareholder->getCalculatedSharePercentage() === $maxSharePercentage);
    }

    /**
     * @return \App\Service\Bid\DTO\BeneficiaryDto
     */
    public function getIpBeneficiary(): BeneficiaryDto
    {
        $principal = $this->bid->principal;

        $beneficiary = new BeneficiaryDto();

        $nameParts = Helper::parseFioIpClient($principal->full_name);
        $beneficiary->inn = $principal->inn;
        $beneficiary->first_name = $nameParts['firstName'];
        $beneficiary->last_name = $nameParts['lastName'];
        $beneficiary->middle_name = $nameParts['middleName'];
        $beneficiary->address = $principal->legal_address;
        $beneficiary->real_address = $principal->real_address;

        $share = new ShareDTO();
        $share->percentagePlain = 100;
        $beneficiary->share = $share;

        return $beneficiary;
    }

    /**
     * Заполнить лицензии
     *
     * @return array
     */
    private function getPrincipalLicenses(): array
    {
        $konturData = KonturSource::get($this->bid->principal->inn, [KonturMethods::METHOD_LICENSES()->getValue()]);
        $konturLicences = $konturData->licences ?? [];

        $licenses = [];

        foreach ($konturLicences as $konturLicence) {
            if (!empty($konturLicence->dateEnd ?? null) && Carbon::parse($konturLicence->dateEnd)->diffInDays(Carbon::now(), false) > 180) {
                continue;
            }

            $license = new LicenseDto();

            $license->is_accepted = empty($konturLicence->dateEnd ?? null) || (strtotime($konturLicence->dateEnd) >= strtotime(date('Y-m-d')));
            $license->number = $konturLicence->officialNum ?? null;
            $license->issuer = $konturLicence->issuerName ?? null;
            $license->source = $konturLicence->source ?? null;
            $license->date = ($konturLicence->date ?? null) ? Carbon::parse($konturLicence->date) : null;
            $license->date_start = ($konturLicence->dateStart ?? null) ? Carbon::parse($konturLicence->dateStart) : null;
            $license->date_end = ($konturLicence->dateEnd ?? null) ? Carbon::parse($konturLicence->dateEnd) : null;
            $license->status = $konturLicence->statusDescription ?? null;
            $license->addresses = $konturLicence->addresses ?? [];
            $license->activity = $konturLicence->activity ?? null;
            $license->services = $konturLicence->services ?? [];
            if (!$license->activity && !empty($license->services)) {
                $license->activity = $license->services[0];
            }

            $licenses[] = $license;
        }

        return $licenses;
    }

    /**
     * Получить балансы
     *
     * @return array
     * @throws Exception
     */
    private function getBalances(): array
    {
        $quarters = QuarterPeriod::getQuarters(Carbon::parse($this->bid->created_at)->format('Y-m-d'));
        $balances = [];
        try {
            foreach ($quarters as $quarter) {
                if ($quarter['quarter'] !== 4) {
                    continue;
                }
                $balance = BalanceService::getBalance($this->bid->principal->inn, $quarter['year']);
                if (empty($balance)) {
                    continue;
                }
                $balances[] = (new Hydrator())->create(BalanceDto::class, array_merge(
                    $balance->toArray(),
                    $quarter
                ));
                Log::debug('Получены балансы с ГИРБО', array_merge(
                    $balance->toArray(),
                    $quarter
                ));
            }
        } catch (\Throwable $exception) {
            Log::error('Ошибка получения балансов: ' . $exception->getMessage(), [$exception]);
        }

        return $balances;
    }

    /**
     * Сформировать данные для заполнения
     *
     * @return FullBidDto|null
     * @throws Exception
     */
    public function get(): ?FullBidDto
    {
        $fullBidDto = new FullBidDto();

        $principal = $this->getPrincipal();

        // Если у директора нет ИНН, то игнорируем
        if ($this->companyData->individual->inn) {
            $director = $this->getDirector();
            $fullBidDto->director = $director;
            $principal->contact_name = trim($director->last_name
                . ' ' . $director->first_name
                . ' ' . $director->middle_name
            );
        }
        $personShareholders = $this->getPersonsShareholders();
        $companiesShareholders = $this->getCompaniesShareholders();
        $beneficiaries = $this->getBeneficiaries();
        $licences = $this->getPrincipalLicenses();
        $balances = $this->getBalances();

        $fullBidDto->principal = $principal;
        $fullBidDto->companiesShareholders = $companiesShareholders;
        $fullBidDto->personsShareholders = $personShareholders;
        $fullBidDto->beneficiaries = $beneficiaries;
        $fullBidDto->licences = $licences;
        $fullBidDto->balances = $balances;

        return $fullBidDto;
    }

//    /**
//     * Должен возвращать список документов в любом формате (для логов)
//     *
//     * @param array|null $list
//     *
//     * @return array
//     */
//    public function fillDocuments(?array $list = null): array
//    {
//        return [];
//    }

    /**
     * Заполнить поля группы "Капитал и резервы"
     * 1310, 1320, 1340, 1350, 1360, 1370, 1300
     *
     * @param FinancialData $financialData
     * @param array $form1
     *
     * @return void
     */
    protected function fillCapitalAndReserves(BalanceDto $balance, array $form1): void
    {
        $byCode = collect($form1)->mapWithKeys(fn(object $item) => [$item->code => $item]);

        if (empty($byCode[1300]->endValue)) {
            return;
        }

        $childFields = [1310, 1320, 1340, 1350, 1360, 1370];

        $isChildFieldsEmpty = $byCode
            ->filter(fn(object $item) => in_array($item->code, $childFields))
            ->every(fn(object $item) => empty($item->endValue));

        if (!$isChildFieldsEmpty) {
            return;
        }

        $balance->code_1310 = 10;
        $balance->code_1370 = $balance->code_1300 - $balance->code_1310;
    }
}
