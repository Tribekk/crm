<?php

declare(strict_types=1);

namespace App\Http\Resources\Entity;

use App\Models\Entity\EntityLicense;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LicenseResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        /** @var EntityLicense $license */
        $license = $this->resource;

        $result = [];

        $result['id'] = $license->id;
        $result['number'] = $license->number;
        $result['issuer'] = $license->issuer;
        $result['source'] = $license->source;
        $result['activity'] = $license->activity;
        $result['status'] = $license->status;
        $result['is_accepted'] = $license->is_accepted;
        $result['date_start'] = $license->date_start;
        $result['date_end'] = $license->date_end;

        return $result;
    }

}
