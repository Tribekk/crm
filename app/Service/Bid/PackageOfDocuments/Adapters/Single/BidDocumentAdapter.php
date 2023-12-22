<?php

namespace App\Service\Bid\PackageOfDocuments\Adapters\Single;

use RuntimeException;
use App\Models\Bids\Bid;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Service\Bid\PackageOfDocuments\Document;

class BidDocumentAdapter implements IAdapter
{
    /**
     * @param \App\Models\Bids\Bid $bid
     */
    public function __construct(
        private Bid $bid
    ) {
    }

    /**
     * @param Document $packageDocument
     *
     * @return Document
     */
    public function checkLoad(Document $packageDocument): Document
    {
        $disk = Storage::disk('local');

        $bidDocument = $this->bid->document($packageDocument->name);

        $packageDocument->bidId = $this->bid->id;
        $packageDocument->bidNumberRequest = $this->bid->number_request;
        $packageDocument->originalBankSlug = $this->bid->bank_slug;

        if (!$bidDocument->uploaded) {
            $packageDocument->uploaded = false;
            return $packageDocument;
        }

        $packageDocument->path = $bidDocument->path;
        $packageDocument->comment = $bidDocument->comment;
        $packageDocument->extension = $bidDocument->extension();
        $packageDocument->uploaded = $disk->exists($bidDocument->path);
        $packageDocument->fileName = File::name($bidDocument->path);

        return $packageDocument;
    }

    /**
     * @param Document $packageDocument
     *
     * @return Document
     */
    public function checkSign(Document $packageDocument): Document
    {
        return $packageDocument;
    }

    /**
     * @param Document $packageDocument
     *
     * @return Document
     */
    public function fillContent(Document $packageDocument): Document
    {
        $disk = Storage::disk('local');

        if (!$packageDocument->uploaded) {
            $this->checkLoad($packageDocument);
        }
        if (!$packageDocument->signed) {
            $this->checkSign($packageDocument);
        }
        if ($packageDocument->uploaded) {
           $packageDocument->content = base64_encode($disk->get($packageDocument->path));
        }
        if ($packageDocument->signed) {
            $packageDocument->clientSignatureContent = base64_encode($disk->get($packageDocument->clientSignature->path));
        }

        return $packageDocument;
    }

    /**
     * @param Document $packageDocument
     *
     * @return Document
     */
    public function generate(Document $packageDocument): Document
    {
       $class = $packageDocument->generator;

        if (!$packageDocument->canBeGenerated || !class_exists($class)) {
            return $packageDocument;
        }

        if ($packageDocument->signed || $packageDocument->signedByBank) {
            throw new RuntimeException(
                sprintf('Заявка %d. Попытка перегенерить подписанный документ %s', $this->bid->id, $packageDocument->name)
            );
        }

        /** @var \App\Service\Documents\DocumentAbstract $generator */
        $generator = new $class($this->bid, $packageDocument);
        $generator->generate()->save();
        $packageDocument->uploaded = true;
        $packageDocument->path = $generator->getPath();
        $packageDocument->extension = File::extension($generator->getPath());
        $packageDocument->fileName = File::name($generator->getPath());

        return $packageDocument;
    }

}
