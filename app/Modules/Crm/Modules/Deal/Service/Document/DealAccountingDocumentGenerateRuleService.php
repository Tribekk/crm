<?php

namespace App\Modules\Crm\Modules\Deal\Service\Document;

use App\Enums\Document\DocumentGeneratorMethodEnum;
use App\Enums\OPFEnum;
use App\Models\DocumentGenerator;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;

readonly class DealAccountingDocumentGenerateRuleService
{
    public function __construct(
        private DealAccountingDocumentRepository $repository
    )
    {

    }

    /**
     * Проверяет, генерируем ли мы документ автоматически
     *
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return bool
     */
    public function isAutoGenerate(CrmDeal $deal, DocumentGenerator $generator): bool
    {
        // Если способ генерации "В ручную" - не генерируем
        if ($generator->document->method === DocumentGeneratorMethodEnum::MANUALLY) {
            return false;
        }
        // Если способ генерации "После генерации" - проверяем, сгенерирован ли связанный документ
        if ($generator->document->method === DocumentGeneratorMethodEnum::AFTER) {
            if (!$generator->document->after_document_id) {
                return false;
            }
            if (!$this->repository->getDocumentByDocumentId($deal, $generator->document->after_document_id)) {
                return false;
            }
        }
        // Если по этому шаблону документ уже сгенерирован - не генерируем повторно
        if ($this->repository->getDocumentByGenerator($deal, $generator)) {
            return false;
        }
        return true;
    }

    /**
     * Проверяет правила для генерации документов
     *
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return bool
     */
    public function checkRule(CrmDeal $deal, DocumentGenerator $generator): bool
    {
        return $this->checkRuleFrameworkAgreement($deal, $generator)
            && $this->checkRuleHasClientAndCustomerAndExecutor($deal)
            && $this->checkRuleLegalForm($deal, $generator)
            && $this->checkRuleOrganization($deal, $generator)
            && $this->checkRulePackages($deal, $generator);
    }

    /**
     * Проверка правила: рамочный договор
     *
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return bool
     */
    private function checkRuleFrameworkAgreement(CrmDeal $deal, DocumentGenerator $generator): bool
    {
        return !$deal->is_framework_agreement
            || !$generator->document->rule_framework_agreement;
    }

    /**
     * Проверка правила: есть клиент, заказчик и исполнитель
     *
     * @param CrmDeal $deal
     *
     * @return bool
     */
    private function checkRuleHasClientAndCustomerAndExecutor(CrmDeal $deal): bool
    {
        return ($deal->company->entity ?? null)
            && ($deal->organization->entity ?? null)
            && ($deal->customer ?? null);
    }

    /**
     * Проверка правила: ОПФ заказчика
     *
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return bool
     */
    private function checkRuleLegalForm(CrmDeal $deal, DocumentGenerator $generator): bool
    {
        if ($generator->rule_legal_form === OPFEnum::ALL) {
            return true;
        }
        if ($generator->rule_legal_form === OPFEnum::IP && $deal->company->entity->isIp()) {
            return true;
        }
        if ($generator->rule_legal_form === OPFEnum::UL && $deal->company->entity->isUL()) {
            return true;
        }
        return false;
    }

    /**
     * Проверка правила: организация
     *
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return bool
     */
    private function checkRuleOrganization(CrmDeal $deal, DocumentGenerator $generator): bool
    {
        return empty($generator->rule_organization)
            || $generator->rule_organization === $deal->organization->id;
    }

    /**
     * Проверка правила: пакеты
     *
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return bool
     */
    private function checkRulePackages(CrmDeal $deal, DocumentGenerator $generator): bool
    {
        return empty($generator->rule_package)
            || empty($deal->accounting_package)
            || $generator->rule_package === $deal->accounting_package;
    }
}
