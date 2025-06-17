<?php

namespace Modules\Sipuni\Source\Dto;

use Carbon\Carbon;

class SipuniExportRequest
{
    private Carbon $from;
    private Carbon $to;
    private string $type = '0';
    private string $state = '0';
    private string $timeFrom = '';
    private string $timeTo = '';
    private string $rating = '';
    private string $showTreeId = '0';
    private string $fromNumber = '';
    private int $numbersRinged = 0;
    private int $numbersInvolved = 0;
    private int $names = 1;
    private int $outgoingLine = 1;
    private string $toNumber = '';
    private string $anonymous = '1';
    private string $firstTime = '0';
    private int $dtmfUserAnswer = 0;
    private string $hangupinitor = '1';
    private string $ignoreSpecChar = '1';
    private string $toAnswer = '';
    private string $tree = '';
    public function __construct(
        private readonly string $user,
        private readonly string $secret
    )
    {

    }

    /**
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return SipuniExportRequest
     */
    public function setDateRange(Carbon|null $from, Carbon|null $to): static
    {
        $this->from = empty($from) ? Carbon::now() : $from->clone();
        $this->to = empty($to) ? Carbon::now() : $to->clone();
        return $this;
    }

    /**
     * @param string $tree
     *
     * @return SipuniExportRequest
     */
    public function setTree(string $tree = ''): static
    {
        $this->tree = $tree;
        return $this;
    }

    /**
     * @param string $toAnswer
     *
     * @return SipuniExportRequest
     */
    public function setToAnswer(string $toAnswer = ''): static
    {
        $this->toAnswer = $toAnswer;
        return $this;
    }

    /**
     * @return string
     */
    public function getHash(): string
    {
        return md5(join('+', array(
            $this->anonymous,
            $this->dtmfUserAnswer,
            $this->firstTime,
            $this->from->format('d.m.Y'),
            $this->fromNumber,
            $this->hangupinitor,
            $this->ignoreSpecChar,
            $this->names,
            $this->numbersInvolved,
            $this->numbersRinged,
            $this->outgoingLine,
            $this->rating,
            $this->showTreeId,
            $this->state,
            $this->timeFrom,
            $this->timeTo,
            $this->to->format('d.m.Y'),
            $this->toAnswer,
            $this->toNumber,
            $this->tree,
            $this->type,
            $this->user,
            $this->secret
        )));
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'anonymous' => $this->anonymous,
            'dtmfUserAnswer' => $this->dtmfUserAnswer,
            'firstTime' => $this->firstTime,
            'from' => $this->from->format('d.m.Y'),
            'fromNumber' => $this->fromNumber,
            'hangupinitor' => $this->hangupinitor,
            'ignoreSpecChar' => $this->ignoreSpecChar,
            'names' => $this->names,
            'numbersInvolved' => $this->numbersInvolved,
            'numbersRinged' => $this->numbersRinged,
            'outgoingLine' => $this->outgoingLine,
            'rating' => $this->rating,
            'showTreeId' => $this->showTreeId,
            'state' => $this->state,
            'timeFrom' => $this->timeFrom,
            'timeTo' => $this->timeTo,
            'to' => $this->to->format('d.m.Y'),
            'toAnswer' => $this->toAnswer,
            'toNumber' => $this->toNumber,
            'tree' => $this->tree,
            'type' => $this->type,
            'user' => $this->user,
            'hash' => $this->getHash(),
        ];
    }
}
