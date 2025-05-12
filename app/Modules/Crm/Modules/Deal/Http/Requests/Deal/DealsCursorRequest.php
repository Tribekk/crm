<?php

declare(strict_types=1);

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Core\Http\Requests\TransformableRequest;
use App\Models\User;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaCursorDto;
use App\Modules\Crm\Modules\Deal\Dto\Criteria\CriteriaPaginatorDto;

/**
 * Class DealsCursorRequest
 *
 * @property-read int|null $limit
 * @property-read string|null $cursor
 * @property-read string|null  $state
 * @property-read array|null  $filter
 */
class DealsCursorRequest extends AbstractDealsRequest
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
            'limit' => 'sometimes|numeric',
            'cursor' => 'nullable|string',
            'state' => 'nullable|string',
        ]);
    }

    public function getTransformerClass(): string
    {
        return CriteriaCursorDto::class;
    }
}
