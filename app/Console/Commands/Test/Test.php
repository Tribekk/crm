<?php

namespace App\Console\Commands\Test;

use App\Helper\Address\AddressHelper;
use App\Helper\Address\BuildingParse;
use App\Helper\Address\CityParse;
use App\Helper\Address\FrameParse;
use App\Helper\Address\StreetParse;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test-case';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $address = 'Г.МОСКВА, ПР-Д 2-Й ДОНСКОЙ,  Д. 4,  СТР. 1,  ЭТАЖ/ПОМ 4/435, ';
        // dd((new StreetParse())->parse($address));
        dd(AddressHelper::parse($address));
    }
}
