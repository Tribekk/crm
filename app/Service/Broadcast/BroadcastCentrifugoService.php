<?php

namespace App\Service\Broadcast;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Opekunov\Centrifugo\Centrifugo;
use Opekunov\Centrifugo\Exceptions\CentrifugoConnectionException;
use Opekunov\Centrifugo\Exceptions\CentrifugoException;

class BroadcastCentrifugoService
{
    public const BROADCAST_NAMESPACE = 'yobox';

    private Centrifugo $centrifugo;


    /**
     * Create class object
     */
    public function __construct()
    {
        $this->centrifugo = new Centrifugo();
    }


    /**
     * Генерирует токены для связи с Centrifuge
     * public - для соединения и всех публичных каналов
     * private - для закрытых пользовательских каналов
     *
     * @param string $userId
     * @param null   $expire
     *
     * @return array
     */
    public function getBroadcastTokens(string $userId, $expire = null): array
    {
        if ($expire === null) {
            $expire = Carbon::now()->addDay();
        }

        return [
            'public' => $this->centrifugo->generateConnectionToken($userId, $expire),
            'private' => $this->centrifugo->generateSubscriptionToken($userId, $this->getPrivateChannelName($userId), $expire),
        ];
    }

    /**
     * Наименование канала
     *
     * @param string $userId
     *
     * @return string
     */
    private function getPrivateChannelName(string $userId): string
    {
        return self::BROADCAST_NAMESPACE . ":user-{$userId}";
    }

    /**
     * Отправить приватное сообщение
     *
     * @param string $userId
     * @param array  $data
     *
     * @return void
     */
    public function sendPrivateToFront(string $userId, array $data): void
    {
        try {
            $this->centrifugo->publish(
                $this->getPrivateChannelName($userId),
                $data
            );
            Log::warning(
                'Сообщение успешно отправлено через WS: ' . $this->getPrivateChannelName($userId),
                $data
            );
        } catch (CentrifugoConnectionException|CentrifugoException $exception) {
//            Log::error(
//                'Ошибка отправки сообщения через WS: ' . $exception->getMessage(),
//                ['data' => $exception]
//            );
        }
    }
}
