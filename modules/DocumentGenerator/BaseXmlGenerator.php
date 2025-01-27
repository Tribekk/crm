<?php

namespace Modules\DocumentGenerator;

use App\Models\DocumentGenerator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\TemplateProcessor;

class BaseXmlGenerator extends AbstractGenerator
{
    protected string $content = '';

    /**
     * @param DocumentGenerator $documentGenerator
     */
    public function __construct(
        protected DocumentGenerator $documentGenerator
    )
    {
        parent::__construct($documentGenerator);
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
        Storage::disk('local')->put($path, $this->content);
    }
}
