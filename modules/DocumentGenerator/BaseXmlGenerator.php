<?php

namespace Modules\DocumentGenerator;

use App\Models\DocumentGenerator;
use Carbon\Carbon;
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
     * @param string $directory
     *
     * @return $this
     */
    public function save(string $directory): static
    {
        $this->path = $directory . '/' . $this->filename();
        Storage::disk('local')->makeDirectory($directory);
        Storage::disk('local')->put($this->path, $this->content);
        return $this;
    }
}
