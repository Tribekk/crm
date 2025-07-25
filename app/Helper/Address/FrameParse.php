<?php

namespace App\Helper\Address;

/**
 * Class FrameParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class FrameParse extends AbstractParse
{
    protected array $types = [
        'к' => 'корпус',
        'кор' => 'корпус',
        'корп' => 'корпус',
        'корпус' => 'корпус',
        'с' => 'строение',
        'стр' => 'строение',
        'строение' => 'строение',
        'лит' => 'литера',
        'литера' => 'литера',
    ];

    public function __construct()
    {
        parent::__construct();
        $types = implode('|', array_keys($this->types));
        $this->pattern = '/(' . $types . ')[.,№#]?\s([0-9][a-zA-Zа-яА-Я0-9\/-]?)/ui';
    }
}
