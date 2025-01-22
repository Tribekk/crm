<?php

namespace Modules\DocumentGenerator;

use App\Models\DocumentGenerator;
use Illuminate\Support\Facades\File;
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
        protected DocumentGenerator $documentGenerator
    )
    {
        parent::__construct($documentGenerator);
        $this->templateProcessor = new CustomerTemplateProcessor(Storage::disk('local')->path($documentGenerator->template));
    }

    /**
     * @return self
     */
    public function generate(): static
    {
        return $this;
    }

    /**
     * @param string $path
     *
     * @return void
     */
    public function save(string $path): void
    {
        Storage::disk('local')->makeDirectory(File::dirname($path));
        $this->templateProcessor->saveAs(Storage::disk('local')->path($path));
    }
}
