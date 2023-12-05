<?php

namespace App\Service\Agent\Acts;

use Carbon\Carbon;
use App\Models\Acts\Act;
use App\Models\AgentUser;
use App\Enums\AgentActTagsEnum;
use App\Enums\AgentActStatusEnum;
use App\Service\Agent\Acts\DTO\ActDTO;
use App\Service\Act\Documents\AgentActDocument;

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
     * @param \App\Models\AgentUser $agent
     * @param string|\Carbon\Carbon $date
     * @param bool                  $withManual - обновить акты, загруженные вручную
     *
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function createForAgent(AgentUser $agent, string|Carbon $date, $withManual = false): void
    {
        $dataSource = AgentDataSource::for($agent)
            ->forMonth($date);

        if (!$dataSource->hasReleasedBids() && $withManual) {
            $this->deleteForDataSource($dataSource);
        }

        $this->createForDataSource($dataSource, $withManual);
    }

    /**
     * @param \App\Service\Agent\Acts\AgentDataSource $dataSource
     * @param bool                                    $withManual - обновить, если акт был загружен вручную
     *
     * @return \App\Models\Acts\Act
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function createForDataSource(AgentDataSource $dataSource, bool $withManual = false): Act
    {
        /** @var Act $agentAct */
        $agentAct = Act::query()
            ->where([
                'agent_id' => $dataSource->agent->id,
                'date' => $dataSource->from,
            ])
            ->first();

        if ($agentAct && !$withManual && $agentAct->hasTag(AgentActTagsEnum::UPLOAD_ACT())) {
            return $agentAct;
        }

        $dto = new ActDTO();
        $dto->statistics = $dataSource->getStatistics();
        $dto->bids = $dataSource->getBids();
        $dto->from = $dataSource->from;
        $dto->to = $dataSource->to;

        $actDocument = new AgentActDocument($dataSource->agent, $dto);
        $actDocument->generate()->save();

        /** @var Act $agentAct */
        $agentAct = Act::query()->updateOrCreate(
            [
                'agent_id' => $dataSource->agent->id,
                'date' => $dataSource->from,
            ],
            [
                'path' => $actDocument->getPath(),
                'count' => $dto->statistics->count,
                'sum' => $dto->statistics->exec_sum,
                'commission' => $actDocument->getTotalPrice(),
                'tags' => [],
                'certificates' => [],
                'sig_flag' => AgentActStatusEnum::STATUS_NOT_SIGNED(),
            ]
        );

        return $agentAct;
    }

    /**
     * @param \App\Service\Agent\Acts\AgentDataSource $dataSource
     *
     * @return void
     */
    public function deleteForDataSource(AgentDataSource $dataSource): void
    {
        Act::query()
            ->where('date', $dataSource->from)
            ->where('agent_id', $dataSource->agent->id)
            ->delete();
    }

}
