<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CompanySearch\CrmCompanyResource;
use App\Models\Entity\Entity;
use App\Service\CompanySearch\CompanySearchService;
use App\Source\Broker\BrokerSource;
use Exception;
use Illuminate\Http\JsonResponse;

/**
 *
 */
class CompanySearchController extends Controller
{
    /**
     *  Метод для поиска компании по ИНН
     *
     * @param string $inn
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function search(string $inn): JsonResponse
    {
        return ApiResponse::success((new CompanySearchService($inn))->search());
    }

    /**
     *  Метод для поиска компании по ИНН в ЕГРЮЛ
     *
     * @param string $inn
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function egrul(string $inn): JsonResponse
    {
        return ApiResponse::success((new CompanySearchService($inn))->egrulSearch());
    }

    /**
     *  Метод получения компании из брокера
     *
     * @param string       $id
     * @param BrokerSource $source
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function broker(string $id, BrokerSource $source): JsonResponse
    {
        $company = $source->getCompany($id);
        $director = $source->getCompanyDirectors($id);
        $founders = $source->getCompanyFounders($id);
        return ApiResponse::success(new CrmCompanyResource([
            'company' => $company->data ?? null,
            'director' => $director->data[0] ?? null,
            'founders' => $founders->data ?? null,
        ]));
    }

    /**
     *  Метод получения компании из брокера
     *
     * @param Entity       $entity
     * @param BrokerSource $source
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function brokerByEntity(Entity $entity, BrokerSource $source): JsonResponse
    {
        $brokerId = $entity->broker_id;
        if (empty($brokerId)) {
            $companies = $source->findCompany($entity->inn, $entity->ogrn);
            if (empty($companies)) {
                return ApiResponse::notFound();
            }
            $brokerId = $companies[0]['id'];
        }
        $company = $source->getCompany($brokerId);
        $director = $source->getCompanyDirectors($brokerId);
        $founders = $source->getCompanyFounders($brokerId);
        return ApiResponse::success(new CrmCompanyResource([
            'company' => $company->data ?? null,
            'director' => $director->data[0] ?? null,
            'founders' => $founders->data ?? null,
        ]));
    }
}
