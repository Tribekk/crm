<?php

declare(strict_types=1);

namespace App\Source\Kontur;

use MyCLabs\Enum\Enum;

/**
 * Class KonturMethods
 *
 * @method static KonturMethods METHOD_REQ() Обращение к методу req (Актуализация реквизитов)
 * @method static KonturMethods METHOD_EGR_DETAILS() Обращение к методу egrDetails (Расширенные сведения на основе ЕГРЮЛ/ЕГРИП)
 * @method static KonturMethods METHOD_ANALYTICS() Обращение к методу analytics (Расширенная аналитика)
 * @method static KonturMethods METHOD_LICENSES() Обращение к методу licences (Информация о лицензиях)
 * @method static KonturMethods METHOD_BUH() Обращение к методу buh (Показатели бухгалтерской отчетности)
 * @method static KonturMethods METHOD_CONTACTS() Обращение к методу contacts (Контакты из Контур.Справочника)
 * @method static KonturMethods METHOD_EXPERIENCE() Обращение к методу govPurchasesOfParticipant (Госзакупки участника из Контур.Фокус)
 * @method static KonturMethods METHOD_EXCERPT() Обращение к методу excerpt (Выписка из ЕГРЮЛ/ЕГРИП)
 * @method static KonturMethods METHOD_SITES() Обращение к методу sites (Сайты компаний)
 * @method static KonturMethods METHOD_FNS_BLOCKED() Обращение к методу fnsBlockedBankAccounts (Решения налоговых органов о приостановлении операций по счетам)
 * @method static KonturMethods METHOD_COMPANY_AFFILIATES() Обращение к методу Обращение к методу companyAffiliates/req (Реквизиты организаций, связанных с
 *         компанией)
 *
 * @package App\Service\Kontur
 * @author  yzen.dev
 */
class KonturMethods extends Enum
{
    /**
     * Обращение к методу req (Актуализация реквизитов)
     *
     * @link https://focus-api.kontur.ru/api3/req/userform
     */
    private const METHOD_REQ = 'req';
    
    /**
     * Обращение к методу egrDetails (Расширенные сведения на основе ЕГРЮЛ/ЕГРИП)
     *
     * @link https://focus-api.kontur.ru/api3/egrDetails/userform
     */
    private const METHOD_EGR_DETAILS = 'egrDetails';
    
    /**
     * Обращение к методу analytics (Расширенная аналитика)
     *
     * @link https://focus-api.kontur.ru/api3/analytics/userform
     */
    private const METHOD_ANALYTICS = 'analytics';
    
    /**
     * Обращение к методу licences (Информация о лицензиях)
     *
     * @link https://focus-api.kontur.ru/api3/analytics/userform
     */
    private const METHOD_LICENSES = 'licences';
    
    /**
     * Обращение к методу buh (Показатели бухгалтерской отчетности)
     *
     * @link https://focus-api.kontur.ru/api3/buh/userform
     */
    private const METHOD_BUH = 'buh';
    
    /**
     * Обращение к методу contacts (Контакты из Контур.Справочника)
     *
     * @link https://focus-api.kontur.ru/api3/contacts/userform
     */
    private const METHOD_CONTACTS = 'contacts';
    
    /**
     * Обращение к методу govPurchasesOfParticipant (Госзакупки участника из Контур.Фокус)
     */
    private const METHOD_EXPERIENCE = 'experience';
    
    /**
     * Обращение к методу excerpt (Выписка из ЕГРЮЛ/ЕГРИП)
     */
    private const METHOD_EXCERPT = 'excerpt';
    
    /**
     * Обращение к методу sites (Сайты компаний)
     */
    private const METHOD_SITES = 'sites';
    
    /**
     * Обращение к методу fnsBlockedBankAccounts (Решения налоговых органов о приостановлении операций по счетам)
     */
    private const METHOD_FNS_BLOCKED = 'fnsBlockedBankAccounts';
    
    /**
     * Обращение к методу Обращение к методу companyAffiliates/req (Реквизиты организаций, связанных с компанией)
     */
    private const METHOD_COMPANY_AFFILIATES = 'companyAffiliates';
    
}
