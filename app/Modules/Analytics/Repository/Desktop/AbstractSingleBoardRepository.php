<?php

namespace App\Modules\Analytics\Repository\Desktop;

use App\Crm\Models\CrmBoard;
use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

abstract class AbstractSingleBoardRepository
{
    protected CrmBoard|null $board;

    public function __construct(string $name)
    {
        $this->board = CrmBoard::where('type', $name)->first();
    }

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    abstract public function analytics(FilterDTO $filter): array;
}
