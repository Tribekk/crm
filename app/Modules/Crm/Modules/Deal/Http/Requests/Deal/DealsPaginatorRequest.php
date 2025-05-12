<?php

declare(strict_types=1);

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Core\Http\Requests\TransformableRequest;
use App\Models\User;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaPaginatorDto;

/**
 * Class DealsRequest
 *
 * @property-read int|null   $page
 * @property-read int|null   $limit
 * @property-read array|null $filter
 */
class DealsPaginatorRequest extends AbstractDealsRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'page' => 'sometimes|numeric',
            'limit' => 'sometimes|numeric',
        ]);
    }

    public function getTransformerClass(): string
    {
        return CriteriaPaginatorDto::class;
    }
}
