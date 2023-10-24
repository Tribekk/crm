<?php

namespace App\Source\Telegram;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

/**
 * Class TelegramLogger
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class TelegramLogger
{

    /**
     * @param string $chatId
     * @param string $message
     *
     * @return void
     */
    public static function send(string $chatId, string $message, $threadId = null)
    {
        $response = null;
        $data = [];
        try {
            $client = new Client();
            $url = 'https://api.telegram.org/bot' . config('telegram.notifyToken') . '/sendMessage';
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
                $url, ['multipart' => $data,]
            )
                ->wait();
            $content = $response->getBody()->getContents();
            $content = json_decode($content);
            return $content->result->message_id;
        } catch (\Throwable $exception) {
            Log::emergency($exception->getMessage(), ['data' => $data, '$response' => $response, 'e' => $exception]);
        }
        return null;
    }

    /**
     * @param string $chatId
     * @param string $message
     *
     * @return void
     */
    public static function sendDocument(string $chatId, array $document, $threadId = null): void
    {
        $response = [];
        $data = [];
        try {
            $client = new Client();
            $url = 'https://api.telegram.org/bot' . config('telegram.notifyToken') . '/sendDocument';
            $data = [
                ['name' => 'parse_mode', 'contents' => 'markdown'],
                ['name' => 'chat_id', 'contents' => $chatId],
            ];
            if ($threadId !== null) {
                $data[] = ['name' => 'message_thread_id', 'contents' => $threadId];
            }

            if (isset($document['description'])) {
                $data[] = ['name' => 'caption', 'contents' => $document['description']];
            }

            $data [] = [
                'name' => 'document',
                'contents' => fopen($document['file'], 'rb'),

            ];

            $client->requestAsync(
                'POST',
                $url,
                ['multipart' => $data]
            )
                ->wait();
        } catch (\Throwable $exception) {
            Log::emergency($exception->getMessage(), ['data' => $data, '$response' => $response]);
        }
    }

    public static function sendDocuments(string $chatId, array $documents, $threadId = null): void
    {
        $response = [];
        $data = [];
        try {

            $client = new Client();
            $url = 'https://api.telegram.org/bot' . config('telegram.notifyToken') . '/sendMediaGroup';
            $data = [

                ['name' => 'chat_id', 'contents' => $chatId],
            ];
            if ($threadId !== null) {
                $data[] = ['name' => 'message_thread_id', 'contents' => $threadId];
            }
            $media = [];
            foreach ($documents as $index => $document) {
                $file = pathinfo($document['file'], PATHINFO_FILENAME);

                $data [] = [
                    'name' => $file,
                    'contents' => fopen($document['file'], 'rb'),
                ];

                $media [] = [
                    'type' => 'document',
                    'media' => 'attach://' . $file,
                    'caption' => $document['description'],
                ];
            }
            $data[] = ['name' => 'media', 'contents' => json_encode($media, JSON_UNESCAPED_UNICODE)];

            $client->post(
                $url, ['multipart' => $data]
            );
        } catch (\Throwable $exception) {
            Log::emergency($exception->getMessage(), ['data' => $data, '$response' => $response, 'e' => $exception]);
        }
    }

    /**
     * @param string $chatId
     * @param string $message
     *
     * @return void
     */
    public static function edit(string $chatId, string $messageId, string $message, $threadId = null)
    {
        $response = null;
        $data = [];
        try {
            $client = new Client();
            $url = 'https://api.telegram.org/bot' . config('telegram.notifyToken') . '/editMessageText';
            $data = [
                ['name' => 'parse_mode', 'contents' => 'markdown'],
                ['name' => 'chat_id', 'contents' => $chatId],
                ['name' => 'message_id', 'contents' => $messageId],
                ['name' => 'text', 'contents' => $message],
            ];
            if ($threadId !== null) {
                $data[] = ['name' => 'message_thread_id', 'contents' => $threadId];
            }
            $response = $client->requestAsync(
                'POST',
                $url, ['multipart' => $data,]
            )
                ->wait();
        } catch (\Throwable $exception) {
            Log::emergency($exception->getMessage(), ['data' => $data, '$response' => $response, 'e' => $exception]);
        }
    }
}
