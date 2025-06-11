<?php

namespace App\Modules\External\Http\Requests\Deal;

use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealProductPurpose;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmState;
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
 * @property-read string $productType
 * @property-read string $productPurpose
 * @property-read float  $sum
 * @property-read string $phone
 *
 * @property-read CrmDeal $deal
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateBgDealByWPFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'productType' => ['required', 'string'],
            'productPurpose' => ['required', 'string'],
            'sum' => ['required', 'string'],
            'phone' => ['required', 'string'],
        ];
    }

    public function toDto(): SaveDealDto
    {
        $dto = new SaveDealDto();
        $dto->title = 'Заполнена форма на сайте fkcbg.ru. Банковская гарантия';
        $dto->execSum = Helper::toFloat($this->sum ?? 0);
        $dto->clientType = DealClientType::NEW_CLIENT->value;
        $dto->productType = $this->getProductType();
        $dto->productPurpose = $this->getProductPurpose();
        $dto->sourceType = DealSourceType::ENTRY->value;
        $dto->state = new State();
        $dto->state->id = (CrmState::where('name', 'NEW')->first())->id;
        $dto->board = new Board();
        $dto->board->id = CrmBoard::getDefault()->id;
        $dto->currentUser = new CurrentUser();
        $dto->currentUser->id = Auth::user()->id;
        $dto->responsibleUser = new DealUser();
        $dto->responsibleUser->id = Auth::user()->id;
        $dto->manager = new DealUser();
        $dto->manager->id = Auth::user()->id;

        $dto->contacts = new Collection();
        $contact = new ContactDto();
        $contact->phone = Helper::preparePhone($this->phone ?? null);
        $dto->contacts->push($contact);
        return $dto;
    }

    public function toComment(): string
    {
        return "Тип контракта: {$this->productType}\n
            Тип гарантии: {$this->productPurpose}\n
            Cумма гaрaнтии: {$this->sum}\n
            Тeлeфoн: {$this->phone}";
    }

    private function getProductType(): string|null
    {
        if ($this->productType === '44-ФЗ') {
            return DealProductType::FZ_44->value;
        }
        if ($this->productType === '223-ФЗ') {
            return DealProductType::FZ_223->value;
        }
        if ($this->productType === '615-ППФ') {
            return DealProductType::FZ_615->value;
        }
        if ($this->productType === 'Коммерческий контракт') {
            return DealProductType::KBG->value;
        }
        return null;
    }

    private function getProductPurpose(): string|null
    {
        if ($this->productPurpose === 'Исполнение контракта') {
            return DealProductPurpose::EXECUTION->value;
        }
        if ($this->productPurpose === 'Обеспечение участия') {
            return DealProductPurpose::ENSURING->value;
        }
        if ($this->productPurpose === 'Гарантийные обязательства') {
            return DealProductPurpose::WARRANTY->value;
        }
        if ($this->productPurpose === 'Возврат аванса') {
            return DealProductPurpose::ADVANCE->value;
        }
        if ($this->productPurpose === 'Отсрочка платежа') {
            return DealProductPurpose::POSTPONEMENT->value;
        }
        return null;
    }
}
