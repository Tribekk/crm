<?php

namespace App\Http\Requests\Bid;

use App\Http\Requests\Bid\FieldList\BidStore\FieldListFactory;
use App\Http\Rules\InnNotLoadedRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Class BidStoreRequest
 *
 * @property-read int   $contractType
 * @property-read array $customers
 * @property-read array $customer
 * @property-read int   $bgType
 *
 *
 * @package App\Http\Requests\Bid
 */
class BidStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * @return array
     */
    public function rulesList(): array
    {
        return [
            'avans' => ['required'],
            'contractType' => ['required', 'int', Rule::in(config('catalogs.contract_types'))],
            'entity.inn' => ['required', 'numeric', 'regex:/^([\d]{10})$|^([\d]{12})$/i'],
            'bgType' => ['required', 'int', Rule::in(array_keys(config('catalogs.bg_types')))],

            'execSum' => ['required', 'numeric'],
            'dateFinish' => ['required', 'date', 'after_or_equal:today'],
            'leasingObject' => ['required', 'string'],
            'leasingPurpose' => ['required', 'string'],

            'customers.*.inn' => ['required', 'numeric', 'regex:/^([\d]{10})$|^([\d]{12})$/i'],
            'customers.*.execSum' => ['required', 'numeric'],
            'customers.*.dateFinish' => ['required', 'date', 'after_or_equal:today'],

            'customer.inn' => ['required', 'numeric', 'regex:/^([\d]{10})$|^([\d]{12})$/i'],
            'customer.startPrice' => ['required', 'numeric'],
            'customer.execSum' => ['required', 'numeric'],

            'biddingLaw' => ['required', 'string', Rule::in(config('catalogs.bidding_laws'))],
            'purchase' => ['required', 'string'],
            'lots' => ['nullable'],
            'object' => ['nullable', 'string'],
        ];
    }

    /**
     * @return \Illuminate\Validation\Validator
     */
    public function validator(): \Illuminate\Validation\Validator
    {
        $fieldList = FieldListFactory::getInstance($this);
        $rules = [];

        foreach ($fieldList->get() as $fieldName) {
            $rules[$fieldName] = $this->getRule($fieldName);
        }

        return Validator::make($this->all(), $rules);
    }

    /**
     * @param string $field
     *
     * @return array
     */
    public function getRule(string $field): array
    {
        return $this->rulesList()[$field] ?? [];
    }

}
