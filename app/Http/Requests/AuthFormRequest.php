<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class CreateAgentRequest
 *
 * @property-read   string      $type
 * @property-read   string|null $position
 * @property-read   string|null $platform
 * @property-read   string|null $name
 * @property-read   string|null $last_name
 * @property-read   string|null $first_name
 * @property-read   string|null $middle_name
 * @property-read   string|null $birth_date
 * @property-read   string|null $contact_email
 * @property-read   string|null $contact_phone
 * @property-read   string|null $contact_site
 * @property-read   array       $entity
 * @property-read   array|null  $contacts
 * @property-read   array|null  $managers
 *
 * @package App\Http\Requests\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AuthFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string
     */
    public function getUserId(): string
    {
        /** @var User $user */
        $user = Auth::user();
        return $user->id;
    }
}
