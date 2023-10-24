<?php

namespace App\Service\Documents\EcpSigning\DTO;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DocumentDTO implements Arrayable
{
    use ArrayableDTO;

    public int $bidId;
    public string $name;
    public string $signature;
    public string $cabinet;
}
