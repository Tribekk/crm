<?php

declare(strict_types=1);

namespace App\Http\Resources\News;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class NewsResources
 *
 * Новость
 *
 * @package App\Http\Resources\News
 * @author  yzen.dev
 */
class NewsResources extends JsonResource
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
            'title' => $this->title,
            'content' => $this->content,
            'banners' => [
                '256x256' => [
                    'path' => $this->banners['256x256'],
                ],
            ],
        ];
    }
    
}
