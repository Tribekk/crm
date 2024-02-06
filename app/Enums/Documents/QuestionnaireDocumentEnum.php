<?php

namespace App\Enums\Documents;

use MyCLabs\Enum\Enum;

/**
 * Документы
 *
 * @method static QuestionnaireDocumentEnum EGRUL()
 * @method static QuestionnaireDocumentEnum ANKETA()
 * @method static QuestionnaireDocumentEnum AGREEMENT_BKI()
 * @method static QuestionnaireDocumentEnum ANKETA_GUARANTER()
 * @method static QuestionnaireDocumentEnum ANKETA_BENEFICIAR()
 * @method static QuestionnaireDocumentEnum COPY_BG()
 * @method static QuestionnaireDocumentEnum REGISTRY_ORDERING()
 * @method static QuestionnaireDocumentEnum INDIVIDUAL_PASSPORT()
 * @method static QuestionnaireDocumentEnum SIGNER_PASSPORT()
 * @method static QuestionnaireDocumentEnum OTHER_SIGNER_PASSPORT()
 * @method static QuestionnaireDocumentEnum REPRESENTATIVE_PASSPORT()
 * @method static QuestionnaireDocumentEnum CONTRACT_PROXY()
 * @method static QuestionnaireDocumentEnum LEGAL_RIGHT_EIO()
 * @method static QuestionnaireDocumentEnum CLIENT_BUH_REPORT()
 * @method static QuestionnaireDocumentEnum BUG_YEAR_REPORT()
 * @method static QuestionnaireDocumentEnum TAX_RETURN()
 * @method static QuestionnaireDocumentEnum GUARANTEE_OBLIGATION()
 * @method static QuestionnaireDocumentEnum CLIENT_LOCATE_FACT()
 * @method static QuestionnaireDocumentEnum ORDER_CURRENT_REDACTION()
 * @method static QuestionnaireDocumentEnum REQUISITES()
 * @method static QuestionnaireDocumentEnum APPOINTMENT_EIO()
 * @method static QuestionnaireDocumentEnum ACCEPT_DEAL()
 * @method static QuestionnaireDocumentEnum CURRENT_PATENT()
 * @method static QuestionnaireDocumentEnum INDIVIDUAL_IDENTITY_DOCUMENT()
 * @method static QuestionnaireDocumentEnum EXECUTOR_NOMINATION()
 * @method static QuestionnaireDocumentEnum REFERENCE_51()
 * @method static QuestionnaireDocumentEnum OSV_CURRENT_YEAR()
 * @method static QuestionnaireDocumentEnum OSV_EXPANDED_CURRENT_YEAR()
 * @method static QuestionnaireDocumentEnum GUARANTORS_PASSPORTS()
 * @method static QuestionnaireDocumentEnum PLEDGERS_PASSPORTS()
 * @method static QuestionnaireDocumentEnum CREDIT_REPORT_CONSENT()
 * @method static QuestionnaireDocumentEnum CREDIT_REPORT_FL_CONSENT()
 * @method static QuestionnaireDocumentEnum SIMILAR_CONTRACTS()
 * @method static QuestionnaireDocumentEnum OCCUPIED_AREAS()
 * @method static QuestionnaireDocumentEnum REG_ACCOUNTING()
 * @method static QuestionnaireDocumentEnum PERSONNEL()
 * @method static QuestionnaireDocumentEnum EQUITY_PROFIT_DISCREPANCY()
 * @method static QuestionnaireDocumentEnum THIRD_PARTY_BANK_CONFIRMATION()
 * @method static QuestionnaireDocumentEnum CUSTOMER_CLAIMS_ABSENCE()
 * @method static QuestionnaireDocumentEnum BKI_PERSONAL_DATA_PROCESS_CONSENT()
 * @method static QuestionnaireDocumentEnum OTHER()
 * @method static QuestionnaireDocumentEnum OSV_62_LAST_QUARTER()
 * @method static QuestionnaireDocumentEnum OSV_70_LAST_QUARTER()
 * @method static QuestionnaireDocumentEnum RECEIVABLES_AND_INVESTMENTS_EXPLANTATION_LAST_QUARTER()
 * @method static QuestionnaireDocumentEnum BKI_REPORT()
 * @method static QuestionnaireDocumentEnum DECISION_MAJOR_DEAL()
 * @method static QuestionnaireDocumentEnum REGISTER_GOV_CONTRACTS()
 * @method static QuestionnaireDocumentEnum BALANCE()
 * @method static QuestionnaireDocumentEnum LAST_BALANCE()
 * @method static QuestionnaireDocumentEnum CREDIT_HISTORY_CONSENT()
 * @method static QuestionnaireDocumentEnum INTEDED_USE()
 * @method static QuestionnaireDocumentEnum DECIPHERING_OFFBALANCE()
 * @method static QuestionnaireDocumentEnum DECIPHERING_STATEMENT()
 * @method static QuestionnaireDocumentEnum CLIENT_REFERENCE()
 * @method static QuestionnaireDocumentEnum CERTIFICATE_FIELD_ACTIVITY()
 * @method static QuestionnaireDocumentEnum CERTIFICATE_ADDRESS()
 * @method static QuestionnaireDocumentEnum BRANCH_LOCATION()
 * @method static QuestionnaireDocumentEnum CERTIFICATE_ACCOUNTANT()
 * @method static QuestionnaireDocumentEnum LIST_PARTICIPANTS()
 * @method static QuestionnaireDocumentEnum MEETING_MINUTES()
 * @method static QuestionnaireDocumentEnum CARD_SIGNATURES_SEAL()
 * @method static QuestionnaireDocumentEnum ORDER_SIGNER()
 * @method static QuestionnaireDocumentEnum ORDER_ACCOUNTANT()
 * @method static QuestionnaireDocumentEnum ORDER_HEAD_SEPARATE_DIVISION()
 * @method static QuestionnaireDocumentEnum LICENSES_WORKING()
 * @method static QuestionnaireDocumentEnum CONTRACTS_BUYERS_SUPPLIERS()
 * @method static QuestionnaireDocumentEnum REGISTER_CONTRACTS()
 * @method static QuestionnaireDocumentEnum AUDIT_REPORT()
 * @method static QuestionnaireDocumentEnum ROSSTAT()
 * @method static QuestionnaireDocumentEnum BALANCE_LINE_DECODING()
 * @method static QuestionnaireDocumentEnum LOAN_PORTFOLIO()
 * @method static QuestionnaireDocumentEnum DECODING_FINANCIAL_RESULTS()
 * @method static QuestionnaireDocumentEnum ACCOUNT_90_ANALYSIS()
 * @method static QuestionnaireDocumentEnum ACCOUNT_51_ANALYSIS()
 * @method static QuestionnaireDocumentEnum FINANCIAL_STATEMENT_QUAR()
 * @method static QuestionnaireDocumentEnum FINANCIAL_STATEMENT()
 * @method static QuestionnaireDocumentEnum STATEMENT_BALANCE_SHEET()
 * @method static QuestionnaireDocumentEnum REFERENCE_NUMBER_EMPLOYEES()
 * @method static QuestionnaireDocumentEnum REFERENCES_FNS_ACCOUNT()
 * @method static QuestionnaireDocumentEnum PLEDGE()
 * @method static QuestionnaireDocumentEnum LOAN_AGREEMENTS()
 * @method static QuestionnaireDocumentEnum CURRENT_LOAN_AGREEMENT()
 * @method static QuestionnaireDocumentEnum REFERENCE_DUTY_SALARY()
 * @method static QuestionnaireDocumentEnum REFERENCES_SERVICING_BANKS_LOAN()
 * @method static QuestionnaireDocumentEnum REFERENCES_SERVICING_BANKS_CREDIT()
 * @method static QuestionnaireDocumentEnum REFERENCES_FNS_TAXES()
 * @method static QuestionnaireDocumentEnum PRESENT_COMPANY()
 * @method static QuestionnaireDocumentEnum LEGAL_SCHEME()
 * @method static QuestionnaireDocumentEnum PRODUCT_SALES_VOLUMES()
 * @method static QuestionnaireDocumentEnum REGISTER_EXISTING_CONTRACTS()
 * @method static QuestionnaireDocumentEnum F1_F2_1Q2020()
 * @method static QuestionnaireDocumentEnum OSV_58()
 * @method static QuestionnaireDocumentEnum OSV_60()
 * @method static QuestionnaireDocumentEnum OSV_01()
 * @method static QuestionnaireDocumentEnum OSV_BALANCE()
 * @method static QuestionnaireDocumentEnum CARD_62()
 * @method static QuestionnaireDocumentEnum BANK_STATEMENTS()
 * @method static QuestionnaireDocumentEnum REPORT_ACTIVE_FACTOR()
 * @method static QuestionnaireDocumentEnum SCAN_CONTRACT_WITH_DEBTOR()
 * @method static QuestionnaireDocumentEnum IFNS()
 * @method static QuestionnaireDocumentEnum SCAN_PASSPORT_HEAD_BENEFICIARY()
 * @method static QuestionnaireDocumentEnum PERSONAL_DATA()
 * @method static QuestionnaireDocumentEnum PROVISION_VEHICLE()
 * @method static QuestionnaireDocumentEnum PROVISION_OTHER()
 * @method static QuestionnaireDocumentEnum PROVISION_DEPOSIT()
 * @method static QuestionnaireDocumentEnum PROVISION_REAL_ESTATE()
 * @method static QuestionnaireDocumentEnum OFFER_CONTRACT()
 * @method static QuestionnaireDocumentEnum PROFIT_SHARING_EXPLANATION()
 * @method static QuestionnaireDocumentEnum PROFIT_SHARING_EXPLANATION_PREVIOUS()
 * @method static QuestionnaireDocumentEnum PROFIT_INCREASE_EXPLANATION()
 * @method static QuestionnaireDocumentEnum PROFIT_INCREASE_EXPLANATION_PREVIOUS()
 * @method static QuestionnaireDocumentEnum DECREASE_PROFITABILITY_EXPLANATION()
 * @method static QuestionnaireDocumentEnum PROFIT_INCREASE_QUARTER_EXPLANATION()
 * @method static QuestionnaireDocumentEnum APPLICATION_ACCOUNT()
 * @method static QuestionnaireDocumentEnum ACCESSION_CONFIRMATION()
 * @method static QuestionnaireDocumentEnum ACCESSION_CONFIRMATION_ADDITIONAL()
 * @method static QuestionnaireDocumentEnum APPLICATION_COMBINATIONS_SIGNATURES()
 * @method static QuestionnaireDocumentEnum RESIDENCE_RUSSIA()
 * @method static QuestionnaireDocumentEnum CONSTITUENT()
 * @method static QuestionnaireDocumentEnum BUSINESS_REPUTATION()
 * @method static QuestionnaireDocumentEnum CONFIRMATION_LEGAL_STATUS()
 * @method static QuestionnaireDocumentEnum TAX_REGISTRATION()
 * @method static QuestionnaireDocumentEnum EXTRACT_STATE_REGISTER()
 * @method static QuestionnaireDocumentEnum NO_CHANGES_CONSTITUENT_DOCUMENTS()
 * @method static QuestionnaireDocumentEnum SEPARATE_DIVISION()
 * @method static QuestionnaireDocumentEnum CONSOLIDATED_STATE_REGISTER()
 * @method static QuestionnaireDocumentEnum POWERS_NOTARY()
 * @method static QuestionnaireDocumentEnum LAWYER()
 * @method static QuestionnaireDocumentEnum LAW_OFFICE()
 * @method static QuestionnaireDocumentEnum RESIDENCE_RUSSIA_AUTHORIZED_PERSON()
 * @method static QuestionnaireDocumentEnum DOCUMENTS_LIST()
 * @method static QuestionnaireDocumentEnum ANKETA_BENEFICIARY()
 * @method static QuestionnaireDocumentEnum ANKETA_AVAIL()
 * @method static QuestionnaireDocumentEnum REMOTE_MAINTENANCE()
 * @method static QuestionnaireDocumentEnum SALARY_PROJECT()
 * @method static QuestionnaireDocumentEnum MAINTAINING_ACCOUNTE()
 * @method static QuestionnaireDocumentEnum MAINTAINING_SPECIAL_ACCOUNTE()
 * @method static QuestionnaireDocumentEnum MAINTAINING_CORPORATE_CARDS()
 * @method static QuestionnaireDocumentEnum INFORMATION_PHONE()
 *
 * @package App\Enums
 */
class QuestionnaireDocumentEnum extends Enum
{
    private const EGRUL = 'doc_egrul';
    private const ANKETA = 'doc_anketa';
    private const AGREEMENT_BKI = 'doc_agreement_bki';
    private const ANKETA_GUARANTER = 'doc_anketa_guaranter';
    private const ANKETA_BENEFICIAR = 'doc_anketa_beneficiar';
    private const COPY_BG = 'doc_copy_bg';
    private const REGISTRY_ORDERING = 'doc_registry_ordering';
    private const INDIVIDUAL_PASSPORT = 'doc_individual_passport';
    private const SIGNER_PASSPORT = 'doc_signer_passport';
    private const OTHER_SIGNER_PASSPORT = 'doc_other_signer_passport';
    private const REPRESENTATIVE_PASSPORT = 'doc_representative_passport';
    private const CONTRACT_PROXY = 'doc_contract_proxy';
    private const LEGAL_RIGHT_EIO = 'doc_legal_right_eio';
    private const CLIENT_BUH_REPORT = 'doc_client_buh_report';
    private const BUG_YEAR_REPORT = 'doc_bug_year_report';
    private const TAX_RETURN = 'doc_tax_return';
    private const GUARANTEE_OBLIGATION = 'doc_guarantee_obligation';
    private const CLIENT_LOCATE_FACT = 'doc_client_locate_fact';
    private const ORDER_CURRENT_REDACTION = 'doc_order_current_redaction';
    private const REQUISITES = 'doc_requisites';
    private const APPOINTMENT_EIO = 'doc_appointment_eio';
    private const ACCEPT_DEAL = 'doc_accept_deal';
    private const CURRENT_PATENT = 'doc_current_patent';
    private const INDIVIDUAL_IDENTITY_DOCUMENT = 'doc_individual_identity_document';
    private const EXECUTOR_NOMINATION = 'doc_executor_nomination';
    private const REFERENCE_51 = 'doc_reference_51';
    private const OSV_CURRENT_YEAR = 'doc_osv_current_year';
    private const OSV_EXPANDED_CURRENT_YEAR = 'doc_osv_expanded_current_year';
    private const GUARANTORS_PASSPORTS = 'doc_guarantors_passports';
    private const PLEDGERS_PASSPORTS = 'doc_pledgers_passports';
    private const CREDIT_REPORT_CONSENT = 'doc_credit_report_consent';
    private const CREDIT_REPORT_FL_CONSENT = 'doc_credit_report_fl_consent';
    private const SIMILAR_CONTRACTS = 'doc_similar_contracts';
    private const OCCUPIED_AREAS = 'doc_occupied_areas';
    private const REG_ACCOUNTING = 'doc_reg_accounting';
    private const PERSONNEL = 'doc_personnel';
    private const EQUITY_PROFIT_DISCREPANCY = 'doc_equity_profit_discrepancy';
    private const THIRD_PARTY_BANK_CONFIRMATION = 'doc_third_party_bank_confirmation';
    private const CUSTOMER_CLAIMS_ABSENCE = 'doc_customer_claims_absence';
    private const BKI_PERSONAL_DATA_PROCESS_CONSENT = 'doc_bki_personal_data_process_consent';
    private const OTHER = 'doc_other';
    private const OSV_62_LAST_QUARTER = 'doc_osv_62_last_quarter';
    private const OSV_70_LAST_QUARTER = 'doc_osv_70_last_quarter';
    private const RECEIVABLES_AND_INVESTMENTS_EXPLANTATION_LAST_QUARTER = 'doc_receivables_and_investments_explantation_last_quarter';
    private const BKI_REPORT = 'doc_bki_report';
    private const DECISION_MAJOR_DEAL = 'doc_decision_major_deal';
    private const REGISTER_GOV_CONTRACTS = 'register_gov_contracts';
    private const BALANCE = 'doc_balance';
    private const LAST_BALANCE = 'doc_last_balance';
    private const CREDIT_HISTORY_CONSENT = 'doc_credit_history_consent';
    private const INTEDED_USE = 'doc_inteded_use';
    private const DECIPHERING_OFFBALANCE = 'doc_deciphering_offbalance';
    private const DECIPHERING_STATEMENT = 'doc_deciphering_statement';
    private const CLIENT_REFERENCE = 'doc_client_reference';
    private const CERTIFICATE_FIELD_ACTIVITY = 'doc_certificate_field_activity';
    private const CERTIFICATE_ADDRESS = 'doc_certificate_address';
    private const BRANCH_LOCATION = 'doc_branch_location';
    private const CERTIFICATE_ACCOUNTANT = 'doc_certificate_accountant';
    private const LIST_PARTICIPANTS = 'doc_list_participants';
    private const MEETING_MINUTES = 'doc_meeting_minutes';
    private const CARD_SIGNATURES_SEAL = 'doc_card_signatures_seal';
    private const ORDER_SIGNER = 'doc_order_signer';
    private const ORDER_ACCOUNTANT = 'doc_order_accountant';
    private const ORDER_HEAD_SEPARATE_DIVISION = 'doc_order_head_separate_division';
    private const LICENSES_WORKING = 'doc_licenses_working';
    private const CONTRACTS_BUYERS_SUPPLIERS = 'doc_contracts_buyers_suppliers';
    private const REGISTER_CONTRACTS = 'doc_register_contracts';
    private const AUDIT_REPORT = 'doc_audit_report';
    private const ROSSTAT = 'doc_rosstat';
    private const BALANCE_LINE_DECODING = 'doc_balance_line_decoding';
    private const LOAN_PORTFOLIO = 'doc_loan_portfolio';
    private const DECODING_FINANCIAL_RESULTS = 'doc_decoding_financial_results';
    private const ACCOUNT_90_ANALYSIS = 'doc_account_90_analysis';
    private const ACCOUNT_51_ANALYSIS = 'doc_account_51_analysis';
    private const FINANCIAL_STATEMENT_QUAR = 'doc_financial_statement_quar';
    private const FINANCIAL_STATEMENT = 'doc_financial_statement';
    private const STATEMENT_BALANCE_SHEET = 'doc_statement_balance_sheet';
    private const REFERENCE_NUMBER_EMPLOYEES = 'doc_reference_number_employees';
    private const REFERENCES_FNS_ACCOUNT = 'doc_references_fns_account';
    private const PLEDGE = 'doc_pledge';
    private const LOAN_AGREEMENTS = 'doc_loan_agreements';
    private const CURRENT_LOAN_AGREEMENT = 'doc_current_loan_agreement';
    private const REFERENCE_DUTY_SALARY = 'doc_reference_duty_salary';
    private const REFERENCES_SERVICING_BANKS_LOAN = 'doc_references_servicing_banks_loan';
    private const REFERENCES_SERVICING_BANKS_CREDIT = 'doc_references_servicing_banks_credit';
    private const REFERENCES_FNS_TAXES = 'doc_references_fns_taxes';
    private const PRESENT_COMPANY = 'doc_present_company';
    private const LEGAL_SCHEME = 'doc_legal_scheme';
    private const PRODUCT_SALES_VOLUMES = 'doc_product_sales_volumes';
    private const REGISTER_EXISTING_CONTRACTS = 'doc_register_existing_contracts';
    private const F1_F2_1Q2020 = 'doc_f1_f2_1q2020';
    private const OSV_58 = 'doc_osv_58';
    private const OSV_60 = 'doc_osv_60';
    private const OSV_01 = 'doc_osv_01';
    private const OSV_BALANCE = 'doc_osv_balance';
    private const CARD_62 = 'doc_card_62';
    private const BANK_STATEMENTS = 'doc_bank_statements';
    private const REPORT_ACTIVE_FACTOR = 'doc_report_active_factor';
    private const SCAN_CONTRACT_WITH_DEBTOR = 'doc_scan_contract_with_debtor';
    private const IFNS = 'doc_ifns';
    private const SCAN_PASSPORT_HEAD_BENEFICIARY = 'doc_scan_passport_head_beneficiary';
    private const PERSONAL_DATA = 'doc_personal_data';
    private const PROVISION_VEHICLE = 'doc_provision_vehicle';
    private const PROVISION_OTHER = 'doc_provision_other';
    private const PROVISION_DEPOSIT = 'doc_provision_deposit';
    private const PROVISION_REAL_ESTATE = 'doc_provision_real_estate';
    private const OFFER_CONTRACT = 'doc_offer_contract';
    private const PROFIT_SHARING_EXPLANATION = 'doc_profit_sharing_explanation';
    private const PROFIT_SHARING_EXPLANATION_PREVIOUS = 'doc_profit_sharing_explanation_previous';
    private const PROFIT_INCREASE_EXPLANATION = 'doc_profit_increase_explanation';
    private const PROFIT_INCREASE_EXPLANATION_PREVIOUS = 'doc_profit_increase_explanation_previous';
    private const DECREASE_PROFITABILITY_EXPLANATION = 'doc_decrease_profitability_explanation';
    private const PROFIT_INCREASE_QUARTER_EXPLANATION = 'doc_profit_increase_quarter_explanation';
    private const APPLICATION_ACCOUNT = 'doc_application_account';
    private const ACCESSION_CONFIRMATION = 'doc_accession_confirmation';
    private const ACCESSION_CONFIRMATION_ADDITIONAL = 'doc_accession_confirmation_additional';
    private const APPLICATION_COMBINATIONS_SIGNATURES = 'doc_application_combinations_signatures';
    private const RESIDENCE_RUSSIA = 'doc_residence_russia';
    private const CONSTITUENT = 'doc_constituent';
    private const BUSINESS_REPUTATION = 'doc_business_reputation';
    private const CONFIRMATION_LEGAL_STATUS = 'doc_confirmation_legal_status';
    private const TAX_REGISTRATION = 'doc_tax_registration';
    private const EXTRACT_STATE_REGISTER = 'doc_extract_state_register';
    private const NO_CHANGES_CONSTITUENT_DOCUMENTS = 'doc_no_changes_constituent_documents';
    private const SEPARATE_DIVISION = 'doc_separate_division';
    private const CONSOLIDATED_STATE_REGISTER = 'doc_consolidated_state_register';
    private const POWERS_NOTARY = 'doc_powers_notary';
    private const LAWYER = 'doc_lawyer';
    private const LAW_OFFICE = 'doc_law_office';
    private const RESIDENCE_RUSSIA_AUTHORIZED_PERSON = 'doc_residence_russia_authorized_person';
    private const DOCUMENTS_LIST = 'doc_documents_list';
    private const ANKETA_BENEFICIARY = 'doc_anketa_beneficiary';
    private const ANKETA_AVAIL = 'doc_anketa_avail';
    private const REMOTE_MAINTENANCE = 'doc_remote_maintenance';
    private const SALARY_PROJECT = 'doc_salary_project';
    private const MAINTAINING_ACCOUNTE = 'doc_maintaining_accounte';
    private const MAINTAINING_SPECIAL_ACCOUNTE = 'doc_maintaining_special_accounte';
    private const MAINTAINING_CORPORATE_CARDS = 'doc_maintaining_corporate_cards';
    private const INFORMATION_PHONE = 'doc_information_phone';

    /**
     * Описание каждого документа
     */
    protected const DOCUMENTS_OPTION = [
        self::EGRUL => [
            'title' => 'Информационная выписка из ЕГРЮЛ/ЕГРИП',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ANKETA => [
            'title' => 'Анкета заявки',
            'dossier_directory' => 'Юридические документы',
        ],
        self::AGREEMENT_BKI => [
            'title' => 'Согласие на проверку БКИ',
            'dossier_directory' => 'Юридические документы'
        ],
        self::ANKETA_GUARANTER => [
            'title' => 'Анкета юридического (физического) лица поручителя/ залогодателя',
            'dossier_directory' => 'Юридические документы'
        ],
        self::ANKETA_BENEFICIAR => [
            'title' => 'Анкета бенефициарного владельца с приложением копий документов, удостоверяющих личности лиц, указанных в качестве бенефициарных владельцев',
            'dossier_directory' => 'Юридические документы',
        ],
        self::COPY_BG => [
            'title' => 'Копия действующей банковской гарантии, оформленной в рамках 44/223-ФЗ',
            'dossier_directory' => 'Юридические документы'
        ],
        self::REGISTRY_ORDERING => [
            'title' => 'Выписка из реестра акционеров',
            'description' => 'выданная не ранее, чем за 30 календарных дней до даты подачи заявки',
            'dossier_directory' => 'Юридические документы'
        ],
        self::INDIVIDUAL_PASSPORT => [
            'title' => 'Паспорт руководителя ЮЛ',
            'description' => 'первая страница паспорта и страница, содержащая данные о прописке',
            'dossier_directory' => 'Юридические документы',
        ],
        self::SIGNER_PASSPORT => [
            'title' => 'Паспорта лиц, наделенных полномочиями распоряжаться денежными средствами',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OTHER_SIGNER_PASSPORT => [
            'title' => 'Паспорта лиц, наделенных правом использовать аналог собственноручной подписи',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REPRESENTATIVE_PASSPORT => [
            'title' => 'Паспорта представителей',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CONTRACT_PROXY => [
            'title' => 'Доверенность на лицо, подписавшее договор о предоставлении банковской гарантии',
            'dossier_directory' => 'Юридические документы'
        ],
        self::LEGAL_RIGHT_EIO => [
            'title' => 'Документы, подтверждающие законное право ЕИО',
            'dossier_directory' => 'Юридические документы'
        ],
        self::CLIENT_BUH_REPORT => [
            'title' => 'Бухгалтерская (финансовая) отчетность на последнюю отчетную дату',
            'description' => '"Бухгалтерский баланс", "Отчет о финансовых результатах", "Включая квитанцию о приеме и извещение о вводе сведений"',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BUG_YEAR_REPORT => [
            'title' => 'Бухгалтерская (финансовая) отчетность на «31» декабря завершенного финансового года',
            'description' => '"Бухгалтерский баланс", "Отчет о финансовых результатах"',
            'dossier_directory' => 'Юридические документы'
        ],
        self::TAX_RETURN => [
            'title' => 'Налоговая декларация',
            'description' => 'при применении Упрощенной системы налогообложения - за последний год; '
                . 'при применении Единого налога на вмененный налог – за последний отчетный период; '
                . 'при применении Единого сельскохозяйственного налога - за последний год; '
                . 'включая квитанцию о приеме и извещение о вводе сведений',
            'dossier_directory' => 'Юридические документы'
        ],
        self::GUARANTEE_OBLIGATION => [
            'title' => 'Документы по обеспечиваемому Гарантией обязательству',
            'description' => 'конкурсная документация; протокол подведения итогов конкурса; проект Госконтракта и т.п.',
            'dossier_directory' => 'Юридические документы'
        ],
        self::CLIENT_LOCATE_FACT => [
            'title' => 'Документы, подтверждающие фактическое нахождение клиента',
            'description' => 'свидетельство о праве собственности / выписка из Единого государственного реестра недвижимости; договор аренды (субаренды) с выпиской из Единого государственного реестра недвижимости',
            'dossier_directory' => 'Юридические документы'
        ],
        self::ORDER_CURRENT_REDACTION => [
            'title' => 'Устав в действующей редакции, изменения и/или дополнения в Устав',
            'description' => 'при наличии',
            'dossier_directory' => 'Юридические документы'
        ],
        self::REQUISITES => [
            'title' => 'Карточка компании с реквизитами',
            'description' => 'в формате Word',
            'dossier_directory' => 'Юридические документы'
        ],
        self::APPOINTMENT_EIO => [
            'title' => 'Документы о назначении единоличного исполнительного органа клиента',
            'description' => 'протокол/решение об избрании/назначении',
            'dossier_directory' => 'Юридические документы'
        ],
        self::ACCEPT_DEAL => [
            'title' => 'Решение уполномоченного органа клиента о даче согласия на совершение сделки',
            'dossier_directory' => 'Юридические документы'
        ],
        self::CURRENT_PATENT => [
            'title' => 'Действующий Патент на момент рассмотрения заявки',
            'dossier_directory' => 'Юридические документы'
        ],
        self::INDIVIDUAL_IDENTITY_DOCUMENT => [
            'title' => 'Паспорт Представителя Клиента,в том числе, единоличного исполнительного органа Клиента с личными данными (разворот с фотографией (2-3 страницы) и регистрацией по месту жительства)',
            'dossier_directory' => 'Юридические документы'
        ],
        self::EXECUTOR_NOMINATION => [
            'title' => 'Решение о назначении единоличного исполнительного органа Клиента (решение о продлении полномочий)',
            'dossier_directory' => 'Юридические документы'
        ],
        self::REFERENCE_51 => [
            'title' => 'Карточка 51 счета за последние 12 месяцев',
            'dossier_directory' => 'Юридические документы'
        ],
        self::OSV_CURRENT_YEAR => [
            'title' => 'Общая ОСВ по всем счетам (с расшифровкой по субсчетам), за последний завершённый квартал, формат Excel',
            'dossier_directory' => 'Юридические документы'
        ],
        self::OSV_EXPANDED_CURRENT_YEAR => [
            'title' => 'Развернутые оборотно-сальдовые ведомости (с янв. по последний завершенный квартал) по счетам 60, 62, 66, 67, 76',
            'dossier_directory' => 'Юридические документы'
        ],
        self::GUARANTORS_PASSPORTS => [
            'title' => 'Паспорт поручителя - физического лица',
            'dossier_directory' => 'Юридические документы'
        ],
        self::PLEDGERS_PASSPORTS => [
            'title' => 'Паспорт залогодателя - физического лица (необязательный)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CREDIT_REPORT_CONSENT => [
            'title' => 'Согласие на получение кредитных отчетов для юридического лица',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CREDIT_REPORT_FL_CONSENT => [
            'title' => 'Согласие на получение кредитных отчетов для физического лица',
            'dossier_directory' => 'Юридические документы',
        ],
        self::SIMILAR_CONTRACTS => [
            'title' => 'По форме Банка – опыт аналогичных исполненных договоров/контрактов  (за последние 18 мес.), с обязательным указанием факта оплаты и с  приложенными скан-копиями Договоров',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OCCUPIED_AREAS => [
            'title' => 'Документ, свидетельствующий о праве компании на занимаемые площади по месту ведения бизнеса либо регистрации',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REG_ACCOUNTING => [
            'title' => 'Уведомление о постановке на учет физического лица в налоговом органе по месту жительства',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PERSONNEL => [
            'title' => 'Сведения о персональном составе органов управления Клиента',
            'dossier_directory' => 'Юридические документы',
        ],
        self::EQUITY_PROFIT_DISCREPANCY => [
            'title' => 'Обоснование расхождения собственного капитала с полученной прибылью',
            'dossier_directory' => 'Юридические документы',
        ],
        self::THIRD_PARTY_BANK_CONFIRMATION => [
            'title' => 'Подтверждение одобрения БГ на исполнение сторонним банком',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CUSTOMER_CLAIMS_ABSENCE => [
            'title' => 'Документы об остсутствии претензий заказчика',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BKI_PERSONAL_DATA_PROCESS_CONSENT => [
            'title' => 'Согласие на обработку персональных данных/БКИ',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OTHER => [
            'title' => 'Иное',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OSV_62_LAST_QUARTER => [
            'title' => 'ОСВ 62 счета за последний отчетный квартал',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OSV_70_LAST_QUARTER => [
            'title' => 'ОСВ 70 счета за последний отчетный квартал',
            'dossier_directory' => 'Юридические документы',
        ],
        self::RECEIVABLES_AND_INVESTMENTS_EXPLANTATION_LAST_QUARTER => [
            'title' => 'Расшифровка статей дебиторской задолженности и финансовых вложений на последнюю календарную квартальную дату',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BKI_REPORT => [
            'title' => 'Отчет БКИ',
            'dossier_directory' => 'Юридические документы',
        ],
        self::DECISION_MAJOR_DEAL => [
            'title' => 'Решение о крупности сделки',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REGISTER_GOV_CONTRACTS => [
            'title' => 'Реестр госконтрактов',
            'description' => 'Приложите реестр, если у Вас отсутствуют выполненные контракты в ЕИС',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BALANCE => [
            'title' => 'Бухгалтерская (финансовая) отчетность за последний отчетный год с NALOG.RU',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LAST_BALANCE => [
            'title' => 'Бухгалтерская (финансовая) отчетность за предыдущий отчетный год с NALOG.RU',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CREDIT_HISTORY_CONSENT => [
            'title' => 'Согласие юридического лица на получение информации, содержащейся в кредитной истории юридического лица',
            'dossier_directory' => 'Юридические документы',
        ],
        self::INTEDED_USE => [
            'title' => 'Документы по целевому использованию (контракт с приложениями, ссылка на контракт и т.д.)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::DECIPHERING_OFFBALANCE => [
            'title' => 'Расшифровка забалансовых обязательств на последнюю отчетную дату',
            'description' => 'По форме Банка',
            'dossier_directory' => 'Юридические документы',
        ],
        self::DECIPHERING_STATEMENT => [
            'title' => 'Расшифровки строк Баланса и Отчета о финансовых результатах',
            'description' => 'По форме Банка',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CLIENT_REFERENCE => [
            'title' => 'Справка о Клиенте',
            'description' => 'По форме Банка',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CERTIFICATE_FIELD_ACTIVITY => [
            'title' => 'Справка о сфере деятельности и бизнесе / Презентация',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CERTIFICATE_ADDRESS => [
            'title' => 'Справка, подтверждающая место нахождения Заемщика',
            'description' => 'По адресу, указанному в учредительных документах или по заявленному фактическому месту нахождения',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BRANCH_LOCATION => [
            'title' => 'Документы, подтверждающие местонахождение филиала/представительства',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CERTIFICATE_ACCOUNTANT => [
            'title' => 'Справка о наличии / отсутствии в штате должности главного бухгалтера или бухгалтерской службы',
            'description' => 'Либо о передаче ведения бухгалтерского учета специализированной организации или руководителю организации',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LIST_PARTICIPANTS => [
            'title' => 'Список участников общества на актуальную дату',
            'description' => 'По форме банка',
            'dossier_directory' => 'Юридические документы',
        ],
        self::MEETING_MINUTES => [
            'title' => 'Протокол собрания акционеров/участников о согласии на получение гарантии',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CARD_SIGNATURES_SEAL => [
            'title' => 'Карточка образцов подписей должностных лиц, имеющих право распоряжаться счетом, оттиск печати',
            'description' => 'Копия, заверенная обслуживающим Банком/нотариусом',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ORDER_SIGNER => [
            'title' => 'Документы, подтверждающие полномочия лица, уполномоченного подписать договор',
            'description' => 'Решение/Протокол о назначении, о продлении полномочий, Приказ о вступлении в должность, Приказ на главного бухгалтера',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ORDER_ACCOUNTANT => [
            'title' => 'Приказ о назначении главного бухгалтера',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ORDER_HEAD_SEPARATE_DIVISION => [
            'title' => 'Документы, подтверждающие полномочия руководителя обособленного подразделения',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LICENSES_WORKING => [
            'title' => 'Лицензии/СРО на осуществление деятельности',
            'description' => 'При наличии',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CONTRACTS_BUYERS_SUPPLIERS => [
            'title' => 'Договоры с основными покупателями и поставщиками',
            'description' => 'Минимум 3 по каждому',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REGISTER_CONTRACTS => [
            'title' => 'Реестр действующих контрактов/договоров, заключенных с заказчиками/покупателями на актуальную дату',
            'description' => 'С указанием контрагента, предмета контракта, номера, даты, даты окончания работ, суммы, остатка оплаты и выполнения, условий расчетов',
            'dossier_directory' => 'Юридические документы',
        ],
        self::AUDIT_REPORT => [
            'title' => 'Аудиторское заключение за последний год (при наличии)',
            'description' => 'Если отчетность аудируется, если нет – письмо на бланке организации о не проведении обязательного аудита',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ROSSTAT => [
            'title' => 'Сведения, предоставляемые в составе форм федерального статистического наблюдения в Росстат',
            'description' => 'П3, П5, ПМ, П4, 1–Т, КНД 1110018 (за 4 последних отчетных периода)<br>или письмо с указанием причин отсутствия форм',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BALANCE_LINE_DECODING => [
            'title' => 'Расшифровки строк баланса',
            'description' => '«Основные средства», «Дебиторская задолженность», «Финансовые вложения», «Кредиторская задолженность», а также прочих строк баланса, превышающих 5% валюты баланса (на последнюю отчетную дату)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LOAN_PORTFOLIO => [
            'title' => 'Кредитно-документарный портфель по Группе (вкл. кредиты и займы, гарантии, лизинг, факторинг и аккредитивы) по состоянию на 31.12.19, 30.03.20, 31.12.20, 30.03.21 и актуальную дату (макс. подробно)',
            'description' => 'В случае отсутствия обязательств – письмо клиента',
            'dossier_directory' => 'Юридические документы',
        ],
        self::DECODING_FINANCIAL_RESULTS => [
            'title' => 'Расшифровки строк Отчета о финансовых результатах',
            'description' => 'За последний отчетный период',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ACCOUNT_90_ANALYSIS => [
            'title' => 'Анализ счета 90 за период 12 месяцев',
            'description' => 'В электронном виде в формате Excel',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ACCOUNT_51_ANALYSIS => [
            'title' => 'Анализ и карточка 51, 52 счета помесячно в разрезе по банкам и субсчетам',
            'description' => 'За текущий и предшествующий год<br>В электронном виде в формате Excel',
            'dossier_directory' => 'Юридические документы',
        ],
        self::FINANCIAL_STATEMENT_QUAR => [
            'title' => 'Бухгалтерская отчетность',
            'description' => '(форма 1 + форма 2) за 2021 год',
            'dossier_directory' => 'Юридические документы',
        ],
        self::FINANCIAL_STATEMENT => [
            'title' => 'Бухгалтерская отчетность',
            'description' => '(форма 1 + форма 2) за 2020 год с квитанцией о приёме',
            'dossier_directory' => 'Юридические документы',
        ],
        self::STATEMENT_BALANCE_SHEET => [
            'title' => 'Справка о забалансовых обязательствах',
            'description' => 'Залоги, поручительства, лизинговые договоры, банковские гарантии',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REFERENCE_NUMBER_EMPLOYEES => [
            'title' => 'Справка о численности работников организации, справка о фактических выплатах работникам организации',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REFERENCES_FNS_ACCOUNT => [
            'title' => 'Справка из ФНС об открытых счетах',
            'description' => 'Срок действия 45 дней',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PLEDGE => [
            'title' => 'Документы по предоставляемому залогу',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LOAN_AGREEMENTS => [
            'title' => 'Действующие кредитные договоры, договоры займов, гарантий, лизинга и договоры по обеспечению с другими кредитными учреждениями на актуальную дату',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CURRENT_LOAN_AGREEMENT => [
            'title' => 'Заявление на кредит',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REFERENCE_DUTY_SALARY => [
            'title' => 'Справка о наличии просроченной задолженности перед работниками по заработной плате',
            'description' => 'В свободной форме',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REFERENCES_SERVICING_BANKS_LOAN => [
            'title' => 'Справки обслуживающих банков на актуальную дату о наличии/отсутствии ссудной задолженности и Картотеки',
            'description' => 'Действительна 45 календарных дней с даты предоставления',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REFERENCES_SERVICING_BANKS_CREDIT => [
            'title' => 'Справки обслуживающих банков (кроме ООО КБ «Столичный Кредит») о кредитовых оборотах (помесячно)',
            'description' => 'За последние 6 месяцев<br>Действительна 30 календарных дней с даты предоставления',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REFERENCES_FNS_TAXES => [
            'title' => 'Справка из ФНС о состоянии расчетов по налогам перед федеральным бюджетом, бюджетами субъектами РФ, местными бюджетами, внебюджетными фондами на актуальную дату',
            'description' => 'Срок действия 45 дней',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PRESENT_COMPANY => [
            'title' => 'Общая презентация Компании/Группы (при наличии)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LEGAL_SCHEME => [
            'title' => 'Актуальная юридическая схема Группы и схема товарно-денежных потоков',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PRODUCT_SALES_VOLUMES => [
            'title' => 'Объемы продаж продукции в натуральных показателях за 12M2019- 1Q2021 гг.',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REGISTER_EXISTING_CONTRACTS => [
            'title' => 'Для компаний ведущих свою деятельность на контрактной основе: реестр действующих контрактов по состоянию на 31.12.19,31.12.20 и актуальную дату (макс. подробно)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::F1_F2_1Q2020 => [
            'title' => 'Ф.1 и 2. по состоянию на 5 последних отчетных дат (вкл.1Q2020)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OSV_58 => [
            'title' => 'ОСВ 58, 66 и 67 счетов с разбивкой по субсчетам и по субконто «Контрагенты» поквартально за последние 5 кварталов',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OSV_60 => [
            'title' => 'ОСВ 60, 62 и 76 счетов с разбивкой по субсчетам и по субконто «Контрагенты» поквартально за последние 5 кварталов',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OSV_01 => [
            'title' => 'ОСВ 01, 02, 08, 10, 41, 43 счетов с разбивкой по субсчетам и по субконто «Номенклатура» поквартально за последние 5 кварталов',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OSV_BALANCE => [
            'title' => 'ОСВ по статьям баланса, составляющих более 10% от валюты баланса за последние 5 кварталов по всем субсчетам',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CARD_62 => [
            'title' => 'Карточка 62 сч. по взаиморасчетам с дебитором за последние 12 месяцев',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BANK_STATEMENTS => [
            'title' => 'Банковские выписки за последние 12 месяцев',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REPORT_ACTIVE_FACTOR => [
            'title' => 'Отчет действующего фактора',
            'dossier_directory' => 'Юридические документы',
        ],
        self::SCAN_CONTRACT_WITH_DEBTOR => [
            'title' => 'Скан-копия финансируемого договора с дебитором',
            'dossier_directory' => 'Юридические документы',
        ],
        self::IFNS => [
            'title' => 'Справка ИФНС об открытых банковских счетах (не старше 3 месяцев)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::SCAN_PASSPORT_HEAD_BENEFICIARY => [
            'title' => 'Скан паспорта руководителя (обязательно) и бенефициара (опционально)',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PERSONAL_DATA => [
            'title' => 'Согласие на обработку персональных данных',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROVISION_VEHICLE => [
            'title' => 'Обеспечение залогом по транспортному средству',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROVISION_OTHER => [
            'title' => 'Иное обеспечение',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROVISION_DEPOSIT => [
            'title' => 'Обеспечение залогом по депозиту',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROVISION_REAL_ESTATE => [
            'title' => 'Обеспечение залогом по недвижимости',
            'dossier_directory' => 'Юридические документы',
        ],
        self::OFFER_CONTRACT => [
            'title' => 'Договор/контракт с предложениями в обеспечение которого требуется гарантия',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROFIT_SHARING_EXPLANATION => [
            'title' => 'Пояснения по распределению чистой прибыли',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROFIT_SHARING_EXPLANATION_PREVIOUS => [
            'title' => 'Пояснения по распределению чистой прибыли за предыдущий период',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROFIT_INCREASE_EXPLANATION => [
            'title' => 'Пояснения по расхождению чистой прибыли к нераспределенной прибыли более 2 тыс. руб.',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROFIT_INCREASE_EXPLANATION_PREVIOUS => [
            'title' => 'Пояснения по расхождению чистой прибыли к нераспределенной прибыли более 2 тыс. руб. за предыдущий период',
            'dossier_directory' => 'Юридические документы',
        ],
        self::DECREASE_PROFITABILITY_EXPLANATION => [
            'title' => 'Пояснения по снижению рентабельности',
            'dossier_directory' => 'Юридические документы',
        ],
        self::PROFIT_INCREASE_QUARTER_EXPLANATION => [
            'title' => 'Пояснения по расхождению чистой прибыли к нераспределенной прибыли за квартал',
            'dossier_directory' => 'Юридические документы',
        ],
        self::APPLICATION_ACCOUNT => [
            'title' => 'Заявление на открытие счета',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ACCESSION_CONFIRMATION => [
            'title' => 'Подтверждение о присоединении',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ACCESSION_CONFIRMATION_ADDITIONAL => [
            'title' => 'Подтверждение о присоединении',
            'dossier_directory' => 'Юридические документы',
        ],
        self::APPLICATION_COMBINATIONS_SIGNATURES => [
            'title' => 'Заявление об установлении сочетаний собственноручных подписей',
            'dossier_directory' => 'Юридические документы',
        ],
        self::RESIDENCE_RUSSIA => [
            'title' => 'Документ подтверждающий право на пребывание (проживание) в Российской Федерации, для иностранных граждан',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CONSTITUENT => [
            'title' => 'Учредительные документы',
            'dossier_directory' => 'Юридические документы',
        ],
        self::BUSINESS_REPUTATION => [
            'title' => 'Сведения о деловой репутации',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CONFIRMATION_LEGAL_STATUS => [
            'title' => 'Документы, подтверждающие правовой статус',
            'dossier_directory' => 'Юридические документы',
        ],
        self::TAX_REGISTRATION => [
            'title' => 'Свидетельство о постановке на учет в налоговом органе',
            'dossier_directory' => 'Юридические документы',
        ],
        self::EXTRACT_STATE_REGISTER => [
            'title' => 'Выписка из реестра соответствующего государства',
            'dossier_directory' => 'Юридические документы',
        ],
        self::NO_CHANGES_CONSTITUENT_DOCUMENTS => [
            'title' => 'Письмо об отсутствии изменений в учредительных документах',
            'dossier_directory' => 'Юридические документы',
        ],
        self::SEPARATE_DIVISION => [
            'title' => 'Положение об обособленном подразделении',
            'dossier_directory' => 'Юридические документы',
        ],
        self::CONSOLIDATED_STATE_REGISTER => [
            'title' => 'Документы, свидетельствующие о внесении записи в сводный государственный реестр',
            'dossier_directory' => 'Юридические документы',
        ],
        self::POWERS_NOTARY => [
            'title' => 'Полномочия нотариуса',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LAWYER => [
            'title' => 'Удостоверение Адвоката',
            'dossier_directory' => 'Юридические документы',
        ],
        self::LAW_OFFICE => [
            'title' => 'Документ, подтверждающий учреждение адвокатского кабинета',
            'dossier_directory' => 'Юридические документы',
        ],
        self::RESIDENCE_RUSSIA_AUTHORIZED_PERSON => [
            'title' => 'Документ, подтверждающий право на пребывание (проживание) в Российской Федерации уполномоченного лица',
            'dossier_directory' => 'Юридические документы',
        ],
        self::DOCUMENTS_LIST => [
            'title' => 'Опись документов',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ANKETA_BENEFICIARY => [
            'title' => 'Анкета бенефициарного владельца',
            'dossier_directory' => 'Юридические документы',
        ],
        self::ANKETA_AVAIL => [
            'title' => 'Анкета выгодоприобретателя',
            'dossier_directory' => 'Юридические документы',
        ],
        self::REMOTE_MAINTENANCE => [
            'title' => 'Правила дистанционного банковского обслуживания',
            'dossier_directory' => 'Юридические документы',
        ],
        self::SALARY_PROJECT => [
            'title' => 'Правила организации зарплатного проекта',
            'dossier_directory' => 'Юридические документы',
        ],
        self::MAINTAINING_ACCOUNTE => [
            'title' => 'Правила открытия и ведения Банковского счета',
            'dossier_directory' => 'Юридические документы',
        ],
        self::MAINTAINING_SPECIAL_ACCOUNTE => [
            'title' => 'Правила открытия и ведения Специального счета Застройщика',
            'dossier_directory' => 'Юридические документы',
        ],
        self::MAINTAINING_CORPORATE_CARDS => [
            'title' => 'Правила открытия и ведения счета для проведения расчетов с использованием Корпоративных карт',
            'dossier_directory' => 'Юридические документы',
        ],
        self::INFORMATION_PHONE => [
            'title' => 'Правила предоставления информации по телефону',
            'dossier_directory' => 'Юридические документы',
        ],
    ];

    /**
     * Настройки по-умолчанию
     */
    protected const DEFAULT_OPTIONS = [
        'is_required' => true,
        'conditions_read' => null,
        'conditions_write' => [[
            'rule' => 'users',
            'value' => ['agent'],
            'order' => 0,
            'operator' => 1
        ], [
            'rule' => 'status',
            'value' => [2, 13],
            'order' => 1,
            'operator' => 0]
        ],
        'conditions_sign' => null,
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

    /**
     * @return array
     */
    public static function getList(): array
    {
        $list = [];
        foreach (self::DOCUMENTS_OPTION as $key => $item) {
            $list[] = array_merge($item, [
                'name' => $key,
            ]);
        }
        return $list;
    }
}
