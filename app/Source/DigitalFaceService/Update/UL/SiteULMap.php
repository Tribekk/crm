<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService\Update\UL;

use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

/**
 * Class SiteMap
 */
final class SiteULMap extends AbstractUpdateMap
{
    /**
     * @return void
     */
    protected function map(): void
    {
        isset($this->bid->principal->contact_site) && $this->data[] = $this->bid->principal->contact_site;
    }
}
