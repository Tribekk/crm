<?php

namespace App\Http\Controllers\Api\Broker;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Broker\BorderCompanyRequest;
use App\Http\Requests\Broker\CompanyRequest;
use App\Http\Requests\Broker\FederalMessageDocumentDownloadRequest;
use App\Http\Requests\Broker\FiaCompanyRequest;
use App\Service\Entity\DoubleEntityService;
use App\Service\ScoringFree\FreeScoring;
use App\Source\Broker\BrokerSource;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Class CompaniesController
 *
 * @package App\Http\Controllers\Broker
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CompaniesController extends Controller
{
    public function __construct(private readonly BrokerSource $source)
    {

    }

    /**
     * @param CompanyRequest $request
     *
     * @return JsonResponse
     */
    public function index(CompanyRequest $request): JsonResponse
    {
        try {
            $response = $this->source->getCompanies($request->all());
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string      $inn
     * @param string|null $ogrn
     *
     * @return JsonResponse
     */
    public function find(string $inn, ?string $ogrn = null): JsonResponse
    {
        try {
            $response = $this->source->findCompany($inn, $ogrn);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function get(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompany($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function balance(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyBalance($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     * @param int    $year
     *
     * @return BinaryFileResponse
     * @throws FileNotFoundException
     */
    public function balanceDocument(string $id, int $year): BinaryFileResponse
    {
        try {
            $content = $this->source->getCompanyBalanceDocument($id, $year);
            if (empty($content)) {
                throw new FileNotFoundException("Документ не найден");
            }
            $location = "temp/balance/{$id}/{$year}.pdf";
            Storage::put($location, $content);
            return ApiResponse::download(
                Storage::path($location),
                "Бухгалтерский баланс на 31 декабря {$year} г.pdf"
            )->deleteFileAfterSend();
        } catch (\Throwable $exception) {
            throw new FileNotFoundException("Документ не найден");
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function tax(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyTax($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function taxArrears(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyTaxArrears($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function founders(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyFounders($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function licenses(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyLicenses($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function contacts(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyContacts($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function contracts(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyContracts($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * Арбитражные дела
     *
     * @param string $id
     *
     * @return JsonResponse
     */
    public function legalCases(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyLegalCases($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * Приостановки по счетам
     *
     * @param string $id
     *
     * @return JsonResponse
     */
    public function accountSuspensions(string $id): JsonResponse
    {
        try {
            $response = $this->source->getAccountSuspensions($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function employee(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyEmployees($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function directors(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyDirectors($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function bankRegistry(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyBankRegistry($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function mspSupports(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyMspSupports($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function rnp(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyRnp($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function cbrBlackList(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyCbrBlackList($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function federalMessages(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyFederalMessages($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     * @param string $messageId
     * @param string $documentId
     *
     * @return BinaryFileResponse
     * @throws FileNotFoundException
     */
    public function federalMessageDocumentDownload(string $id, string $messageId, string $documentId): BinaryFileResponse
    {
        try {
            $response = $this->source->getCompanyFederalMessages($id);
            if (empty($response) || empty($response->data ?? null)) {
                throw new FileNotFoundException("Документ не найден");
            }
            $document = collect($response->data)->map(function ($message) {
                return $message->docs;
            })->collapse()->first(fn($document) => $document->guid === $documentId);
            $content = $this->source->getCompanyFederalMessageDocument($id, $messageId, $documentId);
            if (empty($content)) {
                throw new FileNotFoundException("Документ не найден");
            }
            $location = "temp/federal-message-documents/{$document->name}";
            Storage::put($location, $content);
            return ApiResponse::download(Storage::path($location))->deleteFileAfterSend();
        } catch (\Throwable $exception) {
            throw new FileNotFoundException("Документ не найден");
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function events(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanyEvents($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function sanction(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanySanction($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * @param string $id
     *
     * @return JsonResponse
     */
    public function seller(string $id): JsonResponse
    {
        try {
            $response = $this->source->getCompanySeller($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }

    /**
     * Скоринг
     *
     * @param string $id
     *
     * @return JsonResponse
     * @throws \Exception
     */
    public function scoring(string $id): JsonResponse
    {
        try {
            $response = $this->source->scoring($id);
            if (empty($response) || empty($response->data ?? null)) {
                return ApiResponse::noContent();
            }
            return ApiResponse::success($response->data);
        } catch (\Throwable $exception) {
            return ApiResponse::badRequest($exception->getMessage());
        }
    }
}
