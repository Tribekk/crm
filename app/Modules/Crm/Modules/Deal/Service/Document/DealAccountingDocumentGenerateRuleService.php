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
        if ($generator->method === DocumentGeneratorMethodEnum::MANUALLY) {
            return false;
        }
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
        return $this->checkRuleHasClientAndCustomerAndExecutor($deal)
            && $this->checkRuleLegalForm($deal, $generator)
            && $this->checkRuleOrganizationLegalForm($deal, $generator);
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
     * Проверка правила: ОПФ исполнителя
     *
     * @param CrmDeal           $deal
     * @param DocumentGenerator $generator
     *
     * @return bool
     */
    private function checkRuleOrganizationLegalForm(CrmDeal $deal, DocumentGenerator $generator): bool
    {
        if ($generator->rule_organization_legal_form === OPFEnum::ALL) {
            return true;
        }
        if ($generator->rule_organization_legal_form === OPFEnum::IP && $deal->organization->entity->isIp()) {
            return true;
        }
        if ($generator->rule_organization_legal_form === OPFEnum::UL && $deal->organization->entity->isUL()) {
            return true;
        }
        return false;
    }
}
