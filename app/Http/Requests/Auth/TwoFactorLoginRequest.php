<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Service\Auth\TwoFactor\OtpCode\Contracts\TwoFactorAuthenticationProvider;

class TwoFactorLoginRequest extends FormRequest
{
    /**
     * The user attempting the two factor challenge.
     *
     * @var mixed
     */
    protected $challengedUser;
    
    /**
     * Indicates if the user wished to be remembered after login.
     *
     * @var bool
     */
    protected $remember;
    
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
    
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => 'required|string|email',
            'code' => 'nullable|string',
            'recovery_code' => 'nullable|string',
        ];
    }
    
    /**
     * Determine if the request has a valid two factor code.
     *
     * @return bool
     */
    public function hasValidCode()
    {
        return $this->code && tap(
                app(TwoFactorAuthenticationProvider::class)->verify(
                    decrypt($this->challengedUser()->two_factor_secret), $this->code
                ), function ($result) {
                if ($result) {
                    $this->session()->forget('login.id');
                }
            }
            );
    }
    
    /**
     * Get the valid recovery code if one exists on the request.
     *
     * @return string|null
     */
    public function validRecoveryCode()
    {
        if (!$this->recovery_code) {
            return;
        }
        
        return tap(
            collect($this->challengedUser()->recoveryCodes())->first(function ($code) {
                return hash_equals($code, $this->recovery_code) ? $code : null;
            }), function ($code) {
            if ($code) {
                $this->session()->forget('login.id');
            }
        }
        );
    }
    
    /**
     * Determine if there is a challenged user in the current session.
     *
     * @return bool
     */
    public function hasChallengedUser()
    {
        if ($this->challengedUser) {
            return true;
        }
        
        $model = app(StatefulGuard::class)->getProvider()->getModel();
        
        return $this->session()->has('login.id') &&
            $model::find($this->session()->get('login.id'));
    }
    
    /**
     * Get the user that is attempting the two factor challenge.
     *
     * @return mixed
     */
    public function challengedUser()
    {
        return $this->challengedUser = User::where('email', '=', $this->email)->first();
    }
}
