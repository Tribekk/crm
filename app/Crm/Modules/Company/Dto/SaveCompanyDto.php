<?php

namespace App\Crm\Modules\Company\Dto;

use App\Crm\Modules\Deal\Dto\SaveDeal\Contact;
use App\Models\Base\Traits\ArrayableDTO;
use ClassTransformer\Attributes\ConvertArray;
use ClassTransformer\Attributes\WritingStyle;
use Illuminate\Contracts\Support\Arrayable;

class SaveCompanyDto implements Arrayable
{
    use ArrayableDTO;

    public ?string $entity_id = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public string $full_name;
    public string $inn;
    public string $ogrn;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $contact_email = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $contact_phone = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $contact_site = null;
    #[ConvertArray(Contact::class)]
    public array $contacts = [];
    /** @var string[] */
    public array $warnings = [];
    /** @var string[] */
    public array $tags = [];
    public string $responsibleUserId;
    public ?string $bank_bik = null;
    public ?string $bank_account_number = null;
    public ?string $bank_name = null;
    public ?string $bank_correspondent_account = null;

    public string $currentUserId;
    public SaveDirectorDto $director;
}
