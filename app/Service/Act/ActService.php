<?php

namespace App\Service\Act;

use App\Models\Acts\Act;
use Carbon\Carbon;
use App\Models\AgentUser;
use App\Enums\AgentStatusEnum;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\Exception\Exception;

/**
 * Class ActService
 *
 * @package App\Service\Agent
 */
class ActService
{
    /**
     * Генерировать все акты за выбранный период
     *
     * @param null|string $dateStart
     * @param null|string $dateEnd
     * @param array       $ids
     *
     * @return void
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws Exception
     */
    public function generateByAgent(AgentUser $agent): void
    {
        Creator::init()->createForAgent($agent, Carbon::parse(date('Y-m-01')));
    }

    /**
     * @param Act $agentAct
     *
     * @return string
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws Exception
     */
    public function get(Act $agentAct): string
    {
        return !empty($agentAct->path) ? $agentAct->path : $this->updateAct($agentAct)->path;
    }

    /**
     * @param Act $agentAct
     *
     * @return Act
     * @throws ClassNotFoundException
     */
    public function updateAct(Act $agentAct): Act
    {
        return Creator::init()->createForDataSource(
            AgentDataSource::for($agentAct->agent)
                ->forMonth($agentAct->date)
        );
    }

    /**
     * Генерировать все акты за выбранный период
     *
     * @param null|string $dateStart
     * @param null|string $dateEnd
     * @param array       $ids
     *
     * @return void
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws Exception
     */
    public function generateAll(string $dateStart = null, string $dateEnd = null, array $ids = []): void
    {
        $query = AgentUser::query()
            ->leftJoin('users', 'users.id', '=', 'agent_users.user_id')
            ->where('agent_users.status', '=', AgentStatusEnum::ACTIVE())
            ->where('users.is_blocked', '=', false)
            ->select('agent_users.*');

        if (!empty($ids)) {
            $query->whereIn('agent_users.id', $ids);
        }
        $agents = $query->get();

        $start = Carbon::parse($dateStart ?? date('Y-m-01'));
        $end = $dateEnd ? Carbon::parse($dateEnd) : now();

        while ($start->lte($end)) {
            $date = $start->format('Y-m-d');
            foreach ($agents as $agent) {
                Creator::init()->createForAgent($agent, $date);
            }

            $start->addMonth();
        }

    }

    /**
     * @param Act   $agentAct
     * @param mixed $file
     *
     * @return false|string
     */
    public function uploadAct(Act $agentAct, UploadedFile $file): bool|string
    {
        return $file->storeAs(File::dirname($agentAct->path), File::basename($agentAct->path), 'local');
    }

    /**
     *
     * Поменять статус оплаты акта
     *
     * @param Act  $agentAct
     * @param bool $isPaid
     *
     * @return Act
     */
    public function paid(Act $agentAct, bool $isPaid = true): Act
    {
        $agentAct->is_paid = $isPaid;
        $agentAct->paid_at = now();
        $agentAct->save();
        return $agentAct;
    }
}
