<?php

namespace App\Enums\Documents;

use MyCLabs\Enum\Enum;

/**
 * Документы предложения
 *
 * @method static  OfferDocumentEnum CONTRACT()
 * @method static  OfferDocumentEnum NOTIFICATION()
 * @method static  OfferDocumentEnum PROJECT()
 *
 * @package App\Enums
 */
class OfferDocumentEnum extends Enum
{
    private const CONTRACT = 'doc_bg_contract';
    private const NOTIFICATION = 'doc_bg_notification';
    private const PROJECT = 'doc_bg_project';

    /**
     * Описание каждого документа
     */
    protected const DOCUMENTS_OPTION = [
        self::CONTRACT => [
            'title' => 'Договор',
            'dossier_directory' => 'Юридические документы',
        ],
        self::NOTIFICATION => [
            'title' => 'Счет',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROJECT => [
            'title' => 'Проект',
            'dossier_directory' => 'Юридические документы',
        ],
    ];

    /**
     * Настройки по-умолчанию
     */
    protected const DEFAULT_OPTIONS = [
        'is_detached' => false,
        'is_required' => true,
        'can_comment' => false,
        'section' => 'required',
        'need_to_sign' => false,
        'need_to_sign_bank' => false,
        'comment' => null,
        'can_be_uploaded' => true,
        'can_be_generated' => false,
    ];

    /**
     * Получить документ
     *
     * @param array $options
     *
     * @return array
     */
    public function get(array $options = []): array
    {
        return array_merge(
            self::DOCUMENTS_OPTION[$this->getValue()],
            [
                'name' => $this->getValue()
            ],
            self::DEFAULT_OPTIONS,
            $options
        );
    }
}
