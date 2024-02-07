<?php

namespace App\Service\Act;

use App\Models\Acts\Act;
use App\Models\Documents\DocumentFile;
use App\Service\Act\Documents\FileDocumentService;
use Carbon\Carbon;
use App\Models\AgentUser;
use App\Enums\AgentStatusEnum;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\Exception\Exception;
use Symfony\Component\HttpFoundation\FileBag;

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
     * @param AgentUser $agent
     *
     * @return void
     * @throws ClassNotFoundException
     */
    public function generateByAgent(AgentUser $agent): void
    {
        Creator::init()->createForAgent($agent, Carbon::parse(date('Y-m-01')));
    }

    /**
     * @param Act     $agentAct
     * @param FileBag $files
     *
     * @return Act
     */
    public function upload(Act $agentAct, FileBag $files): Act
    {
        FileDocumentService::removeFiles($agentAct);
        /** @var UploadedFile $file */
        foreach ($files->get('files') as $i => $file) {
            FileDocumentService::saveFile($agentAct, $file);
        }
        return $agentAct->refresh();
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
            AgentDataSource::for($agentAct->agent)->forMonth($agentAct->date)
        );
    }

    /**
     * @param Act $agentAct
     *
     * @return DocumentFile
     * @throws ClassNotFoundException
     */
    public function getFile(Act $agentAct): DocumentFile
    {
        if (empty($agentAct->files)) {
            $agentAct = $this->updateAct($agentAct);
        }
        return $agentAct->refresh()->files->first();
    }

    /**
     *
     * Поменять статус акта
     *
     * @param Act $agentAct
     *
     * @return Act
     */
    public function toggleAccepted(Act $agentAct): Act
    {
        if ($agentAct->paid_at) {
            return $agentAct;
        }
        $agentAct->accepted = empty($agentAct->accepted) ? now() : null;
        $agentAct->save();
        return $agentAct;
    }

    /**
     *
     * Поменять статус оплаты акта
     *
     * @param Act $agentAct
     *
     * @return Act
     */
    public function togglePaid(Act $agentAct): Act
    {
        $agentAct->paid_at = empty($agentAct->paid_at) ? now() : null;
        if ($agentAct->paid_at && empty($agentAct->accepted)) {
            $agentAct->accepted = now();
        }
        $agentAct->save();
        return $agentAct;
    }
}
