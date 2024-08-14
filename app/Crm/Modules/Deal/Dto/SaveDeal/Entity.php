<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;
use ClassTransformer\Attributes\WritingStyle;

class Entity implements Arrayable
{
    use ArrayableDTO;

    public string $inn;
    public string $ogrn;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public string $full_name;
}
