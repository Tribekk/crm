<?php

declare(strict_types=1);

namespace App\Http\Resources\News;

use App\Enums\UserTypeEnum;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class NewsListItemResources
 *
 * Сокращенная информация о новости (для списка)
 *
 * @mixin \App\Models\News
 *
 * @package App\Http\Resources\News
 * @author yzen.dev
 */
class NewsListItemResources extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'banners' => [
                '256x256' => ['path' => config('app.url') . '/api/v1/news/images/' . $this->banners->{'256x256'}->path],
                'background' => ['path' => config('app.url') . '/api/v1/news/images/' . $this->banners->background->path],
            ],
            'numberViews' => $this->number_views,
            'createdAt' => $this->created_at,
            'author' => $this->author,
            'delay' => $this->delay,
        ];
    
    }

}
