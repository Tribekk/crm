<?php

declare(strict_types=1);

namespace App\Http\Resources\Contact;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ContactCollectionPaginateResources
 *
 * @package App\Http\Resources\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactCollectionPaginateResources extends JsonResource
{
    public function __construct(
        private readonly LengthAwarePaginator $result
    )
    {
        parent::__construct($result);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'items' => ContactCollectionResources::collection($this->result->getCollection()),
            'currentPage' => $this->result->currentPage(),
            'lastPage' => $this->result->lastPage(),
            'total' => $this->result->total(),
            'itemsPerPage' => $this->result->perPage(),
        ];
    }

}
