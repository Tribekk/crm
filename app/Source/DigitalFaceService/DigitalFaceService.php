<?php

declare(strict_types=1);

namespace App\Source\DigitalFaceService;

use App\Models\Bids\Bid;
use App\Source\DigitalFace\Config\DigitalFaceAttribute;
use Illuminate\Support\Facades\Log;
use App\Source\DigitalFace\Response\DigitalFaceResponse;

/**
 * Class DigitalFaceService
 */
final class DigitalFaceService
{
    /**
     * @param DigitalFaceMapping $digitalFaceMapping
     */
    public function __construct(private DigitalFaceMapping $digitalFaceMapping)
    {
    }

    /**
     * @param string $inn
     *
     * @return null|array
     */
    public function getShortInfoByEntity(string $inn): ?array
    {
        return $this->digitalFaceMapping->getBaseData($inn);
    }

    /**
     * @param string $inn
     *
     * @return array
     */
    public function getFullData(string $inn): array
    {
        return $this->digitalFaceMapping->getFullData($inn);
    }

    /**
     * @param string $inn
     * @param array $data
     *
     * @return DigitalFaceResponse
     */
    public function download(string $inn, array $data): DigitalFaceResponse
    {
        return $this->digitalFaceMapping->download($inn, $data);
    }

    /**
     * @param int $bidId
     * @param int $weight
     * @return DigitalFaceResponse|null
     */
    public function uploadBidData(int $bidId, int $weight = DigitalFaceAttribute::WEIGHT_LOW): ?DigitalFaceResponse
    {
        $bid = Bid::find($bidId);

        if ($bid) {
            $resultUpdate = $this->digitalFaceMapping->update($bid, $weight);

            if ($resultUpdate->hasError()) {
                Log::warning('Ошибка отправки данных в ЦП :' . $resultUpdate->getError());
            }
        }

        return $resultUpdate ?? null;
    }

    /**
     * @param int $bidId
     * @param int $weight
     * @return bool
     */
    public function uploadBidDocuments(int $bidId, int $weight = DigitalFaceAttribute::WEIGHT_LOW): bool
    {
        $bid = Bid::find($bidId);
        $result = false;

        if ($bid) {
            $result = $this->digitalFaceMapping->upload($bid, $weight);
        }

        return $result;
    }
}
