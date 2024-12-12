<?php
namespace App\Http\Controllers\Api\Users;

use App\ActivityEvents\UserEvent;
use App\Http\ApiResponse;
use App\Http\Requests\User\AttachToDepartmentRequest;
use App\Http\Requests\User\CreateAdminUserRequest;
use App\Http\Requests\User\UpdateUserPermissionRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\User\UserListResources;
use App\Http\Resources\User\UserWithRoleResources;
use App\Models\User;
use App\Repository\User\UserRepository;
use App\Service\Auth\AuthService;
use App\Service\User\DTO\CreateAdminUser;
use App\Service\User\DTO\UpdateUser;
use App\Service\User\UserAdminService;
use App\Service\User\UserService;
use ClassTransformer\ClassTransformer;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
     * @param \App\Repository\User\UserRepository $userRepository
     * @param \App\Service\User\UserService $userService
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
     * @param \App\Models\User $user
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
     * @param \App\Models\User $user
     * @param \App\Http\Requests\User\UpdateUserRequest $updateUserRequest
     *
     * @return JsonResponse
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function update(User $user, UpdateUserRequest $updateUserRequest): JsonResponse
    {
        $dto = ClassTransformer::transform(UpdateUser::class, $updateUserRequest->toArray());
        $this->userService->update($user, $dto);

        return ApiResponse::success(UserWithRoleResources::make($user));
    }

    /**
     * Удалить пользователя
     *
     * @param \App\Models\User $user
     *
     *
     * @return JsonResponse
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function delete(User $user): JsonResponse
    {
        $this->userService->delete($user);

        return ApiResponse::success();
    }

    /**
     * Заблокировать/разблокировать пользователя
     *
     * @param \App\Models\User $user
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
        $data['roles'] = $user->roles()->get()->pluck('name');

        $data['permissions'] = $user->getAllPermissions()->pluck('name');
        return ApiResponse::success($data);
    }

    /**
     * Изменить права доступа у пользователя
     *
     * @param User $user
     * @param UpdateUserPermissionRequest $request
     *
     * @return JsonResponse
     */
    public function updatePermissionUser(User $user, UpdateUserPermissionRequest $request): JsonResponse
    {
        $user->syncRoles($request->roles);
        $user->syncPermissions($request->permissions);

        $data['roles'] = $user->roles()->get()->pluck('name');
        $data['permissions'] = $user->getAllPermissions()->pluck('name');

        return ApiResponse::success($data);
    }

    /**
     * Создать пользователя администратора
     *
     * @param \App\Http\Requests\User\CreateAdminUserRequest $createUserRequest
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     * @throws \ReflectionException
     */
    public function createAdmin(CreateAdminUserRequest $createUserRequest, UserAdminService $userAdminService): JsonResponse
    {
        $dto = ClassTransformer::transform(CreateAdminUser::class, $createUserRequest->toArray());
        $user = $userAdminService->create($dto);

        return ApiResponse::success(UserWithRoleResources::make($user));
    }

    public function attachToDepartment(User $user, AttachToDepartmentRequest $request): JsonResponse
    {
        $this->userService->attachToDepartment($user, $request->toAttachToDepartmentDto());

        return ApiResponse::success();
    }
}
