<?php

namespace App\Modules\External\Service;

use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDto;
use App\Models\Contact;
use App\Models\Entity\Entity;
use App\Models\User;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity;
use App\Modules\Crm\Models\CrmState;
use App\Modules\Crm\Modules\Company\Repository\Dto\CompanyDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\Board;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CurrentUser;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\DealUser;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\State;
use App\Modules\Crm\Modules\Deal\Service\DealService;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

readonly class ExternalDealService
{
    public function __construct(private DealService $service)
    {
    }

    /**
     * @param SaveDealDto $dto
     * @param string|null $comment
     *
     * @return string
     * @throws Exception
     */
    public function createByWPForm(SaveDealDto $dto, string|null $comment): string
    {
        if (!empty($dto->contacts) && $company = $this->getCompany($dto->contacts[0]->phone, $dto->contacts[0]->email ?? null)) {
            $dto->contacts = new Collection();
            $dto->company = $company;
        }
        $deal = $this->service->create($dto);
        $deal->comments()->create(['message' => $comment, 'user_id' => $dto->currentUser->id]);
        return $deal->id;
    }

    /**
     * @param string $phone
     *
     * @return string
     * @throws Exception
     */
    public function createByIncomingCall(string $phone): string
    {
        $user = User::getDefaultUser();
        $dto = new SaveDealDto();
        $dto->title = "Входящий звонок {$phone}";
        $dto->clientType = DealClientType::NEW_CLIENT->value;
        $dto->sourceType = DealSourceType::ENTRY->value;
        $dto->state = new State();
        $dto->state->id = (CrmState::where('name', 'NEW_BID')->first())->id;
        $dto->board = new Board();
        $dto->board->id = CrmBoard::getDefault()->id;
        $dto->currentUser = new CurrentUser();
        $dto->currentUser->id = $user->id;
        $dto->responsibleUser = new DealUser();
        $dto->responsibleUser->id = $user->id;
        $dto->manager = new DealUser();
        $dto->manager->id = $user->id;


        if ($company = $this->getCompany($phone)) {
            $dto->company = $company;
        } else {
            $dto->contacts = new Collection();
            $contact = new ContactDto();
            $contact->phone = Helper::preparePhone($phone);
            $dto->contacts->push($contact);
        }

        $deal = $this->service->create($dto);
        $deal->comments()->create(['message' => "Клиент позвонил сам: {$phone}", 'user_id' => $dto->currentUser->id]);
        return $deal->id;
    }

    /**
     * @param string      $phone
     * @param string|null $email
     *
     * @return CompanyDto|null
     */
    private function getCompany(string $phone, ?string $email = null): CompanyDto|null
    {
        /** @var Contact|null $contact */
        $contact = Contact::where('phone', Helper::preparePhone($phone))->where('contactable_type', CrmEntity::class)->first();
        if ($contact && $company = CrmCompany::where('entity_id', $contact->contactable_id)->first()) {
            return $this->companyToCompanyDto($company);
        }
        if ($email) {
            /** @var Contact|null $contact */
            $contact = Contact::where('email', $email)->where('contactable_type', CrmEntity::class)->first();
            if ($contact && $company = CrmCompany::where('entity_id', $contact->contactable_id)->first()) {
                return $this->companyToCompanyDto($company);
            }
        }
        return null;
    }

    /**
     * @param CrmCompany $company
     *
     * @return CompanyDto
     */
    private function companyToCompanyDto(CrmCompany $company): CompanyDto
    {
        $user = Auth::user();
        $dto = new CompanyDto();
        $dto->inn = $company->inn;
        $dto->ogrn = $company->ogrn;
        $dto->responsible_user_id = $company->responsible_user_id;
        $dto->user_id = $user ? $user->id : (User::getDefaultUser())->id;
        $dto->entity = new EntityDto();
        return $dto;
    }
}
