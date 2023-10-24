<?php

namespace App\Service\Documents\Ecp;

use App\Enums\BankSlugEnum;
use App\Service\Ecp\Fakes\HashFake;
use App\Service\Ecp\Facades\EcpHash;
use App\Service\Ecp\Facades\EcpVerifier;
use App\Service\Ecp\Facades\EcpCertificate;
use App\Service\EcpSigning\Enums\HashTypeEnum;
use App\Service\EcpSigning\Utils\OfferHash;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider as SupportServiceProvider;

class ServiceProvider extends SupportServiceProvider implements DeferrableProvider
{
    /**
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(
            EcpHash::class,
            function () {
                if (app()->environment('production')) {
                    return new Hash();
                }
                if (config('ecp.cpverify.fake')) {
                    return new HashFake();
                }
                return new Hash();
            }
        );

        $this->app->singleton(
            EcpVerifier::class,
            function () {
                return new Verifier();
            }
        );

        $this->app->singleton(
            EcpCertificate::class,
            function () {
                return new Certificate();
            }
        );

        $this->app->bind(OfferHash::class, function (Application $app, array $props) {
            return match ($props['bank_slug']) {
                BankSlugEnum::ALEFBANK => new OfferHash(HashTypeEnum::HASH_ECP()),
                BankSlugEnum::MODULEBANK => new OfferHash(HashTypeEnum::HASH_ECP()),
                default => new OfferHash(HashTypeEnum::HASH_BASE_64()),
            };
        });
    }

    /**
     * @return array
     */
    public function provides(): array
    {
        return [EcpHash::class, EcpVerifier::class, EcpCertificate::class, OfferHash::class];
    }
}
