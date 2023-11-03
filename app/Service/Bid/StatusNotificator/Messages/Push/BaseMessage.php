<?php

namespace App\Service\Bid\StatusNotificator\Messages\Push;

use App\Models\Base\Traits\ArrayableDTO;
use App\Models\Bid;
use Illuminate\Contracts\Support\Arrayable;

class BaseMessage implements Arrayable
{
    use ArrayableDTO;
    
    public string $title;
    public string $message;
    
    public function __construct(
        protected Bid $bid,
    )
    {
    }
}
