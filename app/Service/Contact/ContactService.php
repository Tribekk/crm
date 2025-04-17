<?php

declare(strict_types=1);

namespace App\Service\Contact;

use App\Http\Dto\Contact\CriteriaDto;
use App\Repository\Contact\ContactRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Class ContactService
 *
 * @package App\Service\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
readonly class ContactService
{
    public function __construct(
        private ContactRepository $repository
    )
    {
    }

    /**
     * @param CriteriaDto $criteriaDto
     *
     * @return Collection|LengthAwarePaginator
     */
    public function list(CriteriaDto $criteriaDto): Collection|LengthAwarePaginator
    {
        return $this->repository->allByCriteria($criteriaDto);
    }

//    /**
//     * @param Agent $agent
//     *
//     * @return Collection
//     */
//    public function getDeals(Agent $agent): Collection
//    {
//        return $this->dealRepository->getByAgent($agent->id);
//    }
//
//    /**
//     * @param Agent $agent
//     *
//     * @return array
//     */
//    public function getDealStatistics(Agent $agent): array
//    {
//        $deals = $this->dealRepository->getPaidByAgent($agent->id);
//        $sum = $deals->sum(function (CrmDeal $deal) {
//            return $deal->exec_sum + $deal->credit_sum;
//        });
//        $budgetCompanySum = $deals->sum(function (CrmDeal $deal) {
//            return $deal->commission->budget_company;
//        });
//        return [
//            'count' => $deals->count(),
//            'sum' => $sum,
//            'budgetCompanySum' => $budgetCompanySum,
//            'conversion' => round(($budgetCompanySum / $sum) * 100, 2),
//        ];
//    }
//
//    /**
//     * @param UpdateAgentRequest $request
//     * @param User               $user
//     *
//     * @return Agent
//     */
//    public function create(CreateAgentRequest $request, User $user): Agent
//    {
//        $agentDto = $request->toAgentDto();
//        if ($agentDto->type === PartnerTypeEnum::ORG) {
//            $entity = $this->entityRepository->create($request->toEntityDto());
//            $agentDto->entity_id = $entity->id;
//            OrganizationFullData::dispatch($entity);
//        }
//        $agent = $this->repository->create($agentDto);
//        $agent->managers()->sync($agentDto->managers);
//        $this->contactRepository->sync(
//            Agent::class,
//            $agent->id,
//            $request->toContactDtoCollection(),
//            $user
//        );
//        return $agent;
//    }
//
//    /**
//     * @param Agent              $agent
//     * @param UpdateAgentRequest $request
//     *
//     * @return Agent
//     */
//    public function update(Agent $agent, UpdateAgentRequest $request, User $user): Agent
//    {
//        $agentDto = $request->toAgentDto();
//        if ($agentDto->type === PartnerTypeEnum::ORG) {
//            $entity = $this->entityRepository->update($agent->entity ?? new Entity(), $request->toEntityDto());
//            $agentDto->entity_id = $entity->id;
//            OrganizationFullData::dispatch($entity);
//        } elseif ($agent->entity) {
//            $agent->entity->delete();
//            $agentDto->entity_id = null;
//        }
//        $agent = $this->repository->update($agent, $agentDto);
//        $agent->managers()->sync($agentDto->managers);
//        $this->contactRepository->sync(
//            Agent::class,
//            $agent->id,
//            $request->toContactDtoCollection(),
//            $user
//        );
//        return $agent;
//    }
}
