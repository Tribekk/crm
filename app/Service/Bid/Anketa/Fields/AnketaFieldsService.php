<?php

namespace App\Service\Bid\Anketa\Fields;

use App\Models\Bids\Bid;
use App\Service\Bid\Anketa\BalancesFieldsAdapter;
use App\Service\Bid\Anketa\Dto\DocumentDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use App\Service\Bid\Anketa\AnonymousAdapter;
use App\Service\Bid\Anketa\DocumentsAdapter;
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
     * @var \App\Service\Bid\Anketa\Fields\AnketaFieldsCacheService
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
     * @param \App\Models\Bids\Bid $bid
     *
     * @return \Illuminate\Support\Collection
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

    /**
     * @param Bid $bid
     *
     * @return Collection<DocumentDTO>
     */
    public function getQuestionnaireDocumentList(Bid $bid): Collection
    {
        $fields = $this->getFieldsByCollectionName($bid, ['anketaDocuments'], new DocumentsAdapter());

        return ($fields['anketaDocuments'] ?? new Collection())->values();
    }

    /**
     * @param Bid $bid
     *
     * @return void
     */
    public function refreshQuestionnaireDocumentList(Bid $bid): void
    {
        $fields = $this->getBidFieldsRaw($bid)->filter(function (array $collection, string $collectionName) {
            return $collectionName === 'anketaDocuments';
        });

        $this->cachedFieldsService->updateCachedCollections($bid, $fields->toArray());
    }

    /**
     * @param Bid $bid
     *
     * @return Collection
     */
    public function getOfferDocumentList(Bid $bid): Collection
    {
        $fields = $this->getFieldsByCollectionName($bid, ['offerDocuments'], new DocumentsAdapter());

        return ($fields['offerDocuments'] ?? new Collection())->values();
    }

    /**
     * @param Bid $bid
     *
     * @return Collection
     */
    public function getIssueDocumentList(Bid $bid): Collection
    {
        $fields = $this->getFieldsByCollectionName($bid, ['issueDocuments'], new DocumentsAdapter());

        return ($fields['issueDocuments'] ?? new Collection())->values();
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

    /**
     * Определяем, достаточно ли полей в кеше, для отображения анкеты на фронте
     *
     * @param Bid $bid
     * @return bool
     */
    public function isCacheCompleteForDisplayingBid(Bid $bid): bool
    {
        $relationsList = [
            'bid', 'extendedBid', 'entity', 'beneficiaries', 'anketaDocuments'
        ];

        return $this->getCachedBidFields($bid)->filter(function (array $collection, string $collectionName) use ($relationsList) {
                return in_array($collectionName, $relationsList);
            })->count() === count($relationsList);
    }

    /**
     * Заполнить кеш мастер заявки
     *
     * @param Bid $bid
     * @return void
     */
    public function populateMasterBidCache(Bid $bid): void
    {
        foreach ($bid->multiBankChildBids as $bidItem) {
            $this->populateMasterBidCacheFromBid($bid, $bidItem);
        }
    }

    public function populateMasterBidCacheFromBid(Bid $masterBid, Bid $childBid): void
    {
        $fields = new Collection();
        try {
            $fields = $this->getBidFieldsRaw($childBid);
            $this->cachedFieldsService->updateCachedCollections($childBid, $fields->toArray());
        } catch (\Throwable $e) {
            Log::error(sprintf(
                'Заявка %d. Ошибка получения полей анкеты для мастер заявки %d', $childBid->id, $masterBid->id . PHP_EOL . $e
            ));
        }
        $fields = $fields->mapWithKeys(function (array $fields, string $collectionName) use ($childBid) {
            $collection = collect($fields)->map(function (array $item) use ($childBid) {
                $item['bankSlugs'] = [$childBid->bank_slug];
                return $item;
            });
            return [$collectionName => $collection->toArray()];
        });

        $this->cachedFieldsService->updateCachedCollections($masterBid, $fields->toArray());
    }

}
