<?php

namespace App\Service\CompanySearch;

use App\Enums\CompanySourceEnum;
use App\Helper\Helper;
use App\Models\Entity\EntityFounder;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Service\CompanySearch\Dto\CompanyDto;
use App\Service\CompanySearch\Dto\DirectorDto;
use App\Service\CompanySearch\Dto\FounderDto;
use App\Source\Broker\BrokerSource;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\DirectorDto as EgrulDirectorDto;
use App\Source\EgrulItsoftRu\Dto\FounderDto\FounderDto as EgrulFounderDto;
use App\Source\EgrulItsoftRu\EgrulItsoftRuSource;
use Exception;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Class CompanySearchService
 *
 * @package App\Service\CompanySearch
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CompanySearchService
{
    private BrokerSource $brokerSource;
    private EgrulItsoftRuSource $egrulSource;

    private CompanyDto|null $egrulCompany;

    public function __construct(
        private string $inn
    )
    {
        $this->brokerSource = new BrokerSource();
        $this->egrulSource = new EgrulItsoftRuSource();
    }

    /**
     * @return Collection
     * @throws Exception
     */
    public function search(): Collection
    {
        $this->egrulCompany = $this->egrulSearch();
        $result = $this->searchCrmCompany();
        return $result->isEmpty() ? collect([$this->egrulCompany]) : $result->push($this->egrulCompany);
    }

    /**
     * @return Collection
     */
    private function searchCrmCompany(): Collection
    {
        $companies = CrmCompany::where('inn', $this->inn)->get();
        return $companies->map(function (CrmCompany $company) {
            $dto = new CompanyDto();
            $dto->source = CompanySourceEnum::CRM_COMPANY;
            $dto->id = $company->id;
            $dto->inn = $company->inn;
            $dto->ogrn = $company->ogrn ?? $this->firstBrokerResult->ogrn ?? null;
            $dto->kpp = $company->entity->kpp ?? $this->firstBrokerResult->kpp ?? null;
            $dto->shortName = $company->entity->short_name
                ?? $this->firstBrokerResult->shortName
                ?? null;
            $dto->fullName = $company->entity->full_name
                ?? $this->firstBrokerResult->fullName
                ?? null;
            $dto->address = $company->entity->address
                ?? $this->firstBrokerResult->address
                ?? null;
            $dto->registrationDate = $company->entity->registration_date
                ?? $this->firstBrokerResult->registrationDate
                ?? null;
            $dto->director = new DirectorDto();
            $dto->director->firstName = $company->entity->director->person->first_name
                ?? $this->firstBrokerResult->director->firstName
                ?? null;
            $dto->director->lastName = $company->entity->director->person->last_name
                ?? $this->firstBrokerResult->director->lastName
                ?? null;
            $dto->director->middleName = $company->entity->director->person->middle_name
                ?? $this->firstBrokerResult->director->middleName
                ?? null;
            $dto->director->position = $company->entity->director->position
                ?? $this->firstBrokerResult->director->position
                ?? null;
            $dto->director->powerDocument = $company->entity->director->power_document
                ?? $this->firstBrokerResult->director->powerDocument
                ?? null;
            $dto->founders = new Collection();
            /** @var EntityFounder $founder */
            foreach ($company->entity->actualFounders as $founder) {
                $founderDto = new FounderDto();
                $founderDto->inn = $founder->person->inn;
                $founderDto->firstName = $founder->person->first_name;
                $founderDto->lastName = $founder->person->last_name;
                $founderDto->middleName = $founder->person->middle_name;
                $founderDto->share = $founder->share;
                $founderDto->documentType = $founder->person->document_type->value;
                $founderDto->documentSeries = $founder->person->document_series;
                $founderDto->documentNumber = $founder->person->document_number;
                $founderDto->documentCode = $founder->person->document_code;
                $founderDto->documentDate = Helper::prepareDate($founder->person->document_date);
                $founderDto->documentIssued = $founder->person->document_issued;
                $dto->founders->push($founderDto);
            }
            // Имеются оплаченные сделки
            $dto->hasPaidDeal = (bool)CrmDeal::where('company_id', $company->id)
                ->whereHas('state', function (Builder $query) {
                    $query->where('name', 'PAID');
                })
                ->first();
            return $dto;
        });
    }

    /**
     * @return CompanyDto|null
     * @throws Exception
     */
    private function egrulSearch(): CompanyDto|null
    {
        $company = $this->egrulSource->search($this->inn);
        if (!$company) {
            return null;
        }
        $dto = new CompanyDto();
        $dto->source = CompanySourceEnum::EGRUL;
        $dto->id = $this->inn;
        $dto->inn = $company->inn;
        $dto->ogrn = $company->ogrn;
        $dto->kpp = $company->kpp;
        $dto->shortName = $company->shortName;
        $dto->fullName = $company->fullName;
        $dto->address = $company->address;
        $dto->registrationDate = $company->registrationDate;

        $dto->director = new DirectorDto();
        if ($company->directors->isNotEmpty()) {
            /** @var EgrulDirectorDto $director */
            $director = $company->directors->first(fn (EgrulDirectorDto $directorDto) => $directorDto->type === 'PERSON');
            $dto->director->firstName = $director->person->firstName;
            $dto->director->lastName = $director->person->lastName;
            $dto->director->middleName = $director->person->middleName;
            $dto->director->position = $director->person->position;
        }

        $dto->founders = $company->founders->filter(function (EgrulFounderDto $founderDto) {
            return $founderDto->type === 'PERSON';
        })->map(function (EgrulFounderDto $egrulFounderDto) {
            $founderDto = new FounderDto();
            $founderDto->firstName = $egrulFounderDto->person->firstName;
            $founderDto->lastName = $egrulFounderDto->person->lastName;
            $founderDto->middleName = $egrulFounderDto->person->middleName;
            $founderDto->inn = $egrulFounderDto->person->inn;
            $founderDto->share = $egrulFounderDto->sharePercent;
            return $founderDto;
        });

        return $dto;
    }

    private function findFounders(string $id): Collection
    {
        $founders = new Collection();

        try {
            $response = $this->brokerSource->getCompanyFounders($id);
        } catch (Exception $exception) {
            return $founders;
        }

        if (empty($response) || empty($response->data ?? null)) {
            return $founders;
        }

        foreach ($response->data as $data) {
            if ($data->type !== 'PERSON' || !($data->person ?? null) || !($data->person->inn ?? null)) {
                continue;
            }
            if ($data->status !== 'ACTUAL') {
                continue;
            }

            $dto = new FounderDto();
            $dto->firstName = $data->person->first_name ?? null;
            $dto->lastName = $data->person->last_name ?? null;
            $dto->middleName = $data->person->middle_name ?? null;
            $dto->inn = $data->person->inn;
            $dto->share = $data->share_percent ?? null;

            $founders->push($dto);
        }
        return $founders;
    }
}
