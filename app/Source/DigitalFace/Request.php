<?php

declare(strict_types=1);

namespace App\Source\DigitalFace;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;
use App\Source\DigitalFace\Dto\UpdateDto;
use App\Source\DigitalFace\Dto\UploadDto;
use App\Source\DigitalFace\Dto\RequestDto;
use App\Source\DigitalFace\Dto\DownloadDto;
use App\Source\DigitalFace\Config\MethodEnum;
use App\Source\DigitalFace\Response\DigitalFaceResponse;
use App\Source\DigitalFace\Config\DigitalFaceConfig;

use function implode;
use function in_array;
use function hash_hmac;

/**
 * Class Request
 */
final class Request
{
    /**
     * @param RequestDto $requestDto
     *
     * @return DigitalFaceResponse
     */
    public function requestGet(RequestDto $requestDto): DigitalFaceResponse
    {
        $url = $this->getUrl(MethodEnum::GET, $requestDto->getInn(), $requestDto->getData());
        $response = $this->setHeaders()->get($url);

        return new DigitalFaceResponse($response);
    }

    /**
     * @param DownloadDto $downloadDto
     *
     * @return DigitalFaceResponse
     */
    public function download(DownloadDto $downloadDto): DigitalFaceResponse
    {
        $url = $this->getUrl(MethodEnum::DOWNLOAD, $downloadDto->getInn());
        $response = $this->setHeaders()->get($url, $downloadDto->getData());

        return new DigitalFaceResponse($response);
    }

    /**
     * @param UploadDto $uploadDto
     *
     * @return DigitalFaceResponse
     */
    public function upload(UploadDto $uploadDto): DigitalFaceResponse
    {
        $url = $this->getUrl(MethodEnum::UPLOAD, $uploadDto->getInn());
        $response = $this->setHeaders()->attach('file', $uploadDto->getFile())->post($url, $uploadDto->getData());

        return new DigitalFaceResponse($response);
    }

    /**
     * @param UpdateDto $updateDto
     *
     * @return DigitalFaceResponse
     */
    public function requestUpdate(UpdateDto $updateDto): DigitalFaceResponse
    {
        $url = $this->getUrl(MethodEnum::UPDATE, $updateDto->getInn());
        $response = $this->setHeaders()->post($url, $updateDto->getData());

        return new DigitalFaceResponse($response);
    }

    /**
     * @return PendingRequest
     */
    private function setHeaders(): PendingRequest
    {
        return Http::withHeaders([
            'X-auth-key'       => DigitalFaceConfig::PUBLIC_KEY,
            'X-auth-signature' => hash_hmac('sha256', DigitalFaceConfig::PUBLIC_KEY, DigitalFaceConfig::PRIVATE_KEY),
            'Accept'           => 'application/json',
        ]);
    }

    /**
     * @param string $method
     * @param string $inn
     * @param array  $attrs
     *
     * @return string
     */
    private function getUrl(string $method, string $inn, array $attrs = []): string
    {
        $url = DigitalFaceConfig::URL;

        if (in_array($method, MethodEnum::METHODS, true)) {
            $url .= '/' . $method;
        }

        if ($inn) {
            $url .= '/' . $inn;
        }

        if ($attrs !== []) {
            $attribute = implode(',', $attrs);

            $url .= '?' . $attribute;
        }

        return $url;
    }
}
