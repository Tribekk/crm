<?php

declare(strict_types=1);

namespace Modules\Imap\Source;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use IMAP\Connection;
use Modules\Imap\Source\Dto\ImapImportDto;

/**
 * Class EmailSource
 *
 * @package App\Source\Email
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ImapSource
{
    private string $username;
    private false|Connection $stream = false;

    public function __construct(string $host, string $port, string $username, string $password)
    {
        // qtzskuqxwiiyvmnw
        $this->open($host, $port, $username, $password);
        $this->username = $username;
    }

    public function __destruct()
    {
        $this->close();
    }

    /**
     * @param string $host
     * @param string $port
     * @param string $username
     * @param string $password
     *
     * @return bool
     */
    public function open(string $host, string $port, string $username, string $password): bool
    {
        try {
            $this->stream = imap_open(
                '{' . $host . ':' . $port . '/ssl/novalidate-cert}INBOX',
                $username,
                $password
            );
        } catch (\Exception $exception) {
            Log::error('IMAP OPEN ERROR: ' . $exception->getMessage() . PHP_EOL, [
                'trace' => $exception
            ]);
            return false;
        }
        return true;
    }

    /**
     * @return bool
     */
    public function isOpen(): bool
    {
        return $this->stream;
    }

    /**
     * @return void
     */
    public function close(): void
    {
        imap_close($this->stream);
        $this->stream = false;
    }

    public function importByEmail(string $email): Collection
    {
        $result = new Collection();

        if (!$this->stream) {
            return $result;
        }

        // Исходящие
        $numbers = imap_search($this->stream, "TO $email");
        foreach ($numbers as $number) {
            $dto = $this->import($number);
            $dto->from = $this->username;
            $dto->to = $email;
            $result->push($dto);
        }

        // Входящие
        $numbers = imap_search($this->stream, "FROM $email");
        foreach ($numbers as $number) {
            $dto = $this->import($number);
            $dto->from = $email;
            $dto->to = $this->username;
            $result->push($dto);
        }

        return $result;
    }

    private function import(int $number): ImapImportDto
    {
        $dto = new ImapImportDto();

        $header = imap_headerinfo($this->stream, $number);
        $date = $header->date ?? null;
        if ($date) {
            $dto->date = Carbon::parse($date);
        }

        $dto->subject = !empty($header->subject ?? null)
            ? imap_utf8($header->subject)
            : null;

//        $structure = imap_fetchstructure($stream, $number);
//        foreach (($structure->parts ?? []) as $section => $part) {
//            $disposition = $part->disposition ?? null;
//            if (empty($disposition)) {
//                continue;
//            }
//            echo 'section = ' . $section . "\n";
//            $body = imap_fetchbody($stream, $number, $section);
//            $coding = $structure->parts[$section]->encoding ?? null;
//            Log::info($disposition . PHP_EOL, [
//                'body' => $body,
//                'coding' => $coding,
//                'decode' => $this->decode($body, $coding),
//            ]);
//            $body = $this->decode($body, $coding);
//        }
        $body = imap_body($this->stream, $number);
        $dto->body = mb_convert_encoding($body, 'UTF-8', 'windows-1251');
//            Log::info('BODY' . PHP_EOL . $body);

//        if ($subject === 'Реквизиты') {
//            $structure = imap_fetchstructure($stream, $number);
//            Log::info('STRUCTURE' . PHP_EOL, [
//                's' => $structure
//            ]);
//        }

        return $dto;
    }

    private function decode($body, int|null $coding)
    {
        if ($coding == 0) {
            return imap_7bit($body);
        } elseif ($coding == 1) {
            return imap_8bit($body);
        } elseif ($coding == 2) {
            return imap_binary($body);
        } elseif ($coding == 3) {
            return imap_base64($body);
        } elseif ($coding == 4) {
            return imap_qprint($body);
        }
        return $body;
    }
}
