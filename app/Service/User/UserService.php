<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Models\User;
use App\Helpers\Helper;
use App\Enums\BidStatusEnum;
use App\Service\User\DTO\UpdateUser;
use App\Service\User\DTO\CreateUser;
use Illuminate\Support\Facades\Hash;
use App\Http\Dto\User\AttachToDepartmentDto;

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
     * @param \App\Models\User $user
     */
    public function toggleBlock(User $user): void
    {
        $user->is_blocked = !$user->is_blocked;
        $user->save();
    }

    /**
     * Удалить пользователя
     *
     * @param \App\Models\User $user
     *
     * @throws \Exception
     */
    public function delete(User $user): void
    {
        $user->delete();
    }

    /**
     * Обновить информацию о пользователе
     *
     * @param \App\Models\User                 $user
     * @param \App\Service\User\DTO\UpdateUser $data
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
        ];
        if (!empty($data->password)) {
            $newUserData['password'] = Hash::make($data->password);
        }
        $user->update($newUserData);

        return $user;
    }

    /**
     * @param \App\Service\User\DTO\CreateUser $data
     *
     * @return \App\Models\User
     */
    public function create(CreateUser $data): User
    {
        $user = new User();
        $fio = Helper::getFioClient($user->fio ?? '');
        $user->last_name = $fio['lastName'] ?? null;
        $user->first_name = $fio['firstName'] ?? null;
        $user->middle_name = $fio['middleName'] ?? null;
        $user->fio = Helper::uniteFio($fio['firstName'] ?? null, $fio['lastName'] ?? null, $fio['middleName'] ?? null);
        $user->phone = $data->phone!== null ? preg_replace("/[^0-9]/", '', $data->phone) : null;
        $user->email = strtolower($data->email);
        $user->password = Hash::make($data->password);
        $user->type = $data->type;
        $user->utm = $data->utm;
        $user->referrer = $data->referrer;
        $user->invited_by_hash = $data->ref;
        //$user->phone_verify_at = $data->phone_verify_at ?? null;
        $user->phone_verify_at = null;

        $user->user_for_sign = $data->user_for_sign;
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

        return $user;
    }

    public function attachToDepartment(User $user, AttachToDepartmentDto $dto): void
    {
        $user->department_id = $dto->department_id;
        $user->save();
    }
}
