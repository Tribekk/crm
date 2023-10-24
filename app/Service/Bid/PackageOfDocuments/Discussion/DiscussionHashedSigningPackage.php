<?php

namespace App\Service\Bid\PackageOfDocuments\Discussion;

use App\Source\PartnerIntegration\SourceFacadeFactory;
use Illuminate\Support\Collection;

class DiscussionHashedSigningPackage extends DiscussionPackage
{

    /**
     * @return \Illuminate\Support\Collection
     * @throws \Exception
     */
    protected function getFiles(): Collection
    {
        $documents = SourceFacadeFactory::get($this->bid->bank_slug)->getDiscussionHashedDocuments($this->bid);

        $files = new Collection();

        /** @var array{name: string, base64: string, ecp_hash: string} $document */
        foreach ($documents as $document) {
            $files->push(
                [
                    'originalName' => $document['original_name'],
                    'storedName' => $document['name'],
                    'base64' => $document['base64'],
                ]
            );
        }

        return $files;
    }

}
