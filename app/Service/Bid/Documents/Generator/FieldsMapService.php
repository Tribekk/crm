<?php

namespace App\Service\Bid\Documents\Generator;

use App\Enums\Documents\DocumentFields\DocumentBlockFieldsEnum;
use App\Enums\Documents\DocumentFields\DocumentBlocksEnum;
use App\Enums\Documents\DocumentFields\DocumentFieldsEnum;
use App\Helpers\WordFormatters;
use App\Models\Bids\Bid;
use App\Models\Entity\EntityLicense;
use Carbon\Carbon;

class FieldsMapService
{
    /** @var Bid Заявка */
    protected Bid $bid;

    /** @var string */
    protected const CHECKBOX_ON = '☒';

    /** @var string */
    protected const CHECKBOX_OFF = '☐';

    /**
     * @param Bid $bid
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
    }

    /**
     * @param string $field
     *
     * @return string
     */
    public function getField(string $field): string
    {
        return match ($field) {
            DocumentFieldsEnum::CURRENT_DATE => Carbon::now()->format('d.m.Y'),
            DocumentFieldsEnum::CURRENT_DATE_FULL_TEXT => WordFormatters::generateFullTextDate(Carbon::now()),
            DocumentFieldsEnum::CURRENT_MONTH_FULL_TEXT => WordFormatters::generateFullTextMonth(Carbon::now()),
            DocumentFieldsEnum::PRINCIPAL_FULL_NAME => htmlspecialchars($this->bid->principal->full_name),
            DocumentFieldsEnum::PRINCIPAL_FULL_NAME_DAT => WordFormatters::formatWords(htmlspecialchars($this->bid->principal->full_name), 'dat'),
            DocumentFieldsEnum::PRINCIPAL_SHORT_NAME => htmlspecialchars($this->bid->principal->short_name),
            DocumentFieldsEnum::PRINCIPAL_BANK_ACCOUNT_NUMBER => $this->bid->principal->bank_account_number,
            DocumentFieldsEnum::PRINCIPAL_BANK_BIK => $this->bid->principal->bank_bik,
            DocumentFieldsEnum::PRINCIPAL_BANK_NAME => $this->bid->principal->bank_name,
            DocumentFieldsEnum::PRINCIPAL_BANK_CORRESPONDENT_ACCOUNT => $this->bid->principal->bank_correspondent_account,
            default => '',
        };
    }

    /**
     * @param string $block
     *
     * @return array[]|null
     */
    public function getBlock(string $block): ?array
    {
        return match ($block) {
            DocumentBlocksEnum::PRINCIPAL_TYPE_UL => $this->bid->principal->isIP() ? null : [[]],
            DocumentBlocksEnum::PRINCIPAL_TYPE_IP => $this->bid->principal->isIP() ? [[]] : null,
            DocumentBlocksEnum::LICENSES_BLOCK => $this->bid->principal->licenseList->isEmpty() ? null : $this->getLicensesReplacements(),
            default => [[]],
        };
    }

    /**
     * Лицензии принципала
     *
     * @return array
     */
    protected function getLicensesReplacements(): array
    {
        $replacements = [];
        /** @var EntityLicense $license */
        foreach ($this->bid->principal->licenseList as $i => $license) {
            $date = $license->date ?? $license->date_start ?? null;
            $replacements[] = [
                DocumentBlockFieldsEnum::INDEX => ($i + 1),
                DocumentBlockFieldsEnum::LICENSE_NUMBER => $license->number,
                DocumentBlockFieldsEnum::LICENSE_ACTIVITY => $license->activity,
                DocumentBlockFieldsEnum::LICENSE_DATE => $date ? $date->format('d.m.Y') : '',
                DocumentBlockFieldsEnum::LICENSE_ISSUER => $license->issuer,
                DocumentBlockFieldsEnum::LICENSE_DATE_END => $license->date_end ? $license->date_end->format('d.m.Y') : '',
                DocumentBlockFieldsEnum::LICENSE_SERVICES => !empty($license->services) ? implode(', ', $license->services) : '',
            ];
        }
        return $replacements;
    }
}
