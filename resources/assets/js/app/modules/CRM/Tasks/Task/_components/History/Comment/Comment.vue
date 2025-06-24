<template>
  <div>
    <div class="flex flex-col border p-2 comment-block">
      <div class="text-gray-400 flex gap-3">
        <div>{{ record.createdAt | dateTimeSeconds }}</div>
        <div>{{ record.user.fio }}</div>
      </div>
      <div class="word-break-all" v-html="record.message"/>
    </div>
    <div v-if="record.files.length !== 0" class="flex items-center mt-2 gap-2">
      <div
        v-for="file in record.files"
        v-tooltip="'Скачать файл'"
        @click.prevent="download(file)"
        class="badge badge-info flex items-center gap-2 cursor-pointer"
      >
        <i class="pi pi-paperclip text-sm"/>
        {{ file.name }}
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import ApiTaskCommentService from "@/js/api/Tasks/TaskCommentService";
import {mapGetters} from "vuex";

export default {
  name: "Comment",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  computed: {
    ...mapGetters({
      task: "task/task",
    }),
  },
  props: {
    record: {
      type: Object,
      required: true,
    }
  },
  methods: {
    download(file) {
      ApiTaskCommentService.download(this.task.id, this.record.id, file);
    }
  },
}
</script>
