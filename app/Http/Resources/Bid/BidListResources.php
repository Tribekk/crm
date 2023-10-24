<?php

declare(strict_types=1);

namespace App\Http\Resources\Bid;

use App\Http\Requests\Bid\BidListItemResources;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class BidListResources
 *
 * Список заявок
 *
 * @mixin \App\Models\User
 * @mixin \Illuminate\Pagination\LengthAwarePaginator
 *
 * @package App\Http\Resources
 * @author yzen.dev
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
     * @param \Illuminate\Http\Request $request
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
