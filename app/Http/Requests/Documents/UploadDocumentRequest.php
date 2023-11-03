<?php

namespace App\Http\Requests\Documents;

use App\Enums\BankSlugEnum;
use App\Http\Rules\QuestionnaireFileRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * @property-read string                        $name
 * @property-read string                        $title
 * @property-read \Illuminate\Http\UploadedFile $file
 */
class UploadDocumentRequest extends FormRequest
{
    /**
     * @return array
     */
    public function rules(): array
    {
        /** @var \App\Models\Bid $bid */
        $bid = $this->route('bid');
        $rules = [
            'name' => ['required', 'string'],
            'title' => ['required', 'string'],
            'file' => ['required', 'file', 'min:1', 'max:20000', new QuestionnaireFileRule($bid)],
        ];
        
        return $rules;
    }
    
    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'file.min' => 'Загружаемый файл должен быть более 0 байт',
        ];
    }
    
    protected function convertUploadedFiles(array $files): array
    {
        // меняем jpg на jpeg
        if ($this->route('bid')->bank_slug === BankSlugEnum::QIWI_BANK) {
            $convertedFiles = [];
            /** @var \Symfony\Component\HttpFoundation\File\UploadedFile $file */
            foreach ($files as $key => $file) {
                $pathinfo = pathinfo($file->getClientOriginalName());
                if ($pathinfo['extension'] === 'jpg') {
                    $filename = $pathinfo['filename'];
                    $file = new UploadedFile(
                        $file->getPathname(),
                        $filename . '.jpeg',
                        $file->getClientMimeType(),
                        $file->getError()
                    );
                    $convertedFiles[$key] = $file;
                    continue;
                }
                $convertedFiles[$key] = $file;
            }
        } else {
            $convertedFiles = $files;
        }
        
        return parent::convertUploadedFiles($convertedFiles);
    }
}
