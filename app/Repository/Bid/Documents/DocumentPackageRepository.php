<?php

declare(strict_types=1);

namespace App\Repository\Bid\Documents;

use App\Models\Bids\Bid;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class DocumentPackagesRepository
 */
class DocumentPackageRepository
{
    /**
     * Получить документы-шаблоны для заявки
     *
     * @param Bid   $bid
     * @param array $types
     *
     * @return Collection
     */
    public function getByTypes(Bid $bid, array $types): Collection
    {
        $typeInString = implode(',', array_map(fn(string $type) => "'$type'", $types));
        return collect(
            DB::select(
                'SELECT * FROM document_packages WHERE is_individual = false
                                  AND (contract_type = ? OR contract_type IS NULL)
                                  AND type IN (' . $typeInString . ')',
                [
                    $bid->contract_type
                ]
            )
        );
    }

    /**
     * Получить документы-шаблоны для заявки
     *
     * @param Bid $bid
     *
     * @return Collection
     */
    public function get(Bid $bid): Collection
    {
        return collect(
            DB::select(
                'SELECT * FROM document_packages WHERE is_individual = false AND (contract_type = ? OR contract_type IS NULL)',
                [
                    $bid->contract_type
                ]
            )
        );
    }
}
