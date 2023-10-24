<?php

namespace App\Service\Bid\Anketa;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class BalancesFieldsAdapter extends AnonymousAdapter
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function apply(Collection $fields): Collection
    {
        $balances = collect($fields->get('balances'));

        $quarters = $balances
            ->mapWithKeys(function (array $balances) {
                $quarterKey = $balances['year'] . '_' . $balances['quarter'];
                return [
                    $quarterKey => [
                        'year' => $balances['year'],
                        'quarter' => $balances['quarter'],
                        'bankSlugs' => $balances['bankSlugs'] ?? [],
                    ],
                ];
            });

        $fields = collect($balances->first())
            ->filter(fn ($value, $key) => Str::of($key)->contains('code'))
            ->mapWithKeys(function ($value, $key) {
                $convertedKey = (string)Str::of($key)->replace('code', 'code_');
                return [$convertedKey => ['included' => true]];
            })
            ->filter();

        $result = new Collection();

        $bid = new Collection();
        $principal = new Collection();
        $principal->put('balances', $fields);
        $principal->put('quarters', $quarters);
        $bid->put('principal', $principal);
        $result->put('bid', $bid);

        return $result;
    }

}
