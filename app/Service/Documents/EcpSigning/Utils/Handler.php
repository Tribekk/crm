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
        $disk->put($this->getSigLocation(), $signature);
        $disk->put($this->getSgnLocation(), $signature);
        return $this;
    }

    /**
     * @return string
     */
    public function getSigLocation(): string
    {
        $sigBaseName = $this->document->basename() . '.sig';
        return sprintf('bids/%d/documents/%s/%s', $this->document->documentable_id, $this->document->type, $sigBaseName);
    }

    /**
     * @return string
     */
    public function getSgnLocation(): string
    {
        return Str::of($this->getSigLocation())->beforeLast('.sig') . '.sgn';
    }

}
