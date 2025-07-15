<template>
  <div id="dealRightSection" class="p-4 pt-4 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <right-block-menu @change="selectSection" />
    <template v-if="currentSection === 'history'">
      <right-block-history v-if="currentSection === 'history'" />
      <right-block-actions />
    </template>
    <right-block-task v-else-if="currentSection === 'tasks'" />
    <right-block-mail v-else-if="currentSection === 'mails'" />
    <right-block-call v-else-if="currentSection === 'calls'" />
    <right-block-calculator v-else-if="currentSection === 'calculator'" />
  </div>
</template>
<script>
import {mapGetters} from "vuex";
import {format} from "date-fns";
import RightBlockMenu from "@app/modules/CRM/Deals/RightBlock/RightBlockMenu.vue";
import RightBlockMail from "@app/modules/CRM/Deals/RightBlock/Mail/RightBlockMail.vue";
import RightBlockCall from "@app/modules/CRM/Deals/RightBlock/Call/RightBlockCall.vue";
import RightBlockTask from "@app/modules/CRM/Deals/RightBlock/Task/RightBlockTask.vue";
import RightBlockHistory from "@app/modules/CRM/Deals/RightBlock/History/RightBlockHistory.vue";
import RightBlockActions from "@app/modules/CRM/Deals/RightBlock/History/RightBlockActions.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import ApiDealCommentService from "@/js/api/CRM/DealCommentService";
import RightBlockCalculator from "@app/modules/CRM/Deals/RightBlock/Calculator/RightBlockCalculator.vue";

export default {
  name: "RightBlock",
  components: {
    RightBlockActions,
    RightBlockHistory,
    RightBlockTask,
    RightBlockCall,
    RightBlockMail,
    RightBlockMenu,
    BidStatusChangeEvent,
    Comment, BidCreatedEvent, TaskLog, YoGroupedSelect, YoSelect, YoText,
    RightBlockCalculator,
  },
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
    dateTime(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm')
    },
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      taskTypes: 'list/taskTypes',
      dealMails: 'deal/dealMails',
      dealCalls: 'deal/dealCalls',
    }),
  },
  data() {
    return {
      currentSection: 'history',
    }
  },
  methods: {
    selectSection(section) {
      this.currentSection = section;
    },
  }
}
</script>
<style lang="scss" scoped>
::v-deep(.calendar-selector) {
  input[type=text].form-control {
    height: 1.6rem;
    padding: 0.5rem .1rem 0.5rem 2.2rem;
  }

  .calendar-icon {
    left: .2rem;
  }

  .date-clear {
    top: inherit;
  }
}
</style>

