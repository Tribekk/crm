<?php

namespace App\Service\Bid\Anketa\Fields;

use App\Models\Bids\Bid;
use App\Service\Bid\Anketa\BalancesFieldsAdapter;
use Illuminate\Support\Collection;
use App\Service\Bid\Anketa\AnonymousAdapter;
use App\Service\Bid\Anketa\QuestionnaireFieldsAdapter;
use App\Service\Bid\Anketa\Fields\Sources\CacheSource;
use App\Service\Bid\Anketa\Fields\Factories\SourceFactory;

class AnketaFieldsService
{

    /**
     * Вклюена ли работа с кешем в настройках
     *
     * @var bool
     */
    protected bool $isCacheAccessible = true;

    /**
     * @var AnketaFieldsCacheService
     */
    protected AnketaFieldsCacheService $cachedFieldsService;

    public function __construct()
    {
        $this->isCacheAccessible = true;
        $this->cachedFieldsService = new AnketaFieldsCacheService();
    }

    /**
     * Получить данные по полям/документам анкеты без кеширования
     *
     * @param Bid $bid
     *
     * @return Collection
     */
    public function getBidFieldsRaw(Bid $bid): Collection
    {
        return SourceFactory::getInstance($bid)->getData();
    }

    /**
     * Делаем запрос к источнику полей, чтобы получить обновленный список и записать в кеш
     *
     * @param Bid $bid
     *
     * @return void
     */
    public function refreshBidFields(Bid $bid): void
    {
        $cacheSource = new CacheSource($bid);

        $data = $this->getBidFieldsRaw($bid);

        if ($this->isCacheAccessible) {
            $cacheSource->setData($data->toArray());
        }
    }

    /**
     * @param Bid $bid
     *
     * @return Collection
     */
    public function getCachedBidFields(Bid $bid): Collection
    {
        $cacheSource = new CacheSource($bid);

        if ($cacheSource->hasData()) {
            return $cacheSource->getData();
        }

        return new Collection();
    }

    /**
     * @param Bid $bid
     *
     * @return Collection
     */
    public function getQuestionnaireFields(Bid $bid): Collection
    {
        $relationsList = [
            'bid', 'extendedBid', 'customer', 'entity', 'shareholders', 'director', 'signer', 'beneficiaries'
        ];

        return $this->getFieldsByCollectionName($bid, $relationsList, new QuestionnaireFieldsAdapter());
    }

    /**
     * @param Bid $bid
     *
     * @return Collection
     */
    public function getBalancesFields(Bid $bid): Collection
    {
        return $this->getFieldsByCollectionName($bid, ['balances'], new BalancesFieldsAdapter());
    }

    public function getFieldsByCollectionName(Bid $bid, array $collectionNames, AnonymousAdapter $adapter): Collection
    {
        $fields = $this->getCachedBidFields($bid)->filter(function (array $collection, string $collectionName) use ($collectionNames) {
            return in_array($collectionName, $collectionNames);
        });

        if (empty($fields->first())) {
            $fields = $this->getBidFieldsRaw($bid)->filter(function (array $collection, string $collectionName) use ($collectionNames) {
                return in_array($collectionName, $collectionNames);
            });
            $this->cachedFieldsService->updateCachedCollections($bid, $fields->toArray());
        }

        return $adapter->apply($fields);
    }
}
