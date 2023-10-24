<?php

namespace App\Enum\News;

use App\Enums\AbstractEnum;


enum NewsEnum: int
{
    case HEAD_NOTIFICATION = 1;
    case STORIES = 2;
}
