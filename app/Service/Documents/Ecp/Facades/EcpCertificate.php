<?php

namespace App\Service\Documents\Ecp\Facades;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;

/**
 *
 * @method static Collection list(string $sigLocation)
 *
 * @see \App\Service\Ecp\Verifier
 *
 */
class EcpCertificate extends Facade
{
    /**
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return EcpCertificate::class;
    }
}
