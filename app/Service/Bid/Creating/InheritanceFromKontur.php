<?php

namespace App\Service\Bid\Creating;

use App\Models\Entity\EntityLicense;
use App\Models\Entity\EntityPerson;
use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Models\Entity\Entity;
use App\Models\Entity\Person;
use App\Helpers\Helper;
use App\Enums\GenderEnum;
use App\Models\Bids\ExtendedBid;
use App\Models\Entity\Shareholder;
use App\Enums\PersonTypeEnum;
use App\Source\Tagim\TagimSource;
use App\Source\Kontur\KonturData;
use App\Enums\TaxationSystemEnum;
use App\Enums\PersonPositionEnum;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Source\Kontur\KonturSource;
use Illuminate\Support\Facades\Log;
use App\Source\Kontur\KonturMethods;
use App\Source\Kontur\DTO\CompanyDataDTO;
use App\Source\Kontur\DTO\CompanyAnalyticsDTO;
use App\Source\Kontur\DTO\CompanyEGRDetailsDTO;
use App\Source\Kontur\DTO\CompanyIndividualDTO;
use App\Source\Kontur\DTO\CompanyEGRDetails\ShareholderDTO;

/**
 * Class InheritanceFromKontur
 * Заполнение заявки данными из контура
 *
 * @package App\Service\MyRequest
 */
class InheritanceFromKontur
{
    /**
     * Текущая заявка (обновляемая).
     *
     * @var \App\Models\Bid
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
     * @var \App\Source\Kontur\DTO\CompanyDataDTO
     */
    protected CompanyDataDTO $customerData;

    /**
     * @var null|object
     */
    protected ?object $purchaseInfo = null;

    /**
     * @var null|object
     */
    protected ?object $customerEisInfo = null;

    /**
     * InheritanceFromKontur constructor.
     *
     * @param \App\Models\Bid $bid
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
    }

    /**
     * Заполнить всю заявку данными из контура.
     *
     * @throws \Exception
     */
    public function fill(): void
    {
        DB::transaction(function () {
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

            /** Расширенные данные по заявке */
            $this->fillExtendedBid();

            /** Принципал */
            $this->fillPrincipal();

            /** Директор */
            $this->fillDirector();

            /** Акционеры */
            $this->fillShareholders();

            /** Заказчик */
            $this->fillCustomer();

            /** Бенефициарные владельцы */
            $this->fillBeneficiaries();

            /** Лицензиии */
            $this->fillPrincipalLicenses();

            /** Балансы */
            $this->fillBalances();

            Log::info('Заявка ' . $this->bid->id . '. Успешное обновление данных из контура');
        });
    }

    /**
     * @return ExtendedBid
     * @throws GuzzleException
     * @throws \JsonException
     */
    public function fillExtendedBid(): ExtendedBid
    {
        $extendedBid = $this->bid->extended;

        $extendedBid->object = $this->getPurchaseInfo()->object ?? $extendedBid->object;
        $extendedBid->contract_location = $this->getPurchaseInfo()->contract_region ?? $extendedBid->contract_location;
        $extendedBid->start_price = Helper::delSpaceAndDot($this->getPurchaseInfo()->start_price ?? 0.0);
        $extendedBid->final_price = empty($extendedBid->final_price) ? $extendedBid->start_price : $extendedBid->final_price;
        $extendedBid->purchase_date_publish = isset($this->getPurchaseInfo()->date_publish)
            ? Carbon::parse($this->getPurchaseInfo()->date_publish)->format('Y-m-d') : $extendedBid->purchase_date_publish;
        $extendedBid->contract_reg_num = $this->getPurchaseInfo()->contract_regNum ?? $extendedBid->contract_reg_num;
        $extendedBid->provider_ident_type = $this->getPurchaseInfo()->provider_ident_type ?? $extendedBid->provider_ident_type;
        $extendedBid->auction_date = isset($this->getPurchaseInfo()->auction_date)
            ? Carbon::parse($this->getPurchaseInfo()->auction_date)->format('Y-m-d') : $extendedBid->auction_date;
        $extendedBid->submission_end_date = isset($this->getPurchaseInfo()->date_end)
            ? Carbon::parse($this->getPurchaseInfo()->date_end)->format('Y-m-d') : $extendedBid->submission_end_date;

        // записываем название площадки, на которой проводилась закупка
        if (isset($this->getPurchaseInfo()->platform)) {
            $extendedBid->platform_name = $this->getPurchaseInfo()->platform->name;
        }

        $extendedBid->save();

        return $extendedBid;
    }

    /**
     * @return null|\App\Models\Entity\Entity
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     * @throws \ReflectionException
     */
    public function fillCustomer(): ?Entity
    {
        if (!$this->bid->canHaveCustomer() || $this->bid->customer === null || $this->bid->customer->inn === null) {
            return null;
        }

        $customerData = KonturSource::getReqEGRDetails($this->bid->customer->inn);
        if ($customerData === null){
            return null;
        }
        $this->customerData = $customerData;

        $bidCustomer = $this->bid->bidCustomer()->firstOrNew(['entity_id' => $this->bid->principal->id]);
        $customer = $this->bid->customer;

        $bidCustomer->enumeration_code = $this->getPurchaseInfo()->customer_spz ?? $bidCustomer->enumeration_code;
        $bidCustomer->participant_code = $this->getPurchaseInfo()->customer_code ?? $bidCustomer->participant_code;
        $bidCustomer->save();

        if (!empty($this->getCustomerEisInfo())) {
            $key = 'fz' . ((int)$this->bid->bidding_law);
            $customer->contact_email = $this->getCustomerEisInfo()->{$key}->email ?? $this->getCustomerEisInfo()->fz44->email ?? null;
            $customer->contact_phone = $this->getCustomerEisInfo()->{$key}->phone ?? $this->getCustomerEisInfo()->fz44->phone ?? null;
        }

        $customer->inn = $this->customerData->inn;
        $customer->kpp = $this->customerData->kpp;
        $customer->ogrn = $this->customerData->ogrn;
        $customer->oktmo = $this->customerData->oktmo;
        $customer->okato = $this->customerData->okato;
        $customer->full_name = $this->customerData->fullName;
        $customer->short_name = $this->customerData->shortName;
        $customer->egrul_status_name = $this->companyData->status->statusString;
        $customer->status = $this->companyData->status->dissolved ? 'LIQUIDATED' : 'ACTUAL';
        $customer->date_end = $this->companyData->status->dissolved ? $this->companyData->status->date : null;
        if ($this->customerData->nalogRegistrationDate) {
            $customer->registration_date = $this->customerData->nalogRegistrationDate->format('Y-m-d');
        }
        $customer->region_code = $this->customerData->regionCode;
        $customer->address = $this->customerData->address->str ?? '';
        $customer->legal_address = $this->customerData->address;
        $customer->real_address = $this->customerData->address;
        $customer->save();

        return $customer;
    }

    /**
     * Формирование данных о принципале
     */
    protected function fillPrincipal(): Entity
    {
        $principal = $this->bid->principal;

        $principal->ogrn = $this->companyData->ogrn;
        $principal->kpp = $this->companyData->kpp;
        $principal->okpo = $this->companyData->okpo ?? $this->companyEGRDetails->okpo;
        $principal->okato = $this->companyData->okato;
        $principal->oktmo = $this->companyData->oktmo;
        $principal->okopf = $this->companyData->okopf;
        $principal->egrul_status_name = $this->companyData->status->statusString;
        $principal->status = $this->companyData->status->dissolved ? 'LIQUIDATED' : 'ACTUAL';
        $principal->date_end = $this->companyData->status->dissolved ? $this->companyData->status->date : null;
        $principal->registration_date = $this->companyData->registrationDate;
        $principal->okved = $this->companyEGRDetails->principalActivity->code;
        $principal->okved_description = $this->companyEGRDetails->principalActivity->text;
        $principal->legal_form = $this->companyData->legalForm;
        $principal->full_name = $this->companyData->fullName;
        $principal->short_name = $this->companyData->shortName;
        $principal->region_code = $this->companyData->regionCode ?? $this->companyEGRDetails->regionCode;
        $principal->tax_authority_name = $this->companyEGRDetails->nalogRegBody->nalogName;
        $principal->tax_authority_ogrn_date = $this->companyEGRDetails->nalogRegBody->date;

        // сохраняем адреса только для юридических лиц
        if (!$this->bid->principal->isIp()) {
            $principal->legal_address = $this->companyData->address ?? $this->companyEGRDetails->address;
            $principal->real_address = $this->companyData->address ?? $this->companyEGRDetails->address;
            $principal->post_address = $this->companyData->address ?? $this->companyEGRDetails->address;
        }

        // todo убрать расчёт количества сотрудников и оставить только точное количество сотрудников number_employees_int(остальные удалить), эти поля бессмысленны и их можно рассчитать
        if ($this->companyAnalytics->analytics->has('q7022')) {
            $employees_number = (int)$this->companyAnalytics->analytics['q7022'];
            if ($employees_number <= 10) {
                $employees_number_str = '<=10 чел';
            } elseif ($employees_number > 10 && $employees_number <= 50) {
                $employees_number_str = '10 - 50 чел';
            } else {
                $employees_number_str = '>50 чел';
            }
            $principal->has_less_hundred_employees = $employees_number < 100 ? true : false;
            $principal->number_employees = $employees_number_str;
            $principal->number_employees_int = $employees_number;
        }

        if ($this->companyAnalytics->analytics->has('m7027')) {
            $principal->taxation_system = TaxationSystemEnum::USN_6();
        } else {
            $principal->taxation_system = TaxationSystemEnum::OSNO();
        }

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
            $principal->affiliates = array_values($affiliates);
        }

        if (isset($this->principalKonturData->sites) && isset($this->principalKonturData->sites->sites) && !empty($this->principalKonturData->sites->sites)) {
            $principal->contact_site = Helper::getSite($this->principalKonturData->sites->sites[0]);
        }

        $principal->save();

        return $principal;
    }

    /**
     * Заполнить данные о директоре
     *
     * @return ?Person
     */
    private function fillDirector(): ?Person
    {
        if (Helper::isIP($this->bid->principal->inn)) {
            return null;
        }

        $director = $this->bid->principal->director;
        if ($director === null) {
            $director = new Person();
            $director->type = PersonTypeEnum::DIRECTOR();
        }

        $nameParts = Helper::getFioClient($this->companyData->individual->fio);
        $director->first_name = $nameParts['firstName'];
        $director->last_name = $nameParts['lastName'];
        $director->middle_name = $nameParts['middleName'];
        $director->inn = $this->companyData->individual->inn;

        $director->position = PersonPositionEnum::fromLowerCaseText($this->companyData->individual->position)->getText()
            ?? $this->companyData->individual->position;

        $director->gender = Helper::getGenderFromName($this->companyData->individual->fio)->getValue();
        $director->share = 0.0;

        # Доля директора
        $individualShareholder = $this->companyEGRDetails->getShareholderByINN($this->companyData->individual->inn ?? '');
        if ($individualShareholder) {
            $director->share = $individualShareholder->share->percentagePlain ?? 0.0;
        }

        $director->save();

        if ($director->wasRecentlyCreated) {
            $entityPerson = new EntityPerson();
            $entityPerson->entity_id = $this->bid->principal->id;
            $entityPerson->person_id = $director->id;
            $entityPerson->save();
        }

        return $director;
    }

    /**
     * Заполнить данные об акционерах
     *
     * @return Collection
     */
    private function fillShareholders(): Collection
    {
        $principal = $this->bid->principal;

        $currentShareholders = $this->bid->principal->shareholders->load('unit');

        /** @var \App\Source\Kontur\DTO\CompanyEGRDetails\ShareholderDTO $konturShareholder */
        foreach ($this->companyEGRDetails->shareholders as $konturShareholder) {

            $shareholder = $currentShareholders->first(function (Shareholder $holder) use ($konturShareholder) {
                return $holder->unit->inn === $konturShareholder->inn;
            });

            if ($shareholder === null) {
                /** @var \App\Models\Entity\Shareholder $shareholder */
                $shareholder = $principal->shareholders()->make();
                $shareholder->share = $konturShareholder->share->toArray();
                $shareholder->is_resident = true;

                $unit = null;
                if (Helper::isIP($konturShareholder->inn)) {
                    $unit = new Person();
                    $unit->type = PersonTypeEnum::SHAREHOLDER;
                    $unit->share = $konturShareholder->share->percentagePlain;

                    $nameParts = Helper::getFioClient($konturShareholder->fullName);
                    $unit->first_name = $nameParts['firstName'];
                    $unit->last_name = $nameParts['lastName'];
                    $unit->middle_name = $nameParts['middleName'];
                    $unit->citizenship = 'Россия';
                } else {
                    $unit = new Entity();
                    $unit->full_name = $konturShareholder->fullName;
                    $unit->ogrn = $konturShareholder->ogrn;
                }
                $unit->inn = $konturShareholder->inn;
                $unit->save();

                $shareholder->unit()->associate($unit);
                $shareholder->save();
            }
        }

        return $principal->load('shareholders')->shareholders;
    }

    /**
     * Заполнить данные о бенефициарных владельцах
     *
     * @return Collection
     */
    private function fillBeneficiaries(): Collection
    {
        if (Helper::isIP($this->bid->principal->inn)) {
            /** @var Person $beneficiary */
            $beneficiary = $this->bid->principal->beneficiaries()->first();
            if ($beneficiary === null) {
                $beneficiary = new Person();
                $beneficiary->type = PersonTypeEnum::BENEFICIARY;
            }

            $principal = $this->bid->principal;

            $nameParts = Helper::getFioClient($principal->full_name);
            $beneficiary->inn = $principal->inn;
            $beneficiary->first_name = $nameParts['firstName'];
            $beneficiary->last_name = $nameParts['lastName'];
            $beneficiary->middle_name = $nameParts['middleName'];
            $beneficiary->share = 100;
            $beneficiary->address = $principal->legal_address;
            $beneficiary->real_address = $principal->real_address;
            $beneficiary->save();

            if ($beneficiary->wasRecentlyCreated) {
                $entityPerson = new EntityPerson();
                $entityPerson->entity_id = $this->bid->principal->id;
                $entityPerson->person_id = $beneficiary->id;
                $entityPerson->save();
            }

            return $this->bid->principal->load('beneficiaries')->beneficiaries;
        }

        $shareholders = $this->filterShareholdersForBeneficiaries(
            $this->companyEGRDetails->shareholders, $this->companyData->individual
        );

        Log::debug(
            sprintf('Заявка %d. Сформировали список бенефициаров по данным контура', $this->bid->id),
            ['initial' => $this->companyEGRDetails->shareholders, 'filtered' => $shareholders->toArray(), 'director' => $this->companyData->individual->toArray()]
        );

        /** @var \App\Source\Kontur\DTO\CompanyEGRDetails\ShareholderDTO $shareholder */
        foreach ($shareholders as $shareholder) {

            /** @var Person $beneficiary */
            $beneficiary = $this->bid->principal->beneficiaries()->where('inn', $shareholder->inn)->first();
            if ($beneficiary === null) {
                $beneficiary = new Person();
                $beneficiary->type = PersonTypeEnum::BENEFICIARY;
            }

            $nameParts = Helper::getFioClient($shareholder->fullName);
            $beneficiary->inn = $shareholder->inn;
            $beneficiary->first_name = $nameParts['firstName'];
            $beneficiary->last_name = $nameParts['lastName'];
            $beneficiary->middle_name = $nameParts['middleName'];
            $beneficiary->share = $shareholder->share->percentagePlain;
            $beneficiary->gender = GenderEnum::from($shareholder->gender)->value;
            $beneficiary->save();

            if ($beneficiary->wasRecentlyCreated) {
                $entityPerson = new EntityPerson();
                $entityPerson->entity_id = $this->bid->principal->id;
                $entityPerson->person_id = $beneficiary->id;
                $entityPerson->save();
            }
        }

        return $this->bid->principal->load('beneficiaries')->beneficiaries;
    }

    /**
     * @return Collection
     */
    private function fillPrincipalLicenses(): Collection
    {
        $konturData = KonturSource::get($this->bid->principal->inn, [KonturMethods::METHOD_LICENSES()->getValue()]);
        $konturLicences = $konturData->licences ?? [];
        foreach ($konturLicences as $konturLicence) {
            if (!empty($konturLicence->dateEnd ?? null) && Carbon::parse($konturLicence->dateEnd)->diffInDays(Carbon::now(), false) > 180) {
                continue;
            }
            /** @var EntityLicense $license */
            $license = $this->bid->principal->licenseList()->make();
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
            $license->save();
        }

        return $this->bid->principal->load('licenseList')->licenseList;
    }

    /**
     * @return object
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    protected function getPurchaseInfo(): object
    {
        if ($this->purchaseInfo === null) {
            $this->purchaseInfo = TagimSource::getPurchaseData($this->bid->extended->purchase ? : '') ?? new \stdClass();
        }
        return $this->purchaseInfo;
    }

    /**
     * @return object
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    protected function getCustomerEisInfo(): object
    {
        if ($this->customerEisInfo === null) {
            $this->customerEisInfo = TagimSource::findCustomer($this->bid->customer->inn ? : '') ?? new \stdClass();
        }
        return $this->customerEisInfo;
    }

    /**
     * Заполнение балансов
     *
     * @return void
     * @throws \Exception
     */
    protected function fillBalances(): void
    {
        try {
            (new FinancialInheritanceFromKontur())->fillFinancialData($this->bid);
        } catch (\Throwable $exception) {
            Log::error('Ошибка заполнения балансов из Контура', [$exception->getMessage()]);
        }
    }

    /**
     * @param \Illuminate\Support\Collection              $shareholders
     * @param \App\Source\Kontur\DTO\CompanyIndividualDTO $director
     *
     * @return \Illuminate\Support\Collection
     */
    protected function filterShareholdersForBeneficiaries(Collection $shareholders, CompanyIndividualDTO $director): Collection
    {
        $filteredShareholders = $shareholders
            ->filter(fn (ShareholderDTO $shareholder) => !$shareholder->isUL() && $shareholder->getCalculatedSharePercentage() >= 25);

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
        if ($filteredShareholders->every(fn (ShareholderDTO $shareholder) => $shareholder->getCalculatedSharePercentage() === $compareValue)) {
            return $filteredShareholders;
        }

        # 3. Добавляем в БВ учредителей с равными бОльшими долями. Либо если учредитель с макс. долей, то он будет единственным БВ
        $maxSharePercentage = $filteredShareholders->max(fn (ShareholderDTO $shareholder) => $shareholder->getCalculatedSharePercentage());

        return $filteredShareholders
            ->filter(fn (ShareholderDTO $shareholder) => $shareholder->getCalculatedSharePercentage() === $maxSharePercentage);
    }
}
