<?php

namespace App\Modules\Crm\Modules\Bid\Service;

use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealBid;
use App\Modules\Crm\Models\CrmDealBidStatus;
use App\Modules\Crm\Modules\Bid\Events\BidCreated;
use App\Modules\Crm\Modules\Bid\Events\BidStatusCreated;
use App\Modules\Crm\Modules\Bid\Repository\DealBidRepository;
use App\Source\YoFin\Dto\CreateBidDto;
use App\Source\YoFin\YoFinSource;
use Exception;
use Illuminate\Support\Facades\Log;
use Opekunov\Centrifugo\Centrifugo;
use Throwable;

class DealBidService
{
    public function __construct(
        private readonly YoFinSource       $source,
        private readonly DealBidRepository $repository
    )
    {
    }

    /**
     * @param CrmDeal $deal
     * @param string  $purchase
     * @param float   $sum
     * @param string  $finishDate
     * @param int     $product
     * @param int     $type
     * @param User    $user
     *
     * @return CrmDealBid|null
     * @throws Exception
     */
    public function create(
        CrmDeal $deal,
        string  $purchase,
        float   $sum,
        string  $finishDate,
        int     $product,
        int     $type,
        User    $user
    ): ?CrmDealBid
    {
        $dto = new CreateBidDto();
        $dto->inn = $deal->company->inn;
        $dto->ogrn = $deal->company->ogrn;
        $dto->sum = $sum;
        $dto->dateFinish = $finishDate;
        $dto->purchase = $purchase;
        $dto->product = $product;
        $dto->type = $type;
        $dto->source = url('/api/crm/v1');
        $response = $this->source->createBid($dto);

        if (empty($response->data) || empty($response->data->bid->id ?? null)) {
            return null;
        }

        $bid = new CrmDealBid();
        $bid->crm_deal_id = $deal->id;
        $bid->bid_id = $response->data->bid->id;
        $bid->link = $response->data->bid->link;
        $bid->inn = $dto->inn;
        $bid->ogrn = $dto->ogrn;
        $bid->sum = $dto->sum;
        $bid->dateFinish = $dto->dateFinish;
        $bid->purchase = $dto->purchase;
        $bid->product = $dto->product;
        $bid->type = $dto->type;
        $bid->response = $response->data;
        $bid->stackEvent(new BidCreated(
            $bid,
            $user->id,
            $response->data->bid->id,
            $response->data->bid->link
        ));
        $bid->save();

        return $bid;
    }

    /**
     * @param int    $parentBidId
     * @param int    $bidId
     * @param string $bank
     * @param int    $status
     * @param User   $user
     *
     * @return CrmDealBidStatus|null
     */
    public function statusChange(
        int    $parentBidId,
        int    $bidId,
        string $bank,
        int    $status,
        User   $user
    ): CrmDealBidStatus|null
    {
        $bid = $this->repository->getById($parentBidId);
        if (!$bid) {
            return null;
        }

        $beforeStatus = CrmDealBidStatus::where('crm_bid_id', $bid->id)
            ->orderByDesc('created_at')
            ->first();

        $dealStatus = new CrmDealBidStatus();
        $dealStatus->crm_bid_id = $bid->id;
        $dealStatus->bid_id = $bidId;
        $dealStatus->bank_slug = $bank;
        $dealStatus->status = $status;
        $dealStatus->stackEvent(new BidStatusCreated(
            $bid,
            $user->id,
            $bid->bid_id,
            $bid->link,
            $bank,
            $beforeStatus->status ?? null,
            $status
        ));
        $dealStatus->save();

        try {
            $centrifugo = new Centrifugo();
            $centrifugo->publish("yobox:deal-{$bid->crm_deal_id}", ['action' => 'deal/loadBids']);
            $centrifugo->publish("yobox:deal-{$bid->crm_deal_id}", ['action' => 'deal/loadDealHistory']);
            Log::error("Отправлен ws: yobox:deal-{$bid->crm_deal_id}" . PHP_EOL);
        } catch (Throwable $exception) {
            Log::error("Ошибка отправки ws: yobox:deal-{$bid->crm_deal_id}" . PHP_EOL . $exception->getMessage(), [
                'exception' => $exception
            ]);
        }

        return $dealStatus;
    }
}
