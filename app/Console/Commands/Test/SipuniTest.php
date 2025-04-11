<?php

namespace App\Console\Commands\Test;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Console\Command;

class SipuniTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sipuni-test';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // https://sipuni.com/ru_RU/statistic?ch=&section[]=s_284&from=06.03.2025&to=10.04.2025
        $user = '017220';
        $from = Carbon::parse('2025-04-10')->format('d.m.Y');
        $to = Carbon::parse('2025-04-10')->format('d.m.Y');
        $type = '0';
        $state = '0';
        $timeFrom = "";
        $timeTo = "";
        $tree = '000-2114313';
        $rating = '';
        $showTreeId = '0';
        $fromNumber = '';
        $numbersRinged = 0;
        $numbersInvolved = 0;
        $names = 1;
        $outgoingLine = 1;
        $toNumber = '';
        $toAnswer = '';
        $anonymous = '1';
        $firstTime = '0';
        $dtmfUserAnswer = 0;
        $hangupinitor = '1';
        $ignoreSpecChar = '1';
        $secret = '0.jlgowny3pbp';

        $hashString = join('+', array($anonymous, $dtmfUserAnswer, $firstTime, $from, $fromNumber, $hangupinitor, $ignoreSpecChar, $names, $numbersInvolved, $numbersRinged, $outgoingLine, $rating, $showTreeId, $state, $timeFrom, $timeTo, $to, $toAnswer, $toNumber, $tree, $type, $user, $secret));
        $hash = md5($hashString);

        $url = 'https://sipuni.com/api/statistic/export';
        $query = http_build_query(array(
            'anonymous' => $anonymous,
            'dtmfUserAnswer' => $dtmfUserAnswer,
            'firstTime' => $firstTime,
            'from' => $from,
            'fromNumber' => $fromNumber,
            'hangupinitor' => $hangupinitor,
            'ignoreSpecChar' => $ignoreSpecChar,
            'names' => $names,
            'numbersInvolved' => $numbersInvolved,
            'numbersRinged' => $numbersRinged,
            'outgoingLine' => $outgoingLine,
            'rating' => $rating,
            'showTreeId' => $showTreeId,
            'state' => $state,
            'timeFrom' => $timeFrom,
            'timeTo' => $timeTo,
            'to' => $to,
            'toAnswer' => $toAnswer,
            'toNumber' => $toNumber,
            'tree' => $tree,
            'type' => $type,
            'user' => $user,
            'hash' => $hash,
        ));

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);
        echo $output;
    }
}
