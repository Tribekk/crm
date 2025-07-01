<template>
  <div class="flex-grow-1 flex flex-col">
    <div v-for="record in history">
      <deal-comment v-if="record.event === 'deal-comment'" :record="record" />
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import DealComment from "@app/modules/CRM/Deals/RightBlock/History/Record/DealComment.vue";

export default {
  name: "RightBlockHistory",
  components: {DealComment},
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      history: 'deal/dealHistory',
    }),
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
