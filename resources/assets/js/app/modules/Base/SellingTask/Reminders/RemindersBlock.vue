<template>
  <div>
    <div>
      <div
        v-for="item in items"
        :key="item.id"
        class="box p-4 flex mt-4 items-center"
        :style="item.done ? 'opacity: .5' : ''"
      >
        <div class="mr-3">
          <svg-clock class="text-green-600"/>
        </div>
        <div class="flex flex-1 flex-col">
          <div>{{ dateFormat(item.remind_datetime) }}</div>
          <div class="font-light text-slate-900">
            {{ item.message || '' }}
          </div>
        </div>
        <div>
          <button
            v-tooltip="{ content: 'Удалить напоминание' }"
            @click="removeRemind(item.id)"
            class="cursor-pointer"
          >
            <svg-trash class="lucide w-4 h-4 mr-2 "/>
          </button>
        </div>
      </div>
    </div>
    <reminders-modal
      ref="addRemindModal"
      @addedRemind='loadReminders'
    />
    <button
      v-tooltip="{ content: 'Добавить напоминание' }"
      @click="openModal"
      class="btn btn-primary mt-4"
    >
      Добавить
    </button>
  </div>
</template>

<script>
import RemindersModal from "@app/modules/Base/SellingTask/Reminders/RemindersModal.vue";
import Server from "@app/util/Server";
import { format, parseISO } from "date-fns";
import SvgClock from "@app/components/svg/SvgClock.vue";
import SvgTrash from "@app/components/svg/SvgTrash.vue";

export default {
  name: "RemindersBlock",

  components: {
    SvgTrash,
    SvgClock,
    RemindersModal
  },

  props: {
    subjectableType: {
      required: true,
      type: String,
    },
    subjectable: {
      required: true,
      type: Object,
    },
  },

  data() {
    return {
      items: []
    }
  },

  created() {
    this.loadReminders()
  },

  methods: {
    loadReminders() {
      const subjectId = this.subjectable.id
      const subjectType = this.subjectableType

      Server.get(`/reminders/by-subject/${subjectType}/${subjectId}`)
        .then(response => {
          this.loading = false
          this.items = response.data.data;
          this.$emit('changeCount', this.items.length)
        })
    },
    openModal() {
      this.$refs.addRemindModal.show(
        this.subjectableType,
        this.subjectable,
      );
    },
    dateFormat(date) {
      return format(parseISO(date), 'dd.MM.yy HH:mm');
    },
    removeRemind(id) {
      Server.delete(`/reminders/delete/${id}`).then(() => {
        this.loadReminders()
      })
    }
  }
}
</script>
