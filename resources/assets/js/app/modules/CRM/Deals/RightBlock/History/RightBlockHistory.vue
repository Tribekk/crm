<template>
  <div class="flex-grow-1 flex flex-col gap-2">
    <div v-for="record in dealHistory">
      <deal-created v-if="record.event === CrmEventEnum.DEAL_CREATED.id" :record="record"/>
      <deal-updated v-if="record.event === CrmEventEnum.DEAL_UPDATED.id" :record="record"/>
      <deal-comment v-if="record.event === CrmEventEnum.DEAL_COMMENT.id" :record="record"/>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import DealComment from "@app/modules/CRM/Deals/RightBlock/History/Record/DealComment.vue";
import {CrmEventEnum} from "@app/modules/CRM/Enum/EnumList";
import DealUpdated from "@app/modules/CRM/Deals/RightBlock/History/Record/DealUpdated.vue";
import DealCreated from "@app/modules/CRM/Deals/RightBlock/History/Record/DealCreated.vue";

export default {
  name: "RightBlockHistory",
  components: {DealCreated, DealUpdated, DealComment},
  data() {
    return {
      CrmEventEnum,
    }
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      history: 'deal/dealHistory',
    }),
    dealHistory() {
      return this.history.filter(item => item.event !== CrmEventEnum.TASK_LOG_RECORD.id)
    },
  },
  async created() {
    this.loadDealHistory().then(() => this.scrollToBottom())
  },
  methods: {
    ...mapActions({
      loadDealHistory: 'deal/loadDealHistory',
    }),
    scrollToBottom() {
      const section = document.getElementById("dealRightSection")
      section.scrollTop = section.scrollHeight
    },
  }
}
</script>
