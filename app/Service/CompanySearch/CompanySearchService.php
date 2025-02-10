<?php

namespace App\Service\CompanySearch;

use App\Crm\Models\CrmCompany;
use App\Enums\CompanySourceEnum;
use App\Service\CompanySearch\Dto\CompanyDto;
use App\Service\CompanySearch\Dto\DirectorDto;
use App\Source\Broker\BrokerSource;
use Exception;
use Illuminate\Support\Collection;

/**
 * Class CompanySearchService
 *
 * @package App\Service\CompanySearch
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
readonly class CompanySearchService
{
    private BrokerSource $brokerSource;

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
        $result = $this->searchCrmCompany();
        return $result->merge($this->searchBroker());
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
            $dto->ogrn = $company->ogrn;
            $dto->kpp = $company->entity->kpp;
            $dto->shortName = $company->entity->short_name;
            $dto->fullName = $company->entity->full_name;
            $dto->address = $company->entity->address;
            $dto->director = new DirectorDto();
            $dto->director->firstName = $company->entity->director->first_name ?? null;
            $dto->director->lastName = $company->entity->director->last_name ?? null;
            $dto->director->middleName = $company->entity->director->middle_name ?? null;
            $dto->director->position = $company->entity->director->position ?? null;
            $dto->director->powerDocument = $company->entity->director->power_document ?? null;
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
            $dto->address = $data->address->str ?? null;
            $dto->director = $this->findDirector($company->id);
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
}
