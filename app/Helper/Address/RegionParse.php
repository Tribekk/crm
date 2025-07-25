<?php

namespace App\Helper\Address;

/**
 * Class RegionParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RegionParse extends AbstractParse
{
    protected array $types = [
        'область' => 'область',
        'обл' => 'область',
        'ао' => 'автономный округ',
        'автономный округ' => 'автономный округ',
        'край' => 'край',
        'кр' => 'край',
        'республика' => 'республика',
        'респ' => 'республика',
    ];
}
