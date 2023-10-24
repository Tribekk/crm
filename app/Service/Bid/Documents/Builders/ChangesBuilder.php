<?php

namespace App\Service\Bid\Documents\Builders;

use App\Models\Bids\Bid;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidChangeAdapter;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\IAdapter;
use App\Service\Bid\PackageOfDocuments\Change\ChangePackage;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Source\PartnerIntegration\YoRobot\Modules\Changes\YorobotChangesService;

class ChangesBuilder extends AbstractBuilder
{

    /**
     * @var array|string[]
     */
    private array $documentsToSignByClient = ['doc_bg_change', 'doc_additional_agreement', 'doc_notification_pay'];

    public function __construct(Bid $bid, private int $changeNumber)
    {
        parent::__construct($bid);
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function prepareSigningCollection(): DocumentsCollection
    {
        $collection = new DocumentsCollection();

        $service = new YorobotChangesService();
        $service->setHost($this->bid->source);
        $data = [
            'documents' => collect($this->documentsToSignByClient)
                ->map(fn (string $documentName) => ['name' => $documentName])->toArray(),
        ];
        $response = $service->getEcpHashes($this->bid->external_id, $data);
        $documents = $response['documents'] ?? [];
        foreach ($documents as $document) {
            $packageDocument = new Document();
            $packageDocument->bidId = $this->bid->id;
            $packageDocument->bidNumberRequest = $this->bid->number_request;
            $packageDocument->name = $document['name'];
            $packageDocument->ecpHash = $document['base64'];
            $collection->push($packageDocument);
        }

        return $collection;
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function getSigningCollection(): DocumentsCollection
    {
        return $this->prepareSigningCollection();
    }

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     */
    public function getClientCollection(): DocumentsCollection
    {
        $collection = $this->agentCollection->filter(function (Document $document) {
            return in_array($document->name, $this->documentsToSignByClient);
        });

        return new DocumentsCollection($collection);
    }

    /**
     * @return \App\Service\Documents\Bids\Builders\AbstractBuilder
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function build(): AbstractBuilder
    {
        $this->agentCollection = (new ChangePackage($this->bid, $this->changeNumber))
            ->getSingleCollection()
            ->filter(function (Document $document) {
                if ($document->name === 'doc_scan_change' && !$document->uploaded) {
                    return false;
                }
                return true;
            });

        return $this;
    }

}
