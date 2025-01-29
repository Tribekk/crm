<?php

namespace App\Http\Rules;

use App\Models\Bids\Bid;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\UploadedFile;

class QuestionnaireFileRule implements Rule
{
    private array $formats;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(
        private Bid $bid,
    )
    {
        $this->formats = $this->bid->bankSource->integration_settings->allowed_questionnaire_file_formats ?? [];
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param string             $attribute
     * @param mixed|UploadedFile $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        // если не выбрано ни одного формата, то разрешаем все
        if (empty($this->formats)) {
            return true;
        }

        return in_array($value->guessExtension(), $this->formats);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return 'Доступные для загрузки форматы: ' . implode(',', $this->formats);
    }
}
