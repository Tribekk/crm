<?php

namespace App\Service\Documents\EcpSigning\Utils;

use App\Models\Bids\Bid;
use App\Models\Documents\Document;
use App\Service\Documents\EcpSigning\Enums\HashTypeEnum;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Handler
{
    public function __construct(
        private Bid $bid,
        private Document $document
    )
    {
    }

    /**
     * @param string $signature
     *
     * @return Handler
     */
    public function store(string $signature): self
    {
        $disk = Storage::disk('local');

        if ($this->document->cabinet === Document::CABINET_BANK) {
            /** @var OfferHash $offerHash */
            $offerHash = resolve(OfferHash::class, $this->bid->toArray());
            $disk->put($this->getSigLocation(), $offerHash->decode($signature));

            if ($offerHash->getType()->equals(HashTypeEnum::HASH_ECP())) {
                $disk->put($this->getSgnLocation(), $offerHash->decode($signature));
            }
        } else {
            $disk->put($this->getSigLocation(), $signature);
            $disk->put($this->getSgnLocation(), $signature);
        }

        return $this;
    }

    /**
     * @return string
     */
    public function getSigLocation(): string
    {
        $folderName = $this->document->cabinet === Document::CABINET_BANK
            ? 'bank' : 'client';

        $sigBaseName = $this->document->basename() . '.sig';
        if ($this->document->cabinet === Document::CABINET_BANK) {
            $sigBaseName = 'client_' . $sigBaseName;
        }

        return sprintf('bids/%d/%s/%s', $this->document->documentable_id, $folderName, $sigBaseName);
    }

    /**
     * @return string
     */
    public function getSgnLocation(): string
    {
        return Str::of($this->getSigLocation())->beforeLast('.sig') . '.sgn';
    }

}
