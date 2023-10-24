<?php

namespace App\Service\Bid\Anketa\Fields;

use App\Helpers\Helper;
use App\Models\Bids\Bid;
use Modules\BidLogger\BidLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Bids\AnketaFieldsCache;
use App\Service\Bid\Anketa\Fields\Helpers\FieldKey;
use App\Service\Bid\Anketa\Fields\Sources\CacheSource;
use App\Service\Bid\Anketa\Fields\Sources\DictionarySource;

class AnketaFieldsCacheService
{

    /**
     * @param Bid $bid
     * @param array<string, array> $data - ключ - наименование релейшона, значение - список полей для релейшона
     *
     * @return void
     */
    public function updateCachedCollections(Bid $bid, array $data): void
    {
        $source = new CacheSource($bid);

        if ($source->hasData()) {
            $fields = $source->getData();
        } else {
            $fields = new Collection();
        }

        foreach ($data as $relationName => $collection) {
            if (!$fields->has($relationName)) {
                $fields->put($relationName, []);
            }

            $cachedCollection = collect($fields->get($relationName))
                ->mapWithKeys(function (array $field) {
                    $key = FieldKey::from($field)->toKey();
                    return [$key => $field];
                })->toArray();

            foreach ($collection as $field) {
                $key = FieldKey::from($field)->toKey();
                if (!isset($cachedCollection[$key])) {
                    $cachedCollection[$key] = [];
                }
                $cachedCollection[$key] = Helper::arrayMergeRecursiveDistinct(
                    $cachedCollection[$key],
                    $field
                );
            }
            $fields[$relationName] = $cachedCollection;
        }

        /** @var AnketaFieldsCache $fieldsCache */
        $fieldsCache = $bid->anketaFieldsCache()->firstOrNew();
        $fieldsCache->fields = $fields;
        $fieldsCache->save();

        BidLog::log($bid->id, 'Выборочно обновили кеш', $data);
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     * @param array           $fieldCollection
     * @param string          $collectionName
     *
     * @return void
     */
    public function updateCachedCollection(Bid $bid, array $fieldCollection, string $collectionName = 'anketaDocuments'): void
    {
        $data = [$collectionName => $fieldCollection];
        $this->updateCachedCollections($bid, $data);
    }

    /**
     * Добавляем периоды к уже существующим
     *
     * @param \App\Models\Bids\Bid $bid
     * @param array           $periods - список периодов
     *
     * @return void
     */
    public function pushBalances(Bid $bid, array $periods): void
    {
        $source = new CacheSource($bid);

        $fields = $source->getData();

        $balances = new Collection($fields->get('balances'));

        $periodsForCache = (new DictionarySource($bid))->prepareBalances($periods);

        $periodsForCache->each(function ($item) use ($balances) {
            $isContaining = $balances->contains(function ($balance) use ($item) {
                return $balance['year'] === $item['year'] && $balance['quarter'] === $item['quarter'];
            });
            if ($isContaining) {
                return true;
            }
            return $balances->push($item);
        });

        $fields['balances'] = $balances->toArray();
        /** @var AnketaFieldsCache $fieldsCache */
        $fieldsCache = $bid->anketaFieldsCache()->firstOrNew();
        $fieldsCache->fields = $fields;
        $fieldsCache->save();

        Log::debug("Заявка $bid->id. Обновили кеш балансов" . PHP_EOL, $periods);
    }

    /**
     * Полностью обновляем набор периодов
     *
     * @param \App\Models\Bids\Bid $bid
     * @param array           $periods
     *
     * @return void
     */
    public function refreshBalances(Bid $bid, array $periods): void
    {
        DB::transaction(function () use ($bid, $periods) {
            /** @var \App\Models\AnketaFieldsCache $cache */
            $cache = $bid->anketaFieldsCache()->firstOrNew();
            $fields = $cache->fields;
            $fields['balances'] = [];
            $cache->fields = $fields;
            $cache->save();

            $this->pushBalances($bid, $periods);
        });
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return void
     */
    public function clearCacheForBid(Bid $bid): void
    {
        $cache = new CacheSource($bid);
        $cache->clear();

        Log::debug("Заявка $bid->id. Полность почистили кеш");
    }
}
