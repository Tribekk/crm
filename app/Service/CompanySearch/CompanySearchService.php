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

    private CompanyDto|null $firstBrokerResult;

    public function __construct(
        private string $inn
    )
    {
        $this->brokerSource = new BrokerSource();
    }

    /**
     * @return Collection
     * @throws Exception
     */
    public function search(): Collection
    {
        $brokerResult = $this->searchBroker();
        $this->firstBrokerResult = $brokerResult->first();
        $result = $this->searchCrmCompany();
        return $result->isEmpty() ? $brokerResult : $result->merge($brokerResult);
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
     * @return Collection
     * @throws Exception
     */
    private function searchBroker(): Collection
    {
        try {
            $response = $this->brokerSource->findCompany($this->inn);
        } catch (Exception $exception) {
            return new Collection();
        }

        if (empty($response) || empty($response->data ?? null)) {
            return new Collection();
        }

        return collect($response->data)->map(function (mixed $company) {
            $dto = new CompanyDto();
            $dto->source = CompanySourceEnum::BROKER;
            $dto->id = $company->id;
            $dto->inn = $company->inn;
            $dto->ogrn = $company->ogrn ?? null;
            $dto->kpp = $company->kpp ?? null;
            $dto->shortName = $company->short_name ?? $company->full_name ?? null;
            $dto->fullName = $company->full_name ?? $company->short_name ?? null;
            $dto->address = $company->address->str ?? null;
            $dto->registrationDate = $company->date_reg ?? null;
            $dto->director = $this->findDirector($company->id);
            $dto->founders = $this->findFounders($company->id);
            return $dto;
        });
    }

    private function findDirector(string $id): DirectorDto
    {
        $director = new DirectorDto();

        try {
            $response = $this->brokerSource->getCompanyDirectors($id);
        } catch (Exception $exception) {
            return $director;
        }

        if (empty($response) || empty($response->data ?? null)) {
            return $director;
        }

        $data = $response->data[0];
        if ($data->type !== 'PERSON' || empty($data->person ?? null)) {
            return $director;
        }
        $director->firstName = $data->person->first_name ?? null;
        $director->lastName = $data->person->last_name ?? null;
        $director->middleName = $data->person->middle_name ?? null;
        $director->position = $data->position ?? null;
        return $director;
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
