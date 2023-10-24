<?php

namespace App\Source\Bitrix\ServiceProvider;

use GuzzleHttp\Client;
use App\Utils\HttpClient\HttpClient;
use App\Source\Bitrix\Configs\Config;
use App\Source\Bitrix\Configs\IConfig;
use App\Source\Bitrix\Requests\Request;
use Illuminate\Support\Facades\Config as AppConfig;
use App\Source\CfkPartner\Bitrix\CfkPartnerRequest;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider as SupportServiceProvider;

class ServiceProvider extends SupportServiceProvider implements DeferrableProvider
{
    
    /**
     * @return void
     */
    public function register(): void
    {
        $this->app->when(Request::class)->needs(Client::class)->give(HttpClient::class);
        
        $this->app->when(CfkPartnerRequest::class)
            ->needs(IConfig::class)
            ->give(function () {
                $config = new Config();
                $config->restWebhookUrl = AppConfig::get('cfk-partner.webhook-url');
                $config->version = AppConfig::get('cfk-partner.version');
                $config->diskID = AppConfig::get('cfk-partner.disk-id');
                return $config;
            });
    }
    
    /**
     * @return string[]
     */
    public function provides(): array
    {
        return [Client::class];
    }
}
