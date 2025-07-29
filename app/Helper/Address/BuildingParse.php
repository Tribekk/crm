<?php

namespace App\Helper\Address;

/**
 * Class BuildingParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BuildingParse extends AbstractParse
{
    protected array $types = [
        'дом' => 'дом',
        'д' => 'дом',
        'здание' => 'здание',
        'зд' => 'здание',
        'строение' => 'строение',
        'стр' => 'строение',
    ];

    public function __construct()
    {
        parent::__construct();
        $types = implode('|', array_keys($this->types));
        $this->pattern = '/(' . $types . ')[.,№#\s]?([0-9][a-zA-Zа-яА-Я0-9\/-]?)[.,\s]/ui';
    }
}
