<?php

namespace App\Service\Act;

use App\Service\Act\Documents\ActDocumentHelper;
use App\Service\Act\Documents\FileDocumentService;
use App\Service\Act\Documents\Generator\DocumentGeneratorService;
use Carbon\Carbon;
use App\Models\Acts\Act;
use App\Models\AgentUser;
use ClassTransformer\Exceptions\ClassNotFoundException;

/**
 * Фасад для создания акта агента
 */
class Creator
{
    /**
     * @return static
     */
    public static function init(): self
    {
        return new self();
    }

    /**
     * Создает для агента акты за указанный месяц,
     * если не было выдач за указанный месяц - акты не создаются
     *
     * @param AgentUser     $agent
     * @param string|Carbon $date
     *
     * @throws ClassNotFoundException
     */
    public function createForAgent(AgentUser $agent, string|Carbon $date): void
    {
        $dataSource = AgentDataSource::for($agent)->forMonth($date);
        $this->deleteForDataSource($dataSource);
        $this->createForDataSource($dataSource);
    }

    /**
     * @param AgentDataSource $dataSource
     *
     * @return Act
     * @throws ClassNotFoundException
     */
    public function createForDataSource(AgentDataSource $dataSource): Act
    {
        $statistics = $dataSource->getStatistics();

        /** @var Act $agentAct */
        $agentAct = Act::query()->updateOrCreate(
            [
                'user_id' => $dataSource->agent->user->id,
                'date' => $dataSource->from,
            ],
            [
                'count' => $statistics->count,
                'sum' => $statistics->exec_sum,
                'commission' => $statistics->total_final_reward,
                'commission_tax' => ActDocumentHelper::calculateTotalFinalRewardTax($dataSource->agent, $statistics->total_final_reward),
            ]
        );
        FileDocumentService::removeFiles($agentAct);

        $service = new DocumentGeneratorService($agentAct, $dataSource);
        $service->generate()->save();

        return $agentAct->refresh();
    }

    /**
     * @param AgentDataSource $dataSource
     *
     * @return void
     */
    public function deleteForDataSource(AgentDataSource $dataSource): void
    {
        $acts = Act::query()
            ->where('date', $dataSource->from)
            ->where('user_id', $dataSource->agent->user->id)
            ->get();
        foreach ($acts as $act) {
            FileDocumentService::removeFiles($act);
        }
        Act::query()
            ->where('date', $dataSource->from)
            ->where('user_id', $dataSource->agent->user->id)
            ->delete();
    }
}
