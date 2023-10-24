<?php

namespace App\Source\Bitrix\Configs;

interface IConfig
{
    public function getVersion(): string;
    
    public function getWebhookUrl(): string;
    
    public function getDiskID(): int;
}
