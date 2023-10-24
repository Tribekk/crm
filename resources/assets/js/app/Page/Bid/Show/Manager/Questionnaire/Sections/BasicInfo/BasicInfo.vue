<template>
  <accordion
    :state="sectionState"
    title="Общие данные"
    description="Информация об организационно правовой основе и регистрационные данные"
  >

    <div class="row fields-row">
      <field :field="fields.principal.short_name" key="principal.principal.short_name" class="col-12"/>
      <field :field="fields.principal.is_patent_used" key="principal.principal.is_patent_used" class="col-12"/>
      <field :field="fields.principal.inn" key="principal.principal.inn" class="col-sm-4"/>
      <field :field="fields.principal.ogrn" key="principal.principal.ogrn" label="ОГРНИП" class="col-sm-4"/>
      <field :field="fields.principal.okpo" key="principal.principal.okpo" class="col-sm-4"/>
      <field :field="fields.principal.okved" key="principal.principal.okved" class="col-sm-4"/>
      <field :field="fields.principal.okato" key="principal.principal.okato" class="col-sm-4"/>
      <field :field="fields.principal.okopf" key="principal.principal.okopf" class="col-sm-4"/>
      <field :field="fields.principal.oktmo" key="principal.principal.oktmo" class="col-sm-4"/>
      <field :field="fields.principal.credit_history_subject_code" key="principal.principal.credit_history_subject_code" class="col-sm-4"/>
      <field :field="fields.principal.wage_fund_amount" key="principal.principal.wage_fund_amount" class="col-12"/>
      <field :field="fields.principal.contact_name" key="principal.principal.contact_name" class="col-sm-4"/>
      <field :field="fields.principal.contact_phone" key="principal.principal.contact_phone" class="col-sm-4"/>
      <field :field="fields.principal.contact_email" key="principal.principal.contact_email" class="col-sm-4"/>
      <field :field="fields.principal.contact_position" key="principal.principal.contact_position" class="col-sm-4"/>
      <field :field="fields.principal.has_site" key="principal.principal.has_site" class="col-sm-4"/>
      <field :field="fields.principal.contact_site" key="principal.principal.contact_site" class="col-sm-4"/>
      <field :field="fields.principal.legal_address" key="principal.principal.legal_address"/>
      <field :field="fields.principal.real_address" key="principal.principal.real_address"/>
      <field :field="fields.principal.is_real_address_equals_legal" key="principal.principal.is_real_address_equals_legal"/>
      <field :field="fields.principal.post_address" key="principal.principal.post_address"/>
      <field :field="fields.principal.is_post_address_equals_real" key="principal.principal.is_post_address_equals_real"/>
    </div>
    <div class="row fields-row">
      <h5>Расчетный счет</h5>

      <field :field="fields.principal.bank_account_number" key="principal.principal.bank_account_number" class="col-sm-4"/>
      <field :field="fields.principal.bank_bik" key="principal.principal.bank_bik" class="col-sm-4"/>
      <field :field="fields.principal.bank_name" key="principal.principal.bank_name" class="col-sm-4"/>
      <field :field="fields.principal.bank_correspondent_account" key="principal.principal.bank_correspondent_account" class="col-sm-4"/>
      <field :field="fields.principal.has_property_availability" key="principal.principal.has_property_availability" class="col-sm-4"/>
      <field :field="fields.principal.share_largest_buyer" key="principal.principal.share_largest_buyer" class="col-sm-4"/>
      <field :field="fields.principal.term_work_with_bank" key="principal.principal.term_work_with_bank" class="col-sm-4"/>
    </div>

    <div
      v-if="showOtherInfoBlock"
      class="row fields-row"
    >
      <h6 class="font-normal text-base sm:text-lg my-4">Прочее</h6>

      <field :field="fields.principal.accounting_type" key="principal.principal.accounting_type" class="col-sm-8"/>
      <field :field="fields.principal.taxation_system" key="principal.principal.taxation_system" class="col-sm-4"/>
      <field :field="fields.principal.is_debt_debit" key="principal.principal.is_debt_debit" class="col-sm-4"/>
      <field :field="fields.principal.is_dept_budget_rf" key="principal.principal.is_dept_budget_rf" class="col-sm-4"/>
      <field :field="fields.principal.is_long_debt_workers" key="principal.principal.is_long_debt_workers" class="col-sm-4"/>
      <field :field="fields.principal.has_less_hundred_employees" key="principal.principal.has_less_hundred_employees" class="col-sm-4"/>
      <field :field="fields.principal.tax_declaration" key="principal.principal.tax_declaration" class="col-sm-4"/>
      <field :field="fields.principal.book_of_accounts" key="principal.principal.book_of_accounts" class="col-sm-4"/>
      <field :field="fields.principal.bank_statement" key="principal.principal.bank_statement" class="col-sm-4"/>
      <field :field="fields.principal.number_employees_int" key="principal.principal.number_employees_int" class="col-sm-4"/>
      <field :field="fields.principal.has_other_employees" key="principal.principal.has_other_employees" class="col-sm-4"/>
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
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import _ from "lodash";

export default {
  name: "BasicInfo",
  components: {Accordion, Field},
  mixins: [CommonMixin],
  computed: {
    showOtherInfoBlock() {
      const filter = field => field.getMisc()?.subSection === 'otherInfo';

      return _.filter(this.fields.principal, filter)
        .some(field => field.isIncluded());
    },
  },
  data() {
    return {
      sectionName: 'principal',
    }
  }
}
</script>
