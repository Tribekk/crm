<?php

use App\Enums\Documents\QuestionnaireDocumentEnum;
use App\Models\Bids\AnketaFieldsSchema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        AnketaFieldsSchema::truncate();
        AnketaFieldsSchema::create(
            [
                'bank_slug' => 'DEFAULT',
                'contract_type' => 'All',
                'bg_type' => 'All',
                'bidding_law' => 'All',
                'fields' => [
                    "bid" => [
                        ["name" => "numberRequest"],
                        ["name" => "execSum"],
                        ["name" => "dateIssue"],
                        ["name" => "dateFinish"],
                        ["name" => "bgType"],
                    ],
                    "extendedBid" => [
                        ["name" => "purchase"],
                        ["name" => "startPrice"],
                        ["name" => "avans"],
                        ["name" => "object"],
                        ["name" => "avansSum"],
                        ["name" => "contractLocation"],
                        ["name" => "agentComment"],
                    ],
                    "customer" => [
                        ["name" => "regionCode"],
                        ["name" => "inn"],
                        ["name" => "kpp"],
                        ["name" => "ogrn"],
                        ["name" => "oktmo"],
                        ["name" => "fullName"],
                        ["name" => "address"],
                    ],
                    "entity" => [
                        ["name" => "inn"],
                        ["name" => "shortName"],
                        ["name" => "kpp"],
                        ["name" => "okato"],
                        ["name" => "oktmo"],
                        ["name" => "contactName"],
                        ["name" => "contactPhone"],
                        ["name" => "contactEmail"],
                        ["name" => "contactSite"],
                        ["name" => "bankAccountNumber"],
                        ["name" => "bankBik"],
                        ["name" => "bankName"],
                        ["name" => "bankCorrespondentAccount"],
                        ["name" => "hasBankFileCabinet"],
                        ["name" => "legalAddress"],
                        ["name" => "realAddress"],
                        ["name" => "isRealAddressEqualsLegal"],
                        ["name" => "taxationSystem"],
                        ["name" => "isLongDebtWorkers"],
                        ["name" => "licenses"],
                    ],
                    "shareholders" => [
                        ["name" => "fullName"],
                        ["name" => "inn"],
                        ["name" => "share.percentagePlain"],
                        ["name" => "isResident"],
                    ],
                    "director" => [
                        ["name" => "firstName"],
                        ["name" => "lastName"],
                        ["name" => "middleName"],
                        ["name" => "share"],
                        ["name" => "position"],
                        ["name" => "inn"],
                        ["name" => "isPublicPerson"],
                        ["name" => "isRelativeToPublicPerson"],
                        ["name" => "citizenship"],
                        ["name" => "birthDate"],
                        ["name" => "birthPlace"],
                        ["name" => "documentType"],
                        ["name" => "documentSeries"],
                        ["name" => "documentNumber"],
                        ["name" => "documentDate"],
                        ["name" => "documentCode"],
                        ["name" => "documentIssued"],
                        ["name" => "address"],
                        ["name" => "isSigner"],
                    ],
                    "signer" => [
                        ["name" => "firstName"],
                        ["name" => "lastName"],
                        ["name" => "middleName"],
                        ["name" => "share"],
                        ["name" => "position"],
                        ["name" => "inn"],
                        ["name" => "isPublicPerson"],
                        ["name" => "isRelativeToPublicPerson"],
                        ["name" => "citizenship"],
                        ["name" => "birthDate"],
                        ["name" => "birthPlace"],
                        ["name" => "documentType"],
                        ["name" => "documentSeries"],
                        ["name" => "documentNumber"],
                        ["name" => "documentDate"],
                        ["name" => "documentCode"],
                        ["name" => "documentIssued"],
                        ["name" => "address"],
                        ["name" => "powerDocument.number"],
                        ["name" => "powerDocument.issue_date"],
                        ["name" => "powerDocument.end_date"],
                    ],
                    "beneficiaries" => [
                        ["name" => "firstName"],
                        ["name" => "lastName"],
                        ["name" => "middleName"],
                        ["name" => "gender"],
                        ["name" => "inn"],
                        ["name" => "share"],
                        ["name" => "isPublicPerson"],
                        ["name" => "executive.fio"],
                        ["name" => "executive.position"],
                        ["name" => "executive.relationship"],
                        ["name" => "citizenship"],
                        ["name" => "documentType"],
                        ["name" => "birthDate"],
                        ["name" => "birthPlace"],
                        ["name" => "documentSeries"],
                        ["name" => "documentNumber"],
                        ["name" => "documentDate"],
                        ["name" => "documentCode"],
                        ["name" => "documentIssued"],
                        ["name" => "address"],
                    ],
                ],
                'documents' => [
                    "anketaDocuments" => [
                        QuestionnaireDocumentEnum::BUG_YEAR_REPORT()->get([
                            'title' => 'Бухгалтерская отчетность по Ф1 и Ф2 за прошедший календарный год',
                            'description' => 'С квитанцией ИФНС о приеме',
                        ]),
                        QuestionnaireDocumentEnum::CLIENT_BUH_REPORT()->get([
                            'title' => 'Бухгалтерская отчетность по Ф1 и Ф2 за последний завершенный квартал текущего года',
                            'description' => 'Заверенная печатью и подписью руководителя',
                        ]),
                        QuestionnaireDocumentEnum::REGISTER_EXISTING_CONTRACTS()->get([
                            'title' => 'Реестр Контрактов за последние 3 завершенных календарных года',
                            'description' => 'Исполненных и на исполнении',
                        ]),
                    ],
                    "offerDocuments" => [
                        [
                            "name" => "doc_bg_contract",
                            "title" => "Договор",
                            "description" => "",
                            "is_required" => true,
                            "can_comment" => true,
                            "section" => "",
                            "need_to_sign" => true,
                            "need_to_sign_bank" => true,
                            "comment" => "",
                            "can_be_uploaded" => true,
                            "can_be_generated" => true,
                        ],
                        [
                            "name" => "doc_bg_notification",
                            "title" => "Счет",
                            "description" => "",
                            "is_required" => true,
                            "can_comment" => true,
                            "section" => "",
                            "need_to_sign" => true,
                            "need_to_sign_bank" => true,
                            "comment" => "",
                            "can_be_uploaded" => true,
                            "can_be_generated" => true,
                        ],
                        [
                            "name" => "doc_bg_project",
                            "title" => "Проект",
                            "description" => "",
                            "is_required" => true,
                            "can_comment" => true,
                            "section" => "",
                            "need_to_sign" => true,
                            "need_to_sign_bank" => true,
                            "comment" => "",
                            "can_be_uploaded" => true,
                            "can_be_generated" => true,
                        ],
                    ],
                    "issueDocuments" => [
                        [
                            "name" => "doc_extract_file",
                            "title" => "Выписка",
                            "description" => "",
                            "is_required" => false,
                            "can_comment" => true,
                            "section" => "",
                            "need_to_sign" => false,
                            "need_to_sign_bank" => false,
                            "comment" => "",
                            "can_be_uploaded" => true,
                            "can_be_generated" => false,
                        ],
                        [
                            "name" => "bg_warranty_file",
                            "title" => "Скан гарантии",
                            "description" => "",
                            "is_required" => false,
                            "can_comment" => true,
                            "section" => "",
                            "need_to_sign" => false,
                            "need_to_sign_bank" => false,
                            "comment" => "",
                            "can_be_uploaded" => true,
                            "can_be_generated" => true,
                        ],
                    ],
                ],
                'balance_periods' => ["LAST_QUARTER", "LAST_YEAR"],
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
