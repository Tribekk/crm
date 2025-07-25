<?php

namespace App\Source\EgrulItsoftRu;

use App\Enums\FounderTypeEnum;
use App\Helper\Helper;
use App\Source\EgrulItsoftRu\Dto\FounderDto\FounderDto;
use App\Source\EgrulItsoftRu\Dto\FounderDto\OrganizationDto;
use App\Source\EgrulItsoftRu\Dto\FounderDto\PersonDto;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ULFoundersParser
{
    /**
     * @param object $content
     *
     * @return Collection<FounderDto>
     */
    public static function parse(object $content): Collection
    {
        $founders = new Collection();
        if (!($content->{'СвУчредит'} ?? null)) {
            return $founders;
        }

        return self::personsParse($content)
            ->merge(self::organizationParse($content))
            ->merge(self::foreignerParse($content))
            ->merge(self::stateParse($content));
    }

    /**
     * Учредители - ФЛ
     *
     * @param object $content
     *
     * @return Collection
     */
    private static function personsParse(object $content): Collection
    {
        $founders = new Collection();
        if (!($content->{'СвУчредит'}->{'УчрФЛ'} ?? null)) {
            return $founders;
        }
        $data = is_array($content->{'СвУчредит'}->{'УчрФЛ'}) ? $content->{'СвУчредит'}->{'УчрФЛ'} : [$content->{'СвУчредит'}->{'УчрФЛ'}];
        foreach ($data as $item) {
            $dto = new FounderDto();
            if (($item->{'ОгрДосСв'} ?? null) && !($item->{'СвФЛ'} ?? null)) {
                $dto->hidden = true;
                $dto->dateStart = $item->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'}
                    ? Carbon::parse($item->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})
                    : null;
                $founders->push($dto);
                continue;
            }
            $dto->person = new PersonDto();
            $dto->person->firstName = Helper::capitalLetter($item->{'СвФЛ'}->{'@attributes'}->{'Имя'} ?? null);
            $dto->person->lastName = Helper::capitalLetter($item->{'СвФЛ'}->{'@attributes'}->{'Фамилия'} ?? null);
            $dto->person->middleName = Helper::capitalLetter($item->{'СвФЛ'}->{'@attributes'}->{'Отчество'} ?? null);
            $dto->person->inn = $item->{'СвФЛ'}->{'@attributes'}->{'ИННФЛ'} ?? null;
            $dto->person->citizenship = $item->{'СведДолжнФЛ'}->{'СвГраждФЛ'}->{'@attributes'}->{'НаимСтран'} ?? 'Россия';

            $dto->dateStart = $item->{'СвФЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'}
                ? Carbon::parse($item->{'СвФЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})
                : null;

            if ($item->{'ДоляУстКап'} ?? null) {
                $dto->shareSum = (float)($item->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'} ?? null);
            }
            if ($item->{'ДоляУстКап'}->{'РазмерДоли'} ?? null) {
                $dto->sharePercent = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'} ?? null);
                if (!$dto->sharePercent) {
                    $numerator = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'} ?? null);
                    $denominator = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Знаменат'} ?? null);
                    $dto->sharePercent = empty($denominator) ? 0 : (($numerator / $denominator) * 100);
                }
            }
            if (!self::exists($founders, $dto)) {
                $founders->push($dto);
            }
        }
        return $founders;
    }

    /**
     * Учредители - ЮЛ
     *
     * @param object $content
     *
     * @return Collection
     */
    private static function organizationParse(object $content): Collection
    {
        $founders = new Collection();
        if (!($content->{'СвУчредит'}->{'УчрЮЛРос'} ?? null)) {
            return $founders;
        }
        $data = is_array($content->{'СвУчредит'}->{'УчрЮЛРос'}) ? $content->{'СвУчредит'}->{'УчрЮЛРос'} : [$content->{'СвУчредит'}->{'УчрЮЛРос'}];
        foreach ($data as $item) {
            $dto = new FounderDto();
            $dto->type = FounderTypeEnum::COMPANY;

            if (isset($item->{'ОгрДосСв'})) {
                $dto->hidden = true;
                $dto->dateStart = $item->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'}
                    ? Carbon::parse($item->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})
                    : null;
                if (!self::exists($founders, $dto)) {
                    $founders->push($dto);
                }
                continue;
            }

            $dateStart = $item->{'ГРНДатаПерв'}->{'@attributes'}->{'ДатаЗаписи'} ?? null;
            $dto->dateStart = $dateStart ? Carbon::parse($dateStart) : null;

            $dto->organization = new OrganizationDto();
            $dto->organization->fullName = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'} ?? null;
            $dto->organization->inn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? null;
            $dto->organization->ogrn = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;

            if ($item->{'ДоляУстКап'} ?? null) {
                $dto->shareSum = (float)($item->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'} ?? null);
            }
            if ($item->{'ДоляУстКап'}->{'РазмерДоли'} ?? null) {
                $dto->sharePercent = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'} ?? null);
                if (!$dto->sharePercent) {
                    $numerator = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'} ?? null);
                    $denominator = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Знаменат'} ?? null);
                    $dto->sharePercent = empty($denominator) ? 0 : (($numerator / $denominator) * 100);
                }
            }
            if (!self::exists($founders, $dto)) {
                $founders->push($dto);
            }
        }
        return $founders;
    }

    /**
     * Учредители - иностранная компания
     *
     * @param object $content
     *
     * @return Collection
     */
    private static function foreignerParse(object $content): Collection
    {
        $founders = new Collection();
        if (!($content->{'СвУчредит'}->{'УчрЮЛИн'} ?? null)) {
            return $founders;
        }
        $data = is_array($content->{'СвУчредит'}->{'УчрЮЛИн'}) ? $content->{'СвУчредит'}->{'УчрЮЛИн'} : [$content->{'СвУчредит'}->{'УчрЮЛИн'}];
        foreach ($data as $item) {
            $dto = new FounderDto();
            $dto->type = FounderTypeEnum::FOREIGNER;

            if (isset($item->{'ОгрДосСв'})) {
                $dto->hidden = true;
                $dto->dateStart = $item->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'}
                    ? Carbon::parse($item->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})
                    : null;
                if (!self::exists($founders, $dto)) {
                    $founders->push($dto);
                }
                continue;
            }

            $dateStart = $item->{'ГРНДатаПерв'}->{'@attributes'}->{'ДатаЗаписи'} ?? null;
            $dto->dateStart = $dateStart ? Carbon::parse($dateStart) : null;

            $dto->organization = new OrganizationDto();
            $dto->organization->fullName = $item->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'} ?? null;
            $dto->organization->oksm = $item->{'СвРегИн'}->{'@attributes'}->{'ОКСМ'} ?? null;
            $dto->organization->country = $item->{'СвРегИн'}->{'@attributes'}->{'НаимСтран'} ?? null;
            $dto->organization->address = $item->{'СвРегИн'}->{'@attributes'}->{'АдрСтр'} ?? null;
            $dto->organization->registrationCode = $item->{'СвРегИн'}->{'@attributes'}->{'РегНомер'} ?? null;
            $dto->organization->registrationAgency = $item->{'СвРегИн'}->{'@attributes'}->{'НаимРегОрг'} ?? null;

            if ($item->{'ДоляУстКап'} ?? null) {
                $dto->shareSum = (float)($item->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'} ?? null);
            }
            if ($item->{'ДоляУстКап'}->{'РазмерДоли'} ?? null) {
                $dto->sharePercent = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'} ?? null);
                if (!$dto->sharePercent) {
                    $numerator = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'} ?? null);
                    $denominator = (float)($item->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Знаменат'} ?? null);
                    $dto->sharePercent = empty($denominator) ? 0 : (($numerator / $denominator) * 100);
                }
            }
            if (!self::exists($founders, $dto)) {
                $founders->push($dto);
            }
        }
        return $founders;
    }

    /**
     * Учредители - муниципальные образования РФ
     *
     * @param object $content
     *
     * @return Collection
     */
    private static function stateParse(object $content): Collection
    {
        $founders = new Collection();
        if (!($content->{'СвУчредит'}->{'УчрРФСубМО'} ?? null)) {
            return $founders;
        }
        $data = is_array($content->{'СвУчредит'}->{'УчрРФСубМО'}) ? $content->{'СвУчредит'}->{'УчрРФСубМО'} : [$content->{'СвУчредит'}->{'УчрРФСубМО'}];
        foreach ($data as $item) {

            $organizations = ($item->{'СвОргОсущПр'} ?? null)
                ? (is_array($item->{'СвОргОсущПр'}) ? $item->{'СвОргОсущПр'} : [$item->{'СвОргОсущПр'}])
                : [];

            foreach ($organizations as $organization) {
                $dto = new FounderDto();
                $dto->type = FounderTypeEnum::STATE;

                if (isset($organization->{'ОгрДосСв'})) {
                    $dto->hidden = true;
                    $dto->dateStart = $organization->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'}
                        ? Carbon::parse($organization->{'ОгрДосСв'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})
                        : null;
                    $founders->push($dto);
                    continue;
                }

                $dateStart = $item->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'}
                    ?? $item->{'ГРНДатаПерв'}->{'@attributes'}->{'ДатаЗаписи'}
                    ?? null;
                $dto->dateStart = $dateStart ? Carbon::parse($dateStart) : null;

                $dto->organization = new OrganizationDto();
                $dto->organization->fullName = $organization->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'} ?? null;
                $dto->organization->inn = $organization->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? null;
                $dto->organization->ogrn = $organization->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;
                $dto->organization->regionCode = $content->{'ВидНаимУчр'}->{'@attributes'}->{'КодРегион'}
                    ?? $item->{'ВидНаимУчр'}->{'@attributes'}->{'КодРегион'}
                    ?? null;

                if ($organization->{'ДоляУстКап'} ?? null) {
                    $dto->shareSum = (float)($organization->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'} ?? null);
                } elseif ($item->{'ДоляУстКап'} ?? null) {
                    $dto->shareSum = (float)($item->{'ДоляУстКап'}->{'@attributes'}->{'НоминСтоим'} ?? null);
                }
                if ($organization->{'ДоляУстКап'}->{'РазмерДоли'} ?? null) {
                    $dto->sharePercent = (float)($organization->{'ДоляУстКап'}->{'РазмерДоли'}->{'Процент'} ?? null);
                    if (!$dto->sharePercent) {
                        $numerator = (float)($organization->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Числит'} ?? null);
                        $denominator = (float)($organization->{'ДоляУстКап'}->{'РазмерДоли'}->{'ДробПрост'}->{'@attributes'}->{'Знаменат'} ?? null);
                        $dto->sharePercent = empty($denominator) ? 0 : (($numerator / $denominator) * 100);
                    }
                }
                if (!self::exists($founders, $dto)) {
                    $founders->push($dto);
                }
            }
        }
        return $founders;
    }

    /**
     * @param Collection $founders
     * @param FounderDto $founder
     *
     * @return bool
     */
    private static function exists(Collection $founders, FounderDto $founder): bool
    {
        if ($founder->hidden) {
            return false;
        }
        if ($founder->type === FounderTypeEnum::PERSON) {
            if (empty($founder->person ?? null)) {
                return false;
            }
            return !!$founders
                ->filter(fn(FounderDto $item) => ($item->type === FounderTypeEnum::PERSON && !$item->hidden))
                ->first(function (FounderDto $item) use ($founder) {
                    if (!empty($item->person->inn ?? null) && $item->person->inn === $founder->person->inn) {
                        return true;
                    }
                    return !empty($item->person->firstName ?? null)
                        && !empty($item->person->lastName ?? null)
                        && !empty($item->person->middleName ?? null)
                        && $item->person->firstName === $founder->person->firstName
                        && $item->person->lastName === $founder->person->lastName
                        && $item->person->middleName === $founder->person->middleName;
                });
        }
        if (empty($founder->organization ?? null)) {
            return false;
        }
        return !!$founders
            ->filter(fn(FounderDto $item) => ($item->type !== FounderTypeEnum::PERSON && !$item->hidden))
            ->first(function (FounderDto $item) use ($founder) {
                if (!empty($item->organization->inn ?? null) && $item->organization->inn === $founder->organization->inn) {
                    return true;
                }
                if (!empty($item->organization->ogrn ?? null) && $item->organization->ogrn === $founder->organization->ogrn) {
                    return true;
                }
                return !empty($item->organization->fullName ?? null)
                    && $item->organization->fullName === $founder->organization->fullName;
            });
    }
}
