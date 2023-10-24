<?php

namespace App\Http\Controllers\Api\News;

use App\Http\ApiResponse;
use App\Models\News;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\JsonResponse;
use App\Service\News\NewsService;
use App\Http\Controllers\Controller;
use ClassTransformer\ClassTransformer;
use App\Service\News\DTO\CreateNewsDTO;
use Illuminate\Support\Facades\Storage;
use App\Repository\News\NewsListRepository;
use App\Http\Requests\News\NewsListRequest;
use App\Http\Requests\News\CreateNewsRequest;
use App\Http\Resources\News\ClientNewsListItemResources;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Class NewsController
 *
 * @package App\Http\Controllers
 */
class NewsController extends Controller
{
    public function __construct(
        private NewsListRepository $newsListRepository
    ) {
    }

    public function index(NewsListRequest $request): JsonResponse
    {
        $news = $this->newsListRepository->allByFilter($request->toArray());
        return ApiResponse::success(['items' => ClientNewsListItemResources::collection($news)]);
    }

    public function allActual(NewsListRequest $request): JsonResponse
    {
        $news = $this->newsListRepository->allActual($request->toArray());
        return ApiResponse::success(['items' => ClientNewsListItemResources::collection($news)]);
    }

    /**
     * @param string $fileName
     *
     * @return BinaryFileResponse
     */
    public function image(string $fileName): BinaryFileResponse
    {
        $file = Storage::disk('local')->path('news/' . $fileName);

        return ApiResponse::download($file);
    }

    /**
     * @param News $news
     *
     * @return JsonResponse
     */
    public function show(News $news): JsonResponse
    {
        return ApiResponse::success($news);
    }

    /**
     * @param News $news
     *
     * @return JsonResponse
     */
    public function delete(News $news): JsonResponse
    {
        Storage::disk('local')->delete($news->banners->{'256x256'}->path);
        Storage::disk('local')->delete($news->banners->background->path);
        $news->delete();

        return ApiResponse::success();
    }


    /**
     * @param CreateNewsRequest $request
     * @param NewsService $newsService
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function store(CreateNewsRequest $request, NewsService $newsService): JsonResponse
    {
        $newsService->store(
            ClassTransformer::transform(CreateNewsDTO::class, $request->all())
        );
        return ApiResponse::success();
    }

}
