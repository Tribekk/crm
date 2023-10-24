<?php

namespace App\Source\Bitrix\Configs;

class Config implements IConfig
{
    public string $version = '1.36';
    public string $restWebhookUrl;
    public string $diskID;
    
    /**
     * @return string
     */
    public function getVersion(): string
    {
        return $this->version;
    }
    
    /**
     * @return string
     */
    public function getWebhookUrl(): string
    {
        return $this->restWebhookUrl;
    }
    
    /**
     * @return int
     */
    public function getDiskID(): int
    {
        return $this->diskID;
    }
    
}
