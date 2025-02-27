<?php

declare(strict_types=1);

namespace App\Source\Telegram;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Class TelegramSource
 *
 * @package App\Source\Telegram
 *
 * @author  yzen.dev <yzen.dev@gmail.com>
 */
class TelegramSource
{
    private const URL = 'https://api.telegram.org/bot7985267729:AAH20S8-Ms1GUZkkxhn93-B17SR4Ujx6TGc';

    /**
     * @param string $chatId
     * @param string $message
     * @param null   $threadId
     *
     * @return void
     */
    public static function send(string $chatId, string $message, $threadId = null)
    {
        $response = null;
        $data = [];
        try {
            $client = new Client();
            $url = self::URL . '/sendMessage';
            $data = [
                ['name' => 'parse_mode', 'contents' => 'markdown'],
                ['name' => 'chat_id', 'contents' => $chatId],
                ['name' => 'text', 'contents' => $message],
            ];
            if ($threadId !== null) {
                $data[] = ['name' => 'message_thread_id', 'contents' => $threadId];
            }
            $response = $client->requestAsync(
                'POST',
                $url,
                ['multipart' => $data]
            )->wait();
            $content = $response->getBody()->getContents();
            $content = json_decode($content);
            return $content->result->message_id;
        } catch (\Throwable $exception) {
            Log::emergency($exception->getMessage() . PHP_EOL, ['data' => $data, '$response' => $response, 'e' => $exception]);
        }
        return null;
    }
}
