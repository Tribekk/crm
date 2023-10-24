<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\UL;

use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

use function in_array;

/**
 * Class AdditionalMap
 */
final class AdditionalULMap extends AbstractUpdateMap
{
    /**
     * @var array<string, string>
     */
    protected array $map = [
        'contact_name'                    => 'contact_name',
        'contact_position'                => 'contact_position',
        'contact_phone'                   => 'contact_phone',
        'contact_email'                   => 'contact_email',
        'number_employees'                => 'number_employees_int',
        'tax_system'                      => 'taxation_system',
        'has_less_hundred_employees'      => 'has_less_hundred_employees',
        'is_strategy_fz_213'              => 'is_strategy_fz_213',
        'is_usa_org_reg'                  => 'is_usa_org_reg',
        'is_usa_org_resident'             => 'is_usa_org_resident',
        'is_usa_org_boss_fiz'             => 'is_usa_org_boss_fiz',
        'is_usa_org_boss_ur'              => 'is_usa_org_boss_ur',
        'is_public_authority'             => 'is_public_authority',
        'is_international'                => 'is_international',
        'is_emitter'                      => 'is_emitter',
        'is_foreign'                      => 'is_foreign',
        'is_foreign_structure'            => 'is_foreign_structure',
        'is_non_resident'                 => 'is_non_resident',
        'is_empty_pledge'                 => 'is_empty_pledge',
        'is_patent_used'                  => 'is_patent_used',
        'is_management_approval'          => 'is_management_approval',
        'has_bank_file_cabinet'           => 'has_bank_file_cabinet',
        'has_completed_similar_contracts' => 'has_completed_similar_contracts',
        'has_entity_surety'               => 'has_entity_surety',
        'has_property_availability'       => 'has_property_availability',
        'accounting_type'                 => 'accounting_type',
        'salary_fund'                     => 'salary_fund',
        'wage_fund_amount'                => 'wage_fund_amount',
        'is_real_address_equals_legal'    => 'is_real_address_equals_legal',
        'is_post_address_equals_real'     => 'is_post_address_equals_real',
        'branch_number'                   => 'branch_number',
        'has_board_of_directors'          => 'has_board_of_directors',
        'has_other_employees'             => 'has_other_employees',
        'has_claim_from_customer'         => 'has_claim_from_customer',
        'has_tax_declaration'             => 'tax_declaration',
        'has_book_of_accounts'            => 'book_of_accounts',
        'has_bank_statement'              => 'bank_statement',
        'supreme_governing_body'          => 'supreme_governing_body',
        'is_long_debt_workers'            => 'is_long_debt_workers',
        'registration_authority_inn'      => 'registration_authority_inn',
    ];

    /**
     * @return void
     */
    protected function map(): void
    {
        $entity = $this->bid->principal;

        foreach ($this->map as $key => $item) {
            $value = $this->cast($key, $entity[$item] ?? null);
            if ($value !== null) {
                $this->data[$key] = $value;
            }
        }
    }

    /**
     * @param string $key
     * @param mixed|null $data
     *
     * @return null|mixed
     */
    private function cast(string $key, mixed $data = null): mixed
    {
        if ($data) {
            $enums = ['tax_system', 'accounting_type'];

            if (in_array($key, $enums, true)) {
                $value = $data->getKey();
                $data = $value !== 'UNKNOWN' ? $value : null;
            }
        }

        return $data;
    }
}
