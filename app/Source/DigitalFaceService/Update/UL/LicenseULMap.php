<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\UL;

use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

/**
 * Class LicenseMap
 */
final class LicenseULMap extends AbstractUpdateMap
{
    /**
     * @return void
     */
    protected function map(): void
    {
        $licenses = $this->bid->principal->licenseList->toArray();

        if ($licenses !== []) {
            foreach ($licenses as $key => $license) {
                $this->data[$key]['number'] = $license['number'] ?? null;
                $this->data[$key]['issuer'] = $license['issuer'] ?? null;
                $this->data[$key]['source'] = $license['source'] ?? null;
                $this->data[$key]['date'] = $license['date'] ?? null;
                $this->data[$key]['date_start'] = $license['date_start'] ?? null;
                $this->data[$key]['date_end'] = $license['date_end'] ?? null;
                $this->data[$key]['status'] = $license['status'] ?? null;
                $this->data[$key]['addresses'] = $license['addresses'] ?? [];
                $this->data[$key]['services'] = $license['services'] ?? [];
            }
        }
    }
}
