<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Models\Base\Traits\ArrayableDTO;
use ClassTransformer\Attributes\ConvertArray;
use ClassTransformer\Attributes\WritingStyle;
use Illuminate\Contracts\Support\Arrayable;

class Entity implements Arrayable
{
    use ArrayableDTO;

    public string $inn;
    public string $ogrn;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public string $full_name;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $contact_email = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $contact_phone = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $contact_site = null;
    #[ConvertArray(Contact::class)]
    public array $contacts = [];
    public ?string $bank_bik = null;
    public ?string $bank_account_number = null;
    public ?string $bank_name = null;
    public ?string $bank_correspondent_account = null;
    public Director $director;
}
