<?php

namespace Modules\AmoCrmSync;

use App\Crm\Models\CrmComment;
use App\Crm\Models\CrmDeal;
use App\Source\AmoCrm\AmoCrmSource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Helper\AmoCrmSyncHelper;

/**
 * Class LeadSyncService
 *
 * @package Modules\AmoCrmSync
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class LeadCommentSyncService
{
    private AmoCrmSource $source;
    private CrmDeal|null $deal;

    public function __construct(private readonly int $leadId)
    {
        $this->deal = CrmDeal::where('amo_crm_id', $leadId)->first();
        $this->source = new AmoCrmSource();
    }

    /**
     * @return void
     */
    public function start(): void
    {
        if (empty($this->deal)) {
            return;
        }
        Log::channel('lead-sync')->info('Запрос примечаний для лида ' . $this->leadId);
        $this->fromLead();
        $this->fromNote();
    }

    /**
     * @return void
     */
    private function fromLead(): void
    {
        $response = $this->source->getLeadById($this->leadId);
        $comments = AmoCrmSyncHelper::getFieldValues($response, 'Примечание');
        if ($comments->isEmpty()) {
            return;
        }
        foreach ($comments as $comment) {
            $value = collect($comment->values ?? [])->first();
            if (empty($value->value ?? null)) {
                continue;
            }
            $comment = $this->deal->comments()->where('user_id', $this->deal->responsible_user_id)
                ->where('message', $value->value)
                ->first();
            if ($comment) {
                continue;
            }
            CrmComment::create([
                'user_id' => $this->deal->responsible_user_id,
                'created_by' => $this->deal->responsible_user_id,
                'updated_by' => $this->deal->responsible_user_id,
                'message' => $value->value,
                'commentable_type' => CrmDeal::class,
                'commentable_id' => $this->deal->id,
            ]);
        }
    }

    /**
     * @return void
     */
    private function fromNote(): void
    {
        $comments = $this->source->getNotes('leads', $this->deal->amo_crm_id, 'common');
        foreach ($comments as $item) {
            $updatedAt = $item->updated_at ? Carbon::parse($item->updated_at) : Carbon::now();
            $createdAt = $item->created_at ? Carbon::parse($item->created_at) : Carbon::now();
            $responsibleUser = AmoCrmSyncHelper::getOrCreateUser($item->responsible_user_id);
            $creatorUser = AmoCrmSyncHelper::getOrCreateUser($item->created_by);
            $updaterUser = AmoCrmSyncHelper::getOrCreateUser($item->updated_by);

            if (empty($item->params->text ?? null)) {
                continue;
            }

            /** @var CrmComment $comment */
            $comment = CrmComment::where('amo_crm_id', $item->id)->first();

            if (!$comment) {
                $comment = new CrmComment();
                $comment->amo_crm_id = $item->id;
            } elseif ($comment->amo_crm_updated_at && $updatedAt->equalTo($comment->amo_crm_updated_at)) {
                continue;
            }

            $comment->created_at = $createdAt;
            $comment->updated_at = $updatedAt;
            $comment->amo_crm_updated_at = $updatedAt;
            $comment->user_id = $responsibleUser->id ?? $this->deal->responsible_user_id;
            $comment->created_by = $creatorUser->id ?? $this->deal->responsible_user_id;
            $comment->updated_by = $updaterUser->id ?? $this->deal->responsible_user_id;
            $comment->message = $item->params->text;
            $comment->commentable_type = CrmDeal::class;
            $comment->commentable_id = $this->deal->id;
            $comment->save();
        }
    }
}
