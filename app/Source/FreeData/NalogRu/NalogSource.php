<?php

namespace App\Source\FreeData\NalogRu;

use App\Source\GIRBO\GIRBOSource;
use App\Utils\HttpClient\HttpClient;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Throwable;

class NalogSource
{
    private const NALOG_RU = 'https://egrul.nalog.ru';

    /** @var string */
    private string $inn;

    /**
     * Инициализазация
     *
     * @param string $inn
     *
     * @return GIRBOSource
     */
    public function init(string $inn): NalogSource
    {
        $this->inn = $inn;

        return $this;
    }


    /**
     * Получить баланс организации
     *
     */
    public function getPdf()
    {
        $guzzleClient = new HttpClient(['verify' => false, 'timeout' => 30]);
        try {
            $response = $guzzleClient->request('POST', self::NALOG_RU, [
                'json' => [
                    'vyp3CaptchaToken' => null,
                    'page' => null,
                    'query' => $this->inn,
                    'region' => null,
                    'PreventChromeAutocomplete' => null,
                ],
            ])->getBody()->getContents();
            $body = $response ? json_decode($response) : null;
        } catch (Throwable $e) {
            return null;
        }

        try {
            $response = $guzzleClient->request('GET', self::NALOG_RU . '/search-result/' . $body->t . '?r=' . Carbon::now()->unix(), [
                'json' => [
                    'vyp3CaptchaToken' => null,
                    'page' => null,
                    'query' => $this->inn,
                    'region' => null,
                    'PreventChromeAutocomplete' => null,
                ],
            ])->getBody()->getContents();
            $searchResult = $response ? json_decode($response) : null;
        } catch (Throwable $e) {
            return null;
        }

        if (empty($searchResult->rows)) {
            return null;
        }

        $id = $searchResult->rows[0]->t;


        try {
            $response = $guzzleClient->request('GET', self::NALOG_RU . '/vyp-request/' . $id . '?r=&_=' . Carbon::now()->unix(),)->getBody()->getContents();
            //$check = $response ? json_decode($response) : null;
        } catch (Throwable $e) {
            return null;
        }

        $i = 0;
        $ready = false;

        try {
            while (true) {
                $response = $guzzleClient->request('GET', self::NALOG_RU . '/vyp-status/' . $id . '?r=&_=' . Carbon::now()->unix(),)->getBody()->getContents();
                $check = $response ? json_decode($response) : null;
                if ($check->status === 'ready' && $i++ > 3) {
                    break;
                }
            }
        } catch (Throwable $e) {
            return null;
        }

        try {
            $fileName = 'Выписка из ЕГРЮЛ - ' . $this->inn . '.pdf';

            $path = Storage::path('/temp/' . $fileName);
            Storage::put($path, '');
            $guzzleClient = new HttpClient();
            $guzzleClient->request('GET', self::NALOG_RU . '/vyp-download/' . $id, ['sink' => $path]);
            return $path;
        } catch (Throwable $exception) {
            return null;
        }
    }


}
