<?php

declare(strict_types=1);

namespace App\Http\Resources\News;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ClientNewsListItemResources
 *
 * Сокращенная информация о новости (для списка)
 *
 * @mixin News
 *
 * @package App\Http\Resources\News
 * @author  yzen.dev
 */
class ClientNewsListItemResources extends JsonResource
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
            'type' => $this->type,
            'title' => '',
            'banners' => [
                //todo: size_256x256 для мобилки, там старый формат
                'size_256x256' => ['path' => config('app.url') . '/api/news/images/' . $this->banners->{'256x256'}->path],
                '256x256' => ['path' => config('app.url') . '/api/news/images/' . $this->banners->{'256x256'}->path],
                'background' => ['path' => config('app.url') . '/api/news/images/' . $this->banners->background->path],
            ],
            'delay' => $this->delay,
            'createdAt' => $this->created_at,
        ];
    }

}
