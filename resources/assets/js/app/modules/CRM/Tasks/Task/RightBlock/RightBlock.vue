<template>
  <div class="p-4 pt-12 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <message />
    <history :history="history"/>
    <controls :task="task" @change="reload"/>
  </div>
</template>
<script>
import {mapActions, mapGetters} from "vuex";
import {format} from "date-fns";
import YoText from "@app/components/_ui/YoText.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import Controls from "@app/modules/CRM/Tasks/Task/_components/Controls/Controls.vue";
import History from "@app/modules/CRM/Tasks/Task/_components/History/History.vue";
import Message from "@app/modules/CRM/Tasks/Task/_components/Message.vue";

export default {
  name: "RightBlock",
  components: {History, Controls, YoGroupedSelect, YoText, YoSelect, Message},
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
      task: "task/task",
      history: "task/history",
    }),
  },
  data() {
    return {}
  },
  methods: {
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
      loadTask: "task/loadTask",
      loadTaskHistory: "task/loadTaskHistory",
    }),
    reload() {
      this.loadTask(this.task.id)
      this.loadTaskHistory(this.task.id)
      this.loadTasks()
    },
  },
}
</script>
