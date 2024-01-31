<?php

namespace App\Http\Controllers\Api\Agent;

use App\ActivityEvents\AgentUserEvent;
use App\ActivityEvents\UserEvent;
use App\Enums\AgentPriorityStatusEnum;
use App\Enums\AgentActivityEnum;
use App\Enums\UserTypeEnum;
use App\Http\Requests\Agent\CreateAgentRequest;
use App\Http\Requests\Agent\UpdateAgentActivity;
use App\Enums\AgentStatusEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agent\AgentListRequest;
use App\Http\Requests\Agent\CreateAgentRateRequest;
use App\Http\Requests\Agent\DeleteAgentRateRequest;
use App\Http\Requests\Agent\SearchAgentByNameRequest;
use App\Http\Requests\Agent\UpdateAgentStatus;
use App\Http\Requests\Agent\UpdatePriorityAgentStatus;
use App\Http\Resources\Agent\AgentBirthDateResources;
use App\Http\Resources\Agent\AgentListResources;
use App\Http\Resources\Agent\AgentRatesByBankCollection;
use App\Http\Resources\Agent\AgentResources;
use App\Models\AgentUser;
use App\Models\User;
use App\Notifications\Events\ChangeAgentStatusNotification;
use App\Notifications\Events\NewAgentForManagerNotification;
use App\Repository\Agent\AgentUserRepository;
use App\Repository\Agent\DTO\UpdateAgent;
use App\Service\Agent\AgentService;
use App\Service\Auth\AuthService;
use App\Service\Auth\DTO\RegisterDTO;
use App\Service\User\UserService;
use Carbon\Carbon;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use ManagerService;
use ReflectionException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Class AgentController
 *
 * @package App\Http\Controllers
 */
class AgentController extends Controller
{
    /**
     * AgentDocumentsController constructor.
     *
     * @param AgentUserRepository $agentRepository
     * @param AgentService $agentService
     */
    public function __construct(
        private AgentUserRepository $agentRepository,
        private AgentService        $agentService,
    ) {
    }


    /**
     * Получение списка заявок в Excel формате
     *
     * @param AgentListRequest $requestIndex
     *
     * @return BinaryFileResponse
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function indexFormatExcel(AgentListRequest $requestIndex): BinaryFileResponse
    {
        $data = $this->agentRepository->filterForExcel($requestIndex)->getAll();
        $fileName = 'Агенты_' . Carbon::now()->format('d_M_Y_His') . '.xls';
        return Excel::download(new AgentExport($data), $fileName);
    }

    /**
     * Получить список агентов
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->agentRepository->filterForAgentList($request)->paginate($request);

        return ApiResponse::success(new AgentListResources($data));
    }

    public function create(CreateAgentRequest $request): JsonResponse
    {
        $authService = new AuthService();
        $clearPhone = preg_replace("/[^0-9]/", '', $request->phone);

        $registerDTO = ClassTransformer::transform(RegisterDTO::class, $request->toArray());

        $registerDTO->phone = $clearPhone;
        $registerDTO->type = UserTypeEnum::TYPE_AGENT;
        $user = $authService->register($registerDTO);
        return ApiResponse::success($user->agent);
    }

    /**
     * Получить список агентов
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getUpcomingBirthdays(): JsonResponse
    {
        $data = $this->agentRepository->getUpcomingBirthdays();

        return ApiResponse::success(AgentBirthDateResources::collection($data));
    }

    /**
     * Получить список агентов
     *
     * @return JsonResponse
     */
    public function groupByStatus(): JsonResponse
    {
        $data = $this->agentRepository->groupByStatus();
        $data = $data->mapWithKeys(function ($item) {
            return [AgentStatusEnum::from($item->status)->getKey() => $item->count];
        });
        return ApiResponse::success($data);
    }

    /**
     * Получить информацию об агенте
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     */
    public function show(AgentUser $agent): JsonResponse
    {
        AgentUserEvent::show($agent);

        return ApiResponse::success(AgentResources::make($agent));
    }

    /**
     * Изменить информацию об агенте
     *
     * @param AgentUser $agent
     * @param UpdateAgentStatus $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     * @throws ReflectionException
     */
    public function update(AgentUser $agent, UpdateAgentStatus $request): JsonResponse
    {
        $dto = ClassTransformer::transform(UpdateAgent::class, $request->toArray());
        $this->agentService->update($dto->id, $dto);
        return ApiResponse::success();
    }

    /**
     * Удалить агента
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function delete(AgentUser $agent, UserService $userService): JsonResponse
    {
        $userService->delete($agent->user);
        return ApiResponse::success();
    }

    /**
     * Получить ставку агента
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     */
    public function getRate(AgentUser $agent): JsonResponse
    {
        return ApiResponse::success(AgentRatesByBankCollection::make(['rates' => $agent->user->rates]));
    }

    /**
     * Получить список агентов
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     */
    public function getAgentTags(AgentUser $agent): JsonResponse
    {
        $data = $this->agentService->getAgentTags($agent->id);

        return ApiResponse::success($data);
    }

    /**
     * Задать ставку агенту
     *
     * @param AgentUser $agent
     * @param CreateAgentRateRequest $request
     *
     * @return JsonResponse
     */
    public function setRate(AgentUser $agent, CreateAgentRateRequest $request): JsonResponse
    {
        foreach ($request->rates as $byBank) {
            foreach ($byBank as $rates) {
                $this->agentRateService->saveRewardRatesRules($agent->user, $rates);
            }
        }

        return ApiResponse::success();
    }

    /**
     * @param AgentUser $agent
     * @param DeleteAgentRateRequest $request
     *
     * @return JsonResponse
     */
    public function deleteRate(AgentUser $agent, DeleteAgentRateRequest $request): JsonResponse
    {
        $this->agentRateService->deleteRatesForBank($agent->user, $request->bankSlug);

        return ApiResponse::success();
    }

    /**
     * Изменить куратора агента
     *
     * @param AgentUser $agent
     * @param User      $manager
     *
     * @return JsonResponse
     */
    public function changeManager(AgentUser $agent, User $manager): JsonResponse
    {
        $agent->addEventLogs('change-agent-manager');
        $agent->manager()->associate($manager);
        $agent->save();
        $manager->notify(new NewAgentForManagerNotification($agent));
        return ApiResponse::success();
    }

    /**
     * Заблокировать/разблокировать агента
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     */
    public function toggleBlock(AgentUser $agent): JsonResponse
    {
        $agent->user->addEventLogs('blocked-agent');
        $this->agentService->toggleBlock($agent);
        return ApiResponse::success();
    }

    /**
     * Включить/выключить проверку ЭЦП при подписании актов
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     */
    public function toggleCheckEcpWhenActSigning(AgentUser $agent): JsonResponse
    {
        $this->agentService->toggleCheckEcpWhenActSigning($agent);
        return ApiResponse::success();
    }

    /**
     * Обновить статус агента
     *
     * @param AgentUser $agent
     * @param UpdateAgentStatus $request
     *
     * @return JsonResponse
     */
    public function updateStatus(AgentUser $agent, UpdateAgentStatus $request): JsonResponse
    {
        $agent->addEventLogs('change-status-agent');
        $this->agentService->updateStatus($agent, AgentStatusEnum::from($request->status));
        try {
            $agent->user->notify(new ChangeAgentStatusNotification($agent));
        } catch (Exception $exception) {
            Log::error("Не удалось отправить уведомление на {$agent->user->email}" . PHP_EOL, [
                'message' => $exception->getMessage(),
                'user' => $agent->user,
                'agent' => $agent,
                'exception' => $exception
            ]);
        }
        return ApiResponse::success();
    }

    /**
     * Обновить признак активности агента
     *
     * @param AgentUser $agent
     * @param UpdateAgentActivity $request
     *
     * @return JsonResponse
     */
    public function updateActivity(AgentUser $agent, UpdateAgentActivity $request): JsonResponse
    {
        $agent->addEventLogs('change-status-activity');
        $this->agentService->updateActivity($agent, AgentActivityEnum::from($request->activity));
        return ApiResponse::success();
    }

    /**
     * Обновить статус привилегии агента
     *
     * @param AgentUser $agent
     * @param UpdatePriorityAgentStatus $request
     *
     * @return JsonResponse
     */
    public function updateAgentPriorityStatus(AgentUser $agent, UpdatePriorityAgentStatus $request): JsonResponse
    {
        $agent->addEventLogs('change-priority-status-agent');
        $this->agentService->updatePriorityStatus($agent, AgentPriorityStatusEnum::from($request->status));
        return ApiResponse::success();
    }

    /**
     * Получить токен для авторизации
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     */
    public function getAuthToken(AgentUser $agent, AuthService $authService): JsonResponse
    {
        UserEvent::getAuthLinkEvent($agent->user);

        return ApiResponse::success(['hash' => $authService->getAuthHash($agent->user)]);
    }

    /**
     * @param SearchAgentByNameRequest $request
     * @param CuratorService $service
     *
     * @return JsonResponse
     */
    public function searchByName(SearchAgentByNameRequest $request, ManagerService $service): JsonResponse
    {
        $list = $service->searchForActiveAgentForUserByName($request->user, $request->string ?? '', 10)
            ->map(fn(AgentUser $agent) => ['id' => $agent->id, 'name' => sprintf('%s (%s)', $agent->entity->short_name, $agent->user->email)]);

        return ApiResponse::success($list);
    }

}
