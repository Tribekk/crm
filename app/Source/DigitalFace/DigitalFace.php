<?php

declare(strict_types=1);

namespace App\Source\DigitalFace;

use App\Source\DigitalFace\Dto\UpdateDto;
use App\Source\DigitalFace\Dto\UploadDto;
use App\Source\DigitalFace\Dto\RequestDto;
use App\Source\DigitalFace\Dto\DownloadDto;
use App\Source\DigitalFace\Response\DigitalFaceResponse;

/**
 * Class DigitalFace
 */
final class DigitalFace
{
    /**
     * @param Request $request
     */
    public function __construct(private Request $request)
    {
    }

    /**
     * @param string        $inn
     * @param array<string> $data
     *
     * @return DigitalFaceResponse
     */
    public function get(string $inn, array $data = []): DigitalFaceResponse
    {
        return $this->request->requestGet(new RequestDto($inn, $data));
    }

    /**
     * @param string $inn
     * @param array  $data
     *
     * @return DigitalFaceResponse
     */
    public function download(string $inn, array $data): DigitalFaceResponse
    {
        return $this->request->download(new DownloadDto($inn, $data));
    }

    /**
     * @param string $inn
     * @param array  $data
     *
     * @return DigitalFaceResponse
     */
    public function update(string $inn, array $data): DigitalFaceResponse
    {
        return $this->request->requestUpdate(new UpdateDto($inn, $data));
    }

    /**
     * @param string $inn
     * @param array  $data
     *
     * @return DigitalFaceResponse
     */
    public function upload(string $inn, array $data): DigitalFaceResponse
    {
        return $this->request->upload(new UploadDto($inn, $data));
    }
}
