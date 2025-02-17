<?php

declare(strict_types=1);

namespace Modules\Imap\Source;

use Illuminate\Support\Facades\Log;

/**
 * Class EmailSource
 *
 * @package App\Source\Email
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ImapSource
{
    public function import()
    {
        try {
            $stream = imap_open(
                '{imap.yandex.ru:993/ssl/novalidate-cert}INBOX',
                'leliaoff@ya.ru',
                'qtzskuqxwiiyvmnw'
            );
        } catch (\Exception $exception) {
            Log::error($exception->getMessage() . PHP_EOL, [
                'trace' => $exception
            ]);
            return;
        }
        $numbers = imap_search($stream, 'FROM admin@smi.rt.ru');
        foreach ($numbers as $number) {
            $header = imap_headerinfo($stream, $number);
            $subject = imap_utf8($header->subject ?? '');
            $body = imap_body($stream, $number);
            $body = mb_convert_encoding($body, 'UTF-8', 'windows-1251');
            dd(mb_detect_encoding($body));
        }

        imap_close($stream);
    }
}
