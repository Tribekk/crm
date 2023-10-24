<?php

namespace App\Service\Bid\Anketa\Dto;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class DocumentDTO implements Arrayable
{
    use ArrayableDTO;

    public string $name;
    public string $title;
    public ?string $description = null;
    public bool $is_required = true;
    public bool $can_comment = true;
    public ?string $section = null;
    public bool $need_to_sign = false;
    public bool $need_to_sign_bank = false;
    public bool $show_to_agent = true;
    public ?string $comment = null;
    public bool $can_be_uploaded = true;
    public bool $can_be_generated = false;
    public bool $has_frontend_condition = false;
    public array $bank_slugs = [];
}
