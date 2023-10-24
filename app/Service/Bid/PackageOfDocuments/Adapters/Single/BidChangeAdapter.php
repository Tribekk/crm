<?php

namespace App\Service\Bid\PackageOfDocuments\Adapters\Single;

use App\Models\Bids\Bid;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Source\PartnerIntegration\YoRobot\Modules\Changes\YorobotChangesService;

/**
 *
 */
class BidChangeAdapter implements IAdapter
{

    /**
     * @param \App\Models\Bids\Bid $bid
     * @param int             $changeNumber
     */
    public function __construct(
        private Bid $bid,
        private int $changeNumber,
    ) {
    }

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function checkLoad(Document $packageDocument): Document
    {
        # Заглушка. Тк файлы лежат на домене банка
        return $packageDocument;
    }

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function checkSign(Document $packageDocument): Document
    {
        # Заглушка. Тк файлы лежат на домене банка
        return $packageDocument;
    }

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     */
    public function fillContent(Document $packageDocument): Document
    {
        $service = new YorobotChangesService();
        $service->setHost($this->bid->source);
        $data = ['changeNumber' => $this->changeNumber, 'documentName' => $packageDocument->name];
        $response = $service->downloadDocument($this->bid->external_id, $data);
        if (!empty($response['content'])) {
            $packageDocument->content = base64_encode($response['content']);
        }

        return $packageDocument;
    }

    /**
     * @param Document $packageDocument
     * @return Document
     */
    public function generate(Document $packageDocument): Document
    {
        return $packageDocument;
    }
}
