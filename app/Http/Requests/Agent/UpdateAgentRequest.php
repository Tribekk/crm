<?php

declare(strict_types=1);

namespace App\Http\Requests\Agent;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateAgentRequest
 *
 * @property-read int $id
 * @property-read string $inn
 * @property-read string $kpp
 * @property-read string $shortName
 * @property-read string $fullName
 * @property-read string $address
 * @property-read string $bankBik
 * @property-read string $bankName
 * @property-read string $bankAccountNumber
 * @property-read string $taxationSystem
 * @package App\Http\Requests\Agent
 */
class UpdateAgentRequest extends FormRequest
{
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
            'id' => 'required|int|exists:agent_users,id',
            'inn' => ['sometimes','string','regex:/^([\d]{10})$|^([\d]{12})$/i','max:12'],
            'kpp' => 'sometimes|nullable|string|max:30',
            'shortName' => 'sometimes|nullable|string|max:300',
            'fullName' => 'sometimes|nullable|string|max:500',
            'address' => 'sometimes|nullable|string|max:500',
            'bankBik' => 'sometimes|nullable|string|max:20',
            'bankName' => 'sometimes|nullable|string|max:200',
            'accountNumber' => 'sometimes|nullable|string|max:50',
            'bankAccountNumber' => 'sometimes|nullable|string|max:20',
            'taxationSystem' => 'sometimes|nullable|string|max:50',
            'firstName' => 'sometimes|nullable|string|max:50',
            'lastName' => 'sometimes|nullable|string|max:50',
            'middleName' => 'sometimes|nullable|string|max:50',
        ];
    }
}
