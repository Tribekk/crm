<?php

namespace App\Service\Agent\PackageOfDocuments;

use App\Models\AgentUser;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class CollectionAgentDocuments
{
    /**
     * @var array<Document>
     */
    public array $package;

    /**
     * @var \App\Models\AgentUser
     */
    private AgentUser $agent;

    /**
     * CollectionAgentDocuments constructor.
     *
     * @param \App\Models\AgentUser $agent
     * @param array                 $package
     */
    public function __construct(AgentUser $agent, array $package)
    {
        $this->agent = $agent;
        $this->package = $package;
    }

    /**
     * Получить полный пакет.
     *
     * @return array<Document>
     */
    public function get(): array
    {
        return $this->package;
    }

    /**
     * Получить Laravel Коллекцию.
     *
     * @return \Illuminate\Support\Collection
     */
    public function toCollect(): Collection
    {
        return collect($this->package);
    }

    /**
     * Конвертировать в массив.
     *
     * @return array<Document>
     */
    public function toArray(): array
    {
        return json_decode(json_encode($this->package), true);
    }

    /**
     * Конвертировать в JSON.
     *
     * @return false|string
     */
    public function toJson()
    {
        return json_encode($this->package, JSON_UNESCAPED_UNICODE);
    }

    /**
     * Получаем пакет документов с информацие о каждом документе из БД.
     * Загруженность, пути, расширение..
     *
     * @return mixed
     */
    public function checkLoad()
    {
        //return new $this($this->adapter, $this->adapter->checkLoad($this->package));
        // $this->adapter->checkLoad($this->package);
        return $this;
    }

    /**
     * Генерируем необходимые документы Агента
     *
     * @return $this
     */
    public function generate(): CollectionAgentDocuments
    {
        foreach ($this->package as $document) {
            // Генерируем те документы, которые необходимо генерировать (если их нет)
            if ($document->canBeGenerated) {
                $document = $this->checkDocument($document);
                if ($document->uploaded === true) {
                    continue;
                }
            }
            // Проверяем наличие загружаемых пользователем документов
            if ($document->canBeUploaded) {
                $this->checkDocument($document);
            }
        }
        return $this;
    }

    /**
     * Проверяем наличие документа
     *
     * @param \App\Service\PackageOfDocuments\Document $document
     *
     * @return \App\Service\PackageOfDocuments\Document
     */
    private function checkDocument(Document $document): Document
    {
        if (!empty($this->agent->{$document->name})) {
            $filename = $this->agent->{$document->name};
            $path = "agents/{$this->agent->id}/{$filename}";
            if (Storage::disk('local')->exists($path)) {
                $document->uploaded = true;
                $document->fileName = $filename;
                $document->path = $path;
            }
            // Если документ должен быть подписываемым, проверяем наличие подписанного документа
            if ($document->needToSign) {
                $filename = "$filename.sig";
                $path = "agents/{$this->agent->id}/{$filename}";
                if (!Storage::disk('local')->exists($path)) {
                    return $document;
                }
                $document->nameSig = $filename;
                $document->sigPath = $path;
                $document->signed = true;
                $document->sigCertificate = $this->agent->sig_agent_certificate_info;
                $document->sigInfo = !isset($this->agent->sig_agent_confirmed_files[$document->name]) ? []
                    : $this->agent->sig_agent_confirmed_files[$document->name];
            }
        }
        return $document;
    }

    /**
     * Получаем все не подписанные документы
     *
     * @return mixed
     */
    public function onlyNotSign()
    {
        return new $this($this->agent, collect($this->package)->filter(fn ($document) => !$document->signed)->toArray());
    }
}
