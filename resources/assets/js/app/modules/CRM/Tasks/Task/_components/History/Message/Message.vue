<template>
  <div class="flex flex-col border p-2 comment-block">
    <div class="text-gray-400 flex gap-3">
      <div>{{ task.createdAt | dateTimeSeconds }}</div>
      <div>{{ task.author.fio }}</div>
    </div>
    <div v-if="isEditable && editing" class="word-break-all text-black">
      <textarea v-model="task.message" rows="10" @input="debounce" />
    </div>
    <div v-else class="word-break-all text-black" v-html="task.message" />
    <div v-if="isEditable && !editing" class="text-right">
      <button class="btn btn-sm" @click="editing = true">
        Изменить
      </button>
    </div>
    <div v-if="!!task.messageUpdatedAt" class="text-gray-400 text-right text-sm">
      <div>Изменено: {{ task.messageUpdatedAt | dateTimeSeconds }}</div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import {mapGetters} from "vuex";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import TaskService from "@/js/api/Tasks/TaskService";
import {handleRequestException} from "@app/util/helper";
import {objectStorage} from "@/js/api/utils/storage";
import _ from "lodash";

export default {
  name: "Message",
  data() {
    return {
      editing: false,
      debounce: _.debounce(this.save, 1000, {trailing: true}),
    };
  },
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
      task: "task/task",
    }),
    isEditable() {
      if (this.userId === this.task.author.id && this.task.status === TaskStatus.RETURNED.id) {
        return true;
      }
      if (
        !this.$store.getters['user/hasPermission']('task.write')
        || !this.$store.getters['user/hasPermission']('task.write.message')
      ) {
        return false;
      }
      return this.userId === this.task.author.id
        || this.userId === this.task.responsibleUser.id
        || this.userId === (this.task.curatorUser?.id ?? null)
        || this.userId === (this.task.leader?.id ?? null)
    },
  },
  methods: {
    save() {
      return TaskService.changeMessage(this.task.id, {
        message: this.task.message,
      }).then((response) => {
        this.$store.commit('task/fillTask', {
          ...this.task,
          messageUpdatedAt: response
        })
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    }
  },
  watch: {
    'task.status': function () {
      this.editing = true
    }
  }
}
</script>
