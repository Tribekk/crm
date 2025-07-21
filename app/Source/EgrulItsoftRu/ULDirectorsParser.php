<?php

namespace App\Source\EgrulItsoftRu;

use App\Enums\FounderTypeEnum;
use App\Helper\Helper;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\DirectorDto;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\OrganizationDto;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\PersonDto;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ULDirectorsParser
{
    /**
     * @param object $content
     *
     * @return Collection<DirectorDto>
     */
    public static function parse(object $content): Collection
    {
        if ($director = self::organizationsParse($content)) {
            return collect([$director]);
        }
        return self::personsParse($content);
    }

    /**
     * @param object $content
     *
     * @return DirectorDto|null
     */
    private static function organizationsParse(object $content): ?DirectorDto
    {
        if (empty($content->{'СвУпрОрг'} ?? null)) {
            return null;
        }
        $dto = new DirectorDto();
        $dto->type = FounderTypeEnum::COMPANY;
        $dto->organization = new OrganizationDto();
        $dto->organization->inn =  $content->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ИНН'} ?? null;
        $dto->organization->ogrn =  $content->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'@attributes'}->{'ОГРН'} ?? null;
        $dto->organization->fullName =  $content->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'@attributes'}->{'НаимЮЛПолн'} ?? null;
        $dto->dateStart = ($content->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'} ?? null)
            ? Carbon::parse($content->{'СвУпрОрг'}->{'НаимИННЮЛ'}->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})
            : null;
        return $dto;
    }

    /**
     * @param object $content
     *
     * @return Collection<DirectorDto>
     */
    private static function personsParse(object $content): Collection
    {
        $directors = new Collection();
        if (empty($content->{'СведДолжнФЛ'} ?? null)) {
            return $directors;
        }
        $data = is_array($content->{'СведДолжнФЛ'}) ? $content->{'СведДолжнФЛ'} : [$content->{'СведДолжнФЛ'}];

        foreach ($data as $item) {
            $dto = new DirectorDto();
            $dto->person = new PersonDto();
            $dto->person->firstName = Helper::capitalLetter($item->{'СвФЛ'}->{'@attributes'}->{'Имя'} ?? null);
            $dto->person->lastName = Helper::capitalLetter($item->{'СвФЛ'}->{'@attributes'}->{'Фамилия'} ?? null);
            $dto->person->middleName = Helper::capitalLetter($item->{'СвФЛ'}->{'@attributes'}->{'Отчество'} ?? null);
            $dto->person->inn = $item->{'СвФЛ'}->{'@attributes'}->{'ИННФЛ'} ?? null;
            $dto->person->position = Helper::capitalLetter($item->{'СвДолжн'}->{'@attributes'}->{'НаимДолжн'} ?? null);
            $dto->person->citizenship = $item->{'СвГраждФЛ'}->{'@attributes'}->{'НаимСтран'} ?? 'Россия';
            $dto->dateStart = ($item->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'} ?? null)
                ? Carbon::parse($item->{'ГРНДата'}->{'@attributes'}->{'ДатаЗаписи'})
                : null;
            $directors->push($dto);
        }
        return $directors;
    }
}
