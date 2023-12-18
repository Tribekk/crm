<?php

namespace App\Service\Bid\Filling;

use App\Service\Bid\DTO\FullBidDto;

interface FillingSourceInterface
{
    /**
     * @return null|\App\Service\Bid\DTO\FullBidDto
     */
    public function get(): ?FullBidDto;

//    /**
//     * должен возвращать список документов в любом формате(для логов)
//     *
//     * @param string[]|null $list - список имен документов
//     * @return array
//     */
//    public function fillDocuments(?array $list = null): array;
}
