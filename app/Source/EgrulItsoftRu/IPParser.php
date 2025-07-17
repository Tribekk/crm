<?php

namespace App\Source\EgrulItsoftRu;

use App\Helper\Helper;
use App\Source\EgrulItsoftRu\Dto\CompanyDto;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\DirectorDto;
use App\Source\EgrulItsoftRu\Dto\DirectorDto\PersonDto;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class IPParser extends AbstractParser
{
    public function parse(): CompanyDto
    {
        $dto = new CompanyDto();
        $dto->status = $this->statusParse();
        $dto->egrulStatusName = $this->egrulStatusNameParse();
        $dto->legalForm = ($this->content->{'@attributes'}->{'НаимВидИП'} ?? null);
        $dto->fullName = $dto->legalForm . ' ' . $this->nameParse();
        $dto->shortName = 'ИП ' . $this->nameParse();
        $dto->registrationDate = $this->registrationDateParse();
        $dto->dateEnd = $this->dateEndDateParse();
        $dto->inn = ($this->content->{'@attributes'}->{'ИННФЛ'} ?? null);
        $dto->ogrn = ($this->content->{'@attributes'}->{'ОГРНИП'} ?? null);
        $dto->okopf = ($this->content->{'@attributes'}->{'КодВидИП'} ?? null);
        $dto->okved = ($this->content->{'СвОКВЭД'}->{'СвОКВЭДОсн'}->{'@attributes'}->{'КодОКВЭД'} ?? null);
        $dto->okvedDescription = ($this->content->{'СвОКВЭД'}->{'СвОКВЭДОсн'}->{'@attributes'}->{'НаимОКВЭД'} ?? null);
        $dto->contactEmail = mb_strtolower($this->content->{'СвАдрЭлПочты'}->{'@attributes'}->{'E-mail'} ?? null);

        $dto->directors = new Collection();
        $director = new DirectorDto();
        $director->dateStart = $dto->registrationDate;
        $director->person = new PersonDto();
        $director->person->firstName = $this->firstNameParse();
        $director->person->lastName = $this->lastNameParse();
        $director->person->middleName = $this->middleNameParse();
        $dto->directors->push($director);

        return $dto;
    }

    /**
     * @return string
     */
    private function statusParse(): string
    {
        if (isset($this->content->{'СвПрекращ'})) {
            return 'LIQUIDATED';
        }
        if (isset($this->content->{'СвСтатус'})) {
            $egrulStatus = (int)($this->content->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'КодСтатус'} ?? null);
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
        if (isset($this->content->{'СвПрекращ'})) {
            $status = $this->content->{'СвПрекращ'}->{'СвСтатус'}->{'@attributes'}->{'НаимСтатус'} ?? null;
        }
        if (isset($this->content->{'СвСтатус'})) {
            $status = $this->content->{'СвСтатус'}->{'СвСтатус'}->{'@attributes'}->{'НаимСтатус'} ?? null;
        }
        return $status;
    }

    /**
     * @return ?string
     */
    private function firstNameParse(): ?string
    {
        return Helper::capitalLetter($this->content->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Имя'} ?? null);
    }

    /**
     * @return ?string
     */
    private function lastNameParse(): ?string
    {
        return Helper::capitalLetter($this->content->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Фамилия'} ?? null);
    }

    /**
     * @return ?string
     */
    private function middleNameParse(): ?string
    {
        return Helper::capitalLetter($this->content->{'СвФЛ'}->{'ФИОРус'}->{'@attributes'}->{'Отчество'} ?? null);
    }

    /**
     * @return ?string
     */
    private function nameParse(): ?string
    {
        $fio = array_filter([
            $this->lastNameParse(),
            $this->firstNameParse(),
            $this->middleNameParse(),
        ]);
        return implode(' ', $fio);
    }

    /**
     * @return ?Carbon
     */
    private function registrationDateParse(): ?Carbon
    {
        if (empty($this->content->{'@attributes'}->{'ДатаОГРНИП'} ?? null)) {
            return null;
        }
        return Carbon::parse($this->content->{'@attributes'}->{'ДатаОГРНИП'});
    }

    /**
     * @return ?Carbon
     */
    private function dateEndDateParse(): ?Carbon
    {
        if (empty($this->content->{'СвПрекращ'}->{'СвСтатус'}->{'@attributes'}->{'ДатаПрекращ'} ?? null)) {
            return null;
        }
        return Carbon::parse($this->content->{'СвПрекращ'}->{'СвСтатус'}->{'@attributes'}->{'ДатаПрекращ'});
    }
}
