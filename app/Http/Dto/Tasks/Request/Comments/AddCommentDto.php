<?php

namespace App\Http\Dto\Tasks\Request\Comments;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class AddCommentDto implements Arrayable
{
    use ArrayableDTO;

    public string $message;
    public string $user_id;
}
