<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\UL;

use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

/**
 * Class BankULMap
 */
final class BankULMap extends AbstractUpdateMap
{
    /**
     * @var array<string, string>
     */
    protected array $map = [
        'name'                  => 'bank_name',
        'bik'                   => 'bank_bik',
        'account'               => 'bank_account_number',
        'account_correspondent' => 'bank_correspondent_account',
    ];

    /**
     * @return void
     */
    protected function map(): void
    {
        $entity = $this->bid->principal->toArray();

        foreach ($this->map as $key => $item) {
            $this->data[$key] = $entity[$item] ?? null;
        }
    }
}
