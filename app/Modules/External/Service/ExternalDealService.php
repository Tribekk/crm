<?php

namespace App\Modules\External\Service;

use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Models\User;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmState;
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

        $dto->contacts = new Collection();
        $contact = new ContactDto();
        $contact->phone = Helper::preparePhone($phone);
        $dto->contacts->push($contact);

        $deal = $this->service->create($dto);
        $deal->comments()->create(['message' => "Клиент позвонил сам: {$phone}", 'user_id' => $dto->currentUser->id]);
        return $deal->id;
    }
}
