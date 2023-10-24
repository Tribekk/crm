<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\User;
use App\Models\LogFiling;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class LogActivityUserRepository
 *
 * @package    App\Repository\API
 */
class LogActivityUserRepository extends BaseAbstract
{
    /**
     * AgentRepository constructor.
     *
     * @param null|\Spatie\Activitylog\Models\Activity $logFiling
     */
    public function __construct(Activity $logFiling = null)
    {
        if (!$logFiling) {
            $logFiling = new Activity();
        }
        parent::__construct($logFiling);
    }
    
    
    /**
     * Получение списка заявок для клиента/агента
     *
     * @param array $request
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function allByFilter(array $request)
    {
        $this->query->with('causer');
        
        //$this->query->leftJoin('users', 'users.id', '=', 'activity_log.causer_id');
        if (!empty($request['filter']['causerId'])) {
            $this->query->where('activity_log.causer_id', $request['filter']['causerId']);
        }
        if (!empty($request['filter']['causerFio'])) {
            $this->query->whereHas(
                'causer',
                function ($query) use ($request) {
                    return $query->where('users.fio', 'ILIKE', '%' . $request['filter']['causerFio'] . '%');
                }
            );
        }
        
        if (!empty($request['filter']['subjectId'])) {
            $this->query->where('activity_log.subject_id', $request['filter']['subjectId']);
        }
        if (!empty($request['filter']['subjectId'])) {
            $this->query->where('activity_log.subject_id', $request['filter']['subjectId']);
        }
        if (!empty($request['filter']['subjectType'])) {
            $this->query->where('activity_log.subject_type', $request['filter']['subjectType']);
        }
        if (!empty($request['filter']['events'])) {
            $this->query->whereIn('activity_log.event', $request['filter']['events']);
        }
        if (!empty($request['sort']['order_by'])) {
            $this->query->orderBy($request['sort']['order_by'], $request['sort']['direction']);
        } else {
            $this->query->orderBy('id', 'desc');
        }
        
        return $this->query->paginate($request['itemsPerPage'] ?? 10, ['*'], 'page', $request['page'] ?? 1);
    }
}
