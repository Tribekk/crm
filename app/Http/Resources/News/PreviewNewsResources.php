<?php

declare(strict_types=1);

namespace App\Http\Resources\News;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class PreviewNewsResources
 *
 * Превью новости
 *
 * @package App\Http\Resources\API
 * @author  yzen.dev
 */
class PreviewNewsResources extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'topColor' => $this->topColor,
            'banners' => [
                'size_256x256' => [
                    'path' => $this->banners['256x256']['path'],
                ],
                'background' => [
                    'path' => $this->banners['background']['path'],
                ]
            ],
        ];
    }

}
