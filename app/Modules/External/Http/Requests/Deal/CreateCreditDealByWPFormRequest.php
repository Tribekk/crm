<?php

namespace App\Modules\External\Http\Requests\Deal;

use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDto;
use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmState;
use App\Modules\Crm\Modules\Company\Repository\Dto\CompanyDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\Board;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CurrentUser;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\DealUser;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\State;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Class CreateDealRequest
 *
 * @property-read string $legalForm
 * @property-read string $inn
 * @property-read string $phone
 * @property-read string $period
 * @property-read string $revenue
 * @property-read string $email
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateCreditDealByWPFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string'],
            'legalForm' => ['required', 'string'],
            'inn' => ['required', 'string', 'regex:/^([\d]{10})$|^([\d]{12})$/i'],
            'period' => ['required', 'string'],
            'revenue' => ['required', 'string'],
            'email' => ['nullable', 'string'],
        ];
    }

    public function toDto(): SaveDealDto
    {
        $dto = new SaveDealDto();
        $dto->title = 'Заполнена форма на сайте fkcbg.ru. Кредит для бизнеса';
        $dto->clientType = DealClientType::NEW_CLIENT->value;
        $dto->productType = DealProductType::CREDIT->value;
        $dto->sourceType = DealSourceType::ENTRY->value;
        $dto->state = new State();
        $dto->state->id = (CrmState::where('name', 'NEW')->first())->id;
        $dto->board = new Board();
        $dto->board->id = CrmBoard::getDefault()->id;
        $dto->company = new CompanyDto();
        $dto->company->inn = $this->inn;
        $dto->company->entity = new EntityDto();
        $dto->company->entity->inn = $this->inn;
        $dto->currentUser = new CurrentUser();
        $dto->currentUser->id = Auth::user()->id;
        $dto->responsibleUser = new DealUser();
        $dto->responsibleUser->id = Auth::user()->id;
        $dto->manager = new DealUser();
        $dto->manager->id = Auth::user()->id;

        $dto->contacts = new Collection();
        $contact = new ContactDto();
        $contact->phone = Helper::preparePhone($this->phone ?? null);
        $contact->email = $this->email ?? null;
        $dto->contacts->push($contact);

        return $dto;
    }

    public function toComment(): string
    {
        return "Организационно-правовая форма: {$this->legalForm}\n
            ИНН организации: {$this->inn}\n
            Период деятельности компании: {$this->period}\n
            Выручка организации за 6 мес.:  {$this->revenue}\n
            Тeлефoн:  {$this->phone}\n
            Email:  {$this->email}";
    }
}
