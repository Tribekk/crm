<template>
  <accordion
    :state="sectionState"
    title="Данные заявителя"
    description="Информация об организационно правовой основе и регистрационные данные"
  >
<!--    <template v-slot:actions>
      <gauge-process
        :percent="81"
        class="-m-4"
      />
    </template>-->
    <div class="row fields-row">
      <template v-if="!$store.getters['user/isAdmin']">
        <field :field="fields.principal.short_name" key="principal.principal.short_name" class="col-sm-4"/>
        <field :field="fields.principal.inn" key="principal.principal.inn" class="col-sm-4"/>
        <field :field="fields.principal.kpp" key="principal.principal.kpp" class="col-sm-4"/>
        <field :field="fields.principal.okato" key="principal.principal.okato" class="col-sm-4"/>
        <field :field="fields.principal.oktmo" key="principal.principal.oktmo" class="col-sm-4"/>
        <field :field="fields.principal.credit_history_subject_code" key="principal.principal.credit_history_subject_code" class="col-sm-4"/>
      </template>
      <field :field="fields.principal.contact_name" key="principal.principal.contact_name" class="col-sm-4"/>
      <field :field="fields.principal.contact_phone" key="principal.principal.contact_phone" class="col-sm-4"/>
      <field :field="fields.principal.contact_email" key="principal.principal.contact_email" class="col-sm-4"/>
      <field :field="fields.principal.contact_position" key="principal.principal.contact_position" class="col-sm-4"/>
      <field :field="fields.principal.has_site" key="principal.principal.has_site" class="col-sm-4"/>
      <field :field="fields.principal.contact_site" key="principal.principal.contact_site" class="col-sm-4"/>
      <field :field="fields.principal.supreme_governing_body" key="principal.principal.supreme_governing_body" class="col-sm-4"/>
    </div>

    <confidential-alert-block v-if="service.showConfidentialAlertBlock()"/>

    <div class="row fields-row items-end" >

      <h6
        v-if="showBankAccountInfoTitle"
        class="font-normal text-base sm:text-lg my-4"
      >
        Расчетный счет
      </h6>

      <field :field="fields.principal.bank_account_number" key="principal.principal.bank_account_number" class="col-md-4"/>
      <field :field="fields.principal.bank_bik" key="principal.principal.bank_bik" class="col-md-4"/>
      <field :field="fields.principal.bank_name" key="principal.principal.bank_name" class="col-md-4"/>
      <field :field="fields.principal.bank_correspondent_account" key="principal.principal.bank_correspondent_account" class="col-md-4"/>
      <field :field="fields.principal.has_bank_file_cabinet_debt" key="principal.principal.has_bank_file_cabinet_debt" class="col-md-4"/>
    </div>

    <div class="row fields-row items-end">
      <field :field="fields.principal.legal_address" key="principal.principal.legal_address"/>
      <field :field="fields.principal.real_address" key="principal.principal.real_address"/>
      <field :field="fields.principal.is_real_address_equals_legal" key="principal.principal.is_real_address_equals_legal"/>
      <field :field="fields.principal.post_address" key="principal.principal.post_address"/>
      <field :field="fields.principal.is_post_address_equals_real" key="principal.principal.is_post_address_equals_real"/>
      <field :field="fields.principal.registration_address" key="principal.principal.registration_address"/>
    </div>

    <div class="row fields-row items-end" >
      <h6
        v-if="showOtherInfoBlockTitle"
        class="font-normal text-base sm:text-lg my-4"
      >
        Прочее
      </h6>

      <field :field="fields.principal.is_license_activity" key="principal.principal.is_license_activity" class="col-sm-4"/>
      <field :field="fields.principal.taxation_system" key="principal.principal.taxation_system" class="col-sm-4"/>
      <field :field="fields.principal.is_strategy_fz_213" key="principal.principal.is_strategy_fz_213" class="col-sm-4"/>
      <field :field="fields.principal.is_debt_debit" key="principal.principal.is_debt_debit" class="col-sm-4"/>
      <field :field="fields.principal.is_dept_budget_rf" key="principal.principal.is_dept_budget_rf" class="col-sm-4"/>
      <field :field="fields.principal.is_long_debt_workers" key="principal.principal.is_long_debt_workers" class="col-sm-4"/>
      <field :field="fields.principal.is_process_liquid" key="principal.principal.is_process_liquid" class="col-sm-4"/>
      <field :field="fields.principal.has_active_credits" key="principal.principal.has_active_credits" class="col-sm-4"/>
      <field :field="fields.principal.has_extra_pledge" key="principal.principal.has_extra_pledge" class="col-sm-4"/>
      <field :field="fields.principal.extra_pledge_type" key="principal.principal.extra_pledge_type" class="col-sm-4"/>
      <field :field="fields.principal.has_property_availability" key="principal.principal.has_property_availability" class="col-sm-4"/>
      <field :field="fields.principal.number_employees" key="principal.principal.number_employees" class="col-sm-4"/>
      <field :field="fields.principal.number_employees_int" key="principal.principal.number_employees_int" class="col-sm-4"/>
      <field :field="fields.principal.has_less_hundred_employees" key="principal.principal.has_less_hundred_employees" class="col-sm-4"/>
      <field :field="fields.principal.share_largest_buyer" key="principal.principal.share_largest_buyer" class="col-sm-4"/>
      <field :field="fields.principal.term_work_with_bank" key="principal.principal.term_work_with_bank" class="col-sm-4"/>
      <field :field="fields.principal.accounting_type" key="principal.principal.accounting_type" class="col-sm-8"/>
      <field :field="fields.principal.has_completed_similar_contracts" key="principal.principal.has_completed_similar_contracts" class="col-sm-4"/>
      <field :field="fields.principal.has_entity_surety" key="principal.principal.has_entity_surety" class="col-sm-4"/>
      <field :field="fields.principal.branch_number" key="principal.principal.branch_number" class="col-sm-4"/>
      <field :field="fields.principal.has_board_of_directors" key="principal.principal.has_board_of_directors" class="col-sm-4"/>
      <field :field="fields.principal.has_other_employees" key="principal.principal.has_other_employees" class="col-sm-4"/>
      <field :field="fields.principal.salary_fund" key="principal.principal.salary_fund" class="col-sm-4"/>
      <field :field="fields.principal.has_claim_from_customer" key="principal.principal.has_claim_from_customer" class="col-sm-4"/>
      <field :field="fields.principal.tax_declaration" key="principal.principal.tax_declaration" class="col-sm-4"/>
      <field :field="fields.principal.book_of_accounts" key="principal.principal.book_of_accounts" class="col-sm-4"/>
      <field :field="fields.principal.bank_statement" key="principal.principal.bank_statement" class="col-sm-4"/>
      <field :field="fields.principal.registration_authority_inn" key="principal.registration_authority_inn" class="col-sm-4"/>
      <field :field="fields.principal.authorized_capital" key="principal.authorized_capital" class="col-sm-4"/>
      <field :field="fields.principal.wage_fund_amount" key="principal.principal.wage_fund_amount" class="col-12"/>
      <field :field="fields.principal.is_debt_on_loans" key="principal.principal.is_debt_on_loans" class="col-sm-4"/>
      <field :field="fields.principal.is_change_of_director" key="principal.principal.is_change_of_director" class="col-sm-4"/>
      <field :field="fields.principal.is_loss_of_documents" key="principal.principal.is_loss_of_documents" class="col-sm-4"/>
      <field :field="fields.principal.is_address_change" key="principal.principal.is_address_change" class="col-sm-4"/>
      <field :field="fields.principal.is_no_living_wage" key="principal.principal.is_no_living_wage" class="col-sm-4"/>
      <field :field="fields.principal.is_was_held_criminally" key="principal.principal.is_was_held_criminally" class="col-sm-4"/>
      <field :field="fields.principal.is_impossibility_of_leadership" key="principal.principal.is_impossibility_of_leadership" class="col-sm-4"/>
      <field :field="fields.principal.is_default_on_principal" key="principal.principal.is_default_on_principal" class="col-sm-4"/>
      <field :field="fields.principal.is_regressive_delay" key="principal.principal.is_regressive_delay" class="col-sm-4"/>
      <field :field="fields.principal.is_bank_payments" key="principal.principal.is_bank_payments" class="col-sm-4"/>
      <field :field="fields.principal.is_loan_restructured" key="principal.principal.is_loan_restructured" class="col-sm-4"/>
      <field :field="fields.principal.is_heterogeneous_loan" key="principal.principal.is_heterogeneous_loan" class="col-sm-4"/>
      <field :field="fields.principal.is_no_located_address" key="principal.principal.is_no_located_address" class="col-sm-4"/>
    </div>

  </accordion>
</template>

<script>
import CommonMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/common';
import Field from "@app/modules/Client/Bid/New/Helpers/Field.vue";
import AnketaServiceFactory from '@app/modules/Client/Bid/New/_service/_factories/AnketaServiceFactory';
import ConfidentialAlertBlock
  from "@app/modules/Client/Bid/New/Questionnaire/Sections/ApplicantInfo/ConfidentialAlertBlock/ConfidentialAlertBlock.vue";
// import _ from 'lodash';
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import FillingCheckService from '@app/service/Bid/FillingCheckService';
//import GaugeProcess from "@app/components/Charts/GaugeProcess";
import { mapGetters } from 'vuex';

export default {
  name: "ApplicantInfo",
  components: { Accordion, ConfidentialAlertBlock, Field},
  mixins: [CommonMixin],
  computed: {

    ...mapGetters({
      // Включен тоггл: Скрыть заполненные данные
      filledFieldsHidden: 'bid/filledFieldsHidden',
    }),

    showBankAccountInfoTitle() {
      if (this.filledFieldsHidden) {
        return this.fillingCheckService.isPrincipalBankAcoountInfoDisplayed();
      }
      return true;
    },

    showOtherInfoBlockTitle() {
      if (this.filledFieldsHidden) {
        return this.fillingCheckService.isPrincipalOtherInfoBlockDisplayed();
      }
      return true;
    },

  },
  data() {
    return {
      sectionName: 'principal',
      service: AnketaServiceFactory(this.$store),
      fillingCheckService: new FillingCheckService(this.$store._modules.root._children.bid.context),
    }
  }
}
</script>
