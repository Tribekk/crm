<template>
  <div class="flex-grow-1 flex flex-col gap-2">
    <div v-for="record in companyHistory">
      <deal-created v-if="record.event === CrmEventEnum.DEAL_CREATED.id" :record="record"/>
      <deal-updated v-else-if="record.event === CrmEventEnum.DEAL_UPDATED.id" :record="record"/>
      <deal-comment v-else-if="record.event === CrmEventEnum.DEAL_COMMENT.id" :record="record"/>
      <deal-commission-updated v-else-if="record.event === CrmEventEnum.DEAL_COMMISSION_UPDATED.id" :record="record"/>
      <company-created v-else-if="record.event === CrmEventEnum.COMPANY_CREATED.id" :record="record"/>
      <company-updated v-else-if="record.event === CrmEventEnum.COMPANY_UPDATED.id" :record="record"/>
      <company-comment v-else-if="record.event === CrmEventEnum.COMPANY_COMMENT.id" :record="record"/>
      <company-comment v-else-if="record.event === CrmEventEnum.COMPANY_COMMENT.id" :record="record"/>
      <template v-else>
        {{ record }}
      </template>
    </div>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import {CrmEventEnum} from "@app/modules/CRM/Enum/EnumList";
import DealComment from "@app/modules/CRM/_components/HistoryRecord/Deal/DealComment.vue";
import DealUpdated from "@app/modules/CRM/_components/HistoryRecord/Deal/DealUpdated.vue";
import DealCreated from "@app/modules/CRM/_components/HistoryRecord/Deal/DealCreated.vue";
import CompanyComment from "@app/modules/CRM/_components/HistoryRecord/Company/CompanyComment.vue";
import CompanyCreated from "@app/modules/CRM/_components/HistoryRecord/Company/CompanyCreated.vue";
import CompanyUpdated from "@app/modules/CRM/_components/HistoryRecord/Company/CompanyUpdated.vue";
import DealCommissionUpdated from "@app/modules/CRM/_components/HistoryRecord/Deal/DealCommissionUpdated.vue";

export default {
  name: "History",
  components: {
    DealCommissionUpdated,
    CompanyUpdated, CompanyCreated, CompanyComment, DealCreated, DealUpdated, DealComment},
  data() {
    return {}
  },
  computed: {
    CrmEventEnum() {
      return CrmEventEnum
    },
    ...mapGetters({
      company: 'company/company',
      history: 'company/companyHistory',
    }),
    companyHistory() {
      return this.history.filter(item => item.event !== CrmEventEnum.TASK_LOG_RECORD.id)
    },
  },
  async created() {
  },
  methods: {}
}
</script>
