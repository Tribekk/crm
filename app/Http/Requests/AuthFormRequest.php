<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class AuthFormRequest
 *
 * @package App\Http\Requests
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
