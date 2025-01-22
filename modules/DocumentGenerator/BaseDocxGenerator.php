<?php

namespace Modules\DocumentGenerator;

use App\Models\DocumentGenerator;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\TemplateProcessor;

class BaseDocxGenerator extends AbstractGenerator
{
    protected TemplateProcessor $templateProcessor;

    /**
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    public function __construct(
        protected DocumentGenerator $template
    )
    {
        parent::__construct($template);
        $this->templateProcessor = new CustomerTemplateProcessor($template->path);
    }

    /**
     * @return void
     */
    public function generate()
    { }

    /**
     * @param string $path
     *
     * @return void
     */
    public function save(string $path): void
    {
        $this->templateProcessor->saveAs(Storage::disk('local')->path($path));
    }
}
