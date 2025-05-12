<?php

declare(strict_types=1);

namespace Modules\Imap\Source;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Imap\Source\Dto\ImapAttachmentDto;
use Modules\Imap\Source\Dto\ImapConfigDto;
use Modules\Imap\Source\Dto\ImapFilterDto;
use Modules\Imap\Source\Dto\ImapImportDto;
use Webklex\PHPIMAP\Client;
use Webklex\PHPIMAP\ClientManager;
use Webklex\PHPIMAP\Exceptions\AuthFailedException;
use Webklex\PHPIMAP\Exceptions\ConnectionFailedException;
use Webklex\PHPIMAP\Exceptions\FolderFetchingException;
use Webklex\PHPIMAP\Exceptions\GetMessagesFailedException;
use Webklex\PHPIMAP\Exceptions\ImapBadRequestException;
use Webklex\PHPIMAP\Exceptions\ImapServerErrorException;
use Webklex\PHPIMAP\Exceptions\MaskNotFoundException;
use Webklex\PHPIMAP\Exceptions\ResponseException;
use Webklex\PHPIMAP\Exceptions\RuntimeException;
use Webklex\PHPIMAP\Folder;
use Webklex\PHPIMAP\Message;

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
    // private false|Connection $stream = false;
    private Client $client;

    public function __construct(string $host, string $port, string $username, string $password)
    {
        $this->open($host, $port, $username, $password);
        $this->username = $username;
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
        $cm = new ClientManager();

        try {
            $this->client = $cm->make([
                'host' => $host,
                'port' => $port,
                'encryption' => 'ssl',
                'validate_cert' => true,
                'username' => $username,
                'password' => $password,
                'protocol' => 'imap'
            ]);
        } catch (MaskNotFoundException $e) {
            Log::error('IMAP OPEN ERROR: ' . $e->getMessage() . PHP_EOL, [
                'trace' => $e
            ]);
            return false;
        }
        try {
            $this->client = $this->client->connect();
        } catch (AuthFailedException|ConnectionFailedException|ImapBadRequestException|ImapServerErrorException|ResponseException|RuntimeException $e) {
            Log::error('IMAP OPEN ERROR: ' . $e->getMessage() . PHP_EOL, [
                'host' => $host,
                'port' => $port,
                'username' => $username,
                'password' => $password,
            ]);
            return false;
        }
        return true;
    }

    /**
     * @param ImapFilterDto      $filter
     * @param ImapConfigDto|null $config
     *
     * @return Collection
     * @throws AuthFailedException
     * @throws ConnectionFailedException
     * @throws FolderFetchingException
     * @throws GetMessagesFailedException
     * @throws ImapBadRequestException
     * @throws ImapServerErrorException
     * @throws ResponseException
     * @throws RuntimeException
     */
    public function importByFilter(ImapFilterDto $filter, ImapConfigDto|null $config = null): Collection
    {
        if (Cache::get('EMAIL_EXPORT:' . $filter->getHash())) {
            return Cache::get('EMAIL_EXPORT:' . $filter->getHash());
        }

        $result = new Collection();
        try {
            $this->client->checkConnection();
        } catch (AuthFailedException|ConnectionFailedException|ImapBadRequestException|ImapServerErrorException|ResponseException|RuntimeException $e) {
            Log::error('IMAP CHECK ERROR: ' . $e->getMessage() . PHP_EOL, [
                'trace' => $e
            ]);
            return $result;
        }

        $folders = $this->client->getFolders($hierarchical = false);
        /** @var Folder $folder */
        foreach ($folders as $folder) {
            // Входящие
            $messages = $folder->messages()->from($filter->email)->get();
            /** @var Message $message */
            foreach ($messages as $message) {
                $date = $message->getDate()->toDate();
                if ($date < $filter->since || ($filter->before && $date > $filter->before)) {
                    continue;
                }
                $dto = $this->importMessage($message);
                $dto->from = $filter->email;
                $dto->to = $this->username;
                $dto->attachments = $this->importAttachments($message, $config->pathToAttachments ?? null);
                $result->push($dto);
            }
            // Исходящие
            $messages = $folder->messages()->to($filter->email)->get();
            /** @var Message $message */
            foreach ($messages as $message) {
                $date = $message->getDate()->toDate();
                if ($date < $filter->since || ($filter->before && $date > $filter->before)) {
                    continue;
                }
                $dto = $this->importMessage($message);
                $dto->from = $this->username;
                $dto->to = $filter->email;
                $dto->attachments = $this->importAttachments($message, $config->pathToAttachments ?? null);
                $result->push($dto);
            }
        }
        Log::debug("ImapSource" . PHP_EOL, [
            'filter' => $filter,
            'result' => $result
        ]);
        Cache::set('EMAIL_EXPORT:' . $filter->getHash(), $result, 5 * 60);

        return $result;
    }

    /**
     * Импорт сообщения
     *
     * @param Message $message
     *
     * @return ImapImportDto
     */
    private function importMessage(Message $message): ImapImportDto
    {
        $dto = new ImapImportDto();
        $dto->id = $message->getMessageId()->toString();
        $dto->date = $message->getDate()->toDate();
        $dto->subject = $message->getSubject()->toString();
        $dto->body = $message->getBodies()['html'] ?? null;
        return $dto;
    }

    /**
     * @param Message     $message
     * @param string|null $path
     *
     * @return Collection
     */
    private function importAttachments(Message $message, string|null $path): Collection
    {
        $attachments = new Collection();
        if (empty($path) || !$message->hasAttachments()) {
            return $attachments;
        }
        Storage::makeDirectory($path);
        foreach ($message->getAttachments() as $attachment) {
            if (!$attachment->save(Storage::path($path))) {
               continue;
            }
            $name = $attachment->getName();
            $attachments->push(new ImapAttachmentDto(
                $name, "$path/$name"
            ));
        }
        return $attachments;
    }
}
