<?php

namespace App\Source\GIRBO;

use Illuminate\Support\Facades\Facade;

/**
 * Class GIRBOFacade
 *
 * @method static GIRBOSource init(string $inn)
 *
 * @package App\Source\GIRBO
 * @uses    GIRBOSource
 *
 */
class GIRBOFacade extends Facade
{
    /**
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return GIRBOFacade::class;
    }
}
