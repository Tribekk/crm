<?php

declare(strict_types=1);


namespace App\Source\FreeData\EgrulItSoft;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Class EgrulItSoftSource
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class EgrulItSoftSource
{
    private const HOST = 'https://egrul.itsoft.ru';

    /** @var string */
    private string $inn;

    /**
     * Инициализазация
     *
     * @param string $inn
     *
     * @return EgrulItSoftSource
     */
    public function init(string $inn): EgrulItSoftSource
    {
        $this->inn = $inn;

        return $this;
    }


    /**
     * Получить данные организации
     *
     */
    public function getInfo()
    {

        // /644900030504.json
        $guzzleClient = new Client(['verify' => false, 'timeout' => 60]);

        try {
            $response = $guzzleClient->request('POST', self::HOST . '/' . $this->inn . '.json', [
                'json' => [
                    'vyp3CaptchaToken' => null,
                    'page' => null,
                    'query' => $this->inn,
                    'region' => null,
                    'PreventChromeAutocomplete' => null,
                ],
            ])->getBody()->getContents();
            dd($response);
            $body = $response ? json_decode($response) : null;
        } catch (\Throwable $exception) {
            dd($exception);
            throw new NotFoundHttpException();
        }
        if ($body === false) {
            throw new NotFoundHttpException();
        }

        if (isset($body->{'СвИП'})) {
            return $this->prepareIp($body);
        }
        return $this->prepareUl($body);
    }

    public function prepareIp($data)
    {
        $company = new \stdClass();

        $company->status = 'ACTUAL';
        $company->egrulStatus = null;
        $company->egrulStatusName = null;
        $company->regionCode = null;
        $company->invalidAddress = null;
        if (isset($data->{'СвИП'}->{'СвПрекращ'})) {
            $company->status = 'LIQUIDATED';

            $company->egrulStatus = (int)$data->{'СвИП'}->{'СвПрекращ'}->{'СвСтатус'}->{'@attributes'}->{'КодСтатус'};
            $company->egrulStatusName = $data->{'СвИП'}->{'СвПрекращ'}->{'СвСтатус'}->{'@attributes'}->{'НаимСтатус'};
            $company->dateEnd = Carbon::parse($data->{'СвИП'}->{'СвПрекращ'}->{'СвСтатус'}->{'@attributes'}->{'ДатаПрекращ'})->format('Y-m-d');
        }

        if (isset($data->{'СвИП'}->{'СвСтатус'})) {
            $company->egrulStatus = (int)$data->{'СвИП'}->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'КодСтатусЮЛ'};
            $company->egrulStatusName = $data->{'СвИП'}->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'НаимСтатусЮЛ'};

            if (in_array($company->egrulStatus, [101, 107, 114, 117, 132, 801])) {
                $company->status = 'BAD';
            }
        }

        $company->inn = $data->{'СвИП'}->{'@attributes'}->{'ИННФЛ'};
        $company->ogrn = $data->{'СвИП'}->{'@attributes'}->{'ОГРНИП'};
        $company->okopf = $data->{'СвИП'}->{'@attributes'}->{'КодВидИП'};
        $company->okopfName = $data->{'СвИП'}->{'@attributes'}->{'НаимВидИП'};
        $company->registrationDate = Carbon::parse($data->{'СвИП'}->{'@attributes'}->{'ДатаОГРНИП'})->format('Y-m-d');


        $company->shortName = 'ИП ' . mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Фамилия'}, MB_CASE_TITLE, "UTF-8") . ' ' .
            mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Имя'}, MB_CASE_TITLE, "UTF-8") . ' ' .
            mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Отчество'}, MB_CASE_TITLE, "UTF-8");

        $company->fullName = $data->{'СвИП'}->{'@attributes'}->{'НаимВидИП'} . ' ' . mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Фамилия'}, MB_CASE_TITLE, "UTF-8") . ' ' .
            mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Имя'}, MB_CASE_TITLE, "UTF-8") . ' ' .
            mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Отчество'}, MB_CASE_TITLE, "UTF-8");

        if (isset($data->{'СвИП'}->{'СвОКВЭД'}, $data->{'СвИП'}->{'СвОКВЭД'}->{'СвОКВЭДОсн'})) {
            $company->okved = $this->prepareOkved($data->{'СвИП'}->{'СвОКВЭД'}->{'СвОКВЭДОсн'});
        }

        $company->additionalOkved = [];
        if (isset($data->{'СвИП'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'})) {
            if (is_array($data->{'СвИП'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'})) {
                foreach ($data->{'СвИП'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'} as $item) {
                    $company->additionalOkved [] = $this->prepareOkved($item);
                }
            } else {
                $company->additionalOkved [] = $this->prepareOkved($data->{'СвИП'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'});
            }

        }

        $regOrgan = new \stdClass();
        $regOrgan->code = $data->{'СвИП'}->{'СвРегОрг'}->{'@attributes'}->{'КодНО'};
        $regOrgan->name = $data->{'СвИП'}->{'СвРегОрг'}->{'@attributes'}->{'НаимНО'};
        $regOrgan->address = $data->{'СвИП'}->{'СвРегОрг'}->{'@attributes'}->{'АдрРО'};

        $company->regOrgan = $regOrgan;

        if (isset($data->{'СвИП'}->{'СвАдресЮЛ'})) {
            $addressStr = '';

            $address = new \stdClass();
            $address->id = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'@attributes'}->{'ИдНом'};
            $address->postcode = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'@attributes'}->{'Индекс'};
            $address->regionCode = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Регион'};
            $company->regionCode = $address->regionCode;

            $region = new \stdClass();
            $region->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаимРегион'};
            $region->region = $region;
            $addressStr .= $region->name . ', ';

            if ($address->regionCode !== '78') {
                $city = new \stdClass();
                $city->type = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаселенПункт'}->{'@attributes'}->{'Вид'};
                $city->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаселенПункт'}->{'@attributes'}->{'Наим'};
                $address->city = $city;
                $addressStr .= $city->type . ' ' . $city->name . ', ';
            } else {
                $city = new \stdClass();
                $city->type = null;
                $city->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаимРегион'};
                $address->city = $city;
                $addressStr .= $city->type . ' ' . $city->name . ', ';
            }


            $street = new \stdClass();
            $street->type = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлУлДорСети'}->{'@attributes'}->{'Тип'};
            $street->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлУлДорСети'}->{'@attributes'}->{'Наим'};
            $address->street = $street;
            $addressStr .= $street->type . ' ' . $street->name . ', ';

            if (!is_array($data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'})) {
                $house = new \stdClass();
                $house->type = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}->{'@attributes'}->{'Тип'};
                $house->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}->{'@attributes'}->{'Номер'};
                $address->house = $house;
                $addressStr .= $house->type . ' ' . $house->name . ', ';
            } else {
                $house = new \stdClass();
                $house->type = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[0]->{'@attributes'}->{'Тип'};
                $house->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[0]->{'@attributes'}->{'Номер'};

                $addressStr .= $house->type . ' ' . $house->name . ', ';

                $house->extended = new \stdClass();
                $house->extended->type = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[1]->{'@attributes'}->{'Тип'};
                $house->extended->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[1]->{'@attributes'}->{'Номер'};
                $address->house = $house;
                $addressStr .= $house->extended->type . ' ' . $house->extended->name . ', ';
            }

            if (isset($data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещЗдания'})) {
                $bulk = new \stdClass();
                $bulk->type = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещЗдания'}->{'@attributes'}->{'Тип'};
                $bulk->name = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещЗдания'}->{'@attributes'}->{'Номер'};
                $address->bulk = $bulk;
                $addressStr .= $bulk->type . ' ' . $bulk->name . ', ';
            }

            $address->str = $addressStr;
            $company->address = $address;
        } else {
            $company->address = null;
        }

        if (isset($data->{'СвИП'}->{'СвАдресЮЛ'}) && isset($data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'})) {
            $company->invalidAddress = new \stdClass();
            $company->invalidAddress->code = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'}->{'@attributes'}->{'ПризнНедАдресЮЛ'};
            $company->invalidAddress->text = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'}->{'@attributes'}->{'ТекстНедАдресЮЛ'};
            $company->invalidAddress->date = $data->{'СвИП'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'};
        }

        $company->email = isset($data->{'СвИП'}->{'СвАдрЭлПочты'}) ? mb_strtolower($data->{'СвИП'}->{'СвАдрЭлПочты'}->{'@attributes'}->{'E-mail'}) : null;

        $director = new \stdClass();
        $director->type = 'PERSON';
        $director->inn = $data->{'СвИП'}->{'@attributes'}->{'ИННФЛ'};
        $director->dateStart = $company->registrationDate;
        $director->lastName = mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Фамилия'}, MB_CASE_TITLE, "UTF-8");
        $director->firstName = mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Имя'}, MB_CASE_TITLE, "UTF-8");
        $director->middleName = mb_convert_case($data->{'СвИП'}->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Отчество'}, MB_CASE_TITLE, "UTF-8");
        $director->fio = $director->lastName . ' ' . $director->firstName . ' ' . $director->middleName;
        $director->gender = $data->{'СвИП'}->{'СвФЛ'}->{'@attributes'}->{'Пол'} == 1 ? 'MALE' : 'FEMALE';
        $director->position = null;

        $company->directors = [$director];
        $company->founders = [];

        $company->licenses = $this->getLicences($data->{'СвИП'});
        $company->msp = $this->getMsp($data);

        return $company;
    }

    public function prepareUl($data)
    {
        $company = new \stdClass();

        $company->status = 'ACTUAL';
        $company->egrulStatus = null;
        $company->egrulStatusName = null;
        $company->invalidAddress = null;
        if (isset($data->{'СвЮЛ'}->{'СвПрекрЮЛ'})) {
            $company->status = 'LIQUIDATED';
            $company->date_end = Carbon::parse($data->{'СвЮЛ'}->{'СвПрекрЮЛ'}->{'@attributes'}->{'ДатаПрекрЮЛ'})->format('Y-m-d');
        }

        if (isset($data->{'СвЮЛ'}->{'СвСтатус'})) {
            $company->egrulStatus = $data->{'СвЮЛ'}->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'КодСтатусЮЛ'};
            $company->egrulStatusName = $data->{'СвЮЛ'}->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'НаимСтатусЮЛ'};

            if (in_array($company->egrulStatus, [101, 107, 114, 117, 132, 801])) {
                $company->status = 'BAD';
            }
        }

        $company->inn = $data->{'СвЮЛ'}->{'@attributes'}->{'ИНН'} ?? $this->inn;

        $company->kpp = $data->{'СвЮЛ'}->{'@attributes'}->{'КПП'} ?? null;
        $company->ogrn = $data->{'СвЮЛ'}->{'@attributes'}->{'ОГРН'};
        $company->okopf = $data->{'СвЮЛ'}->{'@attributes'}->{'КодОПФ'} ?? null;
        $company->okopfName = $data->{'СвЮЛ'}->{'@attributes'}->{'ПолнНаимОПФ'} ?? null;
        $company->registrationDate = Carbon::parse($data->{'СвЮЛ'}->{'@attributes'}->{'ДатаОГРН'})->format('Y-m-d');

        $company->fullName = $data->{'СвЮЛ'}->{'СвНаимЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};

        if (isset($data->{'СвЮЛ'}->{'СвНаимЮЛ'}->{'@attributes'}->{'НаимЮЛСокр'})) {
            $company->shortName = $data->{'СвЮЛ'}->{'СвНаимЮЛ'}->{'@attributes'}->{'НаимЮЛСокр'};
        } else {
            $company->shortName = $data->{'СвЮЛ'}->{'СвНаимЮЛ'}->{'СвНаимЮЛСокр'}->{'@attributes'}->{'НаимСокр'} ?? null;
        }

        if (isset($data->{'СвЮЛ'}->{'СвОКВЭД'})) {
            $company->okved = $this->prepareOkved($data->{'СвЮЛ'}->{'СвОКВЭД'}->{'СвОКВЭДОсн'});
        }

        $company->additionalOkved = [];

        if (isset($data->{'СвЮЛ'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'})) {
            if (is_array($data->{'СвЮЛ'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'})) {
                foreach ($data->{'СвЮЛ'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'} as $item) {
                    $company->additionalOkved [] = $this->prepareOkved($item);
                }
            } else {
                $company->additionalOkved [] = $this->prepareOkved($data->{'СвЮЛ'}->{'СвОКВЭД'}->{'СвОКВЭДДоп'});
            }

        }

        $regOrgan = new \stdClass();

        $regOrgan->code = $data->{'СвЮЛ'}->{'СвРегОрг'}->{'@attributes'}->{'КодНО'};
        $regOrgan->name = $data->{'СвЮЛ'}->{'СвРегОрг'}->{'@attributes'}->{'НаимНО'};
        $regOrgan->address = $data->{'СвЮЛ'}->{'СвРегОрг'}->{'@attributes'}->{'АдрРО'};

        $company->regOrgan = $regOrgan;

        if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'})) {
            $address = new \stdClass();
            $addressStr = '';
            $address->fiasId = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'@attributes'}->{'ИдНом'};
            $address->postcode = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'@attributes'}->{'Индекс'} ?? null;
            $address->regionCode = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Регион'};
            $company->regionCode = $address->regionCode;

            $region = new \stdClass();
            $region->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаимРегион'};
            $addressStr .= $region->name . ', ';
            $region->region = $region;


            if ($address->regionCode !== '78' && $address->regionCode !== '77' && isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаселенПункт'})) {
                $city = new \stdClass();
                $city->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаселенПункт'}->{'@attributes'}->{'Вид'};
                $city->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаселенПункт'}->{'@attributes'}->{'Наим'};
                $address->city = $city;
                $addressStr .= $city->type . ' ' . $city->name . ', ';
            } else {
                if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ГородСелПоселен'})) {
                    $city = new \stdClass();
                    $city->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ГородСелПоселен'}->{'@attributes'}->{'ВидКод'};
                    $city->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ГородСелПоселен'}->{'@attributes'}->{'Наим'};
                    $address->city = $city;
                    $addressStr .= $city->type . ' ' . $city->name . ', ';
                }
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлУлДорСети'})) {
                $street = new \stdClass();
                $street->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлУлДорСети'}->{'@attributes'}->{'Тип'};
                $street->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлУлДорСети'}->{'@attributes'}->{'Наим'};
                $address->street = $street;
                $addressStr .= $street->type . ' ' . $street->name . ', ';
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлПланСтруктур'})) {
                $street = new \stdClass();
                $street->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлПланСтруктур'}->{'@attributes'}->{'Тип'};
                $street->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлПланСтруктур'}->{'@attributes'}->{'Наим'};
                $address->street = $street;
                $addressStr .= $street->type . ' ' . $street->name . ', ';
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'})) {
                if (!is_array($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'})) {
                    $house = new \stdClass();
                    $house->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}->{'@attributes'}->{'Тип'};
                    $house->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}->{'@attributes'}->{'Номер'};
                    $address->house = $house;
                    $addressStr .= $house->type . ' ' . $house->name . ', ';
                } else {
                    $house = new \stdClass();
                    $house->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[0]->{'@attributes'}->{'Тип'};
                    $house->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[0]->{'@attributes'}->{'Номер'};

                    $addressStr .= $house->type . ' ' . $house->name . ', ';

                    $house->extended = new \stdClass();
                    $house->extended->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[1]->{'@attributes'}->{'Тип'};
                    $house->extended->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}[1]->{'@attributes'}->{'Номер'};

                    $addressStr .= $house->extended->type . ' ' . $house->extended->name . ', ';
                    $address->house = $house;
                }
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещЗдания'})) {
                $bulk = new \stdClass();
                $bulk->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещЗдания'}->{'@attributes'}->{'Тип'};
                $bulk->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещЗдания'}->{'@attributes'}->{'Номер'};
                $address->bulk = $bulk;
                $addressStr .= $bulk->type . ' ' . $bulk->name . ', ';
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещКвартиры'})) {
                $flat = new \stdClass();
                $flat->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещКвартиры'}->{'@attributes'}->{'Тип'};
                $flat->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ПомещКвартиры'}->{'@attributes'}->{'Номер'};
                $address->flat = $flat;
                $addressStr .= $flat->type . ' ' . $flat->name . ', ';
            }

            $address->str = $addressStr;
            $company->address = $address;
        } elseif (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'})) {
            $addressStr = '';
            $address = new \stdClass();
            $address->kladrId = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'КодАдрКладр'} ?? null;
            $address->postcode = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Индекс'} ?? null;
            $address->regionCode = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'КодРегион'} ?? null;
            $company->regionCode = $address->regionCode;


            $region = new \stdClass();
            $region->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Регион'}->{'@attributes'}->{'НаимРегион'};
            $region->region = $region;

            $addressStr .= $region->name . ', ';

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Город'})) {
                $city = new \stdClass();
                $city->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Город'}->{'@attributes'}->{'ТипГород'};
                $city->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Город'}->{'@attributes'}->{'НаимГород'};
                $address->city = $city;

                $addressStr .= $city->type . ' ' . $city->name . ', ';
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Улица'})) {
                $street = new \stdClass();
                $street->type = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Улица'}->{'@attributes'}->{'ТипУлица'};
                $street->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Улица'}->{'@attributes'}->{'НаимУлица'};
                $address->street = $street;

                $addressStr .= $street->type . ' ' . $street->name . ', ';
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Дом'})) {
                $house = new \stdClass();
                $house->type = null;
                $house->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Дом'};
                $address->house = $house;

                $addressStr .= $house->type . ' ' . $house->name . ', ';
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Корпус'})) {
                $bulk = new \stdClass();
                $bulk->type = null;
                $bulk->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Корпус'};
                $address->bulk = $bulk;

                $addressStr .= $bulk->type . ' ' . $bulk->name . ', ';
            }

            if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Кварт'})) {
                $flat = new \stdClass();
                $flat->type = null;
                $flat->name = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Кварт'};
                $address->flat = $flat;

                $addressStr .= $flat->type . ' ' . $flat->name . ', ';
            }

            $address->str = $addressStr;
            $company->address = $address;
        }

        if (isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}) && isset($data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'})) {
            $company->invalidAddress = new \stdClass();
            $company->invalidAddress->code = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'}->{'@attributes'}->{'ПризнНедАдресЮЛ'};
            $company->invalidAddress->text = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'}->{'@attributes'}->{'ТекстНедАдресЮЛ'};
            $company->invalidAddress->date = $data->{'СвЮЛ'}->{'СвАдресЮЛ'}->{'СвНедАдресЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'};
        }


        $company->email = isset($data->{'СвЮЛ'}->{'СвАдрЭлПочты'}) ? mb_strtolower($data->{'СвЮЛ'}->{'СвАдрЭлПочты'}->{'@attributes'}->{'E-mail'}) : null;

        $company->capital = isset($data->{'СвЮЛ'}->{'СвУстКап'}->{'@attributes'}->{'СумКап'}) ? $data->{'СвЮЛ'}->{'СвУстКап'}->{'@attributes'}->{'СумКап'} : null;


        $company->directors = $this->getDirectors($data->{'СвЮЛ'});
        $company->founders = $this->getFounders($data->{'СвЮЛ'});

        foreach ($company->founders as $founder) {
            if (empty($founder->sharePercent) && !empty($founder->shareSum) && $founder->shareSum === $company->capital) {
                $founder->sharePercent = 100;
            }
        }

        $company->licenses = $this->getLicences($data->{'СвЮЛ'});
        $company->msp = $this->getMsp($data);


        return $company;
    }

    private function getDirectors($object)
    {
        $directors = [];
        if (isset($object->{'СвУпрОрг'})) {
            $director = new \stdClass();

            $director->type = 'ORGANIZATION';
            $director->inn = $object->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'};
            $director->ogrn = $object->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'};
            $director->fullName = $object->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
            $director->dateStart = Carbon::parse($object->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

            $directors [] = $director;
        }

        if (!isset($object->{'СведДолжнФЛ'})) {
            return $directors;
        }

        $parseDirector = function ($object) {
            $director = new \stdClass();
            $director->type = 'PERSON';
            $director->inn = $object->{'СвФЛ'}->{'@attributes'}->{'ИННФЛ'} ?? null;
            $director->lastName = mb_convert_case($object->{'СвФЛ'}->{'@attributes'}->{'Фамилия'}, MB_CASE_TITLE, "UTF-8");
            $director->firstName = mb_convert_case($object->{'СвФЛ'}->{'@attributes'}->{'Имя'}, MB_CASE_TITLE, "UTF-8");
            $director->middleName = isset($object->{'СвФЛ'}->{'@attributes'}->{'Отчество'}) ? mb_convert_case($object->{'СвФЛ'}->{'@attributes'}->{'Отчество'}, MB_CASE_TITLE, "UTF-8") : null;
            $director->fio = $director->lastName . ' ' . $director->firstName . ' ' . $director->middleName;
            $director->dateStart = Carbon::parse($object->{'СвФЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');
            $director->position = mb_convert_case($object->{'СвДолжн'}->{'@attributes'}->{'НаимДолжн'}, MB_CASE_TITLE, "UTF-8");
            if (isset($object->{'СвПолФЛ'})) {
                $director->gender = $object->{'СвПолФЛ'}->{'@attributes'}->{'Пол'} == 1 ? 'MALE' : 'FEMALE';
            } else {
                $director->gender = null;
            }

            if (isset($object->{'СвГраждФЛ'})) {
                $director->code = $object->{'СвГраждФЛ'}->{'@attributes'}->{'КодГражд'};
                $director->country = $object->{'СвГраждФЛ'}->{'@attributes'}->{'НаимСтран'} ?? null;
            }

            return $director;
        };

        if (!is_array($object->{'СведДолжнФЛ'})) {
            $directors [] = $parseDirector($object->{'СведДолжнФЛ'});
        } else {
            foreach ($object->{'СведДолжнФЛ'} as $item) {
                $directors [] = $parseDirector($item);
            }
        }

        return $directors;
    }

    private function getFounders($object)
    {
        if (!isset($object->{'СвУчредит'})) {
            return [];
        }

        $founders = [];
        if (isset($object->{'СвУчредит'}->{'УчрФЛ'})) {
            if (is_array($object->{'СвУчредит'}->{'УчрФЛ'})) {
                foreach ($object->{'СвУчредит'}->{'УчрФЛ'} as $founderData) {
                    $founders [] = $this->prepareFounderPerson($founderData);
                }
            } else {
                $founders [] = $this->prepareFounderPerson($object->{'СвУчредит'}->{'УчрФЛ'});
            }
        }

        if (isset($object->{'СвУчредит'}->{'УчрРФСубМО'})) {
            // https://egrul.itsoft.ru/4700000395.json УчрРФСубМО array
            if (is_array($object->{'СвУчредит'}->{'УчрРФСубМО'})) {
                foreach ($object->{'СвУчредит'}->{'УчрРФСубМО'} as $subjectRf) {
                    if ($subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'КодУчрРФСубМО'} == 2) {
                        $founder = new \stdClass();

                        $founder->type = 'STATE';
                        $founder->okms = '643';
                        $founder->country = 'РОССИЯ';

                        $founder->dateStart = Carbon::parse($subjectRf->{'ГРНДатаПерв'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');
                        $founder->regionCode = $subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'КодРегион'} ?? null;
                        $founder->subjectCode = $subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'КодУчрРФСубМО'} ?? null;
                        $founder->regionName = $subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'НаимРегион'} ?? null;

                        if (isset($subjectRf->{'СвОргОсущПр'})) {
                            if (is_array($subjectRf->{'СвОргОсущПр'})) {
                                foreach ($subjectRf->{'СвОргОсущПр'} as $item) {

                                    $founder->type = 'ORGANIZATION';
                                    $founder->okms = '643';
                                    $founder->country = 'РОССИЯ';

                                    $founder->fullName = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
                                    $founder->dateStart = Carbon::parse($item->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

                                    $founder->inn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
                                    $founder->ogrn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;
                                    $founders [] = $founder;
                                }
                            } else {
                                $founder->type = 'ORGANIZATION';
                                $founder->okms = '643';
                                $founder->country = 'РОССИЯ';

                                $founder->fullName = $subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
                                $founder->dateStart = Carbon::parse($subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

                                $founder->inn = $subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
                                $founder->ogrn = $subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;
                            }
                        } else {
                            if (isset($subjectRf->{'ДоляУстКап'})) {
                                $founder->shareSum = (float)$subjectRf->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'};

                                if (isset($subjectRf->{'ДоляУстКап'}->{'РазмерДоли'})) {
                                    if (isset($subjectRf->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробДесят'})) {
                                        $founder->sharePercent = (float)$subjectRf->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробДесят'} * 100;
                                    } else {
                                        $founder->sharePercent = (float)$subjectRf->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'};
                                    }
                                }
                            }

                            $founders [] = $founder;
                        }

                    }
                }
            } else {
                $subjectRf = $object->{'СвУчредит'}->{'УчрРФСубМО'};
                if ($subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'КодУчрРФСубМО'} == 2) {
                    $founder = new \stdClass();

                    $founder->type = 'STATE';
                    $founder->okms = '643';
                    $founder->country = 'РОССИЯ';

                    $founder->dateStart = Carbon::parse($subjectRf->{'ГРНДатаПерв'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');
                    $founder->regionCode = $subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'КодРегион'} ?? null;
                    $founder->subjectCode = $subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'КодУчрРФСубМО'} ?? null;
                    $founder->regionName = $subjectRf->{'ВидНаимУчр'}->{'@attributes'}->{'НаимРегион'} ?? null;

                    if (isset($subjectRf->{'СвОргОсущПр'})) {
                        if (is_array($subjectRf->{'СвОргОсущПр'})) {
                            foreach ($subjectRf->{'СвОргОсущПр'} as $item) {

                                $founder->type = 'ORGANIZATION';
                                $founder->okms = '643';
                                $founder->country = 'РОССИЯ';

                                $founder->fullName = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
                                $founder->dateStart = Carbon::parse($item->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

                                $founder->inn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
                                $founder->ogrn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;
                                $founders [] = $founder;
                            }
                        } else {
                            $founder->type = 'ORGANIZATION';
                            $founder->okms = '643';
                            $founder->country = 'РОССИЯ';

                            $founder->fullName = $subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
                            $founder->dateStart = Carbon::parse($subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

                            $founder->inn = $subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
                            $founder->ogrn = $subjectRf->{'СвОргОсущПр'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;
                        }
                    } else {
                        if (isset($subjectRf->{'ДоляУстКап'})) {
                            $founder->shareSum = (float)$subjectRf->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'};

                            if (isset($subjectRf->{'ДоляУстКап'}->{'РазмерДоли'})) {
                                if (isset($subjectRf->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробДесят'})) {
                                    $founder->sharePercent = (float)$subjectRf->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробДесят'} * 100;
                                } else {
                                    $founder->sharePercent = (float)$subjectRf->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'};
                                }
                            }
                        }

                        $founders [] = $founder;
                    }

                }
            }

            // https://egrul.itsoft.ru/7830000970.json  СвОргОсущПр array
            // https://egrul.itsoft.ru/7840379186.json  СвОргОсущПр object

            // Если организация находится под управлением гос органа
            // Сохраняем Регион который владеет


            /*if (isset($subjectRf->{'СвОргОсущПр'})) {
                if (is_array($subjectRf->{'СвОргОсущПр'})) {
                    foreach ($subjectRf->{'СвОргОсущПр'} as $item) {
                        $founders [] = $this->prepareFounderRfSubject($item);
                    }
                } else {
                    $founders [] = $this->prepareFounderRfSubject($subjectRf->{'СвОргОсущПр'});
                }
            }*/
        }

        // учред иносранное лицо
        if (isset($object->{'СвУчредит'}->{'УчрЮЛИн'})) {
            // https://egrul.itsoft.ru/4700000395.json

            if (is_array($object->{'СвУчредит'}->{'УчрЮЛИн'})) {
                foreach ($object->{'СвУчредит'}->{'УчрЮЛИн'} as $item) {
                    $founder = new \stdClass();

                    $founder->type = 'ORGANIZATION';

                    $founder->fullName = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
                    $founder->dateStart = Carbon::parse($item->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

                    $founder->inn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
                    $founder->ogrn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;

                    $founder->okms = $item->{'СвРегИн'}->{'@attributes'}->{'ОКСМ'};
                    $founder->country = $item->{'СвРегИн'}->{'@attributes'}->{'НаимСтран'};
                    $founder->reg_number = $item->{'СвРегИн'}->{'@attributes'}->{'РегНомер'};

                    if (isset($item->{'ДоляУстКап'})) {
                        $founder->shareSum = (float)$item->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'};

                        if (isset($item->{'ДоляУстКап'}->{'РазмерДоли'})) {
                            if (isset($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'})) {
                                $founder->sharePercent = (float)$item->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'};
                            } elseif (isset($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'})) {
                                $founder->sharePercent = ((float)$item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'} / (float)$item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Знаменат'}) * 100;
                            }
                        }
                    }

                    $founders [] = $founder;
                }
            } else {
                $founder = new \stdClass();

                $founder->type = 'ORGANIZATION';

                $founder->fullName = $object->{'СвУчредит'}->{'УчрЮЛИн'}->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
                $founder->dateStart = Carbon::parse($object->{'СвУчредит'}->{'УчрЮЛИн'}->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

                $founder->inn = $object->{'СвУчредит'}->{'УчрЮЛИн'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
                $founder->ogrn = $object->{'СвУчредит'}->{'УчрЮЛИн'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;

                $founder->okms = $object->{'СвУчредит'}->{'УчрЮЛИн'}->{'СвРегИн'}->{'@attributes'}->{'ОКСМ'};
                $founder->country = $object->{'СвУчредит'}->{'УчрЮЛИн'}->{'СвРегИн'}->{'@attributes'}->{'НаимСтран'};
                $founder->reg_number = $object->{'СвУчредит'}->{'УчрЮЛИн'}->{'СвРегИн'}->{'@attributes'}->{'РегНомер'};

                if (isset($object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'})) {
                    $founder->shareSum = (float)$object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'};

                    if (isset($object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'}->{'РазмерДоли'})) {
                        if (isset($object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'})) {
                            $founder->sharePercent = (float)$object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'};
                        } elseif (isset($object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'})) {
                            $founder->sharePercent = ((float)$object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'} / (float)$object->{'СвУчредит'}->{'УчрЮЛИн'}->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Знаменат'}) * 100;
                        }
                    }
                }

                $founders [] = $founder;
            }
        }

        return $founders;
    }

    private function prepareFounderRfSubject($object)
    {
        $founder = new \stdClass();

        $founder->type = 'ORGANIZATION';

        $founder->fullName = $object->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'};
        $founder->dateStart = Carbon::parse($object->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

        /*if ($founder->fullName !== 'ПРАВИТЕЛЬСТВО РОССИЙСКОЙ ФЕДЕРАЦИИ') {
            $founder->inn = $object->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
            $founder->ogrn = $object->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;
        } else {
            $founder->inn = '1';
        }*/
        $founder->inn = $object->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? '1';
        $founder->ogrn = $object->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;

        return $founder;
    }

    private function prepareFounderPerson($object)
    {
        if (isset($object->{'ОгрДосСв'}) && !isset($object->{'СвФЛ'})) {
            return null;
        }
        $founder = new \stdClass();
        $founder->type = 'PERSON';
        $founder->lastName = mb_convert_case($object->{'СвФЛ'}->{'@attributes'}->{'Фамилия'}, MB_CASE_TITLE, "UTF-8");
        $founder->firstName = mb_convert_case($object->{'СвФЛ'}->{'@attributes'}->{'Имя'}, MB_CASE_TITLE, "UTF-8");
        $founder->middleName = isset($object->{'СвФЛ'}->{'@attributes'}->{'Отчество'}) ? mb_convert_case($object->{'СвФЛ'}->{'@attributes'}->{'Отчество'}, MB_CASE_TITLE, "UTF-8") : null;
        $founder->fio = $founder->lastName . ' ' . $founder->firstName . ($founder->middleName !== null ? (' ' . $founder->middleName) : '');

        // Учред может быть представитель другой страны, и у него нет ИНН
        $founder->inn = $object->{'СвФЛ'}->{'@attributes'}->{'ИННФЛ'} ?? null;
        $founder->dateStart = Carbon::parse($object->{'СвФЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');

        if (isset($object->{'СведДолжнФЛ'}->{'СвГраждФЛ'})) {
            $founder->code = $object->{'СведДолжнФЛ'}->{'СвГраждФЛ'}->{'@attributes'}->{'КодГражд'};
            $founder->country = $object->{'СведДолжнФЛ'}->{'СвГраждФЛ'}->{'@attributes'}->{'НаимСтран'} ?? 'РОССИЯ';
        } else {
            $founder->code = '1';
            $founder->country = 'РОССИЯ';
        }

        if (isset($object->{'СвПолФЛ'})) {
            $founder->gender = $object->{'СвПолФЛ'}->{'@attributes'}->{'Пол'} == 1 ? 'MALE' : 'FEMALE';
        }

        if (isset($object->{'ДоляУстКап'})) {
            $founder->shareSum = (float)$object->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'};

            if (isset($object->{'ДоляУстКап'}->{'РазмерДоли'})) {
                if (isset($object->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'})) {
                    $founder->sharePercent = (float)$object->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'};
                } elseif (isset($object->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'})) {
                    $founder->sharePercent = ((float)$object->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'} / (float)$object->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Знаменат'}) * 100;
                }
            }
        }

        return $founder;
    }

    private function getMsp($object)
    {
        if (isset($object->{'fin'}->{'msp'})) {
            if (!is_array($object->{'fin'}->{'msp'})) {
                $msp = new \stdClass();
                $msp->category = isset($object->{'fin'}->{'msp'}) ? (int)$object->{'fin'}->{'msp'}->{'@attributes'}->{'cat'} : null;
                $msp->date = isset($object->{'fin'}->{'msp'}) ? Carbon::parse($object->{'fin'}->{'msp'}->{'@attributes'}->{'inc_date'})->format('Y-m-d') : null;
            } else {
                $msp = new \stdClass();
                $msp->category = isset($object->{'fin'}->{'msp'}[0]) ? (int)$object->{'fin'}->{'msp'}[0]->{'@attributes'}->{'cat'} : null;
                $msp->date = isset($object->{'fin'}->{'msp'}[0]) ? Carbon::parse($object->{'fin'}->{'msp'}[0]->{'@attributes'}->{'inc_date'})->format('Y-m-d') : null;
            }
            $msp->title = match ($msp->category) {
                1 => 'Микропредприятия', // 9715361837 aprove
                2 => 'Малые предприятия',
                3 => 'Средние предприятия',
            };

            return $msp;
        }

        return null;
    }

    private function getLicences($object)
    {
        $licenses = [];

        $prepareLicence = function ($object) {
            $licenseObject = new \stdClass();

            $licenseObject->number = $object->{'@attributes'}->{'НомЛиц'};
            $licenseObject->date = isset($object->{'@attributes'}->{'ДатаЛиц'}) ? Carbon::parse($object->{'@attributes'}->{'ДатаЛиц'})->format('Y-m-d') : null;
            $licenseObject->dateStart = isset($object->{'@attributes'}->{'ДатаНачЛиц'}) ? Carbon::parse($object->{'@attributes'}->{'ДатаНачЛиц'})->format('Y-m-d') : null;
            $licenseObject->dateEnd = isset($object->{'@attributes'}->{'ДатаОкончЛиц'}) ? Carbon::parse($object->{'@attributes'}->{'ДатаОкончЛиц'})->format('Y-m-d') : null;
            $licenseObject->name = is_array($object->{'НаимЛицВидДеят'}) ? implode(';', $object->{'НаимЛицВидДеят'}) : $object->{'НаимЛицВидДеят'};
            $licenseObject->regOrganName = $object->{'ЛицОргВыдЛиц'} ?? null;

            return $licenseObject;
        };

        if (isset($object->{'СвЛицензия'}) && !isset($object->{'СвЛицензия'}->{'ОгрДосСв'})) {
            if (is_array($object->{'СвЛицензия'})) {
                foreach ($object->{'СвЛицензия'} as $license) {
                    $licenses [] = $prepareLicence($license);
                }
            } else {
                $licenses [] = $prepareLicence($object->{'СвЛицензия'});
            }
        }
        return $licenses;
    }

    private function prepareOkved($object)
    {
        $okved = new \stdClass();
        $okved->code = $object->{'@attributes'}->{'КодОКВЭД'};
        $okved->name = $object->{'@attributes'}->{'НаимОКВЭД'};

        if (isset($object->{'ГРНДата'})) {
            $okved->date = Carbon::parse($object->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');
            $okved->grn = $object->{'ГРНДата'}->{'@attributes'}->{'ГРН'};
        }
        if (isset($object->{'ГРНИПДата'})) {
            $okved->date = Carbon::parse($object->{'ГРНИПДата'}->{'@attributes'}->{'ДатаЗаписи'})->format('Y-m-d');
            $okved->grn = $object->{'ГРНИПДата'}->{'@attributes'}->{'ГРНИП'};
        }

        return $okved;
    }
}
