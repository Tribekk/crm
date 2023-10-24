<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Get;

use App\Enums\AddressTypeEnum;
use App\Models\Base\Address;
use App\Service\Address\AddressService;

/**
 * Class EntityMap
 */
final class EntityGetMap extends AbstractGetMap
{
    /**
     * @var array<string, string>
     */
    protected array $maps = [
        'full_name'                       => 'base.name',
        'short_name'                      => 'base.short_name',
        'inn'                             => 'base.inn',
        'ogrn'                            => 'base.ogrn',
        'kpp'                             => 'base.kpp',
        'address'                         => 'address.legal.str',
        'legal_form'                      => 'base.opf',
        'registration_date'               => 'base.date_registration',
        'okpo'                            => 'base.okpo',
        'okato'                           => 'base.okato',
        'okopf'                           => 'base.okopf',
        'oktmo'                           => 'base.oktmo',
        'okved'                           => 'base.okved',
        'okved_description'               => 'base.okved_description',
        'legal_address_gar'               => 'address.legal',
        'legal_address'                   => 'address.legal',
        'post_address'                    => 'address.post',
        'real_address'                    => 'address.real',
        'region_code'                     => 'base.region_code',
        'contact_name'                    => 'additional.contact_name',
        'contact_phone'                   => 'additional.contact_phone',
        'contact_email'                   => 'additional.contact_email',
        'contact_site'                    => 'site',
        'bank_name'                       => 'bank.name',
        'bank_bik'                        => 'bank.bik',
        'bank_account_number'             => 'bank.account',
        'bank_correspondent_account'      => 'bank.account_correspondent',
        'number_employees'                => 'additional.number_employees',
        'is_strategy_fz_213'              => 'additional.is_strategy_fz_213',
        'is_usa_org_reg'                  => 'additional.is_usa_org_reg',
        'is_usa_org_resident'             => 'additional.is_usa_org_resident',
        'is_usa_org_boss_fiz'             => 'additional.is_usa_org_boss_fiz',
        'is_usa_org_boss_ur'              => 'additional.is_usa_org_boss_ur',
        'is_public_authority'             => 'additional.is_public_authority',
        'is_international'                => 'additional.is_international',
        'is_emitter'                      => 'additional.is_emitter',
        'is_foreign'                      => 'additional.is_foreign',
        'is_foreign_structure'            => 'additional.is_foreign_structure',
        'is_non_resident'                 => 'additional.is_non_resident',
        'is_empty_pledge'                 => 'additional.is_empty_pledge',
        'is_patent_used'                  => 'additional.is_patent_used',
        'is_management_approval'          => 'additional.is_management_approval',
        'has_bank_file_cabinet'           => 'additional.has_bank_file_cabinet',
        'has_completed_similar_contracts' => 'additional.has_completed_similar_contracts',
        'has_entity_surety'               => 'additional.has_entity_surety',
        'has_property_availability'       => 'additional.has_property_availability',
        'accounting_type'                 => 'additional.accounting_type',
        'wage_fund_amount'                => 'additional.wage_fund_amount',
        'has_less_hundred_employees'      => 'additional.has_less_hundred_employees',
        'is_real_address_equals_legal'    => 'additional.is_real_address_equals_legal',
        'is_post_address_equals_real'     => 'additional.is_post_address_equals_real',
        'branch_number'                   => 'additional.branch_number',
        'has_board_of_directors'          => 'additional.has_board_of_directors',
        'has_other_employees'             => 'additional.has_other_employees',
        'registration_address'            => 'address.legal.str',
        'salary_fund'                     => 'additional.salary_fund',
        'has_claim_from_customer'         => 'additional.has_claim_from_customer',
        'contact_position'                => 'additional.contact_position',
        'tax_declaration'                 => 'additional.has_tax_declaration',
        'book_of_accounts'                => 'additional.has_book_of_accounts',
        'bank_statement'                  => 'additional.has_bank_statement',
        'taxation_system'                 => 'additional.tax_system',
        'tax_authority_name'              => 'additional.nalog_name',
        'tax_authority_ogrn_date'         => 'additional.nalog_ogrn_date',
        'supreme_governing_body'          => 'additional.supreme_governing_body',
        'is_long_debt_workers'            => 'additional.is_long_debt_workers',
        'registration_authority_inn'      => 'additional.registration_authority_inn',
    ];

    /**
     * @var array<string, string>
     */
    protected array $cast = [
        'legal_address'     => 'getAddress',
        'post_address'      => 'getAddress',
        'real_address'      => 'getAddress',
        'contact_site'      => 'getSite',
        'legal_address_gar' => 'getLegalAddressGar'
    ];

    /**
     * @param array $data
     * @return array
     */
    protected function getLegalAddressGar(array $data): array
    {
        $data['type'] = AddressTypeEnum::LEGAL;
        unset($data['str'], $data['created_at'], $data['updated_at'], $data['verified']);

        return $data;
    }

    /**
     * @param array $data
     *
     * @return string
     */
    protected function getSite(array $data): string
    {
        return $data !== [] ? $data[0]['site'] : '';
    }

    /**
     * @param array $data
     *
     * @return Address
     */
    protected function getAddress(array $data): Address
    {
        return (new AddressService())->makeAddressFromKonturData($this->makeKonturFormat($data));
    }
}
