<?php

namespace App\Http\Controllers\Api\Contact;

use App\Http\ApiResponse;
use App\Http\Requests\Contact\ContactListRequest;
use App\Http\Requests\Contact\CreateContactRequest;
use App\Http\Requests\Contact\UpdateContactRequest;
use App\Http\Resources\Contact\ContactCollectionPaginateResources;
use App\Http\Resources\Contact\ContactResources;
use App\Models\Contact;
use App\Service\Contact\ContactService;
use Illuminate\Http\JsonResponse;

/**
 * Class ContactController
 *
 * @package App\Http\Controllers\Api\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
final readonly class ContactController
{
    public function __construct(
        private ContactService $service
    )
    {
    }

    /**
     * Получить список контактов
     *
     * @param ContactListRequest $request
     *
     * @return JsonResponse
     */
    public function index(ContactListRequest $request): JsonResponse
    {
        $result = $this->service->list($request->transform());
        return ApiResponse::success(new ContactCollectionPaginateResources($result));
    }

    /**
     * Получить агента
     *
     * @param Contact $contact
     *
     * @return JsonResponse
     */
    public function get(Contact $contact): JsonResponse
    {
        return ApiResponse::success(new ContactResources($contact));
    }

    /**
     * Создать контакта
     *
     * @param CreateContactRequest $request
     *
     * @return JsonResponse
     */
    public function store(CreateContactRequest $request): JsonResponse
    {
        return ApiResponse::success(new ContactResources($this->service->create($request)));
    }

    /**
     * Сохранить данные контакта
     *
     * @param Contact              $contact
     * @param UpdateContactRequest $request
     *
     * @return JsonResponse
     */
    public function update(Contact $contact, UpdateContactRequest $request): JsonResponse
    {
        return ApiResponse::success(new ContactResources($this->service->update($contact, $request)));
    }

//    /**
//     * Получить сделки Агента
//     *
//     * @param Agent $agent
//     *
//     * @return JsonResponse
//     */
//    public function getDeals(Agent $agent): JsonResponse
//    {
//        return ApiResponse::success(AgentDealsResource::collection($this->service->getDeals($agent)));
//    }
//
//    /**
//     * Получить сделки Агента
//     *
//     * @param Agent $agent
//     *
//     * @return JsonResponse
//     */
//    public function getDealStatistics(Agent $agent): JsonResponse
//    {
//        return ApiResponse::success($this->service->getDealStatistics($agent));
//    }
}
