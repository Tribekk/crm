<template>

  <accordion
    :state="sectionState"
    title="Информация о заявке"
    description="Основная информация о заявке, тип гарантии, предмет"
  >

    <div class="row ">
      <field :field="fields.bid.number_request" key="bid.bid.number_request" class="col-sm-4"/>
      <field :field="fields.bid.exec_sum" key="bid.bid.exec_sum" class="col-sm-4"/>
      <field :field="fields.bid.date_issue" key="bid.bid.date_issue" format="DD.MM.YYYY" class="col-sm-4"/>
      <field :field="fields.bid.date_finish" key="bid.bid.date_finish" format="DD.MM.YYYY" class="col-sm-4"/>
      <field :field="fields.bid.bg_type" key="bid.bid.bg_type" class="col-sm-4"/>
      <field :field="fields.bid.leasing_object" key="bid.bid.leasing_object" class="col-sm-4"/>
      <field :field="fields.bid.leasing_purpose" key="bid.bid.leasing_purpose" class="col-sm-4"/>
      <field :field="fields.bid.proposed_price" key="bid.bid.proposed_price" class="col-sm-4"/>
      <field :field="fields.bid.provider_ident_type" key="bid.bid.provider_ident_type" class="col-sm-4"/>
    </div>
    <div class="row fields-row">
      <field :field="fields.bid.purchase" key="bid.bid.purchase" class="col-sm-4"/>
      <field :field="fields.bid.purchase_code" key="bid.bid.purchase_code" class="col-sm-4"/>
      <field :field="fields.bid.start_price" key="bid.bid.start_price" class="col-sm-4"/>
      <field :field="fields.bid.final_price" key="bid.bid.final_price" class="col-sm-4"/>
      <field :field="fields.bid.avans" key="bid.bid.avans" class="col-sm-4"/>
      <field :field="fields.bid.avans_sum" key="bid.bid.avans_sum" class="col-sm-4"/>
      <field :field="fields.bid.purchase_date_publish" key="bid.bid.purchase_date_publish" class="col-sm-4"/>
      <field :field="fields.bid.contract_reg_num" key="bid.bid.contract_reg_num" class="col-sm-4"/>
      <field :field="fields.bid.contract_date" key="bid.bid.contract_date" format="DD.MM.YYYY" class="col-sm-4"/>
      <field :field="fields.bid.desired_issue_date" key="bid.bid.desired_issue_date" :min-date="minDesiredIssueDate" format="DD.MM.YYYY" class="col-sm-4"/>
      <field :field="fields.bid.okpd_2" key="bid.bid.okpd_2" class="col-sm-4"/>
      <field :field="fields.bid.approved_winner_document_date" key="bid.bid.approved_winner_document_date" class="col-sm-4"/>
      <field :field="fields.bid.approved_winner_document_number" key="bid.bid.approved_winner_document_number" class="col-sm-4"/>
      <field :field="fields.bid.object" key="bid.bid.object" class="col-sm-4"/>
      <field :field="fields.bid.region_code" key="bid.bid.region_code" class="col-sm-4"/>
      <field :field="fields.bid.contract_location" key="bid.bid.contract_location" class="col-sm-4"/>
      <field :field="fields.bid.is_no_doubt_write_off" key="bid.bid.is_no_doubt_write_off" class="col-sm-4"/>
      <field :field="fields.bid.is_beneficiary_form" key="bid.bid.is_beneficiary_form" class="col-sm-4"/>
      <field :field="fields.bid.has_warranty_commitments" key="bid.bid.has_warranty_commitments" class="col-sm-4"/>
    </div>
    <div v-if="showCustomerRow" class="row fields-row">
      <field :field="fields.bid['customer.inn']" key="bid.customer_inn" class="col-sm-4"/>
      <field :field="fields.bid['customer.kpp']" key="bid.customer_kpp" class="col-sm-4"/>
      <field :field="fields.bid['customer.ogrn']" key="bid.customer_ogrn" class="col-sm-4"/>
      <field :field="fields.bid['customer.oktmo']" key="bid.customer_oktmo" class="col-sm-4"/>
      <field :field="fields.bid['customer.full_name']" key="bid.customer_full_name" class="col-sm-4"/>
      <field :field="fields.bid['customer.contact_phone']" key="bid.customer_contact_phone" class="col-sm-4"/>
      <field :field="fields.bid['customer.contact_email']" key="bid.customer_contact_email" class="col-sm-4"/>
      <field :field="fields.bid['customer.legal_address']" key="bid.customer_legal_address" class="col-sm-12"/>
      <field :field="fields.bid['customer.real_address']" key="bid.customer_real_address" class="col-sm-12"/>
      <field :field="fields.bid['customer.is_real_address_equals_legal']" key="bid.customer_is_real_address_equals_legal" class="col-sm-12"/>
    </div>
    <div v-if="showRejectedInfoRow" class="row fields-row">
      <field :field="fields.bid.previous_banks" key="bid.bid.previous_banks" class="col-sm-4"/>
      <field :field="fields.bid.previous_reject_reasons" key="bid.bid.previous_reject_reasons" class="col-sm-4"/>
      <field :field="fields.bid.is_ready_to_pay_second_bill" key="bid.bid.is_ready_to_pay_second_bill" class="col-sm-4"/>
      <field :field="fields.bid.deadline_date" key="bid.bid.deadline_date" class="col-sm-4"/>
    </div>
    <div class="row fields-row">
      <field :field="fields.bid.p_505" key="bid.bid.p_505" class="col-sm-3"/>
      <field :field="fields.bid.one_supplier" key="bid.bid.one_supplier" class="col-sm-3"/>
      <field :field="fields.bid.without_placement" key="bid.bid.without_placement" class="col-sm-3"/>
      <field :field="fields.bid.is_private_auction" key="bid.bid.is_private_auction" class="col-sm-3"/>
      <field :field="fields.bid.warranty_extension" key="bid.bid.warranty_extension" class="col-sm-4"/>
    </div>
  </accordion>
</template>

<script>
import CommonMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/common';
import DesiredIssueDateMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/desired-issue-date';
import Field from "@app/modules/Client/Bid/New/Helpers/Field.vue";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import _ from "lodash";

export default {
  name: "BidInfo",
  components: {Accordion, Field},
  mixins: [CommonMixin, DesiredIssueDateMixin],
  computed: {
    showCustomerRow() {
      const filter = field => field.getMisc()?.subSection === 'customerInfo';

      return _.filter(this.fields.bid, filter)
        .some(field => field.isIncluded() && !field.isHidden());
    },
    showRejectedInfoRow() {
      const filter = field => field.getMisc()?.subSection === 'rejectedInfo';

      return _.filter(this.fields.bid, filter)
        .some(field => field.isIncluded());
    },
  },
  data() {
    return {
      sectionName: 'bid',
    }
  }
}
</script>
<style lang="scss" scoped>

</style>
