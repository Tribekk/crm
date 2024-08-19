<?php

namespace App\Http\Dto\User;

use App\Models\Base\Traits\ArrayableDTO;
use ClassTransformer\Attributes\WritingStyle;
use Illuminate\Contracts\Support\Arrayable;

class AttachToDepartmentDto implements Arrayable
{
    use ArrayableDTO;

    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public string $department_id;
}
