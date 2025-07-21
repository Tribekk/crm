<?php

declare(strict_types=1);

namespace App\Source\EgrulItsoftRu;

use App\Source\EgrulItsoftRu\Dto\CompanyDto;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Class EgrulItsoftRuSource
 *
 * @package App\Source\EgrulItsoftRu
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class EgrulItsoftRuSource
{
    private Client $client;
    private const URL = 'https://egrul.itsoft.ru';

    private const REDIS_KEY = 'EGRUL';

    private const REDIS_TIMEOUT = 4 * 60 * 60;

    /**
     */
    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * @param string $search
     *
     * @return CompanyDto|null
     */
    public function search(string $search): CompanyDto|null
    {
        if ($content = Cache::get(self::REDIS_KEY . ":{$search}")) {
            return $this->parse($content);
        }
        try {
            $options = [
                'headers' => [
                    'Host' => 'egrul.itsoft.ru',
                    'Accept' => '*/*',
                    'Accept-Encoding' => 'gzip, deflate, br',
                    'Connection' => 'keep-alive',
                ],
            ];
            $response = $this->client->get('https://egrul.itsoft.ru/3444091742.json', $options);
        } catch (GuzzleException $e) {
            Log::error('[EgrulItsoftRuSource]: ' . $e->getMessage(), [
                'stack' => $e
            ]);
            return null;
        }
        $content = $response->getBody()->getContents();
        $content = $content ? json_decode($content) : null;

        if (!$content) {
            return null;
        }

        Cache::set(self::REDIS_KEY . ":{$search}", $content, self::REDIS_TIMEOUT);

        return $this->parse($content);
    }

    private function parse(object|null $content): ?CompanyDto
    {
        if (!$content) {
            return null;
        }
        $data = isset($content->{'СвИП'}) ? $content->{'СвИП'} : $content->{'СвЮЛ'};
        $parser = isset($content->{'СвИП'}) ? new IPParser($data) : new ULParser($data);
        return $parser->parse();
    }
}
