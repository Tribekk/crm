<?php

declare(strict_types=1);

namespace App\Source\Dadata;

use App\Http\Dto\Address\AddressDto;
use App\Source\Telegram\TelegramSource;
use Dadata\DadataClient;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Class DadataSource
 *
 * @package App\Source\AmoCrm
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DadataSource
{
    /** @var string API-ключ */
    private string $apiToken;

    /** @var string Секретный ключ */
    private string $secretToken;

    public function __construct()
    {
        $this->apiToken = env('DADATA_API_TOKEN', 'cecc38cc35c8076d304c569db71d794cbdcf1084');
        $this->secretToken = env('DADATA_SECRET_TOKEN', 'e2bba270d4fed9d826ce8099ca2d60994780f4f7');
    }

    /**
     * Разобрать адрес
     *
     * @param string|null $address
     *
     * @return AddressDto|null
     */
    public function address(?string $address = null): AddressDto|null
    {
        if (empty($address)) {
            return null;
        }
        $data = Cache::get("dadata.address:{$address}");
        if ($data) {
            return $this->parse($address, $data);
        }
        $dadata = new DadataClient($this->apiToken, $this->secretToken);
        try {
            $response = $dadata->clean("address", $address);
        } catch (GuzzleException $e) {
            Log::error('[DADATA]: ' . $e->getMessage(), [
                'exception' => $e
            ]);
            if ($channel = env('ADMIN_TG_ID', null)) {
                TelegramSource::send($channel, '[DADATA]: ' . $e->getMessage());
            }
            return null;
        }
        Cache::set("dadata.address:{$address}", $response);
        return $this->parse($address, $response);
    }

    /**
     * @param string $address
     * @param array  $response
     *
     * @return AddressDto
     */
    private function parse(string $address, array $response = []): AddressDto
    {
        $dto = new AddressDto();
        $dto->str = $address;
        $dto->postal_code = $response['postal_code'] ?? null;
        $dto->country = $response['country'] ?? null;
        $dto->country_iso_code = $response['country_iso_code'] ?? null;
        $dto->federal_district = $response['federal_district'] ?? null;
        $dto->region = $response['region'] ?? null;
        $dto->region_type = $response['region_type'] ?? null;
        $dto->region_type_full = $response['region_type_full'] ?? null;
        $dto->area = $response['area'] ?? null;
        $dto->area_type = $response['area_type'] ?? null;
        $dto->area_type_full = $response['area_type_full'] ?? null;
        $dto->city = $response['city'] ?? null;
        $dto->city_type = $response['city_type'] ?? null;
        $dto->city_type_full = $response['city_type_full'] ?? null;
        $dto->city_area = $response['city_area'] ?? null;
        $dto->city_district = $response['city_district'] ?? null;
        $dto->city_district_type = $response['city_district_type'] ?? null;
        $dto->city_district_type_full = $response['city_district_type_full'] ?? null;
        $dto->settlement = $response['settlement'] ?? null;
        $dto->settlement_type = $response['settlement_type'] ?? null;
        $dto->settlement_type_full = $response['settlement_type_full'] ?? null;
        $dto->street = $response['street'] ?? null;
        $dto->street_type = $response['street_type'] ?? null;
        $dto->street_type_full = $response['street_type_full'] ?? null;
        $dto->stead = $response['stead'] ?? null;
        $dto->stead_type = $response['stead_type'] ?? null;
        $dto->stead_type_full = $response['stead_type_full'] ?? null;
        $dto->house = $response['house'] ?? null;
        $dto->house_type = $response['house_type'] ?? null;
        $dto->house_type_full = $response['house_type_full'] ?? null;
        $dto->block = $response['block'] ?? null;
        $dto->block_type = $response['block_type'] ?? null;
        $dto->block_type_full = $response['block_type_full'] ?? null;
        $dto->entrance = $response['entrance'] ?? null;
        $dto->floor = $response['floor'] ?? null;
        $dto->flat = $response['flat'] ?? null;
        $dto->flat_type = $response['flat_type'] ?? null;
        $dto->flat_type_full = $response['flat_type_full'] ?? null;
        $dto->room = $response['room'] ?? null;
        $dto->room_type = $response['room_type'] ?? null;
        $dto->room_type_full = $response['room_type_full'] ?? null;
        $dto->fias_id = $response['fias_id'] ?? null;
        $dto->kladr_id = $response['kladr_id'] ?? null;
        $dto->okato = $response['okato'] ?? null;
        $dto->oktmo = $response['oktmo'] ?? null;
        $dto->unparsed_parts = $response['unparsed_parts'] ?? null;
        return $dto;
    }
}
