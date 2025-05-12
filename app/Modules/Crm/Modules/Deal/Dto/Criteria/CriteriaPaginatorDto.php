<?php

namespace App\Modules\Crm\Modules\Deal\Dto\Criteria;

use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CriteriaPaginatorDto implements Arrayable
{
    use ArrayableDTO;

    public int $page = 1;
    public int $limit = 10;
    public Filter $filter;
    public Sort $sort;
    public string $userId;

    public function __construct()
    {
        $this->filter = new Filter();
        $this->sort = new Sort();
    }
}
