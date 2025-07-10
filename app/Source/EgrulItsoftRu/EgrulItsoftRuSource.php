<?php

declare(strict_types=1);

namespace App\Source\EgrulItsoftRu;

use App\Source\EgrulItsoftRu\Dto\CompanyDto;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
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
        try {
            $response = $this->client->get(self::URL . "/{$search}.json");
        } catch (GuzzleException $e) {
            Log::error('[EgrulItsoftRuSource]: ' . $e->getMessage(), [
                'stack' => $e
            ]);
            return null;
        }
        $content = $response->getBody()->getContents();
        $content = $content ? json_decode($content) : null;
        return $this->parse($content);
    }

    public function parse(object|null $content): ?CompanyDto
    {
        if (!$content) {
            return null;
        }
        $data = isset($content->{'СвИП'}) ? $content->{'СвИП'} : $content->{'СвЮЛ'};
        $parser = isset($content->{'СвИП'}) ? new IPParser($data) : new ULParser($data);
        return $parser->parse();
    }
}
