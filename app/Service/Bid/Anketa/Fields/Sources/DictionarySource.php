<?php

namespace App\Service\Bid\Anketa\Fields\Sources;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Enums\LegalFormEnum;
use App\Enums\BalancePeriodsEnum;
use App\Models\Bids\AnketaFieldsSchema;
use Illuminate\Support\Collection;
use App\Models\Entity\FinancialData;
use App\Service\Bid\Periods\PeriodManager;

class DictionarySource extends AbstractSource
{
    /**
     * Периоды, за которые нужна отчётность
     *
     * @var null|array
     */
    private ?array $periods = null;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getData(): Collection
    {
        /** @var AnketaFieldsSchema $schema */

        $query = AnketaFieldsSchema::query()
            ->where(function ($query) {
                $query->where('contract_type', $this->bid->contract_type)->orWhere('contract_type', 'All');
            })
            ->where(function ($query) {
                $query->where('bg_type', $this->bid->bg_type)->orWhere('bg_type', 'All');
            })
            ->where(function ($query) {
                $query->where('bidding_law', $this->bid->bidding_law)->orWhere('bidding_law', 'All');
            })
            ->where(function ($query) {
                $query->where('legal_form', $this->bid->principal->isIp() ? LegalFormEnum::IP : LegalFormEnum::LEGAL)->orWhere('legal_form', 'All');
            })
            ->where('bank_slug', 'DEFAULT');
            //->where('bank_slug', $this->bid->bank_slug);

        # Дабы записи с All были в конце выборки. Иначе есть вероятность что будет выбрана с запись с типом All вместо записи с совпадающими с заявкой параметрами
        $list = $query->get()->sortByDesc(function (AnketaFieldsSchema $schema) {
            return array_sum([
                    $schema->contract_type !== 'All' ? 1 : 0,
                    $schema->bg_type !== 'All' ? 1 : 0,
                    $schema->bidding_law !== 'All' ? 1 : 0,
                    $schema->legal_form !== 'All' ? 1 : 0
                ]
            );
        });

        $schema = $list->first();

        if ($schema === null) {
            return new Collection();
        }

        $rawData = [];
        $result = [];

        $rawData = array_merge($rawData, $schema->documents);
        $rawData = array_merge($rawData, $schema->fields);

        foreach ($rawData as $groupName => $group) {
            if ($this->isPresumablyNested($groupName)) {
                $group = $this->prepareNested(collect($group))->toArray();
            }

            if (!isset($result[$groupName])) {
                $result[$groupName] = [];
            }

            if (!$this->isDocumentGroup($groupName)) {
                $fieldPaths = Arr::dot($group);
                foreach ($fieldPaths as $fieldPath => $value) {
                    $fieldPathStr = Str::of($fieldPath);
                    $key = (string)$fieldPathStr->beforeLast('.');
                    $subKey = (string)$fieldPathStr->afterLast('.');
                    $result[$groupName][$key][$subKey] = $subKey === 'name' ? $key : $value;
                }
                $result[$groupName] = array_values($result[$groupName]);
            } else {
                $result[$groupName] = $group;
            }
        }

        $result['balances'] = $this->prepareBalances($this->periods ?? $schema->balance_periods)->toArray();

        return new Collection($result);
    }

    /**
     * @param array $balancePeriods
     *
     * @return \Illuminate\Support\Collection
     */
    public function prepareBalances(array $balancePeriods): Collection
    {
        $balances = collect([]);
        $balancesAttributes = collect((new FinancialData())->getAttributes())
            ->mapWithKeys(function ($value, $key) {
                return [Str::camel($key) => $value];
            })->toArray();

        $periodManager = new PeriodManager($this->bid->created_at);

        /** @var string $balancePeriod */
        foreach ($balancePeriods as $balancePeriod) {
            $period = $periodManager->getByEnum(BalancePeriodsEnum::from($balancePeriod));
            $data = array_merge($period->toArray(), $balancesAttributes);
            $balances->push($data);
        }

        $balances = $balances->unique(function ($balance) {
            return $balance['year'] . '_' . $balance['quarter'];
        });

        return $balances;
    }

    /**
     * Устанавливает требуемые периоды финансовой отчётности
     *
     * @param null|array $periods
     *
     * @return void
     */
    public function setPeriods(?array $periods): void
    {
        $this->periods = $periods;
    }

    /**
     * @param \Illuminate\Support\Collection $items
     *
     * @return \Illuminate\Support\Collection
     */
    protected function prepareNested(Collection $items): Collection
    {
        $result = new Collection();

        foreach ($items as $item) {
            if (isset($item['children'])) {
                $result->put($item['name'], $this->prepareNested(collect($item['children'])));
            } else {
                $result->put($item['name'], new Collection($item));
            }
        }

        return $result;
    }

    /**
     * @param string $groupName
     *
     * @return bool
     */
    protected function isDocumentGroup(string $groupName): bool
    {
        return in_array($groupName, ['anketaDocuments', 'offerDocuments', 'issueDocuments']);
    }

    /**
     * @param string $groupName
     *
     * @return bool
     */
    protected function isPresumablyNested(string $groupName): bool
    {
        return !$this->isDocumentGroup($groupName) && $groupName !== 'balances';
    }
}
