<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService;

use App\Models\Bids\Bid;
use App\Models\Documents\Document;
use Illuminate\Support\Facades\Storage;
use App\Source\DigitalFace\DigitalFace;
use App\Source\DigitalFaceService\Get\MapsEnum;
use App\Source\DigitalFaceService\Get\AbstractGetMap;
use App\Source\DigitalFaceService\Update\FL\BaseFLMap;
use App\Source\DigitalFace\Config\DigitalFaceAttribute;
use App\Source\DigitalFace\Response\DigitalFaceResponse;
use App\Source\DigitalFaceService\Update\AbstractUpdateMap;

use function fopen;
use function explode;
use function pathinfo;
use function is_string;
use function array_reduce;

/**
 * Class DigitalFaceMapping
 */
final class DigitalFaceMapping
{
    /**
     * @param DigitalFace $digitalFace
     */
    public function __construct(private DigitalFace $digitalFace)
    {
    }

    /**
     * @param string $inn
     *
     * @return null|array
     */
    public function getBaseData(string $inn): ?array
    {
        $array = [];
        $result = $this->digitalFace->get($inn);

        if ($result->hasData()) {
            $data = $result->get()[DigitalFaceAttribute::BASE];

            $array['inn'] = $data['inn'];
            $array['kpp'] = $data['kpp'] ?? null;
            $array['status'] = $data['status'];
            $array['fullName'] = $data['name'];
            $array['shortName'] = $data['short_name'] ?? null;
            $array['ogrn'] = $data['ogrn'];
            $array['regionCode'] = $data['region_code'] ?? null;
        }

        return $array !== [] ? $array : null;
    }

    /**
     * @param string $inn
     * @param array $maps
     *
     * @return array
     */
    public function getFullData(string $inn, array $maps = []): array
    {
        $result = [];
        $maps = $this->getMaps($maps);
        $data = $this->digitalFace->get($inn, [DigitalFaceAttribute::FULL])->get();

        /** @var AbstractGetMap $map */
        foreach ($maps as $key => $map) {
            $mapClass = new $map();

            if ($mapClass instanceof AbstractGetMap) {
                foreach ($mapClass->map() as $k => $item) {
                    $array = explode('.', $item);

                    $value = array_reduce($array, static function ($item, $key) {
                        return $item[$key] ?? null;
                    }, $data);

                    if ($value) {
                        $dataCast = $mapClass->cast($k, $value);

                        if ($k === $key) {
                            $result[$key] = $dataCast;
                        } else {
                            $result[$key][$k] = $dataCast;
                        }
                    }
                }
            }
        }

        return $result;
    }

    /**
     * @param string $inn
     * @param array $data
     *
     * @return DigitalFaceResponse
     */
    public function download(string $inn, array $data): DigitalFaceResponse
    {
        return $this->digitalFace->download($inn, $data);
    }

    /**
     * @param Bid $bid
     * @param int $weight
     *
     * @return DigitalFaceResponse
     */
    public function update(Bid $bid, int $weight = DigitalFaceAttribute::WEIGHT_LOW): DigitalFaceResponse
    {
        $data[DigitalFaceAttribute::WEIGHT] = $weight;
        $peoples = (new BaseFLMap($bid))->getData();

        foreach ($peoples as $people) {
            $data['data'][DigitalFaceAttribute::BASE] = $people[DigitalFaceAttribute::BASE];
            $data['data'][DigitalFaceAttribute::ADDRESS] = $people[DigitalFaceAttribute::ADDRESS];
            $data['type'] = 'FL';
            $inn = $people[DigitalFaceAttribute::BASE]['inn'];

            $this->digitalFace->update($inn, $data);
        }

        $data['type'] = 'UL';
        $inn = $bid->principal->inn;

        foreach (AbstractUpdateMap::UL_MAPS as $key => $class) {
            /** @var AbstractUpdateMap $class */
            $data['data'][$key] = (new $class($bid))->getData();
        }

        return $this->digitalFace->update($inn, $data);
    }

    /**
     * @param Bid $bid
     * @param int $weight
     * @return bool
     */
    public function upload(Bid $bid, int $weight = DigitalFaceAttribute::WEIGHT_LOW): bool
    {
        $data = $bid->documents;
        $result = false;
        $docMaps = $bid->principal->isIp() ? DocumentMap::NAME_IP : DocumentMap::NAME_TYPE;

        foreach ($data as $item) {
            $type = $docMaps[$item->name] ?? null;

            if ($type) {
                $inn = $type === DocumentMap::TYPE_UL ? $bid->principal->inn : $bid->principal->director->inn;

                if ($inn) {
                    $result = !$this->uploadFile($inn, $item, $type, $weight)->hasError();

                    if ($result) {
                        $this->uploadSigs($inn, $item, $type, $weight);
                    }
                }
            }
        }

        return $result;
    }

    /**
     * @param string $inn
     * @param Document $document
     * @param string $type
     * @param int $weight
     * @return DigitalFaceResponse
     */
    private function uploadFile(
        string $inn,
        Document $document,
        string $type,
        int $weight = DigitalFaceAttribute::WEIGHT_LOW
    ): DigitalFaceResponse {
        $file['weight'] = $weight;
        $file['type'] = $type;
        $file['name'] = $document->name;
        $file['title'] = $document->title;
        $file['file'] = fopen(Storage::path($document->path), 'rb');
        $file['ext'] = pathinfo(Storage::path($document->path), PATHINFO_EXTENSION);

        return $this->digitalFace->upload($inn, $file);
    }

    /**
     * @param string $inn
     * @param Document $document
     * @param string $type
     * @param int $weight
     * @return void
     */
    private function uploadSigs(
        string $inn,
        Document $document,
        string $type,
        int $weight = DigitalFaceAttribute::WEIGHT_LOW
    ): void {
        foreach ($document->signatures as $signature) {
            $sig['weight'] = $weight;
            $sig['type'] = $type;
            $sig['name'] = $document->name;
            $sig['certificate'] = $signature->certificate;
            $sig['validation_status'] = $signature->validation_status;
            $sig['validation_date'] = $signature->validation_date;
            $sig['user_type'] = $signature->user_type;
            $sig['thumbprint'] = $signature->thumbprint;
            $sig['file'] = fopen(Storage::path($signature->path), 'rb');

            $this->digitalFace->upload($inn, $sig);
        }
    }

    /**
     * @param array $maps
     *
     * @return array
     */
    private function getMaps(array $maps = []): array
    {
        $result = [];

        if ($maps !== []) {
            foreach ($maps as $map) {
                if (is_string($map)) {
                    isset(MapsEnum::MAPS[$map]) && $result[$map] = MapsEnum::MAPS[$map];
                }
            }
        } else {
            $result = MapsEnum::FULL;
        }


        return $result;
    }
}
