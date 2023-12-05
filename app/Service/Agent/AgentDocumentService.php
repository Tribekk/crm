<?php

namespace App\Service\Agent;

use App\Service\Agent\PackageOfDocuments\Documents\AgentDocumentFactory;
use Carbon\Carbon;
use App\Models\AgentUser;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use App\Service\Agent\PackageOfDocuments\AgentPackageDocuments;
use App\Service\Agent\PackageOfDocuments\CollectionAgentDocuments;

/**
 * Class AgentService
 *
 * @package App\Service\Agent
 */
class AgentDocumentService
{
    /**
     * Получить пакет документов для агента
     *
     * @param AgentUser $agent
     *
     * @return CollectionAgentDocuments
     */
    public function package(AgentUser $agent): CollectionAgentDocuments
    {
        return AgentPackageDocuments::get($agent)->generate()->checkLoad();
    }

    /**
     * Сгенерировать документ
     *
     * @param AgentUser $agent
     * @param string $documentName
     *
     * @return void
     * @throws \Exception
     */
    public function generate(AgentUser $agent, string $documentName): void
    {
        $agentDocumentFactory = new AgentDocumentFactory($agent);
        $agentDocumentFactory->getDocument($documentName)->generate()->save();
    }

    /**
     * Получить путь к загруженному документу
     *
     * @param AgentUser $agent
     * @param string $documentName
     *
     * @return DocumentAbstract
     * @throws \Exception
     */
    public function getDocument(AgentUser $agent, string $documentName): DocumentAbstract
    {
        $agentDocumentFactory = new AgentDocumentFactory($agent);
        return $agentDocumentFactory->getDocument($documentName);
    }

    /**
     * Загрузить документ Агента
     *
     * @param \App\Models\AgentUser         $agent
     * @param \Illuminate\Http\UploadedFile $file
     * @param string                        $documentName
     *
     * @return array
     * @throws \App\Exceptions\DocumentNotDefined
     */
    public function upload(AgentUser $agent, UploadedFile $file, string $documentName): array
    {
        $filename = "{$documentName}.{$file->getClientOriginalExtension()}";

        $file->storeAs("agents/{$agent->id}", $filename, ['disk' => 'local']);
        $agent->update([$documentName => $filename]);

        return [
            'path' => $this->getDocument($agent, $documentName)->getFullPath(),
            'fileName' => $filename,
            'uploaded' => true,
        ];
    }

    /**
     * Сохранить подписанные документы и информацию о сертификате агента
     *
     * @param array $signedDocuments
     * @param mixed $certificate
     *
     * @return array
     * @throws \Exception
     */
    public function saveSignedDocuments(array $signedDocuments, mixed $certificate): array
    {
        $agent = Auth::user()->agent;
        $documents = $this->package($agent);
        $documents = EcpHelper::saveSignedDocuments($documents->toCollect(), $signedDocuments);
        $confirmed = [];
        foreach ($documents as $document) {
            $confirmed[$document->name] = [
                'valid' => EcpVerifier::verify($document->sigPath, $document->path),
                'date' => Carbon::now()->toDateTimeString(),
            ];
        }
        $agent->sig_agent_certificate_info = $certificate;
        $agent->sig_agent_confirmed_files = $confirmed;
        $agent->save();
        return $documents;
    }

}
