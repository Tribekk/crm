<?php

namespace App\Modules\Tasks\Dto\Request\List;

use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Tasks\Dto\Request\List\Partials\Filter;
use App\Modules\Tasks\Dto\Request\List\Partials\Sort;
use Illuminate\Contracts\Support\Arrayable;

class CriteriaDto implements Arrayable
{
    use ArrayableDTO;

    public int $page = 1;
    public int $limit = 10;
    public Filter $filter;
    public Sort $sort;
    public ?string $responsibleId = null;
    public ?string $authorId = null;

    public function __construct()
    {
        $this->filter = new Filter();
        $this->sort = new Sort();
    }

}
