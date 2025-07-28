<?php

namespace App\Modules\Analytics\Http\Requests;

use App\Enums\PeriodsEnum;
use App\Modules\Analytics\Dto\AnalyticsFilterDTO;
use App\Modules\Analytics\Dto\SortDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class AnalyticsRequest
 *
 * @property-read array $filter
 * @property-read array $sort
 *
 * @package App\Modules\Analytics\Http\Requests
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AnalyticsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'filter' => ['required', 'array'],
            'filter.period' => ['required', 'array'],
            'filter.period.from' => ['nullable', 'date'],
            'filter.period.to' => ['nullable', 'date'],
            'filter.period.type' => ['required', 'string', Rule::in(PeriodsEnum::plain())],
            'filter.managers' => ['nullable', 'array'],
            'filter.leaders' => ['nullable', 'array'],
            'filter.departments' => ['nullable', 'array'],
            'filter.analytics' => ['nullable', 'array'],
            'filter.curators' => ['nullable', 'array'],
            'filter.profileTypes' => ['nullable', 'array'],
            'filter.issuedTypes' => ['nullable', 'array'],
            'filter.platformTypes' => ['nullable', 'array'],
            'filter.search' => ['nullable', 'string'],
            'sort' => ['nullable', 'array'],
            'sort.column' => ['nullable', 'string'],
            'sort.direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ];
    }

    public function filter(): AnalyticsFilterDTO
    {
        return new AnalyticsFilterDTO($this->get('filter'));
    }

    public function sort(): SortDTO
    {
        $sort = $this->get('sort');
        return new SortDTO($sort['column'] ?? null, $sort['direction'] ?? null);
    }
}
