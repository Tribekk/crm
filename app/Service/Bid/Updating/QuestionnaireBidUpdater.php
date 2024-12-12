<?php

namespace App\Service\Bid\Updating;

use App\Enums\AccountingTypeEnum;
use App\Enums\Bid\Documents\DocumentTypeEnum;
use App\Enums\DeliveryStateEnum;
use App\Enums\DeliveryTypeEnum;
use App\Enums\GenderEnum;
use App\Enums\MaritalStatusEnum;
use App\Enums\PersonTypeEnum;
use App\Events\AfterQuestionnaireUpdateEvent;
use App\Events\BeforeQuestionnaireUpdateEvent;
use App\Helpers\Helper;
use App\Models\Base\Address;
use App\Models\Bids\Bid;
use App\Models\Bids\Delivery;
use App\Models\Entity\Entity;
use App\Models\Entity\EntityPerson;
use App\Models\Entity\FinancialData;
use App\Models\Entity\Person;
use App\Models\Entity\Shareholder;
use App\Models\JSONStructures\Shareholder\Share;
use App\Service\Bid\BidService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuestionnaireBidUpdater
{
    /**
     * @param Bid $bid
     * @param array           $data
     *
     * @return void
     * @throws \Throwable
     */
    public function fullUpdate(Bid $bid, array $data): void
    {
        event(new BeforeQuestionnaireUpdateEvent($bid));

        $this->updateBid($bid, $data);
        $this->updateBidExtended($bid, $data['extended']);
        $this->updatePrincipal($bid, $data['principal']);
        $this->updateDirector($bid, $data['principal']['director'] ?? []);
        $this->updateSigner($bid, $data['principal']['signer'] ?? []);
        $this->updateBeneficiaries($bid, $data['principal']['beneficiaries'] ?? []);
        $this->updateShareholders($bid, $data['principal']['shareholders'] ?? []);
        $this->updateFinancialData($bid, $data['principal']['balances'] ?? []);
        $this->updateCustomer($bid, $data['customer'] ?? []);
        $this->updateDeliveryInfo($bid, $data['delivery'] ?? []);

        event(new AfterQuestionnaireUpdateEvent($bid));
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     */
    public function updateBid(Bid $bid, array $data): void
    {
        $bid->date_issue = $data['date_issue'] ?? null;
        $bid->date_finish = $data['date_finish'] ?? null;
        $bid->save();
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     */
    public function updateBidExtended(Bid $bid, array $data): void
    {
        $bid->extended->avans = $data['avans'] ?? null;
        $bid->extended->contract_location = $data['contract_location'] ?? null;
        $bid->extended->contract_region_code = $data['contract_region_code'] ?? null;
        $bid->extended->has_warranty_commitments = $data['has_warranty_commitments'] ?? false;
        $bid->extended->is_beneficiary_form = $data['is_beneficiary_form'] ?? false;
        $bid->extended->is_no_doubt_write_off = $data['is_no_doubt_write_off'] ?? false;
        $bid->extended->object = $data['object'] ?? null;
        $bid->extended->purchase = $data['purchase'] ?? null;
        $bid->extended->purchase_code = $data['purchase_code'] ?? null;
        $bid->extended->purchase_lot = $data['purchase_lot'] ?? null;
        $bid->extended->start_price = $data['start_price'] ?? null;
        $bid->extended->final_price = $data['final_price'] ?? null;
        $bid->extended->avans_sum = $data['avans_sum'] ?? null;
        $bid->extended->proposed_price = $data['proposed_price'] ?? null;
        $bid->extended->contract_date = $data['contract_date'] ?? null;
        $bid->extended->previous_banks = $data['previous_banks'] ?? null;
        $bid->extended->previous_reject_reasons = $data['previous_reject_reasons'] ?? null;
        $bid->extended->deadline_date = $data['deadline_date'] ?? null;
        $bid->extended->is_ready_to_pay_second_bill = $data['is_ready_to_pay_second_bill'] ?? null;
        $bid->extended->contract_reg_num = $data['contract_reg_num'] ?? null;
        $bid->extended->leasing_object = $data['leasing_object'] ?? null;
        $bid->extended->leasing_purpose = $data['leasing_purpose'] ?? null;
        $bid->extended->purchase_date_publish = $data['purchase_date_publish'] ?? null;
        $bid->extended->provider_ident_type = $data['provider_ident_type'] ?? null;
        $bid->extended->okpd_2 = $data['okpd_2'] ?? null;
        $bid->extended->one_supplier = $data['one_supplier'] ?? null;
        $bid->extended->without_placement = $data['without_placement'] ?? null;
        $bid->extended->is_private_auction = $data['is_private_auction'] ?? null;
        $bid->extended->approved_winner_document_date = $data['approved_winner_document_date'] ?? null;
        $bid->extended->approved_winner_document_number = $data['approved_winner_document_number'] ?? null;
        $bid->extended->desired_issue_date = $data['desired_issue_date'] ?? null;
        $bid->extended->p_505 = $data['p_505'] ?? null;
        $bid->extended->warranty_extension = $data['warranty_extension'] ?? null;
        $bid->extended->currencies_list = $data['currencies_list'] ?? [];
        $bid->extended->release_documents_representation_type = $data['release_documents_representation_type'] ?? null;
        $bid->extended->arbitrage_location = $data['arbitrage_location'] ?? null;
        $bid->extended->contract_url = $data['contract_url'] ?? null;
        $bid->extended->is_benefit_of_another_person = $data['is_benefit_of_another_person'] ?? false;
        $bid->extended->is_one_and_a_half_warranty = $data['is_one_and_a_half_warranty'] ?? false;
        $bid->extended->legal_representative_type = $data['legal_representative_type'] ?? null;
        $bid->extended->representative_position = $data['representative_position'] ?? null;
        $bid->extended->representative_employer_address = $data['representative_employer_address'] ?? null;
        $bid->extended->save();
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     */
    public function updatePrincipal(Bid $bid, array $data): void
    {
        $bid->principal->short_name = $data['short_name'] ?? null;
        $bid->principal->is_patent_used = $data['is_patent_used'] ?? false;
        $bid->principal->inn = $data['inn'] ?? null;
        $bid->principal->kpp = $data['kpp'] ?? null;
        $bid->principal->ogrn = $data['ogrn'] ?? null;
        $bid->principal->okpo = $data['okpo'] ?? null;
        $bid->principal->okved = $data['okved'] ?? null;
        $bid->principal->okato = $data['okato'] ?? null;
        $bid->principal->okopf = $data['okopf'] ?? null;
        $bid->principal->oktmo = $data['oktmo'] ?? null;
        $bid->principal->contact_name = $data['contact_name'] ?? null;
        $bid->principal->contact_phone = $data['contact_phone'] ?? null;
        $bid->principal->contact_email = $data['contact_email'] ?? null;
        $bid->principal->contact_site = $data['contact_site'] ?? null;
        $bid->principal->contact_position = $data['contact_position'] ?? null;
        $bid->principal->legal_address = $data['legal_address'] ?? new Address();
        $bid->principal->real_address = $data['real_address'] ?? new Address();
        $bid->principal->is_real_address_equals_legal = $data['is_real_address_equals_legal'] ?? null;
        $bid->principal->post_address = $data['post_address'] ?? null;
        $bid->principal->is_post_address_equals_real = $data['is_post_address_equals_real'] ?? true;
        $bid->principal->bank_account_number = $data['bank_account_number'] ?? null;
        $bid->principal->bank_bik = $data['bank_bik'] ?? null;
        $bid->principal->bank_name = $data['bank_name'] ?? null;
        $bid->principal->bank_correspondent_account = $data['bank_correspondent_account'] ?? null;
        $bid->principal->has_bank_file_cabinet = $data['has_bank_file_cabinet'] ?? null;
        $bid->principal->has_property_availability = $data['has_property_availability'] ?? null;
        $bid->principal->has_active_credits = $data['has_active_credits'] ?? null;
        $bid->principal->has_bank_file_cabinet_debt = $data['has_bank_file_cabinet_debt'] ?? false;
        $bid->principal->has_less_hundred_employees = $data['has_less_hundred_employees'] ?? true;
        $bid->principal->number_employees = $data['number_employees'] ?? null;
        $bid->principal->share_largest_buyer = $data['share_largest_buyer'] ?? null;
        $bid->principal->term_work_with_bank = $data['term_work_with_bank'] ?? null;
        $bid->principal->accounting_type = $data['accounting_type'] ?? AccountingTypeEnum::HEAD_BUH();
        $bid->principal->has_completed_similar_contracts = $data['has_completed_similar_contracts'] ?? null;
        $bid->principal->has_entity_surety = $data['has_entity_surety'] ?? null;
        $bid->principal->wage_fund_amount = $data['wage_fund_amount'] ?? null;
        $bid->principal->is_debt_debit = $data['is_debt_debit'] ?? null;
        $bid->principal->is_dept_budget_rf = $data['is_dept_budget_rf'] ?? null;
        $bid->principal->is_license_activity = $data['is_license_activity'] ?? null;
        $bid->principal->is_long_debt_workers = $data['is_long_debt_workers'] ?? null;
        $bid->principal->is_process_liquid = $data['is_process_liquid'] ?? null;
        $bid->principal->is_strategy_fz_213 = $data['is_strategy_fz_213'] ?? null;
        $bid->principal->is_public_authority = $data['is_public_authority'] ?? null;
        $bid->principal->is_international = $data['is_international'] ?? null;
        $bid->principal->is_emitter = $data['is_emitter'] ?? null;
        $bid->principal->is_foreign = $data['is_foreign'] ?? null;
        $bid->principal->is_non_resident = $data['is_non_resident'] ?? null;
        $bid->principal->is_foreign_structure = $data['is_foreign_structure'] ?? null;
        $bid->principal->has_extra_pledge = $data['has_extra_pledge'] ?? false;
        $bid->principal->extra_pledge_type = $data['extra_pledge_type'] ?? null;
        $bid->principal->taxation_system = $data['taxation_system'] ?? null;
        $bid->principal->branch_number = $data['branch_number'] ?? null;
        $bid->principal->has_board_of_directors = $data['has_board_of_directors'] ?? false;
        $bid->principal->has_other_employees = $data['has_other_employees'] ?? true;
        $bid->principal->registration_address = $data['registration_address'] ?? null;
        $bid->principal->salary_fund = $data['salary_fund'] ?? null;
        $bid->principal->has_claim_from_customer = $data['has_claim_from_customer'] ?? false;
        $bid->principal->tax_declaration = $data['tax_declaration'] ?? null;
        $bid->principal->book_of_accounts = $data['book_of_accounts'] ?? null;
        $bid->principal->bank_statement = $data['bank_statement'] ?? null;
        $bid->principal->number_employees_int = $data['number_employees_int'] ?? null;
        $bid->principal->supreme_governing_body = $data['supreme_governing_body'] ?? null;
        $bid->principal->registration_authority_inn = $data['registration_authority_inn'] ?? null;
        $bid->principal->is_debt_on_loans = $data['is_debt_on_loans'] ?? null;
        $bid->principal->is_change_of_director = $data['is_change_of_director'] ?? null;
        $bid->principal->is_loss_of_documents = $data['is_loss_of_documents'] ?? null;
        $bid->principal->is_address_change = $data['is_address_change'] ?? null;
        $bid->principal->is_no_living_wage = $data['is_no_living_wage'] ?? null;
        $bid->principal->is_was_held_criminally = $data['is_was_held_criminally'] ?? null;
        $bid->principal->is_impossibility_of_leadership = $data['is_impossibility_of_leadership'] ?? null;
        $bid->principal->is_default_on_principal = $data['is_default_on_principal'] ?? null;
        $bid->principal->is_regressive_delay = $data['is_regressive_delay'] ?? null;
        $bid->principal->is_bank_payments = $data['is_bank_payments'] ?? null;
        $bid->principal->is_loan_restructured = $data['is_loan_restructured'] ?? null;
        $bid->principal->is_heterogeneous_loan = $data['is_heterogeneous_loan'] ?? null;
        $bid->principal->is_no_located_address = $data['is_no_located_address'] ?? null;
        $bid->principal->authorized_capital = $data['authorized_capital'] ?? null;
        $bid->principal->credit_history_subject_code = $data['credit_history_subject_code'] ?? null;
        $bid->principal->negative_facts = $data['negative_facts'] ?? null;
        $bid->principal->is_usa_org_reg = $data['is_usa_org_reg'] ?? null;
        $bid->principal->is_usa_org_resident = $data['is_usa_org_resident'] ?? null;

        $bid->principal->save();
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     */
    public function updateDirector(Bid $bid, array $data): void
    {
        if (empty($data)) {
            return;
        }

        if (!$bid->principal->director) {
            $bid->principal->persons()->create(['type' => PersonTypeEnum::DIRECTOR]);
            $bid->principal->load('director');
        }

        $bid->principal->director->first_name = $data['first_name'] ?? null;
        $bid->principal->director->last_name = $data['last_name'] ?? null;
        $bid->principal->director->middle_name = $data['middle_name'] ?? null;
        $bid->principal->director->gender = $data['gender'] ?? null;
        $bid->principal->director->inn = $data['inn'] ?? null;
        $bid->principal->director->position = $data['position'] ?? null;
        $bid->principal->director->share = $data['share'] ?? 0.0;
        $bid->principal->director->is_public_person = $data['is_public_person'] ?? false;
        $bid->principal->director->is_relative_to_public_person = $data['is_relative_to_public_person'] ?? false;
        $bid->principal->director->birth_date = $data['birth_date'] ?? null;
        $bid->principal->director->birth_place = $data['birth_place'] ?? new Address();
        $bid->principal->director->citizenship = $data['citizenship'] ?? null;
        $bid->principal->director->document_type = $data['document_type'] ?? DocumentTypeEnum::PASSPORT;
        $bid->principal->director->document_series = $data['document_series'] ?? null;
        $bid->principal->director->document_number = $data['document_number'] ?? null;
        $bid->principal->director->document_date = $data['document_date'] ?? null;
        $bid->principal->director->document_code = $data['document_code'] ?? null;
        $bid->principal->director->document_issued = $data['document_issued'] ?? null;
        $bid->principal->director->address = $data['address'] ?? new Address();
        $bid->principal->director->is_real_address_equals_address = $data['is_real_address_equals_address'] ?? false;
        $bid->principal->director->real_address = $data['real_address'] ?? new Address();
        $bid->principal->director->contact_phone_secondary = $data['contact_phone_secondary'] ?? null;
        $bid->principal->director->contact_phone = $data['contact_phone'] ?? null;
        $bid->principal->director->contact_email = $data['contact_email'] ?? null;
        $bid->principal->director->is_signer = $data['is_signer'] ?? null;
        $bid->principal->director->snils = $data['snils'] ?? null;
        $bid->principal->director->other_boards_of_directors = $data['other_boards_of_directors'] ?? false;
        $bid->principal->director->marital_status = $data['marital_status'] ?? MaritalStatusEnum::UNMARRIED;
        $bid->principal->director->basis_of_authority = $data['basis_of_authority'] ?? null;
        $bid->principal->director->eio_protocol_date = $data['eio_protocol_date'] ?? null;
        $bid->principal->director->eio_protocol_number = $data['eio_protocol_number'] ?? null;

        $bid->principal->director->power_document = [
            'name' => $data['power_document']['name'] ?? null,
            'issue_date' => $data['power_document']['issue_date'] ?? null,
            'end_date' => $data['power_document']['end_date'] ?? null,
        ];

        $bid->principal->director->save();
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     */
    public function updateSigner(Bid $bid, array $data): void
    {
        if (Helper::isIP($bid->principal->inn)) {
            return;
        }

        if (empty($data)) {
            return;
        }

        if ($bid->principal->director->is_signer) {
            if ($bid->principal->signer !== null) {
                $bid->principal->signer->delete();
            }
            return;
        }

        if (!$bid->principal->signer) {
            $bid->principal->persons()->create(['type' => PersonTypeEnum::SIGNER]);
            $bid->principal->load('signer');
        }

        $bid->principal->signer->first_name = $data['first_name'] ?? null;
        $bid->principal->signer->last_name = $data['last_name'] ?? null;
        $bid->principal->signer->middle_name = $data['middle_name'] ?? null;
        $bid->principal->signer->inn = $data['inn'] ?? null;
        $bid->principal->signer->share = $data['share'] ?? 0.0;
        $bid->principal->signer->position = $data['position'] ?? null;
        $bid->principal->signer->citizenship = $data['citizenship'] ?? null;
        $bid->principal->signer->birth_date = $data['birth_date'] ?? null;
        $bid->principal->signer->birth_place = $data['birth_place'] ?? new Address();
        $bid->principal->signer->document_type = $data['document_type'] ?? DocumentTypeEnum::PASSPORT;
        $bid->principal->signer->document_series = $data['document_series'] ?? null;
        $bid->principal->signer->document_number = $data['document_number'] ?? null;
        $bid->principal->signer->document_date = $data['document_date'] ?? null;
        $bid->principal->signer->document_code = $data['document_code'] ?? null;
        $bid->principal->signer->document_issued = $data['document_issued'] ?? null;
        $bid->principal->signer->address = $data['address'] ?? new Address();
        $bid->principal->signer->is_real_address_equals_address = $data['is_real_address_equals_address'] ?? false;
        $bid->principal->signer->real_address = $data['real_address'] ?? new Address();
        $bid->principal->signer->snils = $data['snils'] ?? null;
        $bid->principal->signer->contact_phone_secondary = $data['contact_phone_secondary'] ?? null;
        $bid->principal->signer->marital_status = $data['marital_status'] ?? MaritalStatusEnum::UNMARRIED;
        $bid->principal->signer->contact_phone = $data['contact_phone'] ?? null;
        $bid->principal->signer->contact_email = $data['contact_email'] ?? null;
        $bid->principal->signer->basis_of_authority = $data['basis_of_authority'] ?? null;

        $bid->principal->signer->power_document = [
            'number' => $data['power_document']['number'] ?? null,
            'issue_date' => $data['power_document']['issue_date'] ?? null,
            'end_date' => $data['power_document']['end_date'] ?? null,
        ];

        $bid->principal->signer->save();
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     * @throws \Throwable
     */
    public function updateBeneficiaries(Bid $bid, array $data): void
    {
        try {
            DB::beginTransaction();

            $idsToKeep = [];
            foreach ($data as $beneficiaryData) {

                if (empty($beneficiaryData['id'])) {
                    $beneficiary = new Person(['type' => PersonTypeEnum::BENEFICIARY]);
                } else {
                    /** @var null|Person $beneficiary */
                    $beneficiary = Person::query()->find($beneficiaryData['id']);
                }

                $beneficiary->last_name = $beneficiaryData['last_name'] ?? null;
                $beneficiary->first_name = $beneficiaryData['first_name'] ?? null;
                $beneficiary->middle_name = $beneficiaryData['middle_name'] ?? null;
                $beneficiary->gender = $beneficiaryData['gender'] ?? GenderEnum::MALE;
                $beneficiary->inn = $beneficiaryData['inn'] ?? null;
                $beneficiary->share = $beneficiaryData['share'] ?? 0.0;
                $beneficiary->citizenship = $beneficiaryData['citizenship'] ?? null;
                $beneficiary->document_type = $beneficiaryData['document_type'] ?? DocumentTypeEnum::PASSPORT;
                $beneficiary->birth_date = $beneficiaryData['birth_date'] ?? null;
                $beneficiary->birth_place = $beneficiaryData['birth_place'] ?? new Address();
                $beneficiary->document_series = $beneficiaryData['document_series'] ?? null;
                $beneficiary->document_number = $beneficiaryData['document_number'] ?? null;
                $beneficiary->document_date = $beneficiaryData['document_date'] ?? null;
                $beneficiary->document_code = $beneficiaryData['document_code'] ?? null;
                $beneficiary->document_issued = $beneficiaryData['document_issued'] ?? null;
                $beneficiary->address = $beneficiaryData['address'] ?? new Address();
                $beneficiary->real_address = $beneficiaryData['real_address'] ?? new Address();
                $beneficiary->is_public_person = $beneficiaryData['is_public_person'] ?? false;
                $beneficiary->executive = $beneficiaryData['executive'] ?? (object)[];
                $beneficiary->snils = $beneficiaryData['snils'] ?? null;
                $beneficiary->is_guarantor = $beneficiaryData['is_guarantor'] ?? false;
                $beneficiary->contact_phone_secondary = $beneficiaryData['contact_phone_secondary'] ?? null;
                $beneficiary->contact_phone = $beneficiaryData['contact_phone'] ?? null;
                $beneficiary->contact_email = $beneficiaryData['contact_email'] ?? null;
                $beneficiary->other_boards_of_directors = $beneficiaryData['other_boards_of_directors'] ?? false;
                $beneficiary->position = $beneficiaryData['position'] ?? false;
                $beneficiary->marital_status = $beneficiaryData['marital_status'] ?? MaritalStatusEnum::UNMARRIED;
                $beneficiary->basis_of_authority = $beneficiaryData['basis_of_authority'] ?? null;

                $beneficiary->power_document = [
                    'name' => $beneficiaryData['power_document']['name'] ?? null,
                    'issue_date' => $beneficiaryData['power_document']['issue_date'] ?? null,
                    'end_date' => $beneficiaryData['power_document']['end_date'] ?? null,
                ];

                $beneficiary->save();

                EntityPerson::query()
                    ->firstOrCreate(['entity_id' => $bid->principal->id, 'person_id' => $beneficiary->id]);

                $idsToKeep[] = $beneficiary->id;
            }

            $personIdsToDelete = $bid->principal->beneficiaries->pluck('id')->diff($idsToKeep);
            EntityPerson::query()->whereIn('person_id', $personIdsToDelete)->delete();
            Person::query()->whereIn('id', $personIdsToDelete)->delete();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     * @throws \Throwable
     */
    public function updateShareholders(Bid $bid, array $data): void
    {
        try {
            DB::beginTransaction();

            $idsToKeep = [];
            foreach ($data as $shareholderData) {
                if (empty($shareholderData['inn'])) {
                    continue;
                }
                $holderType = Person::class;
                if (Helper::isUL($shareholderData['inn'])) {
                    $holderType = Entity::class;
                }

                if (empty($shareholderData['id'])) {
                    $shareholder = new Shareholder(['entity_id' => $bid->principal_id, 'shareholder_type' => $holderType]);
                } else {
                    $shareholder = Shareholder::query()->find($shareholderData['id']);
                    // если у существующей записи учредителя меняют ИНН(с ЮЛ на ИП или наоборот)
                    // если существующая запись содержит ИНН, в котором не 10 или 12 символов,
                    // то происходит удаление записи учредителя и создание новой в соответствии с типом лица(ИНН)
                    if (
                        (Helper::isIP($shareholder->unit->inn) && Helper::isUL($shareholderData['inn']))
                        || (Helper::isUL($shareholder->unit->inn) && Helper::isIP($shareholderData['inn']))
                        || (Helper::isUL($shareholderData['inn']) && (!Helper::isIP($shareholder->unit->inn) && !Helper::isUL($shareholder->unit->inn)))
                        || (Helper::isIP($shareholderData['inn']) && (!Helper::isIP($shareholder->unit->inn) && !Helper::isUL($shareholder->unit->inn)))
                    ) {
                        $shareholder->delete();
                        $shareholder = null;
                    }
                }

                $share = new Share($shareholderData['share']);
                $shareholder->is_resident = $shareholderData['is_resident'] ?? true;
                $shareholder->share = $share;

                /** @var Person|Entity $unit */
                $unit = $shareholder->unit;
                if ($unit === null) {
                    $unit = new $holderType();
                }

                $unit->inn = $shareholderData['inn'];

                if ($unit instanceof Entity) {
                    $unit->full_name = $shareholderData['full_name'];
                    $unit->short_name = $shareholderData['full_name'];
                    $unit->kpp = $shareholderData['kpp'] ?? null;
                    $unit->ogrn = $shareholderData['ogrn'] ?? null;
                } else {
                    if ($unit instanceof Person) {
                        $fio = Helper::getFioClient($shareholderData['full_name'] ?? '');
                        $unit->first_name = $fio['firstName'];
                        $unit->last_name = $fio['lastName'];
                        $unit->middle_name = $fio['middleName'];
                        $unit->birth_date = $shareholderData['birth_date'];
                        $unit->birth_place = $shareholderData['birth_place'];
                        $unit->document_series = $shareholderData['document_series'];
                        $unit->document_number = $shareholderData['document_number'];
                        $unit->document_issued = $shareholderData['document_issued'];
                        $unit->document_code = $shareholderData['document_code'];
                        $unit->document_date = $shareholderData['document_date'];
                        $unit->is_real_address_equals_address = $shareholderData['is_real_address_equals_address'] ?? false;
                        $unit->address = $shareholderData['address'] ?? new Address();
                        $unit->real_address = $shareholderData['real_address'] ?? new Address();
                        $unit->contact_phone = $shareholderData['contact_phone'] ?? null;
                        $unit->contact_email = $shareholderData['contact_email'] ?? null;
                        $unit->citizenship = $shareholderData['citizenship'] ?? null;
                        $unit->gender = $shareholderData['gender'] ?? GenderEnum::MALE;
                        $unit->type = PersonTypeEnum::SHAREHOLDER;
                        $unit->share = $share->percentagePlain;
                    }
                }
                $unit->save();
                $shareholder->unit()->associate($unit);
                $shareholder->save();

                $idsToKeep[] = $shareholder->id;
            }


            $shareholderIdsToDelete = $bid->principal->shareholders->pluck('id')->diff($idsToKeep);
            foreach ($shareholderIdsToDelete as $id) {
                /** @var Shareholder $shareholder */
                $shareholder = Shareholder::query()->find($id);
                $shareholder->unit()->delete();
                $shareholder->delete();
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     */
    public function updateFinancialData(Bid $bid, array $data): void
    {
        foreach ($data as $quarterKey => $finDataSource) {
            $year = $finDataSource['year'] ?? null;
            $quarter = $finDataSource['quarter'] ?? null;

            if ($year === null || $quarter === null) {
                # Если добавляются новые записи, то year и quarter будут пустыми
                # Поэтому выстаскиваем их из ключа. Пример ключа: 2022_1 (1 квартал 2022 года)
                $str = Str::of($quarterKey);
                $year = $str->before('_');
                $quarter = $str->after('_');
            }

            /** @var FinancialData $finData */
            $finData = $bid->principal->financialDatas()
                ->where('year', $year)
                ->where('quarter', $quarter)
                ->first();

            if ($finData === null) {
                $finData = $bid->principal->financialDatas()
                    ->create(['year' => $year, 'quarter' => $quarter]);
            }

            $finData->code_1100 = $finDataSource['code_1100'] ?? 0.0;
            $finData->code_1110 = $finDataSource['code_1110'] ?? 0.0;
            $finData->code_1120 = $finDataSource['code_1120'] ?? 0.0;
            $finData->code_1130 = $finDataSource['code_1130'] ?? 0.0;
            $finData->code_1140 = $finDataSource['code_1140'] ?? 0.0;
            $finData->code_1150 = $finDataSource['code_1150'] ?? 0.0;
            $finData->code_1160 = $finDataSource['code_1160'] ?? 0.0;
            $finData->code_1170 = $finDataSource['code_1170'] ?? 0.0;
            $finData->code_1180 = $finDataSource['code_1180'] ?? 0.0;
            $finData->code_1190 = $finDataSource['code_1190'] ?? 0.0;
            $finData->code_1200 = $finDataSource['code_1200'] ?? 0.0;
            $finData->code_1210 = $finDataSource['code_1210'] ?? 0.0;
            $finData->code_1220 = $finDataSource['code_1220'] ?? 0.0;
            $finData->code_1230 = $finDataSource['code_1230'] ?? 0.0;
            $finData->code_1240 = $finDataSource['code_1240'] ?? 0.0;
            $finData->code_1250 = $finDataSource['code_1250'] ?? 0.0;
            $finData->code_1260 = $finDataSource['code_1260'] ?? 0.0;
            $finData->code_1300 = $finDataSource['code_1300'] ?? 0.0;
            $finData->code_1310 = $finDataSource['code_1310'] ?? 0.0;
            $finData->code_1320 = $finDataSource['code_1320'] ?? 0.0;
            $finData->code_1340 = $finDataSource['code_1340'] ?? 0.0;
            $finData->code_1350 = $finDataSource['code_1350'] ?? 0.0;
            $finData->code_1360 = $finDataSource['code_1360'] ?? 0.0;
            $finData->code_1370 = $finDataSource['code_1370'] ?? 0.0;
            $finData->code_1400 = $finDataSource['code_1400'] ?? 0.0;
            $finData->code_1410 = $finDataSource['code_1410'] ?? 0.0;
            $finData->code_1420 = $finDataSource['code_1420'] ?? 0.0;
            $finData->code_1430 = $finDataSource['code_1430'] ?? 0.0;
            $finData->code_1450 = $finDataSource['code_1450'] ?? 0.0;
            $finData->code_1500 = $finDataSource['code_1500'] ?? 0.0;
            $finData->code_1510 = $finDataSource['code_1510'] ?? 0.0;
            $finData->code_1520 = $finDataSource['code_1520'] ?? 0.0;
            $finData->code_1530 = $finDataSource['code_1530'] ?? 0.0;
            $finData->code_1540 = $finDataSource['code_1540'] ?? 0.0;
            $finData->code_1550 = $finDataSource['code_1550'] ?? 0.0;
            $finData->code_1600 = $finDataSource['code_1600'] ?? 0.0;
            $finData->code_1700 = $finDataSource['code_1700'] ?? 0.0;
            $finData->code_2100 = $finDataSource['code_2100'] ?? 0.0;
            $finData->code_2110 = $finDataSource['code_2110'] ?? 0.0;
            $finData->code_2120 = $finDataSource['code_2120'] ?? 0.0;
            $finData->code_2200 = $finDataSource['code_2200'] ?? 0.0;
            $finData->code_2210 = $finDataSource['code_2210'] ?? 0.0;
            $finData->code_2220 = $finDataSource['code_2220'] ?? 0.0;
            $finData->code_2300 = $finDataSource['code_2300'] ?? 0.0;
            $finData->code_2310 = $finDataSource['code_2310'] ?? 0.0;
            $finData->code_2320 = $finDataSource['code_2320'] ?? 0.0;
            $finData->code_2330 = $finDataSource['code_2330'] ?? 0.0;
            $finData->code_2340 = $finDataSource['code_2340'] ?? 0.0;
            $finData->code_2350 = $finDataSource['code_2350'] ?? 0.0;
            $finData->code_2400 = $finDataSource['code_2400'] ?? 0.0;
            $finData->code_2410 = $finDataSource['code_2410'] ?? 0.0;
            $finData->code_2411 = $finDataSource['code_2411'] ?? 0.0;
            $finData->code_2412 = $finDataSource['code_2412'] ?? 0.0;
            $finData->code_2430 = $finDataSource['code_2430'] ?? 0.0;
            $finData->code_2450 = $finDataSource['code_2450'] ?? 0.0;
            $finData->code_2460 = $finDataSource['code_2460'] ?? 0.0;

            $finData->save();
        }
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
     */
    public function updateCustomer(Bid $bid, array $data): void
    {
        if (!(new BidService())->bidCanHaveCustomer($bid->contract_type, $bid->bg_type)) {
            return;
        }
        $bid->customer->full_name = $data['full_name'] ?? $bid->customer->full_name ?? null;
        $bid->customer->legal_address = $data['legal_address'] ?? $bid->customer->legal_address ?? new Address();
        $bid->customer->real_address = $data['real_address'] ?? $bid->customer->real_address ?? new Address();
        $bid->customer->inn = $data['inn'] ?? $bid->customer->inn ?? null;
        $bid->customer->kpp = $data['kpp'] ?? $bid->customer->kpp ?? null;
        $bid->customer->ogrn = $data['ogrn'] ?? $bid->customer->ogrn ?? null;
        $bid->customer->oktmo = $data['oktmo'] ?? $bid->customer->oktmo ?? null;
        $bid->customer->region_code = $data['region_code'] ?? $bid->customer->region_code ?? null;
        $bid->customer->contact_email = $data['contact_email'] ?? $bid->customer->contact_email ?? null;
        $bid->customer->contact_phone = $data['contact_phone'] ?? $bid->customer->contact_phone ?? null;
        $bid->customer->save();
    }

    public function updateDeliveryInfo(Bid $bid, array $data): void
    {
        /** @var Delivery $delivery */
        $delivery = $bid->delivery()->firstOrNew();

        $delivery->type = DeliveryTypeEnum::POST();
        $delivery->state = DeliveryStateEnum::NOT_REQUESTED();
        $delivery->contact_fio = $data['contact_fio'] ?? null;
        $delivery->contact_phone = $data['contact_phone'] ?? null;
        $delivery->address = $data['address'] ?? null;

        $delivery->save();
    }
}
