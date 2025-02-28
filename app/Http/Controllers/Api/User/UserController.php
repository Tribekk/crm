<?php

namespace App\Http\Controllers\Api\User;

use App\ActivityEvents\UserEvent;
use App\Http\ApiResponse;
use App\Http\Requests\User\AttachToDepartmentRequest;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\ToggleWidgetRequest;
use App\Http\Requests\User\UpdateUserEntityRequest;
use App\Http\Requests\User\UpdateUserPermissionRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\User\AgentUserResource;
use App\Http\Resources\User\UserListResources;
use App\Http\Resources\User\UserShortResources;
use App\Http\Resources\User\UserWithDepartmentResources;
use App\Http\Resources\User\UserWithRoleResources;
use App\Models\Department;
use App\Models\User;
use App\Repository\User\UserRepository;
use App\Service\Auth\AuthService;
use App\Service\User\DTO\CreateUser;
use App\Service\User\DTO\UpdateUser;
use App\Service\User\UserService;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ClassTransformer\Hydrator;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use ReflectionException;
use function request;

/**
 * Class UserController
 *
 * @package App\Http\Controllers\Admin
 */
final class UserController
{
    /**
     * UserController constructor.
     *
     * @param UserRepository $userRepository
     * @param UserService    $userService
     */
    public function __construct(
        private UserRepository $userRepository,
        private UserService    $userService,
    )
    {
    }

    /**
     * Получить список пользователей
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->userRepository->allByFilter($request->all());

        return ApiResponse::success(new UserListResources($data));
    }

    /**
     * Получить всех сотрудник и их подразделения
     *
     * @param UserRepository $repository
     *
     * @return JsonResponse
     */
    public function getEmployeesUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(UserWithDepartmentResources::collection($repository->getAllEmployeesWithDepartments()));
    }

    /**
     * Получить всех менеджеров
     *
     * @param UserRepository $repository
     *
     * @return JsonResponse
     */
    public function getManagersUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(UserWithDepartmentResources::collection($repository->getAllManagerWithDepartments()));
    }

    /**
     * Получить всех руководителей подразделений
     *
     * @param UserRepository $repository
     *
     * @return JsonResponse
     */
    public function getLeadersUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(UserWithDepartmentResources::collection($repository->getAllLeaderWithDepartments()));
    }

    /**
     * Получить всех кураторов
     *
     * @param UserRepository $repository
     *
     * @return JsonResponse
     */
    public function getAnalyticsUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(UserShortResources::collection($repository->getAllAnalyticsWithDepartments()));
    }

    /**
     * Получить всех кураторов
     *
     * @param UserRepository $repository
     *
     * @return JsonResponse
     */
    public function getCuratorsUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(UserShortResources::collection($repository->getAllCurator()));
    }

    /**
     * Получить всех пользователей-агентов
     *
     * @param UserRepository $repository
     *
     * @return JsonResponse
     */
    public function getAgentsUsers(UserRepository $repository): JsonResponse
    {
        return ApiResponse::success(AgentUserResource::collection($repository->getAllAgents()));
    }

    /**
     * Получить список пользователей для отдела
     *
     * @param Department $department
     *
     * @return JsonResponse
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function getUsersByDepartment(Department $department): JsonResponse
    {
        $curators = (request()->get('curator') ?? false) === 'true';
        $users = $curators ? $department->curators : $department->users;
        return ApiResponse::success(UserShortResources::collection($users));
    }

    /**
     * Получить список пользователей, сгруппированных по отделам
     *
     * @return JsonResponse
     */
    public function getGroupByDepartment(): JsonResponse
    {
        $data = $this->userRepository->getAllEmployeesWithDepartments()->groupBy('department_id')->map(function ($users, $departmentId) {
            return [
                'department' => $users[0]->department_name ?? 'Не указан',
                'users' => $users
            ];
        })->values();

        return ApiResponse::success($data);
    }

    /**
     * Получить информацию об пользователе
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        return ApiResponse::success(UserWithRoleResources::make($user));
    }

    /**
     * Получить токен для авторизации
     *
     * @param User        $user
     * @param AuthService $authService
     *
     * @return JsonResponse
     */
    public function getAuthToken(User $user, AuthService $authService): JsonResponse
    {
        UserEvent::getAuthLinkEvent($user);

        return ApiResponse::success(['hash' => $authService->getAuthHash($user)]);
    }

    /**
     * Изменить информацию о пользователе
     *
     * @param User              $user
     * @param UpdateUserRequest $updateUserRequest
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function update(User $user, UpdateUserRequest $updateUserRequest): JsonResponse
    {
        $dto = (new Hydrator())->create(UpdateUser::class, $updateUserRequest->toArray());
        $this->userService->update($user, $dto);
        return ApiResponse::success(UserWithRoleResources::make($user));
    }

    /**
     * Изменить информацию об организации пользователя
     *
     * @param User                    $user
     * @param UpdateUserEntityRequest $request
     *
     * @return JsonResponse
     */
    public function updateEntity(User $user, UpdateUserEntityRequest $request): JsonResponse
    {
        $user = $this->userService->updateOrCreateEntity($user, $request->toEntityDto());
        return ApiResponse::success(UserWithRoleResources::make($user));
    }

    /**
     * Удалить пользователя
     *
     * @param User $user
     *
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     * @throws ReflectionException|Exception
     */
    public function delete(User $user): JsonResponse
    {
        $this->userService->delete($user);

        return ApiResponse::success();
    }

    /**
     * Заблокировать/разблокировать пользователя
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function toggleBlock(User $user): JsonResponse
    {
        $this->userService->toggleBlock($user);
        UserEvent::blockedEvent($user);

        return ApiResponse::success();
    }

    /**
     * Получить все права пользователя которые у него есть через роли, так и на прямую назначенные.
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function getPermissionByUser(User $user): JsonResponse
    {
        $data['roles'] = $user->roles()->get()->pluck('id');

        $data['permissions'] = $user->getAllPermissions()->pluck('name');
        return ApiResponse::success($data);
    }

    /**
     * Изменить права доступа у пользователя
     *
     * @param User                        $user
     * @param UpdateUserPermissionRequest $request
     *
     * @return JsonResponse
     */
    public function updatePermissionUser(User $user, UpdateUserPermissionRequest $request): JsonResponse
    {
        $user->roles()->sync($request->roles);
        // $user->syncPermissions($request->permissions);

        $data['roles'] = $user->roles()->get()->pluck('name');
        // $data['permissions'] = $user->getAllPermissions()->pluck('name');

        return ApiResponse::success($data);
    }

    /**
     * Создать пользователя
     *
     * @param CreateUserRequest $createUserRequest
     * @param UserService       $userService
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function create(CreateUserRequest $createUserRequest, UserService $userService): JsonResponse
    {
        $dto = ClassTransformer::transform(CreateUser::class, $createUserRequest->toArray());
        $user = $userService->create($dto);

        return ApiResponse::success(UserWithRoleResources::make($user));
    }

    public function attachToDepartment(User $user, AttachToDepartmentRequest $request): JsonResponse
    {
        $this->userService->attachToDepartment($user, $request->toAttachToDepartmentDto());

        return ApiResponse::success();
    }

    /**
     * @param User                $user
     * @param ToggleWidgetRequest $request
     *
     * @return JsonResponse
     */
    public function toggleWidget(User $user, ToggleWidgetRequest $request): JsonResponse
    {
        $this->userService->toggleWidget($user, $request->widget);
        return ApiResponse::success($user->refresh()->widgets->map(fn(User\UserWidget $widget) => [
            'name' => $widget->widget,
            'size' => $widget->size,
        ]));
    }
}
