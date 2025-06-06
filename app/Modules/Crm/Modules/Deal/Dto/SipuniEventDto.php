<?php

namespace App\Modules\Crm\Modules\Deal\Dto;

use App\Enums\Sipuni\SipuniEventEnum;
use App\Enums\Sipuni\SipuniHangUpStatusEnum;
use App\Models\Base\Traits\ArrayableDTO;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class SipuniEventDto implements Arrayable
{
    use ArrayableDTO;

    /** @var SipuniEventEnum тип запроса */
    public SipuniEventEnum $event;

    /** @var string уникальный идентификатор вызова (сохраняется неизменным при переводе) */
    public string $callId;

    /** @var string адрес абонента инициализировавшего вызов */
    public string $srcNum;

    /** @var int тип адреса (1 - внешний, 2 - внутренний) */
    public int $srcType;

    /** @var string|null адрес назначения */
    public string|null $dstNum;

    /** @var int|null тип адреса назначения (1 - внешний, 2 - внутренний) */
    public int|null $dstType;

    /** @var Carbon время события (начала/завершения вызова, перевода, ответа) */
    public Carbon $timestamp;

    /** @var string внутренний номер инициатора звонка */
    public string $shortSrcNum;

    /** @var string внутренний номер назначения */
    public string $shortDstNum;

    /** @var string номер кабинета Sipuni с которым связан поступивший запрос */
    public string $userId;

    /** @var string|null
     * Номер сотрудника который осуществляет перевод во время звонка.
     * В случае пустого значения, вызов поступает только при переводе звонка сотрудником.
     */
    public string|null $transferFrom;

    /** @var string|null
     * Последний сотрудник на которого поступал звонок по схеме.
     * Если звонок был отправлен на несколько сотрудников одновременно, то придет несколько внутренних номеров сотрудников
     */
    public string|null $lastCalled;

    /** @var string название схемы на которую поступил звонок */
    public string $treeName;

    /** @var string номер схемы на которую поступил звонок */
    public string $treeNumber;

    /** @var SipuniHangUpStatusEnum|null Статус звонка */
    public SipuniHangUpStatusEnum|null $status;

    /** @var Carbon время начала вызова */
    public Carbon $callStartTimestamp;

    /** @var Carbon|null время начала вызова */
    public Carbon|null $callAnswerTimestamp;

    /** @var string|null URL на файл записи разговора */
    public string|null $callRecordLink;
}
