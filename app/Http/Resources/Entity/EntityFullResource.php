<?php

declare(strict_types=1);

namespace App\Http\Resources\Entity;

use App\Helpers\Helper;
use App\Models\Entity\FinancialData;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Entity\Shareholder\Raw\ShareholderResource;

/**
 * Class EntityFullResource
 *
 * Информация о заявке
 *
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class EntityFullResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var \App\Models\Entity\Entity $entity */
        $entity = $this->resource;

        $result = $entity->toArray();

        if (Helper::isUL($entity->inn)) {
            $result['director'] = new PersonFullResource($entity->director);
        } else {
            $result['director'] = new PersonFullResource(null);
        }
        $result['signer'] = new PersonFullResource($entity->signer);
        $result['beneficiaries'] = PersonFullResource::collection($entity->beneficiaries);
        $result['shareholders'] = ShareholderResource::collection($entity->shareholders);
        $result['balances'] = $entity->financialDatas
            ->mapWithKeys(fn (FinancialData $finData) => [$finData->year . '_' . $finData->quarter => $finData]);
        $result['licenseList'] = LicenseResource::collection(
            $entity->licenseList->sortBy(['number', 'source', 'issuer'])
        );

        return $result;
    }

}
