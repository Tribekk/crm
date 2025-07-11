<?php

namespace App\Service\CompanySearch;

use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Service\CompanySearch\Dto\CompanyDto;
use App\Service\CompanySearch\Mapper\CompanyDtoMapper;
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
    private EgrulItsoftRuSource $egrulSource;

    public function __construct(
        private string $inn
    )
    {
        $this->egrulSource = new EgrulItsoftRuSource();
    }

    /**
     * @return Collection
     * @throws Exception
     */
    public function search(): Collection
    {
        $companies = $this->searchCrmCompany();
        if ($companies->isNotEmpty()) {
            return $companies;
        }
        $companies = new Collection();
        if ($company = $this->egrulSearch()) {
            $companies->push($company);
        }
        return $companies;
    }

    /**
     * @return Collection
     */
    public function searchCrmCompany(): Collection
    {
        $companies = CrmCompany::where('inn', $this->inn)->get();
        return $companies->map(function (CrmCompany $company) {
            $dto = CompanyDtoMapper::byModel($company);
            if ($dto->hasEmpty() && $egrulCompany = $this->egrulSource->search($dto->ogrn ?? $dto->inn)) {
                $egrulCompanyDto = CompanyDtoMapper::byEgrul($egrulCompany);
                $dto = $dto->merge($egrulCompanyDto);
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
    public function egrulSearch(): CompanyDto|null
    {
        $company = $this->egrulSource->search($this->inn);
        return $company ? CompanyDtoMapper::byEgrul($company) : null;
    }
}
