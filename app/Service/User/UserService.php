<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Enums\BidStatusEnum;
use App\Enums\UserTypeEnum;
use App\Enums\WidgetEnum;
use App\Helper\FormatterHelper;
use App\Helper\Helper;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\User\AttachToDepartmentDto;
use App\Models\User;
use App\Models\User\UserMailSetting;
use App\Models\User\UserWidget;
use App\Repository\Entity\EntityRepository;
use App\Service\User\DTO\CreateUser;
use App\Service\User\DTO\UpdateUser;
use Exception;
use Illuminate\Support\Facades\Hash;

/**
 * Class UserService
 *
 * @package App\Service\User
 */
class UserService
{
    public function __construct(
        private EntityRepository $entityRepository
    )
    {
    }

    /**
     * Заблокировать/разблокировать пользователя
     *
     * @param User $user
     */
    public function toggleBlock(User $user): void
    {
        $user->is_blocked = !$user->is_blocked;
        $user->save();
    }

    /**
     * Снять/поставить признак: РОП
     *
     * @param string|null $userId
     * @param bool        $isLeader
     */
    public function setLeader(?string $userId, bool $isLeader): void
    {
        if (empty($userId)) {
            return;
        }
        $user = User::find($userId);
        $user->is_leader = $isLeader;
        $user->save();
    }

    /**
     * Удалить пользователя
     *
     * @param User $user
     *
     * @throws Exception
     */
    public function delete(User $user): void
    {
        $user->delete();
    }

    /**
     * Обновить информацию о пользователе
     *
     * @param User       $user
     * @param UpdateUser $data
     *
     * @return User
     */
    public function update(User $user, UpdateUser $data): User
    {
        $newUserData = [
            'last_name' => $data->lastName,
            'first_name' => $data->firstName,
            'middle_name' => $data->middleName ?? null,
            'fio' => Helper::uniteFio($data->firstName, $data->lastName, $data->middleName),
            'gender' => $data->gender,
            'phone' => $data->phone,
            'email' => $data->email,
            'timezone' => $data->timezone,
            'department_id' => $data->departmentId,
            'position_id' => $data->positionId,
            'is_seniority' => $data->isSeniority,
            'date_employment' => $data->dateEmployment,
            'curator_id' => $data->curatorId,
        ];
        if (!empty($data->password)) {
            $newUserData['password'] = Hash::make($data->password);
        }
        $user->update($newUserData);

        if (!empty($data->mailSetting) && $data->mailSetting->isBlank()) {
            $mailSetting = $user->mailSetting ?? new UserMailSetting();
            $mailSetting->user_id = $user->id;
            $mailSetting->host = $data->mailSetting->host ?? null;
            $mailSetting->port = $data->mailSetting->port ?? null;
            $mailSetting->password = $data->mailSetting->password ?? null;
            $mailSetting->save();
        }

        return $user;
    }

    /**
     * Обновить информацию о компании пользователя
     *
     * @param User      $user
     * @param EntityDto $dto
     *
     * @return User
     */
    public function updateOrCreateEntity(User $user, EntityDto $dto): User
    {
        $entity = $user->entity;
        if (empty($entity)) {
            $entity = $this->entityRepository->create($dto);
            $user->entity_id = $entity->id;
            $user->save();
        } else {
            $this->entityRepository->update($entity, $dto);
        }
        return $user;
    }

    /**
     * @param CreateUser $data
     *
     * @return User
     */
    public function create(CreateUser $data): User
    {
        $user = new User();
        $fio = FormatterHelper::getFioClient($data->fio ?? '');
        $user->last_name = $fio['lastName'] ?? null;
        $user->first_name = $fio['firstName'] ?? null;
        $user->middle_name = $fio['middleName'] ?? null;
        $user->fio = Helper::uniteFio($fio['firstName'] ?? null, $fio['lastName'] ?? null, $fio['middleName'] ?? null);
        $user->phone = $data->phone !== null ? preg_replace("/[^0-9]/", '', $data->phone) : null;
        $user->email = strtolower($data->email);
        $user->password = Hash::make($data->password);
        $user->type = $data->type;
        $user->notification_settings = [
            'statuses' => [
                BidStatusEnum::PASSED_TO_BANK => false,
                BidStatusEnum::REVIEW => true,
                BidStatusEnum::RETURNED_TO_REWORK => true,
                BidStatusEnum::PROPOSAL_PREPARATION => true,
                BidStatusEnum::PROPOSAL_SENT => true,
                BidStatusEnum::MATCHING => false,
                BidStatusEnum::PROPOSAL_ACCEPTED => true,
                BidStatusEnum::WAITING_SIGNING => true,
                BidStatusEnum::RELEASED => true,
                BidStatusEnum::CLOSED => true,
                BidStatusEnum::CLIENT_DECLINED => true,
                BidStatusEnum::BANK_DECLINED => true,
            ],
            'new_message' => true,
        ];
        $user->save();

        if ($user->type === UserTypeEnum::TYPE_EMPLOYEE) {
            $user->syncRoles($data->roles);
        }

        return $user;
    }

    public function attachToDepartment(User $user, AttachToDepartmentDto $dto): void
    {
        $user->department_id = $dto->department_id;
        $user->save();
    }

    /**
     * Включить/отключить виджет для пользователя
     *
     * @param User   $user
     * @param string $name
     *
     * @return void
     */
    public function toggleWidget(User $user, string $name): void
    {
        $widget = UserWidget::where('user_id', $user->id)
            ->where('widget', $name)
            ->first();
        if ($widget) {
            $widget->delete();
            return;
        }
        $widgetEnum = WidgetEnum::tryFrom($name);
        if (!$widgetEnum) {
            return;
        }
        $count = count(UserWidget::where('user_id', $user->id)->get());
        UserWidget::create([
            'user_id' => $user->id,
            'widget' => $name,
            'size' => $widgetEnum->getSize(),
            'priority' => $count
        ]);
    }
}
