<?php

namespace App\Service\Bid\PackageOfDocuments\Discussion;

use App\Service\EcpSigning\Enums\HashTypeEnum;
use App\Service\Bid\PackageOfDocuments\AbstractBidPackage;
use App\Service\Bid\PackageOfDocuments\Adapters\Single\BidDiscussionAdapter;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\DocumentsCollection;
use App\Source\PartnerIntegration\SourceFacadeFactory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

class DiscussionPackage extends AbstractBidPackage
{

    /**
     * @return \App\Service\Bid\PackageOfDocuments\DocumentsCollection
     * @throws \Exception
     */
    public function getSingleCollection(): DocumentsCollection
    {
        $collection = new DocumentsCollection();
        $files = $this->getFiles();

        /** @var array{storedName: string, originalName: string, isSigned: bool, base64: ?string} $file */
        foreach ($files as $file) {
            $document = new Document();
            $document->bidId = $this->bid->id;
            $document->bidNumberRequest = $this->bid->number_request;
            $document->title = File::name($file['originalName']);
            $document->extension = File::extension($file['originalName']);
            # Тут важно, чтобы было имя файла с расширением
            $document->name = $file['storedName'];
            $document->fileName = $file['storedName'];
            $document->uploaded = true;
            $document->hashType = HashTypeEnum::HASH_BASE_64;
            if (!empty($file['base64'])) {
                $document->ecpHash = $file['base64'];
            }
            $document->setAdapter(new BidDiscussionAdapter($this->bid, $file['messageId'] ?? null));
            $collection->push($document);
        }

        return $collection;
    }

    /**
     * @return \Illuminate\Support\Collection
     * @throws \Exception
     */
    protected function getFiles(): Collection
    {
        $files = new Collection();

        $messages = SourceFacadeFactory::get($this->bid->bank_slug)->getDiscussion($this->bid);

        /** @var \App\Service\Bid\Chat\DTO\DiscussionMessageDto $message */
        foreach ($messages as $message) {
            /** @var array{storedName: string, originalName: string, isSigned: bool} $file */
            foreach ($message->files as $file) {
                $files->push($file);
            }
        }

        return $files;
    }
}
