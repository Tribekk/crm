<?php

declare(strict_types=1);

namespace Modules\Sipuni\Source;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Modules\Sipuni\Source\Dto\SipuniExportDto;
use Modules\Sipuni\Source\Dto\SipuniExportRequest;

/**
 * Class SipuniSource
 *
 * @package App\Source\Email
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class SipuniSource
{
    private const URL_EXPORT = 'https://sipuni.com/api/statistic/export';
    private const URL_RECORD = 'https://sipuni.com/api/statistic/record';

    /** Запрашивать для одной сделки не чаще раза в 5 минут */
    private const REDIS_TIMEOUT = 5 * 60;

    public function __construct(private readonly string $user, private readonly string $secret)
    {

    }

    /**
     * @param Carbon|null $from
     * @param Carbon|null $to
     * @param string      $tree
     *
     * @return Collection
     */
    public function importByChannel(?Carbon $from = null, ?Carbon $to = null, string $tree = ''): Collection
    {
        $request = new SipuniExportRequest($this->user, $this->secret);
        $request = $request->setDateRange($from, $to)->setTree($tree);

        if (Cache::get('SIPUNI_EXPORT:' . $request->getHash())) {
            return $this->parse(Cache::get('SIPUNI_EXPORT:' . $request->getHash()));
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, self::URL_EXPORT);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($request->toArray()));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);

        Cache::set('SIPUNI_EXPORT:' . $request->getHash(), $output, self::REDIS_TIMEOUT);

        return $this->parse($output);
    }

    /**
     * @param Carbon|null $from
     * @param Carbon|null $to
     * @param string      $toAnswer
     *
     * @return Collection
     */
    public function importByAnswer(?Carbon $from = null, ?Carbon $to = null, string $toAnswer = ''): Collection
    {
        $request = new SipuniExportRequest($this->user, $this->secret, $from, $to);
        $request = $request->setDateRange($from, $to)->setToAnswer($toAnswer);

        if (Cache::get('SIPUNI_EXPORT:' . $request->getHash())) {
            return $this->parse(Cache::get('SIPUNI_EXPORT:' . $request->getHash()));
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, self::URL_EXPORT);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($request->toArray()));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);

        Cache::set('SIPUNI_EXPORT:' . $request->getHash(), $output, 5 * 60);

        return $this->parse($output);
    }

    public function record(string $id, string $path): string
    {
        $query = http_build_query([
            'id' => $id,
            'user' => $this->user,
            'hash' => md5(join('+', array($id, $this->user, $this->secret))),
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, self::URL_RECORD);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);

        Storage::put("$path/$id.mp3", $output);
        return "$path/$id.mp3";
    }

    private function parse(string|null $output): Collection
    {
        $calls = new Collection();
        if (!$output) {
            return $calls;
        }

        $report = explode("\n", $output);
        foreach ($report as $i => $row) {
            if ($i === 0 || empty($row)) {
                continue;
            }
            $data = explode(';', $row);
            $call = new SipuniExportDto();
            $call->sipuniId = $data[12];
            $call->type = $data[0];
            $call->status = $data[1];
            $call->date = Carbon::createFromFormat('d.m.Y H:i:s', $data[2]);
            $call->scheme = $data[3];
            $call->from = preg_replace('/[^0-9]/', '', $data[5]);
            $call->to = preg_replace('/[^0-9]/', '', $data[6]);
            $call->toAnswer = $data[7];
            $call->callDuration = (int)($data[8] ?? 0);
            $call->conversationDuration = (int)($data[9] ?? 0);
            $call->responseTime = (int)($data[10] ?? 0);
            $call->label = $data[13];
            $call->initiator = $data[15];
            $call->isNewClient = $data[18] === '1';
            $calls->push($call);
        }

        return $calls;
    }
}
