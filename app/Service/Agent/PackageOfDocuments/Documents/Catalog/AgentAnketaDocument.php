<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;

use App\Models\AgentUser;
use Exception;
use App\Formatters;

use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use App\Service\Documents\DocumentAbstract;
use App\Service\Documents\Fields\BaseFields;
use App\Service\Documents\Fields\AgentFields;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

class AgentAnketaDocument extends AbstractAgentDocument
{
    use Formatters, AgentFields, BaseFields;

    /** @var string Наименование шаблона */
    protected string $name = 'anketa_file';

    /** @var string Наименование документа */
    protected string $title = 'Анкета агента';

    /** @var string Расширение */
    protected string $format = 'docx';

    /** @var \PhpOffice\PhpWord\TemplateProcessor */
    protected TemplateProcessor $templateProcessor;

    /**
     * AgentAnketaDocument constructor
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $filename = empty($agent->{$this->name}) ? "{$this->name}.{$this->format}" : $agent->{$this->name};
        $this->path = "agents/{$this->agent->id}/{$filename}";
    }

    /**
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    public function generate(): DocumentAbstract
    {
        $this->makeDocument();
        return $this;
    }

    /**
     * @param null $attr
     *
     * @return string
     */
    public function get($attr = null): string
    {
        // Если требуется подписанный документ
        if ($attr['signed'] === true) {
            $this->path = "agents/{$this->agent->id}/agent_{$this->agent->{$this->name}}.sig";
        }
        if ($this->disk->exists($this->path)) {
            return $this->disk->path($this->path);
        }
        return false;
    }

    /**
     * @param false $temp
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \Exception
     */
    public function save($temp = false): DocumentAbstract
    {
        if (empty($this->templateProcessor)) {
            throw new Exception('Документ не был сформирован');
        }

        $path = $this->path;
        if ($temp) {
            $path = '/temp_files/' . $this->getOriginalName();
        } else {
            $this->agent->update([$this->name => $this->getOriginalName()]);
            if (!$this->disk->exists("agents/{$this->agent->id}")) {
                $this->disk->makeDirectory('agents/' . $this->agent->id);
            }
        }
        $this->templateProcessor->saveAs($this->disk->path($path));

        return $this;
    }

    /**
     * Создание документа
     *
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    private function makeDocument()
    {
        $path = "agent_templates/{$this->name}.{$this->format}";
        $this->templateProcessor = new TemplateProcessor(Storage::disk('templates')->path($path));
        $this->setAgentFullName();
        $this->setAgentShortName();
        $this->setAgentOGRN();
        $this->setAgentRegistrationDate();
        $this->setAgentINN();
        $this->setAgentAddress();
        $this->setAgentPhone();
        $this->setAgentEmail();
        $this->setAgentDirector();
        $this->setCurrentDate();
        $this->setAgentSigner();
    }
}
