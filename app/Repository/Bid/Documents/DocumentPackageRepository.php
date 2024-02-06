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
