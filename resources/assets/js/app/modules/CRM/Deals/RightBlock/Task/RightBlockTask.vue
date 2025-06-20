<template>
  <div class="flex-grow-1 gap-3 flex flex-col">
    <div v-for="record in tasks" class="flex gap-3 flex-col">
      <task-log :record="record" />
    </div>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import BidCreatedEvent from "@app/modules/CRM/Deals/RightBlock/Main/Bid/BidCreatedEvent.vue";
import BidStatusChangeEvent from "@app/modules/CRM/Deals/RightBlock/Main/Bid/BidStatusChangeEvent.vue";
import CommentEvent from "@app/modules/CRM/Deals/RightBlock/Main/Comment/Comment.vue";
import TaskLog from "@app/modules/CRM/Deals/RightBlock/Task/TaskLog.vue";

export default {
  name: "RightBlockTask",
  components: {TaskLog, CommentEvent, BidStatusChangeEvent, BidCreatedEvent},
  computed: {
    ...mapGetters({
      history: 'deal/dealHistory'
    }),
    tasks() {
      return this.history.filter(item => item.event === 'task-log-record')
    },
  }
}
</script>
