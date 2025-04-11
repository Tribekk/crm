<?php

namespace Modules\Sipuni\Source\Dto;

use Carbon\Carbon;

class SipuniExportRequest
{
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
    private string $hash;
    public function __construct(
        private string $user,
        private string $secret,
        private Carbon|null $from = null,
        private Carbon|null $to = null,
        private string $tree = ''
    )
    {
        $this->from = empty($from) ? Carbon::now() : $this->from;
        $this->to = empty($to) ? Carbon::now() : $this->to;
        $this->hash = md5(join('+', array(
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
     * @return string
     */
    public function getUser(): string
    {
        return $this->user;
    }

    /**
     * @return string
     */
    public function getSecret(): string
    {
        return $this->secret;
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
            'hash' => $this->hash,
        ];
    }
}
