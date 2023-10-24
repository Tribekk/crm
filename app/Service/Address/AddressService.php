<?php

namespace App\Service\Address;

use App\Helpers\Helper;
use Fomvasss\Dadata\ClientClean;
use Fomvasss\Dadata\Facades\DadataClean;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Arr;
use App\Models\Base\Address;
use App\Models\Base\AddressPoint;
use Illuminate\Support\Collection;
use Fomvasss\Dadata\ClientSuggest;
use Fomvasss\Dadata\Facades\DadataSuggest;

class AddressService
{
    /**
     * @param string $origin - Исходная строка адреса
     * @param mixed  $data   - Объект/Массив адреса в формате dadata
     *
     * @return \App\Models\Base\Address
     */
    public function makeAddressFromDaData(string $origin, mixed $data): Address
    {
        $address = new Address();
        
        $address->strOrigin = $origin;
        $address->str = $origin;
        
        if (empty($data)) {
            return $address;
        }
        
        $daData = Helper::objectToArray($data);
        
        $address->kladr = $daData['kladr_id'] ?? null;
        $address->postcode = $daData['postal_code'] ?? null;
        $address->country = $daData['country'] ?? 'Россия';
        $address->okato = $daData['okato'] ?? null;
        
        $point = new AddressPoint();
        $point->kladr = $daData['region_kladr_id'] ?? null;
        $point->name = $daData['region'] ?? null;
        $point->type = $daData['region_type'] ?? null;
        $point->type_full = $daData['region_type_full'] ?? null;
        $address->region = $point;
        
        $point = new AddressPoint();
        $point->kladr = $daData['city_kladr_id'] ?? null;
        $point->name = $daData['city'] ?? null;
        $point->type = $daData['city_type'] ?? null;
        $point->type_full = $daData['city_type_full'] ?? null;
        $address->city = $point;
        
        if (in_array($address->region->name, ['Москва', 'Санкт-Петербург']) && empty($address->city->name)) {
            $address->city = $address->region;
        }
        
        $point = new AddressPoint();
        $point->kladr = $daData['settlement_kladr_id'] ?? null;
        $point->name = $daData['settlement'] ?? null;
        $point->type = $daData['settlement_type'] ?? null;
        $point->type_full = $daData['settlement_type_full'] ?? null;
        $address->settlement = $point;
        
        $point = new AddressPoint();
        $point->kladr = $daData['district_kladr_id'] ?? null;
        $point->name = $daData['district'] ?? null;
        $point->type = $daData['district_type'] ?? null;
        $point->type_full = $daData['district_type_full'] ?? null;
        $address->district = $point;
        
        $point = new AddressPoint();
        $point->kladr = $daData['street_kladr_id'] ?? null;
        $point->name = $daData['street'] ?? null;
        $point->type = $daData['street_type'] ?? null;
        $point->type_full = $daData['street_type_full'] ?? null;
        $address->street = $point;
        
        $point = new AddressPoint();
        $point->kladr = $daData['house_kladr_id'] ?? null;
        $point->name = $daData['house'] ?? null;
        $point->type = $daData['house_type'] ?? null;
        $point->type_full = $daData['house_type_full'] ?? null;
        /**
         * В случае если дом есть, а топонима нет, ставим дефолтный
         */
        if (!empty($point->name) && empty($point->type)) {
            $point->type = 'д';
            $point->type_full = 'дом';
        }
        $address->house = $point;
        
        $point = new AddressPoint();
        $point->kladr = $daData['block_kladr_id'] ?? null;
        $point->name = $daData['block'] ?? null;
        $point->type = $daData['block_type'] ?? null;
        $point->type_full = $daData['block_type_full'] ?? null;
        $address->bulk = $point;
        
        $point = new AddressPoint();
        $point->kladr = $daData['flat_kladr_id'] ?? null;
        $point->name = $daData['flat'] ?? null;
        $point->type = $daData['flat_type'] ?? null;
        $point->type_full = $daData['flat_type_full'] ?? null;
        $point->name = mb_strtolower($point->name ?? '');
        
        $address->flat = $point;
        
        $address->strKLADRFormat = $this->generateStrAddressKLADRFormat($address);
        $address->str = $this->generateStrAddress($address);
        
        return $address;
    }
    
    /**
     * @param object $konturAddress
     *
     * @return \App\Models\Base\Address
     */
    public function makeAddressFromKonturData(object $konturAddress): Address
    {
        $address = new Address();
    
        if (empty($konturAddress)) {
            return $address;
        }
        
        $kladrKontur = optional($konturAddress)->kladrCode ? $this->getKladrAddress($konturAddress->kladrCode) : optional();
    
        $address->kladr = $konturAddress->kladrCode ?? null;
        $address->postcode = $konturAddress->zipCode ?? null;
        $address->country = 'Россия';
        # В адресе из контура нет ОКАТО
        # $address->okato = null;
    
        $point = new AddressPoint();
        $point->kladr = $kladrKontur->region ?? null;
        $point->name = $konturAddress->regionName->topoValue ?? null;
        $point->type = $konturAddress->regionName->topoShortName ?? null;
        $point->type_full = $konturAddress->regionName->topoFullName ?? null;
        $address->region = $point;
    
        $point = new AddressPoint();
        $point->kladr = $kladrKontur->city ?? null;
        $point->name = $konturAddress->city->topoValue ?? null;
        $point->type = $konturAddress->city->topoShortName ?? null;
        $point->type_full = $konturAddress->city->topoFullName ?? null;
        $address->city = $point;
    
        $point = new AddressPoint();
        $point->kladr = $kladrKontur->settlement ?? null;
        $point->name = $konturAddress->settlement->topoValue ?? null;
        $point->type = $konturAddress->settlement->topoShortName ?? null;
        $point->type_full = $konturAddress->settlement->topoFullName ?? null;
        $address->settlement = $point;
    
        $point = new AddressPoint();
        $point->kladr = $kladrKontur->district ?? null;
        $point->name = $konturAddress->district->topoValue ?? null;
        $point->type = $konturAddress->district->topoShortName ?? null;
        $point->type_full = $konturAddress->district->topoFullName ?? null;
        $address->district = $point;
    
        $point = new AddressPoint();
        $point->kladr = $kladrKontur->street ?? null;
        $point->name = $konturAddress->street->topoValue ?? null;
        $point->type = $konturAddress->street->topoShortName ?? null;
        $point->type_full = $konturAddress->street->topoFullName ?? null;
        $address->street = $point;
    
        $point = new AddressPoint();
        $point->kladr = $kladrKontur->house ?? null;
        $point->name = $konturAddress->house->topoValue ?? null;
        $point->type = $konturAddress->house->topoShortName ?? null;
        $point->type_full = $konturAddress->house->topoFullName ?? null;
        if (!empty($point->name) && empty($point->type)) {
            $point->type = 'д';
            $point->type_full = 'дом';
        }
        $address->house = $point;
    
        $point = new AddressPoint();
        $point->kladr = null;
        $point->name = $konturAddress->bulk->topoValue ?? null;
        $point->type = $konturAddress->bulk->topoShortName ?? null;
        $point->type_full = $konturAddress->bulk->topoFullName ?? null;
        $address->bulk = $point;
    
        $point = new AddressPoint();
        $point->kladr = $kladrKontur->flat ?? null;
        $point->name = $konturAddress->flat->topoValue ?? null;
        $point->type = $konturAddress->flat->topoShortName ?? null;
        $point->type_full = $konturAddress->flat->topoFullName ?? null;
        $point->name = mb_strtolower($point->name ?? '');
        $address->flat = $point;
    
        $address->strKLADRFormat = $this->generateStrAddressKLADRFormat($address);
        $str = $this->generateStrAddress($address);
        $address->str = $str === '' ? ($konturAddress->str ?? '') : $str;
        $address->strOrigin = $address->str;
    
        return $address;
    }
    
    /**
     * Разбор кода КЛАДР
     *
     * @param string $kladr Код КЛАДР
     *
     * @return object
     * @link http://www.ksoft.ru/opis_kladr.htm
     */
    public function getKladrAddress(string $kladrCode): object
    {
        $address = new \stdClass();
        $address->klard = $kladrCode;
        
        // 4 уровня классификации, включая признак актуальности его наименования (последние 2 символа)
        if (strlen($kladrCode) >= 13) {
            $address->region = str_pad(substr($kladrCode, 0, 2), 13, '0');
            $address->district = str_pad(substr($kladrCode, 0, 5), 13, '0');
            $address->city = str_pad(substr($kladrCode, 0, 8), 13, '0');
            $address->settlement = str_pad(substr($kladrCode, 0, 11), 13, '0');
        }
        // 5 уровень классификации, включая признак актуальности его наименования (последние 2 символа)
        if (strlen($kladrCode) >= 15) {
            $address->street = str_pad(substr($kladrCode, 0, 15), 17, '0');
        }
        
        // 6 уровень классификации
        if (strlen($kladrCode) >= 19) {
            $address->house = substr($kladrCode, 0, 19);
        }
        
        // 7 уровень классификации
        if (strlen($kladrCode) >= 23) {
            $address->flat = substr($kladrCode, 0, 23);
        }
        
        return $address;
    }
    
    /**
     *  Формирование строки адреса по принципу 9 запятых КЛАДР
     *
     * @param \App\Models\Base\Address $address
     *
     * @return string
     */
    public function generateStrAddressKLADRFormat(Address $address): string
    {
        $city = '';
        if ($address->city->name) {
            $city = $address->city->type . ' ' . $address->city->name;
        } else {
            if ($address->settlement->name) {
                $city = $address->settlement->type . ' ' . $address->settlement->name;
            }
        }
        
        $string =
            $address->country . ',' .
            $address->postcode . ',' .
            $address->region->type . ' ' . $address->region->name . ',' .
            $address->district->type . ' ' . $address->district->name . ',' .
            $city . ',' .
            $address->street->type . ' ' . $address->street->name . ',' .
            $address->house->type . ' ' . $address->house->name . ',' .
            $address->bulk->type_full . ' ' . $address->bulk->name . ',' .
            $address->flat->type . ' ' . $address->flat->name;
        
        return $string;
    }
    
    /**
     * @param \App\Models\Base\Address $address
     *
     * @return string
     */
    public function generateStrAddress(Address $address): string
    {
        $city = '';
        if ($address->city->name) {
            $city = $address->city->type . ' ' . $address->city->name;
        } else {
            if ($address->settlement->name) {
                $city = $address->settlement->type . ' ' . $address->settlement->name;
            }
        }
        
        $string = ($address->postcode) ? $address->postcode . ', ' : '';
        $string .= ($address->region->name !== $address->city->name) ? ($address->region->type . ' ' . $address->region->name) . ', ' : '';
        $string .= ($address->district->name) ? ($address->district->type . ' ' . $address->district->name . ', ') : '';
        $string .= $city ? ($city . ', ') : '';
        
        if ($address->city->name) {
            $string .= ($address->settlement->name) ? ($address->settlement->type . ' ' . $address->settlement->name . ', ') : '';
        }
        
        $string .= ($address->street->name) ? ($address->street->type . ' ' . $address->street->name . ', ') : '';
        $string .= ($address->house->name) ? ($address->house->type_full . ' ' . $address->house->name . ', ') : '';
        $string .= ($address->bulk->name) ? ($address->bulk->type_full . ' ' . $address->bulk->name . ', ') : '';
        $string .= ($address->flat->name) ? ($address->flat->type . ' ' . $address->flat->name . ', ') : '';
        
        if (strlen($string) > 2) {
            $string = substr($string, 0, -2);
        }
        
        return $string;
    }
    
    /**
     * @param string $address
     * @param int    $limit
     *
     * @return \Illuminate\Support\Collection
     */
    public function suggestAddresses(string $address, int $limit = 5): Collection
    {
        try {
            $result = DadataSuggest::suggest("address", ["query" => $address, "count" => $limit]);
        
            // костыль для случаев, когда находится только один результат
            if (array_key_exists('unrestricted_value', $result)) {
                $result[] = $result;
                unset($result['unrestricted_value'], $result['value'], $result['data']);
            }
        
            return collect($result)->map(function (array $item) {
                $origin = $item['unrestricted_value'] ?? $item['value'] ?? '';
                return $this->makeAddressFromDaData($origin, $item['data'] ?? []);
            });
        } catch (\Throwable $e) {
            if ($e->getMessage() === 'Empty result') {
                return new Collection();
            }
        }
    
        return new Collection();
    }
    
    /**
     * @param string $query
     * @param int    $limit
     *
     * @return \Illuminate\Support\Collection
     */
    public function suggestFmsUnit(string $query, int $limit = 5): Collection
    {
        try {
            $result = DadataSuggest::suggest("fms_unit", ["query" => $query, "count" => $limit]);
        
            # Если в suggestions один результат, то dadata возвращает один элемент без коллекции. Поэтому оборачиваем
            if (isset($result['value'])) {
                $result = [$result];
            }
        
            return collect(Arr::wrap($result))->map(function (array $item) {
                return ['name' => $item['value'], 'code' => $item['data']['code']];
            })->uniqueStrict(fn ($item) => $item['code']);
            
        } catch (\Throwable $e) {
            if ($e->getMessage() === 'Empty result') {
                return new Collection();
            }
        }
    
        return new Collection();
    }


    /**
     * @throws \ReflectionException
     * @throws GuzzleException
     */
    public function cleanAddress(string $address): Address
    {
        $service = new ClientClean();

        $daDataAddress = $service->cleanAddress($address);

        return $this->makeAddressFromDaData($address, $daDataAddress);
    }
    
}
