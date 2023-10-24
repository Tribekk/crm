<?php

declare(strict_types=1);

namespace App\Service\Bid\Filling;

use App\Models\Bids\Bid;
use App\Models\Entity\Entity;
use App\Models\Entity\Person;
use App\Models\Entity\Shareholder;
use App\Models\Entity\EntityPerson;
use App\Enums\PersonTypeEnum;
use App\Models\Entity\EntityLicense;
use App\Models\Entity\FinancialData;
use App\Service\Bid\DTO\SignerDto;
use App\Service\Bid\DTO\FullBidDto;
use App\Service\Bid\DTO\LicenseDto;
use App\Service\Bid\DTO\BalanceDto;
use App\Service\Bid\DTO\DirectorDto;
use App\Service\Bid\DTO\PrincipalDto;
use App\Service\Bid\DTO\AffiliateDto;
use App\Service\Bid\DTO\BeneficiaryDto;
use App\Service\Bid\DTO\PersonShareholderDto;
use App\Service\Bid\DTO\CompanyShareholderDto;

class FillerService
{
    /**
     * @param Bid $bid
     */
    public function __construct(
        private Bid $bid,
    ) {
    }

    /**
     * Полностью заполнить заявку
     *
     * @param \App\Service\Bid\DTO\FullBidDto $fullData
     *
     * @return void
     * @throws \Exception
     */
    public function fill(FullBidDto $fullData): void
    {
        /** Принципал */
        $this->fillPrincipal($fullData->principal);

        // у ИП не может быть директора
        if ($this->bid->principal->isUl() && $fullData->director) {
            /** Директор */
            $this->fillDirector($fullData->director, !$fullData->signer);
        }

        if ($this->bid->principal->isUl() && $fullData->signer) {
            $this->fillSigner($fullData->signer);
        }

        /** Акционеры */
        $this->fillShareholders($fullData->companiesShareholders, $fullData->personsShareholders);

        /** Бенефициарные владельцы */
        $this->fillBeneficiaries($fullData->beneficiaries);

        /** Лицензиии */
        $this->fillPrincipalLicenses($fullData->licences);

        /** Балансы */
        $this->fillBalances($fullData->balances);
    }

    /**
     * Заполнить принципала
     *
     * @param \App\Service\Bid\DTO\PrincipalDto $principal
     *
     * @return void
     * @throws \Exception
     */
    public function fillPrincipal(PrincipalDto $principal): void
    {
        foreach ($principal->affiliates as $affiliate) {
            if (!$affiliate instanceof AffiliateDto) {
                throw new \Exception('Variable $affiliates must be an array of instances ' . AffiliateDto::class);
            }
        }

        $principalModel = $this->bid->principal;

        $data = $principal->toArray();

        $principalModel->fill($data);

        $principalModel->number_employees_int = $principal->number_employees;

        if ($principal->number_employees) {
            if ($principal->number_employees <= 10) {
                $employeesNumberStr = '<=10 чел';
            } elseif ($principal->number_employees <= 50) {
                $employeesNumberStr = '10 - 50 чел';
            } else {
                $employeesNumberStr = '>50 чел';
            }

            $principalModel->number_employees = $employeesNumberStr;
            $principalModel->has_less_hundred_employees = $principal->number_employees < 100;
        }

        $principalModel->save();
    }

    /**
     * Заполнить директора
     *
     * @param \App\Service\Bid\DTO\DirectorDto $director
     * @param bool                             $isSigner
     *
     * @return void
     * @throws \Exception
     */
    public function fillDirector(DirectorDto $director, bool $isSigner = true): void
    {
        // если принципал ИП, то директора быть не может
        if ($this->bid->principal->isIp()) {
            throw new \Exception('IP does not have a director');
        }

        $directorModel = $this->bid->principal->director;

        if ($directorModel === null) {
            $directorModel = new Person();
            $directorModel->type = PersonTypeEnum::DIRECTOR();
        }

        $data = $director->toArray();
        $data['share'] = $director->share->percentagePlain ?? 0.0;
        $data['birth_date'] = $data['birth_date'] ? $data['birth_date']->format('Y-m-d') : null;
        $data['document_date'] = $data['document_date'] ? $data['document_date']->format('Y-m-d') : null;
        $data['eio_protocol_date'] = $data['eio_protocol_date'] ? $data['eio_protocol_date']->format('Y-m-d') : null;

        $data = $this->fillAddresses($data, 'individual');

        $directorModel->fill($data);

        // если не передан подписант, то выставляем метку, что подписантом является директор
        if ($isSigner) {
            $directorModel->is_signer = true;
        }

        $directorModel->save();

        EntityPerson::query()->firstOrCreate([
            'entity_id' => $this->bid->principal->id,
            'person_id' => $directorModel->id,
        ]);
    }

    /**
     * Заполнить подписанта
     *
     * @param \App\Service\Bid\DTO\SignerDto $signer
     *
     * @return void
     * @throws \Exception
     */
    public function fillSigner(SignerDto $signer): void
    {
        // если принципал ИП, то директора быть не может
        if ($this->bid->principal->isIp()) {
            throw new \Exception('IP does not have a signer');
        }

        $signerModel = $this->bid->principal->signer;

        if ($signerModel === null) {
            $signerModel = new Person();
            $signerModel->type = PersonTypeEnum::SIGNER();
        }

        $data = $signer->toArray();
        $data['share'] = $signer->share->percentagePlain;
        $data['birth_date'] = $data['birth_date'] ? $data['birth_date']->format('Y-m-d') : null;
        $data['document_date'] = $data['document_date'] ? $data['document_date']->format('Y-m-d') : null;
        $data['eio_protocol_date'] = $data['eio_protocol_date'] ? $data['eio_protocol_date']->format('Y-m-d') : null;

        $data = $this->fillAddresses($data, 'individual');

        $signerModel->fill($data);

        $signerModel->save();

        EntityPerson::query()->firstOrCreate([
            'entity_id' => $this->bid->principal->id,
            'person_id' => $signerModel->id,
        ]);
    }

    /**
     * Заполнить учредителей
     *
     * @param array $companies
     * @param array $persons
     *
     * @return void
     * @throws \Exception
     */
    public function fillShareholders(array $companies = [], array $persons = []): void
    {
        foreach ($companies as $company) {
            if (!$company instanceof CompanyShareholderDto) {
                throw new \Exception('Variable $companies must be an array of instances ' . CompanyShareholderDto::class);
            }
        }

        foreach ($persons as $person) {
            if (!$person instanceof PersonShareholderDto) {
                throw new \Exception('Variable $persons must be an array of instances ' . PersonShareholderDto::class);
            }
        }

        $principal = $this->bid->principal;

        $currentShareholders = $this->bid->principal->shareholders->load('unit');

        /** @var CompanyShareholderDto $companyShareholder */
        foreach ($companies as $companyShareholder) {
            $shareholderModel = $currentShareholders->first(function (Shareholder $holder) use ($companyShareholder) {
                return $holder->unit->inn === $companyShareholder->inn;
            });

            if ($shareholderModel === null) {
                /** @var \App\Models\Shareholder $shareholderModel */
                $shareholderModel = $principal->shareholders()->make();
                $shareholderModel->share = $companyShareholder->share->toArray();
                $shareholderModel->is_resident = $companyShareholder->is_resident;

                $unit = new Entity();

                $data = $companyShareholder->toArray();

                $data = $this->fillAddresses($data, 'legal');

                $unit->fill($data);
                $unit->save();

                $shareholderModel->unit()->associate($unit);
                $shareholderModel->save();
            }
        }

        /** @var PersonShareholderDto $personShareholder */
        foreach ($persons as $personShareholder) {
            $shareholderModel = $currentShareholders->first(function (Shareholder $holder) use ($personShareholder) {
                return $holder->unit->inn === $personShareholder->inn;
            });

            if ($shareholderModel === null) {
                /** @var \App\Models\Shareholder $shareholderModel */
                $shareholderModel = $principal->shareholders()->make();
                $shareholderModel->share = $personShareholder->share->toArray();
                $shareholderModel->is_resident = $personShareholder->is_resident;

                $data = $personShareholder->toArray();
                $data['share'] = $personShareholder->share->percentagePlain;
                $data['birth_date'] = $data['birth_date'] ? $data['birth_date']->format('Y-m-d') : null;
                $data['document_date'] = $data['document_date'] ? $data['document_date']->format('Y-m-d') : null;
                $data['eio_protocol_date'] = $data['eio_protocol_date'] ? $data['eio_protocol_date']->format('Y-m-d') : null;

                $data = $this->fillAddresses($data, 'individual');

                $unit = new Person();

                $unit->fill($data);
                $unit->save();

                $shareholderModel->unit()->associate($unit);
                $shareholderModel->save();
            }
        }
    }

    /**
     * Копируем адреса
     *
     * @param array  $data
     * @param string $type - 'individual','legal'
     *
     * @return array
     */
    private function fillAddresses(array $data, string $type): array
    {
        if ($type === 'individual') {
            // копируем адрес регистрации в фактический адрес, если его нет
            if (isset($data['address']->strOrigin) && !$data['real_address']->strOrigin) {
                $data['real_address'] = $data['address'];
                $data['is_real_address_equals_address'] = true;
            }
        }

        if ($type === 'legal') {
            // копируем юридический адрес в фактический адрес, если его нет
            if (isset($data['legal_address']->strOrigin) && !$data['real_address']->strOrigin) {
                $data['real_address'] = $data['legal_address'];
                $data['is_real_address_equals_legal'] = true;
            }
            // копируем юридический адрес в почтовый адрес, если его нет
            if (isset($data['legal_address']->strOrigin) && !$data['post_address']->strOrigin) {
                $data['post_address'] = $data['legal_address'];
            }
        }

        return $data;
    }

    /**
     * Заполнить бенефициаров
     *
     * @param array $beneficiaries
     *
     * @return void
     * @throws \Exception
     */
    public function fillBeneficiaries(array $beneficiaries): void
    {
        foreach ($beneficiaries as $beneficiary) {
            if (!$beneficiary instanceof BeneficiaryDto) {
                throw new \Exception('Variable $beneficiaries must be an array of instances ' . BeneficiaryDto::class);
            }
        }

        if ($this->bid->principal->isIp() && count($beneficiaries) > 1) {
            throw new \Exception('IP can have only one beneficiary');
        }

        /** @var BeneficiaryDto $beneficiary */
        foreach ($beneficiaries as $beneficiary) {
            /** @var Person $beneficiaryModel */
            $beneficiaryModel = $this->bid->principal->beneficiaries->first(function (Person $person) use ($beneficiary) {
                return $person->inn === $beneficiary->inn;
            });

            if ($beneficiaryModel === null) {
                $beneficiaryModel = new Person();
                $beneficiaryModel->type = PersonTypeEnum::BENEFICIARY;
            }

            $data = $beneficiary->toArray();

            $data['share'] = $beneficiary->share->percentagePlain ?? 0.0;
            $data['birth_date'] = $data['birth_date'] ? $data['birth_date']->format('Y-m-d') : null;
            $data['document_date'] = $data['document_date'] ? $data['document_date']->format('Y-m-d') : null;
            $data['eio_protocol_date'] = $data['eio_protocol_date'] ? $data['eio_protocol_date']->format('Y-m-d') : null;

            $data = $this->fillAddresses($data, 'individual');

            $beneficiaryModel->fill($data);

            $beneficiaryModel->save();

            EntityPerson::query()->firstOrCreate([
                'entity_id' => $this->bid->principal->id,
                'person_id' => $beneficiaryModel->id,
            ]);
        }
    }

    /**
     * Заполнить лицензии
     *
     * @param array $licences
     *
     * @return void
     * @throws \Exception
     */
    public function fillPrincipalLicenses(array $licences): void
    {
        foreach ($licences as $licence) {
            if (!$licence instanceof LicenseDto) {
                throw new \Exception('Variable $licences must be an array of instances ' . LicenseDto::class);
            }
        }

        /** @var LicenseDto $licence */
        foreach ($licences as $licence) {
            /** @var EntityLicense $licenseModel */
            $licenseModel = $this->bid->principal->licenseList()->make();

            $data = $licence->toArray();

            $licenseModel->fill($data);

            $licenseModel->save();
        }
    }

    /**
     * Заполнить балансы
     *
     * @param array $balances
     *
     * @return void
     * @throws \ReflectionException
     * @throws \Exception
     */
    public function fillBalances(array $balances): void
    {
        foreach ($balances as $balance) {
            if (!$balance instanceof BalanceDto) {
                throw new \Exception('Variable $balances must be an array of instances ' . BalanceDto::class);
            }
        }
        // проверяем не передали ли дубли балансов
        foreach ($collect = collect($balances) as $balance) {
            $hasDuplicate = $collect->where('year', $balance->year)->where('quarter', $balance->quarter)->count() > 1;
            if ($hasDuplicate) {
                throw new \Exception('Duplicate balance');
            }
        }

        /** @var BalanceDto $balance */
        foreach ($balances as $balance) {
            $financialData = FinancialData::query()->firstOrCreate(
                [
                    'year' => $balance->year,
                    'quarter' => $balance->quarter,
                    'entity_id' => $this->bid->principal->id,
                ]
            );

            $financialData->fill($balance->toArray());
            $financialData->save();
        }
    }
}
