<?php

declare(strict_types=1);

namespace App\Service\User\DTO;

class UpdateUserMailSetting
{
    public ?string $host;
    public ?string $port;
    public ?string $password;

    /**
     * @return bool
     */
    public function isBlank(): bool
    {
        return !empty($this->host)
            || !empty($this->port)
            || !empty($this->password);
    }
}
