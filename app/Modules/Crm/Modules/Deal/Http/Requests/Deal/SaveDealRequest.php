<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Enums\UserTypeEnum;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Modules\Crm\Enums\DealAgentPaymentStatus;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealCommissionPaymentStatus;
use App\Modules\Crm\Enums\DealIssuedChannel;
use App\Modules\Crm\Enums\DealProductPurpose;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealProfileType;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CommissionDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CurrentUser;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use BackedEnum;
use ClassTransformer\Hydrator;
use Closure;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class SaveDealRequest
 *
 * @property-read CrmDeal $deal
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class SaveDealRequest extends FormRequest
{
    public function rules(): array
    {
        /** @var CrmBoard $board */
        $board = null;
        $boardId = $this->post('board')['id'] ?? null;
        $allowedStates = [];

        if ($boardId) {
            $board = CrmBoard::query()->find($boardId);
        }

        if ($board) {
            $allowedStates = collect($board->type->getStates())->map(function (BackedEnum $state) {
                return $state->value;
            });
        }

        return [
            'title' => ['required', 'string'],
            'plannedDate' => ['nullable', 'string'],
            'preliminaryBudget' => ['nullable', 'numeric'],
            'execSum' => ['nullable', 'numeric'],
            'creditSum' => ['nullable', 'numeric'],
            'budgetCompany' => ['nullable', 'numeric'],
            'clientType' => ['nullable', 'string', Rule::in(DealClientType::plain())],
            'productType' => ['nullable', 'string', Rule::in(DealProductType::plain())],
            'productPurpose' => ['nullable', 'string', Rule::in(DealProductPurpose::plain())],
            'sourceType' => ['nullable', 'string', Rule::in(DealSourceType::plain())],
            'sourceChannel' => ['nullable', 'string', Rule::in(DealSourceChannel::plain())],
            'refusalReason' => ['nullable', 'string'],
            'state' => ['required', 'string', Rule::in($allowedStates)],
            'board.id' => ['required', 'string', function (string $attribute, string $boardId, Closure $fail) use ($board) {
                if (!$board) {
                    $fail(__('Воронка не найдена'));
                }
            }],
            'responsibleUser.id' => ['required', 'string', Rule::exists('users', 'id')->where(function (Builder $query) {
                return $query->where('users.type', UserTypeEnum::TYPE_EMPLOYEE);
            })],
            'manager.id' => ['nullable', 'string', Rule::exists('users', 'id')->where(function (Builder $query) {
                return $query->where('users.type', UserTypeEnum::TYPE_EMPLOYEE);
            })],
            'department.id' => ['nullable', 'string', 'exists:departments,id'],
            'hasBeenInAnalytics' => ['boolean'],
            'issuedChannel' => ['nullable', 'string', Rule::in(DealIssuedChannel::plain())],
            'profileType' => ['nullable', 'string', Rule::in(DealProfileType::plain())],
            'warrantyEndDate' => ['nullable', 'string'],
            'purchaseNumber' => ['nullable', 'string'],
            'purchaseLink' => ['nullable', 'string'],
            'purchaseContractNumber' => ['nullable', 'string'],
            'beneficiary' => ['required', 'array'],
            'beneficiary.fullName' => ['nullable', 'string'],
            'beneficiary.inn' => ['nullable', 'string'],
            'beneficiary.kpp' => ['nullable', 'string'],
            'beneficiary.ogrn' => ['nullable', 'string'],
            'procurementObject' => ['nullable', 'string'],
            'commission' => ['required', 'array'],
            'commission.rate' => ['nullable', 'numeric'],
            'commission.commission' => ['nullable', 'numeric'],
            'commission.commissionPaymentStatus' => ['nullable', 'string', Rule::in(DealCommissionPaymentStatus::plain())],
            'commission.budgetCompany' => ['nullable', 'numeric'],
            'commission.budget' => ['nullable', 'numeric'],
            'commission.budgetPaidFor' => ['nullable', 'string'],
            'company.entity.inn' => ['nullable', 'string', new InnRule()],
            'company.entity.ogrn' => ['nullable', 'string', new OgrnRule()],
            'company.entity.fullName' => ['nullable', 'string'],
            'company.entity.contactPhone' => ['nullable', 'string'],
            'company.entity.contactEmail' => ['nullable', 'string', 'email'],
            'company.entity.contactSite' => ['nullable', 'string'],
            'company.entity.bank_bik' => ['nullable', 'string'],
            'company.entity.bank_account_number' => ['nullable', 'string'],
            'company.entity.bank_name' => ['nullable', 'string'],
            'company.entity.bank_correspondent_account' => ['nullable', 'string'],
            'company.entity.director.first_name' => ['nullable', 'string'],
            'company.entity.director.last_name' => ['nullable', 'string'],
            'company.entity.director.middle_name' => ['nullable', 'string'],
            'company.entity.director.position' => ['nullable', 'string'],
            'company.entity.director.power_document' => ['nullable', 'string'],
            'company.entity.contacts.*.id' => ['nullable', 'string'],
            'company.entity.contacts.*.fio' => ['nullable', 'string'],
            'company.entity.contacts.*.phones.*.value' => ['nullable', 'string'],
            'company.entity.contacts.*.emails.*.value' => ['nullable', 'string', 'email'],
            'company.entity.contacts.*.position' => ['nullable', 'string'],
            'company.entity.founders.*.lastName' => ['nullable', 'string'],
            'company.entity.founders.*.firstName' => ['nullable', 'string'],
            'company.entity.founders.*.middleName' => ['nullable', 'string'],
            'company.entity.founders.*.inn' => ['nullable', 'string'],
            'company.entity.founders.*.share' => ['nullable', 'numeric'],
            'company.entity.founders.*.documentSeries' => ['nullable', 'string'],
            'company.entity.founders.*.documentNumber' => ['nullable', 'string'],
            'company.entity.founders.*.documentCode' => ['nullable', 'string'],
            'company.entity.founders.*.documentIssued' => ['nullable', 'string'],
            'company.entity.founders.*.documentDate' => ['nullable', 'string'],
            'company.entity.founders.*.removable' => ['nullable', 'boolean'],
            'agents' => ['nullable', 'array'],
            'agents.*.id' => ['nullable', 'string'],
            'agents.*.agent_id' => ['nullable', 'string'],
            'agents.*.commission' => ['nullable', 'numeric'],
            'agents.*.payment_status' => ['nullable', 'string', Rule::in(DealAgentPaymentStatus::plain())],
            'agents.*.removable' => ['nullable', 'boolean'],
            'organizationId' => ['nullable', 'string'],
        ];
    }

    public function toSaveDealDto(): SaveDealDto
    {
        $dto = (new Hydrator())->create(SaveDealDto::class, $this->all());
        $dto->commission = $this->getCommissionDto();
        $currentUser = new CurrentUser();
        $currentUser->id = $this->user()->id;
        $dto->currentUser = $currentUser;
        return $dto;
    }

    private function getCommissionDto(): CommissionDto
    {
        $dto = new CommissionDto();
        $dto->rate = $this->commission['rate'];
        $dto->commission = $this->commission['commission'];
        $dto->commissionPaymentStatus = $this->commission['commissionPaymentStatus'];
        if ($this->user()->hasPermissionTo('deal.commission.budget.write')) {
            $dto->budget = $this->commission['budget'];
            $dto->commissionPaymentStatus = $this->commission['commissionPaymentStatus'];
            $dto->budgetPaidFor = $this->commission['budgetPaidFor'];
        } else {
            $dto->budget = $this->deal->commission->budget ?? null;
            $dto->commissionPaymentStatus = $this->deal->commission->commissionPaymentStatus ?? null;
            $dto->budgetPaidFor = $this->deal->commission->budget_paid_for ?? null;
        }
        return $dto;
    }
}
