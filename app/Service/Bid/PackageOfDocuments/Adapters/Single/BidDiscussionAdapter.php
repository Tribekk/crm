<?php

namespace App\Service\Bid\PackageOfDocuments\Adapters\Single;

use App\Models\Bids\Bid;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Source\PartnerIntegration\SourceFacadeFactory;

class BidDiscussionAdapter implements IAdapter
{

    /**
     * @param \App\Models\Bids\Bid $bid
     */
    public function __construct(
        private Bid $bid,
        private ?string $messageId = null,
    ) {
    }

    public function checkLoad(Document $packageDocument): Document
    {
        # Заглушка. Тк файлы лежат на домене банка
        return $packageDocument;
    }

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
        $content = SourceFacadeFactory::get($this->bid->bank_slug)
            ->getDiscussionFileContent($this->bid->external_id, $packageDocument->fileName, $this->messageId);
        $packageDocument->content = base64_encode($content);
        return $packageDocument;
    }

    /**
     * @param \App\Service\Bid\PackageOfDocuments\Document $packageDocument
     *
     * @return \App\Service\Bid\PackageOfDocuments\Document
     */
    public function generate(Document $packageDocument): Document
    {
        // TODO: Implement generate() method.
    }
}
