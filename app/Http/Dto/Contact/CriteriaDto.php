<?php

namespace App\Http\Dto\Contact;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CriteriaDto implements Arrayable
{
    use ArrayableDTO;

    public Filter $filter;
    public Sort $sort;
    public Paginate|null $paginate = null;
    public string $userId;

    public function __construct()
    {
        $this->filter = new Filter();
        $this->sort = new Sort();
    }
}
