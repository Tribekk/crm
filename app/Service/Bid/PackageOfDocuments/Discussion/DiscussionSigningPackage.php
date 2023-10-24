<?php

namespace App\Service\Bid\PackageOfDocuments\Discussion;

use App\Source\PartnerIntegration\SourceFacadeFactory;
use Illuminate\Support\Collection;

class DiscussionSigningPackage extends DiscussionPackage
{

    /**
     * @return \Illuminate\Support\Collection
     * @throws \Exception
     */
    protected function getFiles(): Collection
    {
        $response = SourceFacadeFactory::get($this->bid->bank_slug)->getDiscussionSigningInfo($this->bid);

        $files = new Collection();

        if ($response->isSigning) {
            /** @var array{storedName: string, originalName: string, isSigned: bool} $file */
            foreach ($response->documents as $file) {
                $arrayFile = (array)$file;
                $arrayFile['messageId'] = $response->messageId;
                $files->push($arrayFile);
            }
        }

        return $files;
    }

}
