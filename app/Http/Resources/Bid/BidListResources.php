<?php

declare(strict_types=1);

namespace App\Http\Resources\Bid;

use App\Http\Requests\Bid\BidListItemResources;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class BidListResources
 *
 * Список заявок
 *
 * @mixin User
 * @mixin LengthAwarePaginator
 *
 * @package App\Http\Resources
 * @author  yzen.dev
 */
class BidListResources extends JsonResource
{
    protected array $statusAmount;

    /**
     * @param array $value
     *
     * @return $this
     */
    public function status(array $value): static
    {
        $this->statusAmount = $value;
        return $this;
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {

        return [
            'currentPage' => $this->currentPage(),
            'lastPage' => $this->lastPage(),
            'total' => $this->total(),
            'itemsPerPage' => $this->perPage(),
            'statusAmount' => $this->statusAmount,
            'items' => BidListItemResources::collection($this->items())
        ];

    }

}
