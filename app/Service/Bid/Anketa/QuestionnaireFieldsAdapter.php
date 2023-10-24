<?php

namespace App\Service\Bid\Anketa;

use App\Helpers\Helper;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class QuestionnaireFieldsAdapter extends AnonymousAdapter
{

    public function apply(Collection $fields): Collection
    {
        $converted = $fields
            ->mapWithKeys(function (array $collection, string $collectionName) {
                return [
                    $this->getActualCollectionName($collectionName) => $this->prepareCollection(collect($collection)),
                ];
            });

        $result = new Collection();

        $principal = $this->pluckCollectionByName('principal', $converted);
        $principal->put('director', $this->pluckCollectionByName('director', $converted));
        $principal->put('signer', $this->pluckCollectionByName('signer', $converted));
        $principal->put('beneficiaries', $this->pluckCollectionByName('beneficiaries', $converted));
        $principal->put('shareholders', $this->pluckCollectionByName('shareholders', $converted));

        $bid = $this->pluckCollectionByName('bid', $converted);
        $bid->put('principal', $principal);
        $bid->put('customer', $this->pluckCollectionByName('customer', $converted));
        $bid->put('extended', $this->pluckCollectionByName('extended', $converted));

        $result->put('bid', $bid);

        return $result;
    }

    /**
     * @param string                         $name
     * @param \Illuminate\Support\Collection $collection
     *
     * @return \Illuminate\Support\Collection
     */
    protected function pluckCollectionByName(string $name, Collection $collection): Collection
    {
        return $collection->get($name) ?? new Collection();
    }

    /**
     * @param \Illuminate\Support\Collection $items
     *
     * @return \Illuminate\Support\Collection
     */
    protected function prepareCollection(Collection $items): Collection
    {
        $result = [];

        foreach ($items as $item) {
            $key = Str::of($item['name']);
            if ($key->contains('.')) {
                $parentKey = $this->convertFieldName((string)$key->before('.'));
                $subFieldPath = (string)$key->after('.');
                if (!isset($result[$parentKey])) {
                    $result[$parentKey] = new Collection();
                }
                $result[$parentKey][$subFieldPath] = ['included' => true, 'bankSlugs' => $item['bankSlugs'] ?? []];
            } else {
                $result[$this->convertFieldName($item['name'])] = ['included' => true, 'bankSlugs' => $item['bankSlugs'] ?? []];
            }
        }

        return collect($result);
    }

    /**
     * Конвертируем поля из camelCase в snake_case
     *
     * @param string $fieldName
     *
     * @return string
     */
    protected function convertFieldName(string $fieldName): string
    {
        return Helper::customSnake($fieldName);
    }
}
