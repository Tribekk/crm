<?php

declare(strict_types=1);

namespace App\Service\Bid\BidStatus;

use App\ActivityEvents\BidEvent;
use App\Enums\BidStatusEnum;
use App\Enums\DocumentTagEnum;
use App\Helpers\FileHelper;
use App\Http\ApiResponse;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Service\Act\ActService;
use App\Service\Bid\Documents\BidDocumentService;
use Carbon\Carbon;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\FileBag;

/**
 * Class BidStatusService
 *
 * @package App\Service\Bid\BidStatus
 */
class BidStatusService
{
    /**
     * Направлена
     *
     * @param Bid $bid
     *
     * @return int
     */
    public function passedToBank(Bid $bid): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PASSED_TO_BANK);
        $bid->status = BidStatusEnum::PASSED_TO_BANK;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }

    /**
     * Рассмотрение
     *
     * @param Bid  $bid
     * @param User $manager
     *
     * @return int
     */
    public function review(Bid $bid, User $manager): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::REVIEW);
        $bid->status = BidStatusEnum::REVIEW;
        $bid->manager_id = $manager->id;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }

    /**
     * Подготовка условий
     *
     * @param Bid $bid
     *
     * @return int
     */
    public function proposalPreparation(Bid $bid): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PROPOSAL_PREPARATION);
        $bid->status = BidStatusEnum::PROPOSAL_PREPARATION;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }

    /**
     * Одобрено
     *
     * @param Bid $bid
     *
     * @return int
     */
    public function proposalSent(Bid $bid): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PROPOSAL_SENT);
        $bid->status = BidStatusEnum::PROPOSAL_SENT;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }

    /**
     * Принята
     *
     * @param Bid $bid
     *
     * @return int
     */
    public function proposalAccepted(Bid $bid): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::PROPOSAL_ACCEPTED);
        $bid->status = BidStatusEnum::PROPOSAL_ACCEPTED;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }

    /**
     * Выдана
     *
     * @param Bid $bid
     *
     * @return int
     */
    public function released(Bid $bid): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::RELEASED);
        $bid->status = BidStatusEnum::RELEASED;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        $bid->extended->release_date = Carbon::now();
        $bid->extended->save();
        (new ActService())->generateByAgent($bid->user->agent);
        return $bid->status;
    }

    /**
     * Доработка
     *
     * @param Bid    $bid
     * @param string $comment
     *
     * @return int
     */
    public function returnToRework(Bid $bid, string $comment): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::RETURNED_TO_REWORK);
        $bid->status = BidStatusEnum::RETURNED_TO_REWORK;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        $bid->extended->bank_comment = $comment;
        $bid->extended->save();
        return $bid->status;
    }

    /**
     * Предложен проект
     *
     * @param Bid     $bid
     * @param string  $name
     * @param FileBag $files
     *
     * @return int
     * @throws ClassNotFoundException
     */
    public function matching(Bid $bid, string $name, FileBag $files): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::MATCHING);
        $bid->status = BidStatusEnum::MATCHING;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));

        $document = (new BidDocumentService($bid))->getByName($name);
        BidDocumentService::uploadFiles($document, $files);

        return $bid->status;
    }

    /**
     * Отказ банка
     *
     * @param Bid    $bid
     * @param string $reason
     *
     * @return int
     */
    public function decline(Bid $bid, string $reason): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::BANK_DECLINED);
        $bid->status = BidStatusEnum::BANK_DECLINED;
        $bid->reasons_refusal = $reason;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }

    /**
     * Отказ клиента
     *
     * @param Bid    $bid
     * @param string $reason
     *
     * @return int
     */
    public function clientDecline(Bid $bid, string $reason): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::CLIENT_DECLINED);
        $bid->status = BidStatusEnum::CLIENT_DECLINED;
        $bid->reasons_refusal = $reason;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }

    /**
     * Удалить заявку
     *
     * @param Bid $bid
     *
     * @return int
     */
    public function removed(Bid $bid): int
    {
        BidEvent::changeStatus($bid, BidStatusEnum::REMOVED);
        $bid->status = BidStatusEnum::REMOVED;
        $bid->save();
        $bid->notify(new ChangeBidStatusNotification($bid));
        return $bid->status;
    }
}
