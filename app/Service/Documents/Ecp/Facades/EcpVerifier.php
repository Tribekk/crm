<?php

namespace App\Service\Documents\Ecp\Facades;

use Illuminate\Support\Facades\Facade;

/**
 *
 * @method static bool verify(string $sigLocation, ?string $originalLocation = null)
 *
 * @see \App\Service\Ecp\Verifier
 *
 */
class EcpVerifier extends Facade
{
    /**
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return EcpVerifier::class;
    }
}
