<?php

declare(strict_types=1);

namespace App\Models\Base;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Class AddressPoint
 *
 * @package App\Models\Base
 * @author  yzen.dev
 */
class AddressPoint implements Arrayable
{
    use ArrayableDTO;
    
    /** @var null|string Наименование */
    public ?string $name = null;
    
    /** @var ?string Код КЛАДР */
    public ?string $kladr = null;
    
    /** @var null|string Сокращенное наименование типа */
    public ?string $type = null;
    
    /** @var null|string Полное наименование типа */
    public ?string $type_full = null;
    
}
