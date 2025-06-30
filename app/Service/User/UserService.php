<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Enums\WidgetEnum;
use App\Helper\FormatterHelper;
use App\Helper\Helper;
use App\Http\Dto\User\AttachToDepartmentDto;
use App\Models\User;
use App\Models\User\UserMailSetting;
use App\Models\User\UserWidget;
use App\Service\User\DTO\CreateUser;
use App\Service\User\DTO\UpdateUser;
use Exception;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Class UserService
 *
 * @package App\Service\User
 */
class UserService
{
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
            'phone' => $data->phone,
            'email' => $data->email,
            'timezone' => $data->timezone,
            'department_id' => $data->departmentId,
            'position_id' => $data->positionId,
            'is_seniority' => $data->isSeniority,
            'has_salary' => $data->hasSalary,
            'date_employment' => $data->dateEmployment,
            'date_dismissal' => $data->dateDismissal,
            'curator_id' => $data->curatorId,
            'sipuni_channels' => $data->sipuniChannels,
            'sipuni_name' => $data->sipuniName,
            'sipuni_short_number' => $data->sipuniShortNumber,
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
            if (!empty($data->mailSetting->password ?? null)) {
                $mailSetting->password = $data->mailSetting->password ?? null;
            }
            $mailSetting->save();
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
        $user->save();

        $user->roles()->sync($data->roles);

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
