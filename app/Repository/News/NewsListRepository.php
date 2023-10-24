<?php

declare(strict_types=1);

namespace App\Repository\News;

use Carbon\Carbon;
use App\Models\News;
use App\Repository\BaseAbstract;

/**
 * Class NewsListRepository
 *
 * @package    App\Repository\News
 */
class NewsListRepository extends BaseAbstract
{
    /**
     * AgentRepository constructor.
     *
     * @param null|\App\Models\News $news
     */
    public function __construct(News $news = null)
    {
        if (!$news) {
            $news = new News();
        }
        parent::__construct($news);
    }
    
    /**
     * Получение актуального списка новостей
     *
     * @param array $request
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function allActual(array $request)
    {
        $this->query->select(
            [
                'news.id', 'news.type', 'news.delay', 'news.title', 'news.banners', 'news.start_at', 'news.end_at', 'news.created_at',
            ]
        );
        $this->query->whereDate('start_at', '<=', Carbon::now());
        $this->query->whereDate('end_at', '>=', Carbon::now());
        
        if (!empty($request['sort']['order_by'])) {
            $this->query->orderBy($request['sort']['order_by'], $request['sort']['direction']);
        } else {
            $this->query->orderBy('news.id', 'desc');
        }
        
        return $this->query->paginate($request['itemsPerPage'] ?? 10, ['*'], 'page', $request['page'] ?? 1);
    }
    
    /**
     * Получение списка новостей
     *
     * @param array $request
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function allByFilter(array $request)
    {
        $this->query->select(
            [
                'news.id', 'news.type', 'news.title', 'news.delay', 'news.created_at', 'news.banners', 'news.start_at', 'news.end_at', 'news.number_views',
                'users.fio as author',
            ]
        );
        $this->query->leftJoin('users', 'users.id', '=', 'news.user_id');
        /*if (!empty($request['filter']['causerId'])) {
            $this->query->where('news.causer_id', $request['filter']['causerId']);
        }*/
        
        if (!empty($request['sort']['order_by'])) {
            $this->query->orderBy($request['sort']['order_by'], $request['sort']['direction']);
        } else {
            $this->query->orderBy('news.id', 'desc');
        }
        
        return $this->query->paginate($request['itemsPerPage'] ?? 10, ['*'], 'page', $request['page'] ?? 1);
    }
}
