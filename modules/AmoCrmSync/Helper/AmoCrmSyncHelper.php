<?php

namespace Modules\AmoCrmSync\Helper;

use App\Helper\FormatterHelper;
use App\Models\User;
use App\Source\AmoCrm\AmoCrmSource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class AmoCrmSyncHelper
{
    /**
     * @param        $item
     * @param string $fieldName
     *
     * @return string|null
     */
    public static function getFieldValue($item, string $fieldName): ?string
    {
        $field = collect($item->custom_fields_values)->first(fn($field) => $field->field_name === $fieldName);
        $value = collect($field->values ?? [])->first();
        return $value->value ?? null;
    }

    /**
     * @param        $item
     * @param string $fieldType
     *
     * @return string|null
     */
    public static function getFieldValueByType($item, string $fieldType): ?string
    {
        $field = collect($item->custom_fields_values)->first(fn($field) => $field->field_type === $fieldType);
        $value = collect($field->values ?? [])->first();
        return $value->value ?? null;
    }

    /**
     * @param        $item
     * @param string $fieldName
     *
     * @return Collection
     */
    public static function getFieldValues($item, string $fieldName): Collection
    {
        return collect($item->custom_fields_values ?? [])->filter(fn($field) => $field->field_name === $fieldName);
    }

    /**
     * @param int $amoCrmId
     *
     * @return User|null
     */
    public static function getOrCreateUser(int $amoCrmId): ?User
    {
        if (empty($amoCrmId)) {
            return null;
        }
        $user = User::where('amo_crm_id', $amoCrmId)->first();
        if ($user) {
            return $user;
        }

        $response = (new AmoCrmSource())->getUser($amoCrmId);
        if (!$response || !($response->name ?? null)) {
            return null;
        }

        $name = FormatterHelper::getFioClient($response->name);
        $user = User::where('last_name', $name['lastName'])->where('first_name', $name['firstName'])->first();
        if ($user) {
            $user->amo_crm_id = $amoCrmId;
            $user->save();
            return $user;
        }

        $user = User::where('email', $response->email)->first();
        if ($user) {
            $user->amo_crm_id = $amoCrmId;
            $user->save();
            return $user;
        }

        $user = new User();
        $user->fio = $response->name;
        $user->last_name = $name['lastName'];
        $user->first_name = $name['firstName'];
        $user->email = $response->email;
        $user->password = Hash::make('pHl?k9U1!f4A');
        $user->amo_crm_id = $amoCrmId;
        $user->is_blocked = true;
        $user->save();

        return $user;
    }
}
