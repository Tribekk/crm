<?php

namespace App\Http\Resources\Document;

use App\Http\Resources\Bid\AttachedMultiBankBidResource;
use App\Models\Bids\Bid;
use App\Models\Documents\DocumentFile;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DownloadDocumentFileResource extends JsonResource
{
    private string $path;

    private string $extension;

    public function __construct($resource)
    {
        parent::__construct($resource);
        $this->path = $this->getPath();
        $this->extension = File::extension($this->getPath());
    }

    /**
     * @param $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'path' => $this->path,
            'title' => $this->getTitle(),
            'mime' => $this->getMime(),
        ];
    }

    /**
     * @return string
     */
    private function getPath(): string
    {
        return Storage::disk('local')->path($this->resource->path);
    }

    /**
     * @return string
     */
    private function getTitle(): string
    {
        $title = $this->resource->title ?: $this->resource->bidDocument->documentPackage->title;
        return Str::of("{$title}.{$this->extension}")->replace('/', '-');
    }

    /**
     *
     * @return mixed
     */
    private function getMime(): string
    {
        return File::mimeType($this->path);
    }
}
