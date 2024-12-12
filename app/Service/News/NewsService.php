<?php

declare(strict_types=1);

namespace App\Service\News;

use App\Enums\News\NewsEnum;
use App\Models\News;
use App\Service\News\DTO\CreateNewsDTO;

/**
 * Class NewsService
 *
 * @package App\Service\News
 */
class NewsService
{
    /**
     * @param \App\Service\News\DTO\CreateNewsDTO $createNewsDTO
     *
     * @return void
     */
    public function store(CreateNewsDTO $createNewsDTO)
    {
        $news = new News();
        $news->type = $createNewsDTO->type;
        $news->start_at = $createNewsDTO->startAt;
        $news->end_at = $createNewsDTO->endAt;
        $news->user_id = \Auth::id();
        $news->save();

        if ($createNewsDTO->type == NewsEnum::STORIES->value) {
            $news->title = $createNewsDTO->title;
            $news->delay = $createNewsDTO->delay;

            $path256 = $createNewsDTO->image256->store('news');
            $pathBackground = $createNewsDTO->imageBackground->store('news');

            $news->banners = [
                '256x256' => ['path' => basename($path256)],
                'background' => ['path' => basename($pathBackground)],
            ];
        }
        $news->save();
    }
}
