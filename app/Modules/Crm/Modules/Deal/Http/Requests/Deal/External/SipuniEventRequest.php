<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal\External;

use App\Enums\Sipuni\SipuniEventEnum;
use App\Enums\Sipuni\SipuniHangUpStatusEnum;
use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealProductPurpose;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\Board;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CurrentUser;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\DealUser;
use App\Modules\Crm\Modules\Deal\Dto\SipuniEventDto;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Class CreateDealRequest
 *
 * @property-read int     $event
 * @property-read string  $call_id
 * @property-read string  $src_num
 * @property-read int     $src_type
 * @property-read ?string $dst_num
 * @property-read ?int    $dst_type
 * @property-read string  $timestamp
 * @property-read string  $short_src_num
 * @property-read string  $short_dst_num
 * @property-read string  $user_id
 * @property-read ?string $transfer_from
 * @property-read ?string $last_called
 * @property-read string  $treeName
 * @property-read string  $treeNumber
 * @property-read ?string $status
 * @property-read ?string $call_start_timestamp
 * @property-read ?string $call_answer_timestamp
 * @property-read ?string $call_record_link
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class SipuniEventRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'event' => ['required', 'int'],
            'call_id' => ['required', 'string'],
            'src_num' => ['required', 'string'],
            'src_type' => ['required', 'int'],
            'dst_num' => ['nullable', 'string'],
            'dst_type' => ['nullable', 'int'],
            'timestamp' => ['required', 'string'],
            'short_src_num' => ['required', 'string'],
            'short_dst_num' => ['required', 'string'],
            'user_id' => ['required', 'string'],
            'transfer_from' => ['nullable', 'string'],
            'last_called' => ['nullable', 'string'],
            'treeName' => ['required', 'string'],
            'treeNumber' => ['required', 'string'],
            'status' => ['nullable', 'string'],
            'call_start_timestamp' => ['nullable', 'string'],
            'call_answer_timestamp' => ['nullable', 'string'],
            'call_record_link' => ['nullable', 'string'],
        ];
    }

    public function toDto(): SipuniEventDto
    {
        $dto = new SipuniEventDto();
        $dto->event = SipuniEventEnum::from($this->event);
        $dto->callId = $this->call_id;
        $dto->srcNum = $this->src_num;
        $dto->srcType = $this->src_type;
        $dto->dstNum = $this->dst_num ?? null;
        $dto->dstType = $this->dst_type ?? null;
        $dto->timestamp = Carbon::createFromTimestamp($this->timestamp);
        $dto->shortSrcNum = $this->short_src_num;
        $dto->shortDstNum = $this->short_dst_num;
        $dto->userId = $this->user_id;
        $dto->transferFrom = $this->transfer_from ?? null;
        $dto->lastCalled = $this->last_called ?? null;
        $dto->treeName = $this->treeName;
        $dto->treeNumber = $this->treeNumber;

        if ($dto->event === SipuniEventEnum::HANG_UP) {
            $dto->status = SipuniHangUpStatusEnum::from($this->status);
            $dto->callStartTimestamp = Carbon::createFromTimestamp($this->call_start_timestamp);
            $dto->callAnswerTimestamp = !empty($this->call_answer_timestamp) ? Carbon::createFromTimestamp($this->call_answer_timestamp) : null;
            $dto->callRecordLink = $this->call_record_link ?? null;
        }

        return $dto;
    }
}
