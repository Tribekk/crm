<?php

namespace App\Service\Bid\PackageOfDocuments\Change;

use App\Models\Bids\Bid;
use App\Models\DocumentSignature;
use App\Service\Bid\PackageOfDocuments\AbstractBidPackage;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\AnonymousAdapter;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use App\Source\PartnerIntegration\YoRobot\Modules\Changes\YorobotChangesService;
use Illuminate\Support\Facades\File;

class ChangePackage extends AbstractBidPackage
{

    /**
     * @param \App\Models\Bids\Bid $bid
     * @param int             $changeNumber
     */
    public function __construct(
        protected Bid $bid,
        protected int $changeNumber,
    ) {
        parent::__construct($bid);
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function getSingleCollection(): DocumentsCollection
    {
        $collection = new DocumentsCollection();

        $service = new YorobotChangesService();
        $service->setHost($this->bid->source);

        $change = collect($service->getChanges($this->bid->external_id))
            ->first(fn (array $change) => $change['change_number'] === $this->changeNumber);

        $documents = $change['documents'] ?? [];

        foreach ($documents as $document) {
            $packageDocument = new Document();

            $packageDocument->bidId = $this->bid->id;
            $packageDocument->bidNumberRequest = $this->bid->number_request;
            $packageDocument->name = $document['name'];
            $packageDocument->title = $document['title'];
            $packageDocument->extension = File::extension($document['path']);
            $packageDocument->uploaded = $document['uploaded'];
            $packageDocument->hashType = HashTypeEnum::HASH_BASE_64;

            if (!empty($document['clientCertificate'])) {
                $packageDocument->clientSignature = new  DocumentSignature(
                    [
                        'certificate' => $document['clientCertificate'],
                        'validation_status' => optional($document['clientConfirm'])['valid'] === true ? 'VALID' : 'NOT_VALID',
                        'validation_date' => $document['clientConfirm']['date'] ?? null,
                        'user_type' => 'entity',
                    ]
                );
            }
            if (!empty($document['bankCertificate'])) {
                $packageDocument->bankSignature = new  DocumentSignature(
                    [
                        'certificate' => $document['bankCertificate'],
                        'validation_status' => optional($document['bankConfirm'])['valid'] === true ? 'VALID' : 'NOT_VALID',
                        'validation_date' => $document['bankConfirm']['date'] ?? null,
                        'user_type' => 'bank',
                    ]
                );
            }

            $packageDocument->setAdapter(new AnonymousAdapter());

            $collection->push($packageDocument);
        }

        return $collection;
    }
}
