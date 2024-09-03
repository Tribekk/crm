<?php

namespace App\Modules\Tasks\Dto\Request\Comments;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class AddCommentDto implements Arrayable
{
    use ArrayableDTO;

    public string $message;
    public string $user_id;
}
