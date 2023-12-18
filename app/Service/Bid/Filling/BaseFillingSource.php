<?php

namespace App\Service\Bid\Filling;

use App\Helpers\Helper;
use App\Models\Bids\Bid;
use App\Service\Bid\DTO\FullBidDto;
use App\Service\Bid\DTO\BalanceDto;
use App\Service\Bid\DTO\BeneficiaryDto;
use App\Service\Bid\DTO\PersonShareholderDto;
use App\Service\Bid\DTO\CompanyShareholderDto;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\Log;

class BaseFillingSource implements FillingSourceInterface
{
    private KonturFillingSource $konturFillingSource;
    private PreviousFillingSource $previousFillingSource;

    /**
     * @param Bid $bid
     *
     * @throws ClassNotFoundException
     * @throws \ReflectionException
     */
    public function __construct(
        private Bid $bid
    ) {
        $this->konturFillingSource = new KonturFillingSource($this->bid);
        $this->previousFillingSource = new PreviousFillingSource($this->bid);
    }

    /**
     * @param FullBidDto $konturDto
     * @param FullBidDto $previousDto
     *
     * @return FullBidDto
     */
    private function merge(FullBidDto $konturDto, FullBidDto $previousDto): FullBidDto
    {
        $result = clone $previousDto;
        $result->principal->ogrn = $konturDto->principal->ogrn;
        $result->principal->affiliates = $konturDto->principal->affiliates;

        $result->principal->kpp = $konturDto->principal->kpp;
        $result->principal->okpo = $konturDto->principal->okpo;
        $result->principal->okato = $konturDto->principal->okato;
        $result->principal->oktmo = $konturDto->principal->oktmo;
        $result->principal->okopf = $konturDto->principal->okopf;
        $result->principal->okved = $konturDto->principal->okved;
        $result->principal->okved_description = $konturDto->principal->okved_description;
        $result->principal->legal_form = $konturDto->principal->legal_form;

        $result->principal->registration_date = $konturDto->principal->registration_date;
        $result->principal->tax_authority_name = $konturDto->principal->tax_authority_name;
        $result->principal->tax_authority_ogrn_date = $konturDto->principal->tax_authority_ogrn_date;

        // лицензии берём из контура
        $result->licences = $konturDto->licences;

        if (Helper::isUL($konturDto->principal->inn)) {
            // для принципала юридического лица обновляем юридический адрес из контура
            $result->principal->legal_address = $konturDto->principal->legal_address;

            // удалять учредов, которых нет в контуре
            // перезаписывать доли из контура
            $result->personsShareholders = collect($previousDto->personsShareholders)
                ->filter(function (PersonShareholderDto $personShareholder) use ($konturDto) {
                    return collect($konturDto->personsShareholders)->contains('inn', $personShareholder->inn);
                })->map(function (PersonShareholderDto $personShareholder) use ($konturDto) {
                    $personShareholder->share = collect($konturDto->personsShareholders)->firstWhere('inn', $personShareholder->inn)->share;
                    return $personShareholder;
                })->toArray();

            $result->companiesShareholders = collect($previousDto->companiesShareholders)
                ->filter(function (CompanyShareholderDto $companiesShareholder) use ($konturDto) {
                    return collect($konturDto->companiesShareholders)->contains('inn', $companiesShareholder->inn);
                })->map(function (CompanyShareholderDto $companiesShareholder) use ($konturDto) {
                    $companiesShareholder->share = collect($konturDto->companiesShareholders)->firstWhere('inn', $companiesShareholder->inn)->share;
                    return $companiesShareholder;
                })->toArray();

            $result->beneficiaries = collect($result->beneficiaries)
                ->filter(function (BeneficiaryDto $beneficiaryDto) use ($result) {
                    // удалять беников, которых нет в учредах
                    return collect($result->companiesShareholders)->contains('inn', $beneficiaryDto->inn)
                        || collect($result->personsShareholders)->contains('inn', $beneficiaryDto->inn);
                })->map(function (BeneficiaryDto $beneficiaryDto) use ($result) {
                    // берём доли бенифициаров из учредителей
                    $beneficiaryDto->share = Helper::isUL($beneficiaryDto->inn)
                        ? collect($result->companiesShareholders)->firstWhere('inn', $beneficiaryDto->inn)->share
                        : collect($result->personsShareholders)->firstWhere('inn', $beneficiaryDto->inn)->share;
                    return $beneficiaryDto;
                })->toArray();

            // менять директора, если тот поменялся в контуре
            if ($previousDto->director?->inn !== $konturDto->director?->inn) {
                $result->director = $konturDto->director;
                $result->director->is_signer = false;
                $result->signer = null;
            }
        }

        // добавляем новые балансы из контура
        $newKonturBalances = collect($konturDto->balances)
            ->filter(function (BalanceDto $balance) use ($previousDto) {
                return collect($previousDto->balances)
                    ->where('year', $balance->year)
                    ->where('quarter', $balance->quarter)
                    ->isEmpty();
            });

        $result->balances = array_merge($previousDto->balances, $newKonturBalances->toArray());

        Log::debug('Наследование', [
            'principal' => $result->principal,
        ]);

        return $result;
    }

    /**
     * @return FullBidDto
     * @throws ClassNotFoundException
     */
    public function get(): FullBidDto
    {
        $konturDto = $this->konturFillingSource->get();
        $previousDto = $this->previousFillingSource->get();

        Log::debug('Данные КОНТУРа', [
            'data' => $konturDto,
        ]);

        if ($previousDto) {
            $result = $this->merge($konturDto, $previousDto);
        } else {
            $result = $konturDto;
        }

        return $result;
    }

//    /**
//     * Загрузить документы из предыдущей заявки
//     *
//     * @param string[]|null $list - список имен документов
//     * @return array
//     * @throws AuthException
//     * @throws FileNotFoundException
//     */
//    public function fillDocuments(?array $list = null): array
//    {
//        // загрузить документы из предыдущей заявки
//        return $this->previousFillingSource->fillDocuments($list);
//    }
}
