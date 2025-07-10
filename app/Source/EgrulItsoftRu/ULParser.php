<?php

namespace App\Source\EgrulItsoftRu;

use App\Source\EgrulItsoftRu\Dto\CompanyDto;
use App\Source\Telegram\TelegramSource;
use Carbon\Carbon;

class ULParser extends AbstractParser
{
    public function parse(): CompanyDto
    {
        $dto = new CompanyDto();
        $dto->status = $this->statusParse();
        $dto->egrulStatusName = $this->egrulStatusNameParse();
        $dto->legalForm = ($this->content->{'@attributes'}->{'ПолнНаимОПФ'} ?? null);
        $dto->fullName = $this->fullNameParse();
        $dto->shortName = $this->shortNameParse();
        $dto->registrationDate = $this->registrationDateParse();
        $dto->dateEnd = $this->dateEndDateParse();
        $dto->inn = ($this->content->{'@attributes'}->{'ИНН'} ?? null);
        $dto->ogrn = ($this->content->{'@attributes'}->{'ОГРН'} ?? null);
        $dto->kpp = ($this->content->{'@attributes'}->{'КПП'} ?? null);
        $dto->okopf = ($this->content->{'@attributes'}->{'КодОПФ'} ?? null);
        $dto->okved = ($this->content->{'СвОКВЭД'}->{'СвОКВЭДОсн'}->{'@attributes'}->{'КодОКВЭД'} ?? null);
        $dto->okvedDescription = ($this->content->{'СвОКВЭД'}->{'СвОКВЭДОсн'}->{'@attributes'}->{'НаимОКВЭД'} ?? null);
        $dto->address = $this->addressParse();
        $dto->regionCode = $this->regionCodeParse();
        $dto->contactEmail = mb_strtolower($this->content->{'СвАдрЭлПочты'}->{'@attributes'}->{'E-mail'} ?? null);
        $dto->directors = ULDirectorsParser::parse($this->content);
        $dto->founders = ULFoundersParser::parse($this->content);

        // TODO: надо таких найти мне для отладки
        if ($dto->directors->count() > 1) {
            TelegramSource::send(
                env('ADMIN_TG_ID', null),
                "Вот тут много директоров: {$dto->inn}"
            );
        }
        dd($dto);
        return $dto;
    }

    /**
     * @return string
     */
    private function statusParse(): string
    {
        if (isset($this->content->{'СвПрекрЮЛ'})) {
            return 'LIQUIDATED';
        }
        if (isset($this->content->{'СвСтатус'})) {
            $egrulStatus = (int)($this->content->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'КодСтатусЮЛ'} ?? null);
            if (in_array($egrulStatus, [101, 107, 114, 117, 132, 801])) {
                return 'BAD';
            }
        }
        return 'ACTUAL';
    }

    /**
     * @return ?string
     */
    private function egrulStatusNameParse(): ?string
    {
        $status = null;
        if (isset($this->content->{'СвПрекрЮЛ'})) {
            $status = $this->content->{'СвПрекрЮЛ'}->{'СпПрекрЮЛ'}->{'@attributes'}->{'НаимСпПрекрЮЛ'} ?? null;
        }
        if (isset($this->content->{'СвСтатус'})) {
            $status = $this->content->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'НаимСтатусЮЛ'} ?? null;
        }
        return $status;
    }

    /**
     * @return ?string
     */
    private function fullNameParse(): ?string
    {
        return ($this->content->{'СвНаимЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'} ?? null)
            ?? ($this->content->{'СвНаимЮЛ'}->{'@attributes'}->{'НаимЮЛСокр'} ?? null)
            ?? ($this->content->{'СвНаимЮЛ'}->{'СвНаимЮЛСокр'}->{'@attributes'}->{'НаимСокр'} ?? null)
            ?? null;
    }

    /**
     * @return ?string
     */
    private function shortNameParse(): ?string
    {
        return ($this->content->{'СвНаимЮЛ'}->{'@attributes'}->{'НаимЮЛСокр'} ?? null)
            ?? ($this->content->{'СвНаимЮЛ'}->{'СвНаимЮЛСокр'}->{'@attributes'}->{'НаимСокр'} ?? null)
            ?? ($this->content->{'СвНаимЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'} ?? null)
            ?? null;
    }

    /**
     * @return ?Carbon
     */
    private function registrationDateParse(): ?Carbon
    {
        if (empty($this->content->{'@attributes'}->{'ДатаОГРН'} ?? null)) {
            return null;
        }
        return Carbon::parse($this->content->{'@attributes'}->{'ДатаОГРН'});
    }

    /**
     * @return ?Carbon
     */
    private function dateEndDateParse(): ?Carbon
    {
        if (empty($this->content->{'СвПрекрЮЛ'}->{'@attributes'}->{'ДатаПрекрЮЛ'} ?? null)) {
            return null;
        }
        return Carbon::parse($this->content->{'СвПрекрЮЛ'}->{'@attributes'}->{'ДатаПрекрЮЛ'});
    }

    /**
     * @return ?string
     */
    private function addressParse(): ?string
    {
        $data = [
            'postalCode' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'@attributes'}->{'Индекс'}
                ?? $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'Индекс'}
                    ?? null,
            'region' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаимРегион'}
                ?? $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Регион'}->{'@attributes'}->{'НаимРегион'}
                    ?? null,
            'regionType' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ТипРегион'}
                ?? $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Регион'}->{'@attributes'}->{'ТипРегион'}
                    ?? null,
            'district' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'МуниципРайон'}->{'@attributes'}->{'Наим'}
                ?? $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Район'}->{'@attributes'}->{'НаимРайон'}
                    ?? null,
            'districtType' => $this->districtTypeParse(),
            'city' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ГородСелПоселен'}->{'@attributes'}->{'Наим'}
                ?? $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Город'}->{'@attributes'}->{'НаимГород'}
                    ?? null,
            'cityType' => $this->cityTypeParse(),
            'settlement' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаселенПункт'}->{'@attributes'}->{'Наим'} ?? null,
            'settlementType' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'НаселенПункт'}->{'@attributes'}->{'Вид'} ?? null,
            'street' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлУлДорСети'}->{'@attributes'}->{'Наим'}
                ?? $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Улица'}->{'@attributes'}->{'НаимУлица'}
                ?? null,
            'streetType' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ЭлУлДорСети'}->{'@attributes'}->{'Тип'}
                ?? $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Улица'}->{'@attributes'}->{'ТипУлица'}
                ?? null,
            'building' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}->{'@attributes'}->{'Номер'}
                ?? null,
            'buildingType' => $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Здание'}->{'@attributes'}->{'Тип'}
                ?? null,
        ];
        $address = array_filter([
            $data['postalCode'],
            $data['region'] . (empty($data['regionType']) ? '' : " {$data['regionType']}"),
            $data['district'],
            (empty($data['settlementType']) ? '' : "{$data['settlementType']}. ") . $data['settlement'],
            (empty($data['streetType']) ? '' : "{$data['streetType']}. ") . $data['street'],
            (empty($data['buildingType']) ? '' : "{$data['buildingType']}. ") . $data['building']
        ]);
        return implode(', ', $address);
    }

    /**
     * @return ?string
     */
    private function regionCodeParse(): ?string
    {
        return ($this->content->{'СвАдресЮЛ'}->{'СвМНЮЛ'}->{'Регион'} ?? null)
            ?? ($this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'Регион'} ?? null)
            ?? ($this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'@attributes'}->{'КодРегион'} ?? null)
            ?? null;
    }

    /**
     * @return string|null
     */
    private function districtTypeParse(): ?string
    {
        $type = $this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'МуниципРайон'}->{'@attributes'}->{'ВидКод'} ?? null;
        if (!$type) {
            return $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Район'}->{'@attributes'}->{'ТипРайон'} ?? null;
        }
        return match ((int)$type) {
            1 => 'муниципальный район',
            2 => 'городской округ',
            3 => 'внутригородская территория города федерального значения',
            4 => 'муниципальный округ',
        };
    }

    /**
     * @return string|null
     */
    private function cityTypeParse(): ?string
    {
        $type = ($this->content->{'СвАдресЮЛ'}->{'СвАдрЮЛФИАС'}->{'ГородСелПоселен'}->{'@attributes'}->{'ВидКод'} ?? null);
        if (!$type) {
            return $this->content->{'СвАдресЮЛ'}->{'АдресРФ'}->{'Город'}->{'@attributes'}->{'ТипГород'} ?? null;
        }
        return match ((int)$type) {
            1 => 'городское поселение',
            2 => 'сельское поселение',
            3 => 'межселенная территория в составе муниципального района',
            4 => 'внутригородской район городского округа',
        };
    }
}
