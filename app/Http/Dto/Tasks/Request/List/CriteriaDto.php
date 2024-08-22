<?php

namespace App\Http\Dto\Tasks\Request\List;

use App\Http\Dto\Tasks\Request\List\Partials\Filter;
use App\Http\Dto\Tasks\Request\List\Partials\Sort;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class CriteriaDto implements Arrayable
{
    use ArrayableDTO;

    public int $page = 1;
    public int $limit = 10;
    public Filter $filter;
    public Sort $sort;
    public ?string $userId = null;

    public function __construct()
    {
        $this->filter = new Filter();
        $this->sort = new Sort();
    }

    public function isForSpecificUser(): bool
    {
        return $this->userId !== null;
    }

}
