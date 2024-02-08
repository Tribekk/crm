<?php

declare(strict_types=1);

namespace App\Service\DocumentPackage;

use App\Enum\Document\DocumentPackageTypeEnum;
use App\Enums\Documents\QuestionnaireDocumentEnum;
use App\Models\Documents\DocumentPackage;

/**
 * Class DocumentPackageService
 *
 * @package App\Service\DocumentPackage
 */
class DocumentQuestionnairePackageService
{
    private const TYPE = DocumentPackageTypeEnum::QUESTIONNAIRE;
    /**
     * @param String      $name
     * @param String|null $title
     * @param String|null $description
     *
     * @return ?DocumentPackage
     */
    public static function firstOrCreateIndividual(
        string  $name,
        ?string $title = null,
        ?string $description = null
    ): ?DocumentPackage
    {
        if (!QuestionnaireDocumentEnum::isValid($name)) {
            return null;
        }
        $sort = DocumentPackage::where('type', self::TYPE)->count();
        $questionnaireDocument = QuestionnaireDocumentEnum::from($name)->get([
            'title' => $title,
            'description' => $description,
        ]);
        return DocumentPackage::firstOrCreate([
            'name' => $name,
            'type' => self::TYPE
        ], [
            'name' => $name,
            'type' => self::TYPE,
            'title' => $questionnaireDocument['title'],
            'description' => $questionnaireDocument['description'],
            'is_required' => $questionnaireDocument['is_required'],
            'sort' => $sort,
            'conditions_read' => $questionnaireDocument['conditions_read'],
            'conditions_write' => $questionnaireDocument['conditions_write'],
            'conditions_sign' => $questionnaireDocument['conditions_sign'],
            'is_individual' => true,
        ]);
    }
}
